<?php

declare(strict_types=1);

require_once __DIR__ . '/guard.php';
guardInternalAccess(__FILE__);

require_once __DIR__ . '/i18n.php';

const APP_PASSWORD_MIN_BYTES = 12;
const APP_PASSWORD_MAX_BYTES = 72;

// Cena bcryptu je pripnutá, nie prevzatá z PASSWORD_DEFAULT: fiktívny hash
// v APP_DUMMY_PASSWORD_HASH musí mať rovnakú cenu ako reálne hashe, inak by
// rozdiel v čase overenia prezradil, či používateľské meno existuje.
const APP_PASSWORD_HASH_COST = 12;

function appPasswordHashOptions(): array {
    return ['cost' => APP_PASSWORD_HASH_COST];
}

function isAppPasswordValid(string $password): bool {
    $length = strlen($password);
    return $length >= APP_PASSWORD_MIN_BYTES
        && $length <= APP_PASSWORD_MAX_BYTES
        && preg_match('/[A-Z]/', $password) === 1
        && preg_match('/[a-z]/', $password) === 1
        && preg_match('/[0-9]/', $password) === 1;
}

function hashAppPassword(string $password): string {
    if (!isAppPasswordValid($password)) {
        throw new \InvalidArgumentException('Heslo nespĺňa bezpečnostné pravidlá.');
    }
    return password_hash($password, PASSWORD_BCRYPT, appPasswordHashOptions());
}

/**
 * Swatch Internet Time (BMT = UTC+1, 1 deň = 1000 beatov) pre daný unix čas.
 *
 * Stotiny sa orezávajú nadol celočíselnou aritmetikou (1 beat = 86,4 s, teda
 * 0,01 beatu = 864 ms), pretože zaokrúhlenie nahor by na konci dňa zobrazilo
 * neplatné @1000.00. Rovnakú aritmetiku používa živý prepočet v js/main.js.
 */
function appSwatchBeat(int $timestamp): string {
    $bmtSeconds = ((($timestamp + 3600) % 86400) + 86400) % 86400;
    $beatHundredths = intdiv($bmtSeconds * 1000, 864);
    return sprintf('@%d.%02d', intdiv($beatHundredths, 100), $beatHundredths % 100);
}

/**
 * Hodnota z $_GET/$_POST ako reťazec. Pole (`?slug[]=x`) sa nepretypuje na
 * „Array“ s varovaním v logu, ale vráti predvolenú hodnotu.
 *
 * @param array<array-key, mixed> $source
 */
function requestString(array $source, string $key, string $default = ''): string {
    $value = $source[$key] ?? null;

    return is_string($value) ? $value : $default;
}

/**
 * Vek v rokoch na zobrazenie: celé roky a tri desatinné miesta.
 * Desatinná časť sa oreže, nie zaokrúhli. Inak by pred narodeninami
 * (zlomok od 0,9995) vyšlo napr. „52.000“ namiesto „52.999“.
 *
 * @return array{0: int, 1: string}
 */
function appAgeParts(float $years): array {
    $thousandths = (int) floor($years * 1000 + 1e-6);
    $whole = intdiv($thousandths, 1000);

    return [$whole, '.' . str_pad((string) ($thousandths - $whole * 1000), 3, '0', STR_PAD_LEFT)];
}

/**
 * Kladné celé číslo z $_GET/$_POST (id záznamu). Pole by `(int)` pretypovalo
 * na 1 a akcia by zasiahla záznam s id 1; neplatná hodnota preto vráti null.
 *
 * @param array<array-key, mixed> $source
 */
function requestPositiveInt(array $source, string $key): ?int {
    $value = $source[$key] ?? null;
    if (is_int($value)) {
        return $value > 0 ? $value : null;
    }
    if (!is_string($value) || preg_match('/^[1-9][0-9]{0,9}\z/', $value) !== 1) {
        return null;
    }
    $number = (int) $value;

    return $number <= 2147483647 ? $number : null;
}

/**
 * Celé číslo v rozsahu SQL INT. Chýbajúca alebo prázdna hodnota vráti $default.
 * Pole, exponent a desatinné číslo vracajú null, aby pretypovanie
 * neuložilo inú hodnotu.
 *
 * @param array<array-key, mixed> $source
 */
function requestWholeInt(array $source, string $key, int $default = 0): ?int {
    if (!array_key_exists($key, $source) || $source[$key] === null || $source[$key] === '') {
        return $default;
    }
    $value = $source[$key];
    if (!is_string($value) || preg_match('/^-?(0|[1-9][0-9]{0,9})\z/', $value) !== 1) {
        return null;
    }
    $number = (int) $value;
    if ($number < -2147483648 || $number > 2147483647) {
        return null;
    }

    return $number;
}

/** Nezaškrtnuté políčko chýba, zaškrtnuté posiela reťazec „1“. */
function requestCheckbox(array $source, string $key): ?bool {
    if (!array_key_exists($key, $source)) {
        return false;
    }
    return $source[$key] === '1' ? true : null;
}

function parseArticlePublicationDate(string $value): ?DateTimeImmutable {
    // Pole datetime-local neobsahuje časové pásmo. Použije sa čas webu.
    if (preg_match('/\A[1-9][0-9]{3}-[0-9]{2}-[0-9]{2}T[0-9]{2}:[0-9]{2}\z/', $value) !== 1) {
        return null;
    }
    $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $value);
    // PHP inak neexistujúce dátumy a časy posunie na najbližšiu platnú hodnotu.
    return $date !== false && $date->format('Y-m-d\TH:i') === $value ? $date : null;
}

function appTextLength(string $value): int {
    if (function_exists('mb_strlen')) {
        return mb_strlen($value, 'UTF-8');
    }
    if (function_exists('iconv_strlen')) {
        $length = @iconv_strlen($value, 'UTF-8');
        if ($length !== false) {
            return $length;
        }
    }
    return strlen($value);
}

function appTextSlice(string $value, int $offset, ?int $length = null): string {
    if (function_exists('mb_substr')) {
        return $length === null
            ? mb_substr($value, $offset, null, 'UTF-8')
            : mb_substr($value, $offset, $length, 'UTF-8');
    }
    if (function_exists('iconv_substr')) {
        $slice = $length === null
            ? @iconv_substr($value, $offset, appTextLength($value), 'UTF-8')
            : @iconv_substr($value, $offset, $length, 'UTF-8');
        if ($slice !== false) {
            return $slice;
        }
    }
    return $length === null ? substr($value, $offset) : substr($value, $offset, $length);
}

/**
 * Vráti verziu súboru pre cache busting.
 *
 * @param string $path Relatívna cesta k súboru od web rootu
 * @return string Filemtime alebo '1' ak súbor neexistuje
 */
function assetVersion(string $path): string {
    $fullPath = __DIR__ . '/' . ltrim($path, '/');
    return is_file($fullPath) ? (string) filemtime($fullPath) : '1';
}

/**
 * ============================================
 * Jednoduchý file-based query cache
 * ============================================
 */

const QUERY_CACHE_DIR = __DIR__ . '/private/cache';
const QUERY_CACHE_TTL = 300; // 5 minút

/**
 * Vráti cache adresár, vytvorí ho ak neexistuje.
 */
function queryCacheDir(): string {
    if (!is_dir(QUERY_CACHE_DIR)) {
        @mkdir(QUERY_CACHE_DIR, 0700, true);
    }
    return QUERY_CACHE_DIR;
}

/**
 * Vypočíta cache kľúč z SQL dotazu a parametrov.
 */
function queryCacheKey(string $sql, array $params = []): string {
    return 'q_' . hash('sha256', $sql . serialize($params));
}

/**
 * Získa hodnotu z cache alebo null ak expirovala/neexistuje.
 *
 * @return mixed
 */
function queryCacheGet(string $key): mixed {
    if (preg_match('/^q_[a-f0-9]{64}\z/', $key) !== 1) {
        return null;
    }
    $file = queryCacheDir() . '/' . $key . '.cache';
    clearstatcache(true, $file);
    if (is_link($file) || !is_file($file)) {
        return null;
    }

    $stream = @fopen($file, 'rb');
    if ($stream === false) {
        return null;
    }
    try {
        $stat = fstat($stream);
        if ($stat === false || (time() - $stat['mtime']) > QUERY_CACHE_TTL) {
            // Iný proces už mohol nahradiť cestu čerstvým záznamom.
            return null;
        }
        $data = stream_get_contents($stream);
        // Poškodené záznamy aj starý formát PHP sa obnovia z databázy.
        return $data === false ? null : json_decode($data, true, 64);
    } finally {
        fclose($stream);
    }
}

/**
 * Uloží skalár alebo pole do cache atómovou výmenou súboru.
 *
 * @param mixed $value
 */
function queryCacheSet(string $key, mixed $value): void {
    if (preg_match('/^q_[a-f0-9]{64}\z/', $key) !== 1 || is_object($value) || is_resource($value)) {
        return;
    }
    if (is_array($value) && !queryCacheArrayIsScalarTree($value)) {
        return;
    }
    $data = json_encode($value, JSON_PRESERVE_ZERO_FRACTION, 64);
    $dir = queryCacheDir();
    $file = $dir . '/' . $key . '.cache';
    if ($data === false || !is_dir($dir) || is_link($file)) {
        return;
    }

    $temp = @tempnam($dir, 'query-');
    if ($temp === false) {
        return;
    }
    try {
        $cacheReal = realpath($dir);
        $tempReal = realpath(dirname($temp));
        // Obe strany cez realpath: inak sa na Windows líšia lomky a cache sa nezapíše.
        if (
            $cacheReal !== false
            && $tempReal !== false
            && $tempReal === $cacheReal
            && @file_put_contents($temp, $data) === strlen($data)
        ) {
            queryCacheReplaceFile($temp, $file);
        }
    } finally {
        if (is_file($temp)) {
            @unlink($temp);
        }
    }
}

/**
 * Ak výmena zlyhá, ponechá pôvodný záznam aj pri súbežnom zápise.
 */
function queryCacheReplaceFile(string $temp, string $file): bool {
    return @rename($temp, $file);
}

/**
 * @param array<mixed> $value
 */
function queryCacheArrayIsScalarTree(array $value, int $depth = 1): bool {
    if ($depth >= 64) {
        return false;
    }
    foreach ($value as $item) {
        if (is_array($item)) {
            if (!queryCacheArrayIsScalarTree($item, $depth + 1)) {
                return false;
            }
            continue;
        }
        if (is_object($item) || is_resource($item)) {
            return false;
        }
    }
    return true;
}

/**
 * Vymaže celý query cache.
 */
function queryCacheClear(): void {
    $files = glob(queryCacheDir() . '/q_*.cache');
    if (is_array($files)) {
        foreach ($files as $file) {
            @unlink($file);
        }
    }
}

/**
 * ============================================
 * TOTP (Time-based One-Time Password) - RFC 6238
 * ============================================
 */

/**
 * Vygeneruje náhodný TOTP secret (Base32).
 *
 * @return string Base32 zakódovaný secret (32 znakov = 160 bitov)
 */
function generateTotpSecret(): string {
    $bytes = random_bytes(20);
    return base32Encode($bytes);
}

/**
 * Base32 kódovanie (RFC 4648).
 */
function base32Encode(string $data): string {
    $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    $result = '';
    $buffer = 0;
    $bitsLeft = 0;

    for ($i = 0, $len = strlen($data); $i < $len; $i++) {
        $buffer = ($buffer << 8) | ord($data[$i]);
        $bitsLeft += 8;
        while ($bitsLeft >= 5) {
            $bitsLeft -= 5;
            $result .= $alphabet[($buffer >> $bitsLeft) & 0x1F];
        }
    }
    if ($bitsLeft > 0) {
        $result .= $alphabet[($buffer << (5 - $bitsLeft)) & 0x1F];
    }
    return $result;
}

/**
 * Base32 dekódovanie (RFC 4648).
 */
function base32Decode(string $data): string {
    $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    $data = strtoupper(rtrim($data, '='));
    $result = '';
    $buffer = 0;
    $bitsLeft = 0;

    for ($i = 0, $len = strlen($data); $i < $len; $i++) {
        $pos = strpos($alphabet, $data[$i]);
        if ($pos === false) {
            continue;
        }
        $buffer = ($buffer << 5) | $pos;
        $bitsLeft += 5;
        if ($bitsLeft >= 8) {
            $bitsLeft -= 8;
            $result .= chr(($buffer >> $bitsLeft) & 0xFF);
        }
    }
    return $result;
}

/**
 * Vypočíta TOTP kód pre daný secret a čas.
 *
 * @param string $secret Base32 zakódovaný secret
 * @param int|null $timestamp Unix timestamp (null = aktuálny čas)
 * @param int $digits Počet číslic (predvolene 6)
 * @param int $period Perióda v sekundách (predvolene 30)
 * @return string TOTP kód
 */
function generateTotpCode(string $secret, ?int $timestamp = null, int $digits = 6, int $period = 30): string {
    $timestamp ??= time();
    $counter = intdiv($timestamp, $period);
    $binaryCounter = pack('N*', 0) . pack('N*', $counter);
    $hash = hash_hmac('sha1', $binaryCounter, base32Decode($secret), true);
    $offset = ord($hash[strlen($hash) - 1]) & 0x0F;
    $code = (
        ((ord($hash[$offset]) & 0x7F) << 24) |
        ((ord($hash[$offset + 1]) & 0xFF) << 16) |
        ((ord($hash[$offset + 2]) & 0xFF) << 8) |
        (ord($hash[$offset + 3]) & 0xFF)
    ) % (10 ** $digits);
    return str_pad((string) $code, $digits, '0', STR_PAD_LEFT);
}

/**
 * Overí TOTP kód s povoleným časovým posunom (±1 perióda).
 *
 * @param string $secret Base32 zakódovaný secret
 * @param string $code Zadaný TOTP kód
 * @param int|null $timestamp Unix timestamp (null = aktuálny čas)
 * @param int $window Počet periód povolených na oboch stranách (predvolene 1)
 * @return bool
 */
function verifyTotpCode(string $secret, string $code, ?int $timestamp = null, int $window = 1): bool {
    $timestamp ??= time();
    $period = 30;
    $currentCounter = intdiv($timestamp, $period);

    for ($i = -$window; $i <= $window; $i++) {
        $testCounter = $currentCounter + $i;
        $testCode = generateTotpCode($secret, $testCounter * $period);
        if (hash_equals($testCode, $code)) {
            return true;
        }
    }
    return false;
}

/**
 * Vygeneruje TOTP URI pre QR kód (otpauth://).
 *
 * @param string $secret Base32 secret
 * @param string $accountName Účet (napr. email)
 * @param string $issuer Názov služby
 * @return string otpauth:// URI
 */
function generateTotpUri(string $secret, string $accountName, string $issuer = 'polascin.net'): string {
    $params = http_build_query([
        'secret' => $secret,
        'issuer' => $issuer,
        'algorithm' => 'SHA1',
        'digits' => 6,
        'period' => 30,
    ], '', '&', PHP_QUERY_RFC3986);
    return 'otpauth://totp/' . rawurlencode($issuer) . ':' . rawurlencode($accountName) . '?' . $params;
}

/**
 * Obsahový blok v požadovanom jazyku.
 *
 * Ak blok pre daný jazyk neexistuje, použije sa `$default`: v šablónach je to
 * preložený reťazec z katalógu, takže stránka je kompletná aj bez toho, aby bol
 * každý blok v databáze vyplnený vo všetkých jazykoch.
 */
function getContentBlock(PDO $pdo, string $key, string $default = '', ?string $lang = null): string {
    $lang ??= function_exists('currentLang') ? currentLang() : 'sk';

    // Domovská stránka číta päť blokov. Všetky aktívne bloky jazyka sa
    // načítajú jedným dotazom a do konca požiadavky sa pamätajú.
    static $blocksByLang = [];
    $cacheId = spl_object_id($pdo) . '|' . $lang;
    if (!array_key_exists($cacheId, $blocksByLang)) {
        try {
            $stmt = $pdo->prepare(
                "SELECT block_key, content FROM content_blocks
                 WHERE lang = :lang AND is_active = 1"
            );
            $stmt->execute([':lang' => $lang]);
            $blocks = [];
            foreach ($stmt->fetchAll() as $row) {
                $blocks[(string) $row['block_key']] = (string) ($row['content'] ?? '');
            }
            $blocksByLang[$cacheId] = $blocks;
        } catch (\PDOException $e) {
            error_log('getContentBlock error: ' . $e->getMessage());
            $blocksByLang[$cacheId] = null;
        }
    }
    $blocks = $blocksByLang[$cacheId];
    $content = is_array($blocks) && !empty($blocks[$key]) ? $blocks[$key] : $default;

    return html_entity_decode(strip_tags(sanitizeHtmlContent($content)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Počet publikovaných článkov v danom jazyku.
 */
function countPublishedArticles(PDO $pdo, ?string $lang = null): int {
    $lang ??= function_exists('currentLang') ? currentLang() : 'sk';

    $cacheKey = queryCacheKey('countPublishedArticles', ['lang' => $lang]);
    $cached = queryCacheGet($cacheKey);
    if ($cached !== null) {
        return (int) $cached;
    }

    try {
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM articles
             WHERE is_published = 1 AND published_at IS NOT NULL AND published_at <= NOW()
               AND lang = :lang"
        );
        $stmt->execute([':lang' => $lang]);
        $result = (int) $stmt->fetchColumn();
        queryCacheSet($cacheKey, $result);
        return $result;
    } catch (\PDOException $e) {
        error_log('countPublishedArticles error: ' . $e->getMessage());
        return 0;
    }
}

/**
 * Publikované články v danom jazyku.
 */
function getPublishedArticles(PDO $pdo, int $limit = 10, int $offset = 0, ?string $lang = null): array {
    $lang ??= function_exists('currentLang') ? currentLang() : 'sk';

    $cacheKey = queryCacheKey('getPublishedArticles', ['lang' => $lang, 'limit' => $limit, 'offset' => $offset]);
    $cached = queryCacheGet($cacheKey);
    if (is_array($cached)) {
        return $cached;
    }

    try {
        $stmt = $pdo->prepare(
            "SELECT id, title, slug, excerpt, image, image_alt, author, lang, translation_group,
                    published_at, updated_at
             FROM articles
             WHERE is_published = 1 AND published_at IS NOT NULL AND published_at <= NOW()
               AND lang = :lang
             ORDER BY is_top DESC, published_at DESC, id DESC
             LIMIT :limit OFFSET :offset"
        );
        $stmt->bindValue(':lang', $lang);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetchAll();
        queryCacheSet($cacheKey, $result);
        return $result;
    } catch (\PDOException $e) {
        error_log('getPublishedArticles error: ' . $e->getMessage());
        return [];
    }
}

/**
 * Zistí, či je riadok článku verejne viditeľný.
 */
function isArticleRowPubliclyVisible(array $row): bool {
    if ((int) ($row['is_published'] ?? 0) !== 1 || empty($row['published_at'])) {
        return false;
    }
    $publishedAt = strtotime((string) $row['published_at']);
    return $publishedAt !== false && $publishedAt <= time();
}

/**
 * Článok podľa slugu.
 *
 * Najprv sa hľadá v požadovanom jazyku. Ak tam taký článok nie je, alebo je, ale
 * nie je verejne viditeľný a volajúci nemá právo vidieť koncepty, hľadá sa rovnaký
 * slug v inom jazyku, aby staré odkazy nekončili na 404. Volajúci podľa `lang`
 * v odpovedi zistí, že ide o inú jazykovú verziu.
 *
 * `$includeUnpublished` zapína administrátorský náhľad: vtedy má verzia v
 * požadovanom jazyku prednosť aj vtedy, keď ešte nie je publikovaná.
 */
function getArticleBySlug(PDO $pdo, string $slug, ?string $lang = null, bool $includeUnpublished = false): ?array {
    $lang ??= function_exists('currentLang') ? currentLang() : 'sk';

    try {
        // `image` a `image_alt` musia byť v SELECTe: bez nich sa obálka hľadá len
        // podľa názvu súboru zhodného so slugom a jazykovo špecifický alt text
        // uložený migráciou `2026091705_article_cover_images` sa nikdy nepoužije.
        $columns = "id, title, slug, excerpt, image, image_alt, content, author, lang, translation_group,
                    is_published, published_at, updated_at";

        $stmt = $pdo->prepare("SELECT {$columns} FROM articles WHERE slug = :slug AND lang = :lang LIMIT 1");
        $stmt->execute([':slug' => $slug, ':lang' => $lang]);
        $row = $stmt->fetch();
        $requestedRow = is_array($row) ? $row : null;

        if ($requestedRow !== null && ($includeUnpublished || isArticleRowPubliclyVisible($requestedRow))) {
            return $requestedRow;
        }

        // Verejne viditeľná verzia má prednosť pred jazykom: inak by nepublikovaný
        // koncept v požadovanom jazyku prekryl publikovaný preklad a článok by
        // návštevníkovi skončil na 404.
        $fallback = $pdo->prepare(
            "SELECT {$columns} FROM articles
             WHERE slug = :slug
               AND is_published = 1
               AND published_at IS NOT NULL
               AND published_at <= NOW()
             ORDER BY (lang = :default_lang) DESC, id ASC
             LIMIT 1"
        );
        $fallback->execute([':slug' => $slug, ':default_lang' => APP_DEFAULT_LANGUAGE]);
        $row = $fallback->fetch();
        if (is_array($row)) {
            return $row;
        }

        // Nič publikované neexistuje; vracia sa aspoň nájdený koncept, aby si volajúci
        // mohol rozhodnúť o 404 alebo o administrátorskom náhľade.
        return $requestedRow;
    } catch (\PDOException $e) {
        error_log('getArticleBySlug error: ' . $e->getMessage());
        return null;
    }
}

/**
 * Publikované preklady toho istého článku, indexované jazykom.
 *
 * Slúži na prepínač jazyka na detaile článku a na hreflang odkazy.
 */
function getArticleTranslations(PDO $pdo, ?int $translationGroup): array {
    if ($translationGroup === null) {
        return [];
    }

    try {
        $stmt = $pdo->prepare(
            "SELECT slug, lang FROM articles
             WHERE translation_group = :group
               AND is_published = 1 AND published_at IS NOT NULL AND published_at <= NOW()"
        );
        $stmt->bindValue(':group', $translationGroup, PDO::PARAM_INT);
        $stmt->execute();

        $translations = [];
        foreach ($stmt->fetchAll() as $row) {
            $rowLang = (string) ($row['lang'] ?? '');
            if ($rowLang !== '') {
                $translations[$rowLang] = (string) ($row['slug'] ?? '');
            }
        }
        return $translations;
    } catch (\PDOException $e) {
        error_log('getArticleTranslations error: ' . $e->getMessage());
        return [];
    }
}

/**
 * Relatívna cesta obalového obrázka článku. Povolené sú len súbory
 * v `images/articles/` s bezpečným názvom, žiadne `../` ani cudzie schémy.
 */
function normalizeArticleCoverPath(string $path): ?string {
    $path = str_replace('\\', '/', trim($path));
    if (preg_match('#^images/articles/[a-z0-9-]+\.(webp|png|jpe?g)$#D', $path) !== 1) {
        return null;
    }
    return $path;
}

function articleCoverSrc(?string $image, ?string $slug = null): ?string {
    $path = normalizeArticleCoverPath((string) $image);
    if ($path !== null && is_file(__DIR__ . '/' . $path)) {
        return $path;
    }
    $slug = (string) $slug;
    if (preg_match('/^[a-z0-9-]+$/', $slug) === 1) {
        $fallback = 'images/articles/' . $slug . '.webp';
        if (is_file(__DIR__ . '/' . $fallback)) {
            return $fallback;
        }
    }
    return null;
}

/**
 * Obálky dostupné na disku: ponuka pre admin formulár. Zoznam sa berie zo
 * súborov, nie od používateľa, takže do stĺpca `image` sa nedá zapísať cesta,
 * ktorú by `normalizeArticleCoverPath()` odmietla.
 *
 * @return list<string>
 */
function availableArticleCovers(): array {
    // Zámerne bez `GLOB_BRACE`, nie je všade dostupné. Filtruje sa tým istým
    // pravidlom, aké platí pre stĺpec `image`, takže ponuka a validácia
    // nemôžu povedať niečo iné.
    $found = glob(__DIR__ . '/images/articles/*');
    if ($found === false) {
        return [];
    }
    $covers = [];
    foreach ($found as $file) {
        if (!is_file($file)) {
            continue;
        }
        $path = normalizeArticleCoverPath('images/articles/' . basename($file));
        if ($path !== null) {
            $covers[] = $path;
        }
    }
    sort($covers);
    return $covers;
}

/**
 * Obálka pre Open Graph a Twitter Card.
 *
 * Na stránke sa podáva WebP, lebo je menší, ale zdieľanie ho nezvládne všade:
 * LinkedIn WebP náhľad historicky nezobrazí vôbec. Ak teda ku WebP existuje
 * JPEG odvodenina z `scripts/make_og_covers.php`, do `og:image` ide ona.
 * Inak sa vracia pôvodná cesta, takže absencia JPEGu nič nerozbije.
 */
function articleCoverSocialSrc(?string $image, ?string $slug = null): ?string {
    $src = articleCoverSrc($image, $slug);
    if ($src === null) {
        return null;
    }
    if (!str_ends_with($src, '.webp')) {
        return $src;
    }
    $jpeg = 'images/articles/og/' . basename($src, '.webp') . '.jpg';
    return is_file(__DIR__ . '/' . $jpeg) ? $jpeg : $src;
}

/** Šírky zmenšených obálok pre karty, ktoré vyrába `scripts/make_og_covers.php`. */
const ARTICLE_CARD_COVER_WIDTHS = [480, 960];
// `.card-grid` má stĺpce `minmax(300px, 1fr)` v kontajneri 1200 px: tri
// stĺpce okolo 400 px, pod 1024 px dva, na mobile jeden na celú šírku.
const CARD_COVER_SIZES = '(min-width: 1024px) 400px, (min-width: 680px) 50vw, 100vw';
// Detail článku: `.article-detail .container` má `max-width: 80ch`, teda
// okolo 700 px (zmerané v prehliadači). Na displeji 1x a na telefóne 2x stačí variant 960 px.
const ARTICLE_COVER_SIZES = '(min-width: 760px) 700px, 100vw';

/**
 * `srcset` pre obálku na karte. Karta má na počítači okolo 400 px, no plná
 * obálka má 1600 px a až 124 kB. Zmenšeniny ležia v `images/articles/card/`
 * a použijú sa len vtedy, keď existujú všetky, inak ostane samotné `src`.
 */
function articleCoverCardSrcset(string $src, int $width): ?string {
    if (!str_ends_with($src, '.webp') || !str_starts_with($src, 'images/articles/')) {
        return null;
    }
    $name = basename($src, '.webp');
    $candidates = [];
    foreach (ARTICLE_CARD_COVER_WIDTHS as $cardWidth) {
        if ($cardWidth >= $width) {
            continue;
        }
        $variant = 'images/articles/card/' . $name . '-' . $cardWidth . '.webp';
        if (!is_file(__DIR__ . '/' . $variant)) {
            return null;
        }
        $candidates[] = $variant . ' ' . $cardWidth . 'w';
    }
    if ($candidates === []) {
        return null;
    }
    $candidates[] = $src . ' ' . $width . 'w';
    return implode(', ', $candidates);
}

function articleCoverHtml(array $article, string $class, bool $lazy = true, bool $decorative = false, ?string $sizes = null): string {
    $src = articleCoverSrc(
        isset($article['image']) ? (string) $article['image'] : null,
        isset($article['slug']) ? (string) $article['slug'] : null
    );
    if ($src === null) {
        return '';
    }
    $info = @getimagesize(__DIR__ . '/' . $src);
    $width = is_array($info) ? (int) $info[0] : 1280;
    $height = is_array($info) ? (int) $info[1] : 720;
    $alt = $decorative ? '' : trim((string) ($article['image_alt'] ?? $article['title'] ?? ''));
    $loading = $lazy ? 'lazy' : 'eager';
    $srcset = $sizes !== null && is_array($info) ? articleCoverCardSrcset($src, $width) : null;
    $responsive = $srcset === null ? '' : '" srcset="' . htmlspecialchars($srcset, ENT_QUOTES, 'UTF-8')
        . '" sizes="' . htmlspecialchars((string) $sizes, ENT_QUOTES, 'UTF-8');
    return '<img class="' . htmlspecialchars($class, ENT_QUOTES, 'UTF-8')
        . '" src="' . htmlspecialchars($src, ENT_QUOTES, 'UTF-8')
        . $responsive
        . '" alt="' . htmlspecialchars($alt, ENT_QUOTES, 'UTF-8')
        . '" width="' . $width . '" height="' . $height
        . '" loading="' . $loading . '" decoding="async">';
}

function formatArticleDate(?string $datetime, ?string $lang = null): string {
    if (empty($datetime)) {
        return '';
    }
    $lang ??= function_exists('currentLang') ? currentLang() : APP_DEFAULT_LANGUAGE;

    try {
        $dt = new DateTimeImmutable($datetime, new DateTimeZone(date_default_timezone_get() ?: 'Europe/Bratislava'));
        return formatLocalizedDate($dt, $lang);
    } catch (\Throwable) {
        return (string) $datetime;
    }
}

/**
 * Dátum článku ako <time datetime="…"> so strojovo čitateľnou hodnotou
 * (ISO 8601) a lokalizovaným textom. Výstup je escapovaný HTML.
 */
function articleTimeHtml(?string $datetime, ?string $lang = null): string {
    $label = formatArticleDate($datetime, $lang);
    if ($label === '') {
        return '';
    }
    try {
        $iso = (new DateTimeImmutable((string) $datetime, new DateTimeZone(date_default_timezone_get() ?: 'Europe/Bratislava')))
            ->format(DATE_ATOM);
    } catch (\Throwable) {
        return htmlspecialchars($label, ENT_QUOTES, 'UTF-8');
    }

    return '<time datetime="' . htmlspecialchars($iso, ENT_QUOTES, 'UTF-8') . '">'
        . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</time>';
}

function buildSeoExcerpt(string $text, int $maxLen = 170): string {
    $decoded = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $stripped = strip_tags($decoded);
    $normalized = preg_replace('/\s+/u', ' ', $stripped) ?? $stripped;
    $normalized = trim($normalized);
    if ($normalized === '') {
        return '';
    }
    if (appTextLength($normalized) <= $maxLen) {
        return $normalized;
    }
    $slice = appTextSlice($normalized, 0, $maxLen + 1);
    $slice = preg_replace('/\s+\S*$/u', '', $slice) ?? $slice;
    $slice = rtrim($slice, " \t\n\r\0\x0B,.;:-");
    return $slice . '…';
}

function normalizeSafeContentUrl(string $value, string $attribute): ?string {
    $decoded = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $trimmed = trim($decoded, " \t\n\r\0\x0B");
    if ($trimmed === '') {
        return null;
    }

    // Schéma sa posudzuje z hodnoty bez bielych a riadiacich znakov, inak by
    // `java&#9;script:` alebo `java script:` prešlo cez kontrolu.
    $compact = preg_replace('/[\x00-\x20\x7F]+/u', '', $trimmed);
    if (!is_string($compact) || $compact === '') {
        return null;
    }

    // Vracia sa pôvodná hodnota len bez riadiacich znakov, ktoré prehliadače aj tak
    // z URL odstraňujú. Medzery sa zachovávajú, aby zostali funkčné odkazy typu
    // `https://example.com/môj súbor.pdf`.
    $normalized = preg_replace('/[\x00-\x1F\x7F]+/u', '', $trimmed);
    if (!is_string($normalized) || $normalized === '') {
        return null;
    }

    if (!preg_match('/^([a-z][a-z0-9+.-]*):/i', $compact, $matches)) {
        return $normalized;
    }
    $scheme = strtolower($matches[1]);
    $allowedSchemes = $attribute === 'href'
        ? ['http', 'https', 'mailto', 'tel']
        : ['http', 'https'];
    return in_array($scheme, $allowedSchemes, true) ? $normalized : null;
}

function copySanitizedHtmlChildren(DOMNode $source, DOMNode $destination, DOMDocument $cleanDom): void {
    $allowedTags = [
        'p', 'br', 'hr', 'h2', 'h3', 'h4', 'h5', 'h6',
        'strong', 'b', 'em', 'i', 'u', 'ul', 'ol', 'li',
        'blockquote', 'a', 'span', 'img', 'div', 'small', 'sup', 'sub', 'code',
        'table', 'caption', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td',
    ];
    $dropWithContents = [
        'script', 'style', 'iframe', 'object', 'embed', 'template',
        'svg', 'math', 'noscript',
    ];
    $allowedGlobalAttrs = ['class', 'id', 'title'];
    $allowedTagAttrs = [
        'a' => ['href'],
        'img' => ['src', 'alt', 'title', 'loading'],
        'th' => ['scope', 'colspan', 'rowspan'],
        'td' => ['colspan', 'rowspan'],
    ];

    foreach ($source->childNodes as $child) {
        if ($child->nodeType === XML_TEXT_NODE || $child->nodeType === XML_CDATA_SECTION_NODE) {
            $destination->appendChild($cleanDom->createTextNode((string) $child->nodeValue));
            continue;
        }

        if (!$child instanceof DOMElement) {
            continue;
        }

        $tag = strtolower($child->tagName);
        if (in_array($tag, $dropWithContents, true)) {
            continue;
        }

        if (!in_array($tag, $allowedTags, true)) {
            copySanitizedHtmlChildren($child, $destination, $cleanDom);
            continue;
        }

        // Vždy vytvoríme nový HTML strom. Nekopírujeme pôvodné uzly, preto sa
        // obsah z cudzích namespace (SVG/MathML) nemôže po serializácii zmeniť
        // na nový spustiteľný HTML atribút (mutation XSS).
        $cleanElement = $cleanDom->createElement($tag);
        $allowedAttrs = array_merge($allowedGlobalAttrs, $allowedTagAttrs[$tag] ?? []);

        foreach ($allowedAttrs as $name) {
            if (!$child->hasAttribute($name)) {
                continue;
            }

            $value = $child->getAttribute($name);
            if ($name === 'href' || $name === 'src') {
                $safeUrl = normalizeSafeContentUrl($value, $name);
                if ($safeUrl === null) {
                    continue;
                }
                $value = $safeUrl;
            } elseif ($name === 'class' && preg_match('/^[a-z0-9 _-]{1,200}$/i', $value) !== 1) {
                continue;
            } elseif ($name === 'id' && preg_match('/^[a-z][a-z0-9_-]{0,99}$/i', $value) !== 1) {
                continue;
            } elseif ($name === 'loading' && !in_array(strtolower($value), ['eager', 'lazy'], true)) {
                continue;
            } elseif ($name === 'scope' && !in_array(strtolower($value), ['row', 'col', 'rowgroup', 'colgroup'], true)) {
                continue;
            } elseif (($name === 'colspan' || $name === 'rowspan') && preg_match('/^[1-9][0-9]?$/', $value) !== 1) {
                continue;
            }

            $cleanElement->setAttribute($name, $value);
        }

        if ($tag === 'img') {
            if (!$cleanElement->hasAttribute('alt')) {
                $cleanElement->setAttribute('alt', '');
            }
            if (!$cleanElement->hasAttribute('loading')) {
                $cleanElement->setAttribute('loading', 'lazy');
            }
        }

        // Tabuľka dostane posuvný obal, aby na úzkom displeji nerozťahovala
        // stránku. Obsah sa sanitizuje pri uložení aj pri zobrazení, preto sa
        // už zabalená tabuľka nebalí druhýkrát.
        $alreadyWrapped = $source instanceof DOMElement
            && strtolower($source->tagName) === 'div'
            && preg_match('/(?:^|\s)table-responsive(?:\s|$)/', $source->getAttribute('class')) === 1;
        if ($tag === 'table' && !$alreadyWrapped) {
            $wrapper = $cleanDom->createElement('div');
            $wrapper->setAttribute('class', 'table-responsive');
            $wrapper->appendChild($cleanElement);
            $destination->appendChild($wrapper);
        } else {
            $destination->appendChild($cleanElement);
        }
        if (!in_array($tag, ['br', 'hr', 'img'], true)) {
            copySanitizedHtmlChildren($child, $cleanElement, $cleanDom);
        }
    }
}

function sanitizeHtmlContent(string $html): string {
    if (trim($html) === '') {
        return '';
    }
    if (!class_exists(DOMDocument::class)) {
        return htmlspecialchars(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    $dom = new DOMDocument('1.0', 'UTF-8');
    $prevUseInternalErrors = libxml_use_internal_errors(true);

    // Obsah sa nezabaľuje do <div>: prvé nepárové </div> vo vstupe by taký obal
    // predčasne uzavrelo a všetko za ním by sa ticho zahodilo. <body> uzavrieť nemožno.
    $wrapped = '<html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head><body>' . $html . '</body></html>';
    $loaded = $dom->loadHTML($wrapped, LIBXML_HTML_NODEFDTD);
    libxml_clear_errors();
    libxml_use_internal_errors($prevUseInternalErrors);

    if (!$loaded) {
        return htmlspecialchars(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    $container = $dom->getElementsByTagName('body')->item(0);
    if (!$container instanceof DOMElement) {
        return htmlspecialchars(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    $cleanDom = new DOMDocument('1.0', 'UTF-8');
    $cleanContainer = $cleanDom->createElement('div');
    $cleanDom->appendChild($cleanContainer);
    copySanitizedHtmlChildren($container, $cleanContainer, $cleanDom);

    $result = '';
    foreach ($cleanContainer->childNodes as $child) {
        $result .= $cleanDom->saveHTML($child);
    }

    return trim($result);
}

function slugify(string $text): string {
    $text = trim($text);
    $transliterated = function_exists('iconv')
        ? @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text)
        : false;
    if (is_string($transliterated) && $transliterated !== '') {
        $text = $transliterated;
    }
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text) ?? $text;
    $text = preg_replace('/\s+/', '-', $text) ?? $text;
    $text = preg_replace('/-+/', '-', $text) ?? $text;
    return trim($text, '-');
}

const LIBRARY_UPLOAD_MAX_BYTES = 41943040;
const LIBRARY_TEXT_RENDER_MAX_BYTES = 1572864;

/**
 * Koreňové priečinky knižnice.
 *
 * `shipped` ide s repozitárom a nasadením. `uploads` je v `private/`, ktorý
 * rsync pri nasadení nemaže, takže text pridaný v administrácii na serveri
 * zostane.
 *
 * @return array{shipped: string, uploads: string}
 */
function libraryRoots(): array {
    $override = $GLOBALS['__library_roots_override'] ?? null;
    if (is_array($override)) {
        /** @var array{shipped: string, uploads: string} $override */
        return $override;
    }

    return [
        'shipped' => __DIR__ . '/content/library',
        'uploads' => __DIR__ . '/private/library',
    ];
}

/**
 * @param array{shipped: string, uploads: string}|null $roots
 */
function libraryUseRoots(?array $roots): void {
    if ($roots === null) {
        unset($GLOBALS['__library_roots_override']);
        return;
    }
    $GLOBALS['__library_roots_override'] = $roots;
}

/**
 * @return array<string, array{mime: string, kind: string}>
 */
function libraryFileTypes(): array {
    return [
        'pdf' => ['mime' => 'application/pdf', 'kind' => 'pdf'],
        'txt' => ['mime' => 'text/plain; charset=UTF-8', 'kind' => 'text'],
        'md' => ['mime' => 'text/plain; charset=UTF-8', 'kind' => 'text'],
        'markdown' => ['mime' => 'text/plain; charset=UTF-8', 'kind' => 'text'],
        'html' => ['mime' => 'text/html; charset=UTF-8', 'kind' => 'html'],
        'htm' => ['mime' => 'text/html; charset=UTF-8', 'kind' => 'html'],
        'epub' => ['mime' => 'application/epub+zip', 'kind' => 'epub'],
    ];
}

function libraryIsSlug(string $slug): bool {
    return preg_match('/^[a-z0-9](?:[a-z0-9-]{0,62}[a-z0-9])?$/', $slug) === 1;
}

function libraryPathIsInside(string $rootReal, string $pathReal): bool {
    $rootReal = rtrim(str_replace('\\', '/', $rootReal), '/');
    $pathReal = str_replace('\\', '/', $pathReal);
    if (DIRECTORY_SEPARATOR === '\\') {
        $rootReal = strtolower($rootReal);
        $pathReal = strtolower($pathReal);
    }

    return $pathReal === $rootReal || str_starts_with($pathReal, $rootReal . '/');
}

function libraryIniBytes(string $value): int {
    $value = trim($value);
    if ($value === '' || preg_match('/^(\d+)([KMG])?$/i', $value, $matches) !== 1) {
        return 0;
    }
    $bytes = (int) $matches[1];
    $unit = strtoupper($matches[2] ?? '');
    if ($unit === 'G') {
        return $bytes * 1073741824;
    }
    if ($unit === 'M') {
        return $bytes * 1048576;
    }
    if ($unit === 'K') {
        return $bytes * 1024;
    }

    return $bytes;
}

/**
 * PHP pri tele nad `post_max_size` zahodí `$_POST` aj `$_FILES` bez chyby.
 * Bez tejto kontroly by formulár hlásil neplatný CSRF token.
 *
 * @param array<string, mixed> $server
 * @param array<array-key, mixed> $post
 * @param array<array-key, mixed> $files
 */
function requestBodyExceededPostLimit(array $server, array $post, array $files, ?int $postLimitBytes = null): bool {
    if ($post !== [] || $files !== []) {
        return false;
    }
    $length = $server['CONTENT_LENGTH'] ?? null;
    if (!is_string($length) && !is_int($length)) {
        return false;
    }
    $length = (string) $length;
    if (preg_match('/^\d{1,18}$/', $length) !== 1) {
        return false;
    }
    $limit = $postLimitBytes ?? libraryIniBytes((string) ini_get('post_max_size'));

    return $limit > 0 && (int) $length > $limit;
}

function libraryUploadLimitBytes(): int {
    $limit = LIBRARY_UPLOAD_MAX_BYTES;
    foreach (['upload_max_filesize', 'post_max_size'] as $iniKey) {
        $iniBytes = libraryIniBytes((string) ini_get($iniKey));
        if ($iniBytes > 0 && $iniBytes < $limit) {
            $limit = $iniBytes;
        }
    }

    return $limit;
}

function libraryFormatSize(int $bytes): string {
    if ($bytes < 1024) {
        return $bytes . ' B';
    }
    if ($bytes < 1048576) {
        return number_format($bytes / 1024, 0, '.', ' ') . ' kB';
    }

    return number_format($bytes / 1048576, 1, '.', ' ') . ' MB';
}

function libraryIsUtf8(string $value): bool {
    return preg_match('//u', $value) === 1;
}

function libraryToUtf8(string $raw): string {
    if (str_starts_with($raw, "\xEF\xBB\xBF")) {
        $raw = substr($raw, 3);
    }
    if (libraryIsUtf8($raw)) {
        return $raw;
    }
    $converted = function_exists('iconv')
        ? @iconv('Windows-1250', 'UTF-8//IGNORE', $raw)
        : false;

    return is_string($converted) && $converted !== '' ? $converted : $raw;
}

function librarySampleLooksValid(string $sample, string $extension): bool {
    if ($sample === '') {
        return false;
    }
    $extension = strtolower($extension);
    if ($extension === 'pdf') {
        return str_starts_with($sample, '%PDF-');
    }
    if ($extension === 'epub') {
        return str_starts_with($sample, "PK\x03\x04");
    }
    if (!isset(libraryFileTypes()[$extension])) {
        return false;
    }

    return !str_contains($sample, "\0");
}

function libraryFileLooksValid(string $path, string $extension): bool {
    $handle = @fopen($path, 'rb');
    if ($handle === false) {
        return false;
    }
    $sample = fread($handle, 8192);
    fclose($handle);

    return is_string($sample) && librarySampleLooksValid($sample, $extension);
}

/**
 * @return array<string, mixed>|null
 */
function libraryLoadWork(string $directory, string $source): ?array {
    $slug = basename(str_replace('\\', '/', $directory));
    if (!libraryIsSlug($slug) || ($source !== 'shipped' && $source !== 'uploads')) {
        return null;
    }

    $metaPath = $directory . DIRECTORY_SEPARATOR . 'work.json';
    if (!is_file($metaPath) || is_link($metaPath)) {
        return null;
    }
    $rawMeta = file_get_contents($metaPath);
    if (!is_string($rawMeta) || trim($rawMeta) === '') {
        return null;
    }
    try {
        $meta = json_decode($rawMeta, true, 16, JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        return null;
    }
    if (!is_array($meta)) {
        return null;
    }

    $title = trim(str_replace(["\0", "\r"], '', (string) ($meta['title'] ?? '')));
    if ($title === '' || appTextLength($title) > 255 || !libraryIsUtf8($title)) {
        return null;
    }
    $author = trim(str_replace(["\0", "\r"], '', (string) ($meta['author'] ?? '')));
    $description = trim(str_replace(["\0", "\r"], '', (string) ($meta['description'] ?? '')));
    if (
        appTextLength($author) > 255
        || appTextLength($description) > 4000
        || !libraryIsUtf8($author)
        || !libraryIsUtf8($description)
    ) {
        return null;
    }

    $filename = (string) ($meta['filename'] ?? '');
    if ($filename === '' || basename(str_replace('\\', '/', $filename)) !== $filename || str_contains($filename, "\0")) {
        return null;
    }
    $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    $types = libraryFileTypes();
    if (!isset($types[$extension])) {
        return null;
    }

    $filePath = $directory . DIRECTORY_SEPARATOR . $filename;
    if (!is_file($filePath) || is_link($filePath)) {
        return null;
    }
    $rootReal = realpath(dirname($directory));
    $directoryReal = realpath($directory);
    $fileReal = realpath($filePath);
    if (
        $rootReal === false
        || $directoryReal === false
        || $fileReal === false
        || !libraryPathIsInside($rootReal, $directoryReal)
        || !libraryPathIsInside($directoryReal, $fileReal)
    ) {
        return null;
    }

    $bytes = filesize($fileReal);
    if ($bytes === false || $bytes < 1) {
        return null;
    }
    if (!libraryFileLooksValid($fileReal, $extension)) {
        return null;
    }

    $addedAt = (string) ($meta['added_at'] ?? '');
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $addedAt) !== 1) {
        $addedAt = date('Y-m-d', (int) filemtime($fileReal));
    }

    $originalName = trim(str_replace(["\0", "\r", "\n", '"', '\\', '/'], '', (string) ($meta['original_name'] ?? '')));
    $topic = libraryNormalizeTopic((string) ($meta['topic'] ?? ''));
    $position = (int) ($meta['position'] ?? 0);
    if ($position < 1 || $position > 999) {
        $position = 0;
    }
    // Jazyk textu diela, nie rozhrania (WCAG 3.1.2). Bez údaja platí slovenčina.
    $workLang = is_string($meta['lang'] ?? null) ? strtolower(trim((string) $meta['lang'])) : '';
    if (!isSupportedLanguage($workLang)) {
        $workLang = APP_DEFAULT_LANGUAGE;
    }

    return [
        'slug' => $slug,
        'title' => $title,
        'author' => $author,
        'description' => $description,
        'topic' => $topic,
        'position' => $position,
        'lang' => $workLang,
        'added_at' => $addedAt,
        'filename' => $filename,
        'original_name' => $originalName,
        'extension' => $extension,
        'kind' => $types[$extension]['kind'],
        'mime' => $types[$extension]['mime'],
        'bytes' => (int) $bytes,
        'mtime' => (int) filemtime($fileReal),
        'path' => $fileReal,
        'source' => $source,
    ];
}

function librarySlugTaken(string $slug): bool {
    if (!libraryIsSlug($slug)) {
        return true;
    }
    foreach (libraryRoots() as $root) {
        if (file_exists($root . DIRECTORY_SEPARATOR . $slug)) {
            return true;
        }
    }

    return false;
}

function libraryUniqueSlug(string $title): string {
    $base = trim(substr(slugify($title), 0, 60), '-');
    if (!libraryIsSlug($base)) {
        $base = 'text';
    }
    if (!librarySlugTaken($base)) {
        return $base;
    }

    for ($number = 2; $number <= 999; $number++) {
        $suffix = '-' . $number;
        $trimmed = trim(substr($base, 0, 64 - strlen($suffix)), '-');
        if (!libraryIsSlug($trimmed)) {
            $trimmed = 'text';
        }
        $candidate = $trimmed . $suffix;
        if (libraryIsSlug($candidate) && !librarySlugTaken($candidate)) {
            return $candidate;
        }
    }

    return 'text-' . bin2hex(random_bytes(3));
}

/**
 * Poradie tém v katalógu. `other` je len pre text bez priradenej témy.
 *
 * @return list<string>
 */
function libraryTopics(): array {
    return ['nefrologia', 'magistraliter', 'vyziva', 'metafyzika', 'etnografia', 'other'];
}

function libraryNormalizeTopic(string $topic): string {
    $topic = strtolower(trim($topic));
    if ($topic === 'other' || !in_array($topic, libraryTopics(), true)) {
        return '';
    }

    return $topic;
}

function libraryTopicId(array $work): string {
    $topic = libraryNormalizeTopic((string) ($work['topic'] ?? ''));

    return $topic === '' ? 'other' : $topic;
}

/**
 * @return list<array{topic: string, works: list<array<string, mixed>>}>
 */
function libraryGroups(): array {
    $buckets = [];
    foreach (libraryList() as $work) {
        $buckets[libraryTopicId($work)][] = $work;
    }
    foreach ($buckets as &$items) {
        usort($items, static function (array $left, array $right): int {
            $leftPosition = (int) ($left['position'] ?? 0);
            $rightPosition = (int) ($right['position'] ?? 0);
            $leftPosition = $leftPosition > 0 ? $leftPosition : 1000;
            $rightPosition = $rightPosition > 0 ? $rightPosition : 1000;
            if ($leftPosition !== $rightPosition) {
                return $leftPosition <=> $rightPosition;
            }

            return strcasecmp((string) $left['title'], (string) $right['title']);
        });
    }
    unset($items);

    $groups = [];
    foreach (libraryTopics() as $topic) {
        if (!isset($buckets[$topic]) || $buckets[$topic] === []) {
            continue;
        }
        $groups[] = [
            'topic' => $topic,
            'works' => $buckets[$topic],
        ];
    }

    return $groups;
}

/**
 * @return list<array<string, mixed>>
 */
function libraryList(): array {
    $bySlug = [];
    foreach (libraryRoots() as $source => $root) {
        if (!is_dir($root)) {
            continue;
        }
        $entries = scandir($root);
        if (!is_array($entries)) {
            continue;
        }
        foreach ($entries as $entry) {
            if ($entry === '.' || $entry === '..' || str_starts_with($entry, '.')) {
                continue;
            }
            $directory = $root . DIRECTORY_SEPARATOR . $entry;
            if (!is_dir($directory) || is_link($directory)) {
                continue;
            }
            $work = libraryLoadWork($directory, $source);
            if ($work === null) {
                continue;
            }
            if (!isset($bySlug[$work['slug']]) || $source === 'uploads') {
                $bySlug[$work['slug']] = $work;
            }
        }
    }

    $items = array_values($bySlug);
    usort($items, static function (array $left, array $right): int {
        $byDate = strcmp((string) $right['added_at'], (string) $left['added_at']);
        if ($byDate !== 0) {
            return $byDate;
        }

        return strcasecmp((string) $left['title'], (string) $right['title']);
    });

    return $items;
}

/**
 * @return array<string, mixed>|null
 */
function libraryFind(string $slug): ?array {
    if (!libraryIsSlug($slug)) {
        return null;
    }
    foreach (['uploads', 'shipped'] as $source) {
        $roots = libraryRoots();
        if (!isset($roots[$source])) {
            continue;
        }
        $directory = $roots[$source] . DIRECTORY_SEPARATOR . $slug;
        if (!is_dir($directory) || is_link($directory)) {
            continue;
        }
        $work = libraryLoadWork($directory, $source);
        if ($work !== null) {
            return $work;
        }
    }

    return null;
}

function libraryDownloadName(array $work): string {
    $extension = (string) ($work['extension'] ?? '');
    $fallback = (string) ($work['slug'] ?? 'text') . ($extension !== '' ? '.' . $extension : '');
    $candidate = (string) ($work['original_name'] ?? '');
    if (
        $candidate === ''
        || preg_match('/\.php/i', $candidate) === 1
        || strtolower(pathinfo($candidate, PATHINFO_EXTENSION)) !== $extension
        || preg_match('/^[\p{L}\p{N}._ ()-]{1,180}$/u', $candidate) !== 1
    ) {
        return $fallback;
    }

    return $candidate;
}

function libraryContentDisposition(bool $inline, string $downloadName): string {
    $downloadName = str_replace(["\0", "\r", "\n", '"', '\\', '/'], '', $downloadName);
    if ($downloadName === '' || $downloadName === '.' || $downloadName === '..') {
        $downloadName = 'text.bin';
    }
    $ascii = preg_replace('/[^A-Za-z0-9._-]+/', '_', $downloadName) ?? 'file';
    $ascii = trim($ascii, '._');
    if ($ascii === '') {
        $ascii = 'file';
    }
    $type = $inline ? 'inline' : 'attachment';

    return $type . '; filename="' . $ascii . '"; filename*=UTF-8\'\'' . rawurlencode($downloadName);
}

/**
 * Silný validátor pre podmienené GET. Inline PDF a príloha majú iné hlavičky,
 * preto majú aj iný ETag.
 */
function libraryEtag(array $work, bool $inline): string {
    $seed = implode('|', [
        (string) ($work['slug'] ?? ''),
        (string) ($work['filename'] ?? ''),
        (string) (int) ($work['bytes'] ?? 0),
        (string) (int) ($work['mtime'] ?? 0),
        $inline ? 'inline' : 'attachment',
    ]);

    return '"' . substr(hash('sha256', $seed), 0, 32) . '"';
}

/**
 * RFC 9110, 13.1.2 a 13.1.3: If-None-Match má prednosť pred If-Modified-Since.
 *
 * @param array<string, mixed> $server
 */
function libraryRequestIsFresh(string $etag, int $mtime, array $server): bool {
    $ifNoneMatch = $server['HTTP_IF_NONE_MATCH'] ?? null;
    if (is_string($ifNoneMatch) && trim($ifNoneMatch) !== '') {
        foreach (explode(',', $ifNoneMatch) as $candidate) {
            $candidate = trim($candidate);
            if ($candidate === '*') {
                return true;
            }
            if (str_starts_with($candidate, 'W/')) {
                $candidate = substr($candidate, 2);
            }
            if ($candidate === $etag) {
                return true;
            }
        }

        return false;
    }

    $ifModifiedSince = $server['HTTP_IF_MODIFIED_SINCE'] ?? null;
    if (!is_string($ifModifiedSince) || $mtime < 1 || strlen($ifModifiedSince) > 64) {
        return false;
    }
    $since = strtotime($ifModifiedSince);

    return $since !== false && $since >= $mtime;
}

function libraryFileUrl(string $slug, bool $download): string {
    $params = ['slug' => $slug];
    if ($download) {
        $params['download'] = '1';
    }

    return 'library_file.php?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986);
}

function libraryMarkdownEmphasis(string $escaped): string {
    $withStrong = preg_replace('~\*\*([^*\n]+)\*\*~', '<strong>$1</strong>', $escaped);
    $escaped = is_string($withStrong) ? $withStrong : $escaped;
    $withEm = preg_replace('~(?<!\*)\*([^*\n]+)\*(?!\*)~', '<em>$1</em>', $escaped);

    return is_string($withEm) ? $withEm : $escaped;
}

function libraryMarkdownInline(string $escaped): string {
    // Zvýraznenie sa uplatní len na text a popis odkazu, nikdy na URL,
    // inak by `*` v adrese vložila `<em>` do atribútu `href` (Beh #31).
    $parts = preg_split(
        '~(\[[^\]\n]+\]\(https?://[^\s)]+\))~',
        $escaped,
        -1,
        PREG_SPLIT_DELIM_CAPTURE
    );
    if (!is_array($parts)) {
        return libraryMarkdownEmphasis($escaped);
    }

    $html = '';
    foreach ($parts as $index => $part) {
        if ($index % 2 === 1 && preg_match('~^\[([^\]\n]+)\]\((https?://[^\s)]+)\)$~D', $part, $link) === 1) {
            $html .= '<a href="' . $link[2] . '" rel="noopener noreferrer">' . libraryMarkdownEmphasis($link[1]) . '</a>';
            continue;
        }
        $html .= libraryMarkdownEmphasis($part);
    }

    return $html;
}

function libraryRenderMarkdown(string $text): string {
    $text = str_replace(["\r\n", "\r"], "\n", libraryToUtf8($text));
    $escaped = htmlspecialchars($text, ENT_QUOTES | ENT_HTML5 | ENT_SUBSTITUTE, 'UTF-8');
    $lines = explode("\n", $escaped);
    $html = '';
    $inList = false;
    $paragraph = [];
    $flushParagraph = static function () use (&$html, &$paragraph): void {
        if ($paragraph === []) {
            return;
        }
        $html .= '<p>' . libraryMarkdownInline(implode(' ', $paragraph)) . '</p>';
        $paragraph = [];
    };

    foreach ($lines as $line) {
        if (preg_match('/^(#{1,3}) (.+)$/', $line, $heading) === 1) {
            $flushParagraph();
            if ($inList) {
                $html .= '</ul>';
                $inList = false;
            }
            $level = strlen($heading[1]) + 1;
            $html .= '<h' . $level . '>' . libraryMarkdownInline($heading[2]) . '</h' . $level . '>';
            continue;
        }
        if (preg_match('/^[-*] (.+)$/', $line, $item) === 1) {
            $flushParagraph();
            if (!$inList) {
                $html .= '<ul>';
                $inList = true;
            }
            $html .= '<li>' . libraryMarkdownInline($item[1]) . '</li>';
            continue;
        }
        if (trim($line) === '') {
            $flushParagraph();
            if ($inList) {
                $html .= '</ul>';
                $inList = false;
            }
            continue;
        }
        if ($inList) {
            $html .= '</ul>';
            $inList = false;
        }
        $paragraph[] = $line;
    }
    $flushParagraph();
    if ($inList) {
        $html .= '</ul>';
    }

    return $html;
}

function libraryRenderPlainText(string $text): string {
    $text = libraryToUtf8($text);

    return nl2br(htmlspecialchars($text, ENT_QUOTES | ENT_HTML5 | ENT_SUBSTITUTE, 'UTF-8'), false);
}

/**
 * @param array<string, mixed> $work
 */
function libraryReadableHtml(array $work): ?string {
    $kind = (string) ($work['kind'] ?? '');
    if ($kind !== 'text' && $kind !== 'html') {
        return null;
    }
    if ((int) ($work['bytes'] ?? 0) > LIBRARY_TEXT_RENDER_MAX_BYTES) {
        return null;
    }
    $path = (string) ($work['path'] ?? '');
    if ($path === '' || !is_file($path) || is_link($path)) {
        return null;
    }
    $raw = file_get_contents($path);
    if (!is_string($raw)) {
        return null;
    }
    if ($kind === 'html') {
        return sanitizeHtmlContent(libraryToUtf8($raw));
    }
    $extension = (string) ($work['extension'] ?? '');
    if ($extension === 'md' || $extension === 'markdown') {
        return libraryRenderMarkdown($raw);
    }

    return libraryRenderPlainText($raw);
}

/**
 * @param array<string, mixed> $meta
 * @return array{ok: bool, error: string, slug: string}
 */
function libraryInstallWork(string $rootKey, string $title, string $extension, string $contents, array $meta = []): array {
    $failed = static fn(string $error): array => ['ok' => false, 'error' => $error, 'slug' => ''];
    if ($rootKey !== 'shipped' && $rootKey !== 'uploads') {
        return $failed('Neplatné umiestnenie.');
    }
    $extension = strtolower($extension);
    if (!isset(libraryFileTypes()[$extension]) || !librarySampleLooksValid($contents, $extension)) {
        return $failed('Súbor nie je podporovaný alebo jeho obsah nezodpovedá typu.');
    }
    $title = trim(str_replace(["\0", "\r"], '', $title));
    $author = trim(str_replace(["\0", "\r"], '', (string) ($meta['author'] ?? '')));
    $description = trim(str_replace(["\0", "\r"], '', (string) ($meta['description'] ?? '')));
    if ($title === '' || appTextLength($title) > 255 || !libraryIsUtf8($title)) {
        return $failed('Názov musí mať 1 až 255 znakov.');
    }
    if (appTextLength($author) > 255 || appTextLength($description) > 4000 || !libraryIsUtf8($author) || !libraryIsUtf8($description)) {
        return $failed('Autor alebo popis je príliš dlhý.');
    }

    $roots = libraryRoots();
    $root = $roots[$rootKey];
    if (!is_dir($root) && !@mkdir($root, 0755, true) && !is_dir($root)) {
        return $failed('Priečinok knižnice sa nepodarilo vytvoriť.');
    }
    $slug = libraryUniqueSlug($title);
    $directory = $root . DIRECTORY_SEPARATOR . $slug;
    if (file_exists($directory) || !@mkdir($directory, 0755)) {
        return $failed('Položku sa nepodarilo uložiť.');
    }
    $stored = $slug . '.' . $extension;
    $destination = $directory . DIRECTORY_SEPARATOR . $stored;
    if (file_put_contents($destination, $contents, LOCK_EX) === false) {
        @rmdir($directory);
        return $failed('Súbor sa nepodarilo uložiť.');
    }

    $addedAt = (string) ($meta['added_at'] ?? date('Y-m-d'));
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $addedAt) !== 1) {
        $addedAt = date('Y-m-d');
    }
    $originalName = trim(str_replace(["\0", "\r", "\n", '"', '\\', '/'], '', (string) ($meta['original_name'] ?? '')));
    $topic = libraryNormalizeTopic((string) ($meta['topic'] ?? ''));
    $position = (int) ($meta['position'] ?? 0);
    $record = [
        'title' => $title,
        'author' => $author,
        'description' => $description,
        'added_at' => $addedAt,
        'filename' => $stored,
        'original_name' => $originalName,
    ];
    if ($topic !== '') {
        $record['topic'] = $topic;
    }
    if ($position >= 1 && $position <= 999) {
        $record['position'] = $position;
    }
    $workLang = strtolower(trim((string) ($meta['lang'] ?? '')));
    if ($workLang !== '' && isSupportedLanguage($workLang)) {
        $record['lang'] = $workLang;
    }
    try {
        $json = json_encode($record, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        @unlink($destination);
        @rmdir($directory);
        return $failed('Údaje o texte sa nepodarilo uložiť.');
    }
    if (file_put_contents($directory . DIRECTORY_SEPARATOR . 'work.json', $json . "\n", LOCK_EX) === false) {
        @unlink($destination);
        @rmdir($directory);
        return $failed('Údaje o texte sa nepodarilo uložiť.');
    }

    return ['ok' => true, 'error' => '', 'slug' => $slug];
}

/**
 * @param array<string, mixed> $file
 * @return array{ok: bool, error: string, slug: string}
 */
function librarySaveUpload(string $title, string $author, string $description, array $file, string $topic = '', string $lang = ''): array {
    $failed = static fn(string $error): array => ['ok' => false, 'error' => $error, 'slug' => ''];
    $uploadError = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($uploadError === UPLOAD_ERR_INI_SIZE || $uploadError === UPLOAD_ERR_FORM_SIZE) {
        return $failed('Súbor je väčší, než dovoľuje server (' . libraryFormatSize(libraryUploadLimitBytes()) . ').');
    }
    if ($uploadError === UPLOAD_ERR_NO_FILE) {
        return $failed('Vyberte súbor.');
    }
    if ($uploadError !== UPLOAD_ERR_OK) {
        return $failed('Nahrávanie sa nepodarilo.');
    }

    $size = (int) ($file['size'] ?? 0);
    $limit = libraryUploadLimitBytes();
    if ($size < 1 || $size > $limit) {
        return $failed('Súbor je prázdny alebo väčší ako ' . libraryFormatSize($limit) . '.');
    }
    $temporary = (string) ($file['tmp_name'] ?? '');
    if ($temporary === '' || !is_uploaded_file($temporary)) {
        return $failed('Nahrávanie sa nepodarilo.');
    }

    $original = basename(str_replace('\\', '/', (string) ($file['name'] ?? '')));
    $extension = strtolower(pathinfo($original, PATHINFO_EXTENSION));
    if (!isset(libraryFileTypes()[$extension])) {
        return $failed('Povolené sú súbory PDF, TXT, Markdown, HTML a EPUB.');
    }
    if (!libraryFileLooksValid($temporary, $extension)) {
        return $failed('Obsah súboru nezodpovedá jeho typu.');
    }
    $contents = file_get_contents($temporary);
    if (!is_string($contents)) {
        return $failed('Súbor sa nepodarilo prečítať.');
    }

    return libraryInstallWork('uploads', $title, $extension, $contents, [
        'author' => $author,
        'description' => $description,
        'original_name' => $original,
        'added_at' => date('Y-m-d'),
        'topic' => $topic,
        'lang' => $lang,
    ]);
}

function libraryDeleteUpload(string $slug): bool {
    if (!libraryIsSlug($slug)) {
        return false;
    }
    $roots = libraryRoots();
    $root = $roots['uploads'] ?? '';
    if ($root === '' || !is_dir($root)) {
        return false;
    }
    $directory = $root . DIRECTORY_SEPARATOR . $slug;
    $rootReal = realpath($root);
    $directoryReal = realpath($directory);
    if (
        $rootReal === false
        || $directoryReal === false
        || is_link($directory)
        || !libraryPathIsInside($rootReal, $directoryReal)
    ) {
        return false;
    }

    $entries = scandir($directoryReal);
    if (!is_array($entries)) {
        return false;
    }
    foreach ($entries as $entry) {
        if ($entry === '.' || $entry === '..') {
            continue;
        }
        $path = $directoryReal . DIRECTORY_SEPARATOR . $entry;
        if (is_link($path) || !is_file($path) || !unlink($path)) {
            return false;
        }
    }

    return rmdir($directoryReal);
}

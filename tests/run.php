<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/auth.php';

$failures = [];
$assertions = 0;

function expectTrue(bool $condition, string $message): void {
    global $assertions, $failures;
    $assertions++;
    if (!$condition) {
        $failures[] = $message;
    }
}

function expectSame(mixed $expected, mixed $actual, string $message): void {
    expectTrue(
        $expected === $actual,
        $message . ' (očakávané: ' . var_export($expected, true) . ', získané: ' . var_export($actual, true) . ')'
    );
}

expectSame(7, appTextLength('Ľubomír'), 'UTF-8 dĺžka musí fungovať aj bez mbstring');
expectSame([52, '.999'], appAgeParts(52.9996), 'Vek pred narodeninami sa nesmie zaokrúhliť na .000');
expectSame([53, '.000'], appAgeParts(53.0), 'Celé roky majú desatiny .000');
expectSame([53, '.042'], appAgeParts(53.0425), 'Desatinná časť veku má tri miesta s nulami');
expectTrue(
    !str_contains((string) file_get_contents(dirname(__DIR__) . '/header.php'), 'number_format(')
        && !str_contains((string) file_get_contents(dirname(__DIR__) . '/footer.php'), 'number_format('),
    'Vek v hlavičke a pätičke musí ísť cez appAgeParts()'
);
expectSame('x', requestString(['slug' => 'x'], 'slug'), 'requestString musí vrátiť reťazec');
$articleTime = articleTimeHtml('2026-11-06 19:30:00', 'en');
expectTrue(
    preg_match('/^<time datetime="2026-11-06T19:30:00[+-]\d{2}:\d{2}">[^<]+<\/time>$/', $articleTime) === 1,
    'articleTimeHtml musí dať <time> s ISO dátumom (získané: ' . $articleTime . ')'
);
expectSame('', articleTimeHtml(null), 'Prázdny dátum nedá žiadny <time>');
foreach (['article.php', 'articles.php', 'index.php'] as $articleTimePage) {
    expectTrue(
        str_contains((string) file_get_contents(dirname(__DIR__) . '/' . $articleTimePage), 'articleTimeHtml('),
        $articleTimePage . ' musí vypisovať dátum článku ako <time datetime>'
    );
}
expectSame(42, requestPositiveInt(['id' => '42'], 'id'), 'requestPositiveInt musí prijať kladné číslo');
expectSame(null, requestPositiveInt(['id' => ['7']], 'id'), 'Pole id nesmie dať 1 ako pri (int)');
expectSame(null, requestPositiveInt(['id' => '0'], 'id'), 'Nula nie je platné id');
expectSame(null, requestPositiveInt(['id' => '-3'], 'id'), 'Záporné id je neplatné');
expectSame(null, requestPositiveInt(['id' => '1e3'], 'id'), 'Exponent nie je platné id');
expectSame(null, requestPositiveInt(['id' => '99999999999'], 'id'), 'Príliš veľké id je neplatné');
expectSame(null, requestPositiveInt(['id' => "42\n"], 'id'), 'Identifikátor nesmie končiť novým riadkom');
expectSame(null, requestPositiveInt([], 'id'), 'Chýbajúce id je null');
expectSame(0, requestWholeInt([], 'sort_order'), 'Chýbajúce poradie je 0');
expectSame(0, requestWholeInt(['sort_order' => ''], 'sort_order'), 'Prázdne poradie je 0');
expectSame(12, requestWholeInt(['sort_order' => '12'], 'sort_order'), 'Poradie prijme celé číslo');
expectSame(-3, requestWholeInt(['sort_order' => '-3'], 'sort_order'), 'Poradie smie byť záporné');
expectSame(null, requestWholeInt(['sort_order' => ['1']], 'sort_order'), 'Poradie z poľa nie je 1');
expectSame(null, requestWholeInt(['sort_order' => '1e2'], 'sort_order'), 'Exponent nie je poradie');
expectSame(null, requestWholeInt(['sort_order' => '1.5'], 'sort_order'), 'Desatinné číslo nie je poradie');
expectSame(null, requestWholeInt(['sort_order' => "12\n"], 'sort_order'), 'Poradie nesmie končiť novým riadkom');
expectSame(null, requestWholeInt(['sort_order' => '2147483648'], 'sort_order'), 'Poradie nad SQL INT je neplatné');
expectSame(-2147483648, requestWholeInt(['sort_order' => '-2147483648'], 'sort_order'), 'Dolná hranica SQL INT je platné poradie');
expectSame('2024-02-29 12:05:00', parseArticlePublicationDate('2024-02-29T12:05')?->format('Y-m-d H:i:s'), 'Platný dátum publikovania v priestupnom roku');
expectSame(null, parseArticlePublicationDate('2026-02-29T12:05'), 'Neexistujúci dátum publikovania sa nesmie posunúť na marec');
$previousTimezone = date_default_timezone_get();
date_default_timezone_set('Europe/Bratislava');
expectSame(null, parseArticlePublicationDate('2026-03-29T02:30'), 'Čas vynechaný prechodom na letný čas sa nesmie posunúť');
date_default_timezone_set($previousTimezone);
expectSame(null, parseArticlePublicationDate("2026-12-01T10:\x0000"), 'NUL uprostred dátumu publikovania sa odmietne bez výnimky');
expectSame(false, requestCheckbox([], 'flag'), 'Nezaškrtnuté políčko vo formulári chýba');
expectSame(true, requestCheckbox(['flag' => '1'], 'flag'), 'Formulár posiela zaškrtnuté políčko ako 1');
foreach ([null, ['1'], '0', 'false', "1\n", ''] as $invalidFlag) {
    expectSame(null, requestCheckbox(['flag' => $invalidFlag], 'flag'), 'Chybná hodnota políčka nesmie zmeniť stav');
}
foreach (glob(dirname(__DIR__) . '/*.php') ?: [] as $csrfPage) {
    $csrfPageSource = (string) file_get_contents($csrfPage);
    expectTrue(
        !str_contains($csrfPageSource, 'validateCsrfToken((string)'),
        basename($csrfPage) . ': validateCsrfToken() prijíma mixed, pole sa nesmie pretypovať na „Array“'
    );
    expectTrue(
        !str_contains($csrfPageSource, '(string) ($_POST')
            && !str_contains($csrfPageSource, '(string) ($_GET')
            && !str_contains($csrfPageSource, '(string) ($_REQUEST'),
        basename($csrfPage) . ' nesmie pretypovať hodnotu z požiadavky na reťazec'
    );
}
$newsletterSource = (string) file_get_contents(dirname(__DIR__) . '/newsletter.php');
expectTrue(
    str_contains($newsletterSource, "checkFormRateLimit(\$pdo, 'newsletter_recipient', \$recipientKey, 3, 86400)")
        && strpos($newsletterSource, "'newsletter_recipient'") < strpos($newsletterSource, 'sendNewsletterEmail($email'),
    'Potvrdzovací e-mail newslettera musí mať limit podľa adresáta pred odoslaním'
);
foreach (['admin_articles.php', 'admin_content.php', 'admin_contact.php', 'admin_newsletter.php'] as $adminIdPage) {
    $adminIdSource = (string) file_get_contents(dirname(__DIR__) . '/' . $adminIdPage);
    expectTrue(
        str_contains($adminIdSource, 'requestPositiveInt($_POST, \'id\')')
            && !str_contains($adminIdSource, '(int) $_POST[\'id\']')
            && !str_contains($adminIdSource, 'validateCsrfToken((string)'),
        $adminIdPage . ' musí brať id cez requestPositiveInt() a CSRF token bez pretypovania'
    );
}
foreach (['admin_articles.php', 'admin_content.php'] as $adminEditPage) {
    $adminEditSource = (string) file_get_contents(dirname(__DIR__) . '/' . $adminEditPage);
    expectTrue(
        str_contains($adminEditSource, "requestPositiveInt(\$_GET, 'edit')")
            && str_contains($adminEditSource, "requestWholeInt(\$_POST, 'sort_order')")
            && !str_contains($adminEditSource, 'is_numeric(')
            && !str_contains($adminEditSource, "(int) \$_GET['edit']")
            && !str_contains($adminEditSource, "(int) \$_POST['sort_order']")
            && !str_contains($adminEditSource, "(int) (\$_POST['sort_order']"),
        $adminEditPage . ' musí brať edit a poradie bez is_numeric() a priameho (int)'
    );
    expectTrue(
        str_contains($adminEditSource, "if (\$id === null && array_key_exists('id', \$_POST)) {\n                \$errors[] ="),
        $adminEditPage . ' nesmie pri uložení s neplatným odoslaným id vytvoriť nový záznam'
    );
}
expectTrue(
    substr_count((string) file_get_contents(dirname(__DIR__) . '/admin_articles.php'), "requestPositiveInt(\$_POST, 'translation_group')") === 2
        && !str_contains((string) file_get_contents(dirname(__DIR__) . '/admin_articles.php'), "(int) \$_POST['translation_group']"),
    'Prepnutie a zmazanie skupiny článkov musí brať translation_group cez requestPositiveInt()'
);
expectTrue(containsDisallowedSingleLineCharacters("Predmet\r\nBcc: x@example.com"), 'Jednoriadkové pole nesmie prijať CR/LF');
expectTrue(containsDisallowedSingleLineCharacters("Meno\x00"), 'Jednoriadkové pole nesmie prijať NUL');
expectTrue(!containsDisallowedSingleLineCharacters('Ľubomír Polaščín'), 'Bežné meno s diakritikou je platné');
expectTrue(!containsDisallowedControlCharacters("Riadok 1\nRiadok 2"), 'Správa smie mať viac riadkov');
expectSame(2, substr_count((string) file_get_contents(dirname(__DIR__) . '/contact.php'), 'containsDisallowedSingleLineCharacters('), 'Meno a predmet kontaktu musia odmietnuť zalomenie riadku');
$adminArticlesSource = (string) file_get_contents(dirname(__DIR__) . '/admin_articles.php');
expectTrue(
    str_contains($adminArticlesSource, "'Názov' => \$title, 'Autor' => \$author, 'Alternatívny text obálky' => \$imageAlt]")
        && str_contains($adminArticlesSource, 'containsDisallowedSingleLineCharacters($singleLineValue)'),
    'Názov, autor a alt text článku musia odmietnuť zalomenie riadku'
);
expectSame('', requestString(['slug' => ['x']], 'slug'), 'requestString nesmie pole pretypovať na „Array“');
expectSame('subscribe', requestString([], 'form_action', 'subscribe'), 'requestString musí vrátiť predvolenú hodnotu');
foreach (['article.php', 'newsletter.php', 'contact.php', 'login.php'] as $publicInputPage) {
    expectTrue(
        preg_match('/\(string\) \(?\$_(GET|POST)\[/', (string) file_get_contents(dirname(__DIR__) . '/' . $publicInputPage)) !== 1,
        $publicInputPage . ' nesmie pretypovať verejný vstup cez (string), ale cez requestString()'
    );
}
expectSame('Ľub', appTextSlice('Ľubomír', 0, 3), 'UTF-8 skrátenie nesmie rozbiť znak');
expectSame(
    'pokrok-v-zdravi-obliciek',
    slugify('Pokrok v zdraví obličiek'),
    'Slug musí transliterovať slovenskú diakritiku'
);
expectSame(
    'Krátky text',
    buildSeoExcerpt('<p>Krátky&nbsp;text</p>', 50),
    'SEO úryvok musí odstrániť HTML a dekódovať entity'
);
// Jazyk sa uvádza explicitne: bez neho rozhoduje detekcia, ktorá pri neznámom
// jazyku návštevníka vracia angličtinu (Beh #6).
expectSame('28. júla 2026', formatArticleDate('2026-07-28 12:00:00', 'sk'), 'Dátum článku musí používať slovenský názov mesiaca');

$unsafeHtml = <<<'HTML'
<script>alert(1)</script>
<a href="java&#x0A;script:alert(1)" onclick="alert(2)">Nebezpečný odkaz</a>
<img src="data:image/svg+xml;base64,PHN2Zy8+" onerror="alert(3)">
HTML;
$sanitized = sanitizeHtmlContent($unsafeHtml);
expectTrue(!str_contains(strtolower($sanitized), '<script'), 'Sanitizér musí odstrániť script tag');
expectTrue(!str_contains(strtolower($sanitized), 'javascript:'), 'Sanitizér musí odstrániť obfuskovaný javascript URL');
expectTrue(!str_contains(strtolower($sanitized), 'onclick'), 'Sanitizér musí odstrániť event handlery');
expectTrue(!str_contains(strtolower($sanitized), 'data:image'), 'Sanitizér nesmie povoliť data URL obrázky');

$safeHtml = sanitizeHtmlContent('<p class="lead">Text <a href="https://example.com">odkaz</a><img src="/image.jpg"></p>');
expectTrue(str_contains($safeHtml, 'href="https://example.com"'), 'Sanitizér musí zachovať HTTPS odkaz');
expectTrue(str_contains($safeHtml, 'src="/image.jpg"'), 'Sanitizér musí zachovať relatívny obrázok');
expectTrue(str_contains($safeHtml, 'alt=""'), 'Sanitizér musí obrázku doplniť alt');
expectTrue(str_contains($safeHtml, 'loading="lazy"'), 'Sanitizér musí obrázku doplniť lazy loading');

$mutationHtml = '<svg><p><style><img src=x onerror=alert(1)></style></p></svg><p>Bezpečný text</p>';
$mutationSanitized = sanitizeHtmlContent($mutationHtml);
expectTrue(!str_contains(strtolower($mutationSanitized), 'onerror'), 'Sanitizér musí zahodiť aktívny obsah v cudzom namespace');
expectTrue(!str_contains(strtolower($mutationSanitized), '<svg'), 'Sanitizér nesmie zachovať SVG namespace');
expectSame(
    $mutationSanitized,
    sanitizeHtmlContent($mutationSanitized),
    'Sanitizácia musí byť idempotentná a nesmie pri druhom parsovaní vytvoriť nový HTML obsah'
);

expectTrue(ipMatchesCidr('203.0.113.42', '203.0.113.0/24'), 'Dôveryhodný IPv4 CIDR rozsah sa musí rozpoznať');
expectTrue(!ipMatchesCidr('203.0.114.42', '203.0.113.0/24'), 'IPv4 adresa mimo CIDR rozsahu nesmie prejsť');
expectTrue(ipMatchesCidr('2001:db8::42', '2001:db8::/32'), 'Dôveryhodný IPv6 CIDR rozsah sa musí rozpoznať');
expectTrue(!ipMatchesCidr('2001:db9::42', '2001:db8::/32'), 'IPv6 adresa mimo CIDR rozsahu nesmie prejsť');
$originalRemoteAddress = $_SERVER['REMOTE_ADDR'] ?? null;
$_SERVER['REMOTE_ADDR'] = '203.0.113.42';
expectTrue(
    canTrustProxyHeaders(['TRUST_PROXY_HEADERS' => true, 'TRUSTED_PROXY_IPS' => '203.0.113.0/24']),
    'Proxy hlavičky sa smú použiť iba z allowlistovaného vzdialeného rozsahu'
);
expectTrue(
    !canTrustProxyHeaders(['TRUST_PROXY_HEADERS' => true, 'TRUSTED_PROXY_IPS' => '']),
    'Samotné zapnutie proxy hlavičiek bez allowlistu nesmie vytvoriť dôveru'
);
if ($originalRemoteAddress === null) {
    unset($_SERVER['REMOTE_ADDR']);
} else {
    $_SERVER['REMOTE_ADDR'] = $originalRemoteAddress;
}

// Vstupy pre validátor hesiel: nie sú to prihlasovacie údaje k ničomu.
// Názvy sú zvolené tak, aby to bolo zrejmé aj skenerom tajomstiev.
expectTrue(!isAppPasswordValid('Kratke1A'), 'Krátke heslo nesmie prejsť');
expectTrue(isAppPasswordValid('TestovaciVstup1'), 'Silné heslo musí prejsť');

$query = 'action=confirm&token=secret-value&page=2&email=user%40example.com';
$redacted = redactSensitiveQuery($query);
expectTrue(!str_contains($redacted, 'secret-value'), 'Access log nesmie obsahovať token');
expectTrue(!str_contains($redacted, 'user%40example.com'), 'Access log nesmie obsahovať e-mail');
expectTrue(str_contains($redacted, 'page=2'), 'Access log má zachovať necitlivé parametre');
$nestedRedacted = redactSensitiveQuery('page=2;profile%5Btoken%5D=nested-secret');
expectTrue(!str_contains($nestedRedacted, 'nested-secret'), 'Access log musí redigovať aj vnorený token oddelený bodkočiarkou');

// Nepárové </div> vo vstupe nesmie zahodiť zvyšok obsahu (Beh #4).
$strayClose = sanitizeHtmlContent('<p>prvý</p></div><p>druhý</p>');
expectTrue(str_contains($strayClose, 'prvý'), 'Sanitizér musí zachovať obsah pred nepárovým </div>');
expectTrue(str_contains($strayClose, 'druhý'), 'Sanitizér musí zachovať obsah za nepárovým </div>');
expectSame(
    sanitizeHtmlContent('<p>Stratený obsah</p>'),
    sanitizeHtmlContent('</div><p>Stratený obsah</p>'),
    'Úvodné nepárové </div> nesmie zahodiť celý vstup'
);

// Tabuľky sa zachovajú a dostanú posuvný obal práve raz (Beh #47).
$tableHtml = '<table><caption>Čas</caption><thead><tr><th scope="col" onclick="x()">Úloha</th></tr></thead>'
    . '<tbody><tr><th scope="evil">A</th><td colspan="2" rowspan="999" style="x">4.6</td></tr></tbody></table>'
    . '<p><small>Zdroj</small></p>';
$tableSanitized = sanitizeHtmlContent($tableHtml);
expectTrue(
    str_contains($tableSanitized, '<div class="table-responsive"><table><caption>Čas</caption><thead><tr><th scope="col">Úloha</th>')
        && str_contains($tableSanitized, '<th>A</th><td colspan="2">4.6</td>')
        && str_contains($tableSanitized, '<small>Zdroj</small>'),
    'Sanitizér musí zachovať tabuľku, bezpečné atribúty buniek a <small>'
);
expectTrue(
    !str_contains($tableSanitized, 'onclick') && !str_contains($tableSanitized, 'style=') && !str_contains($tableSanitized, '999'),
    'Sanitizér musí z tabuľky odstrániť nebezpečné a neplatné atribúty'
);
expectSame($tableSanitized, sanitizeHtmlContent($tableSanitized), 'Opakovaná sanitizácia nesmie tabuľku zabaliť druhýkrát');
expectSame(
    '<p>1 − 0,95<sup>10</sup>, H<sub>2</sub>O, <code>bot_guard.php</code></p>',
    sanitizeHtmlContent('<p>1 − 0,95<sup>10</sup>, H<sub>2</sub>O, <code>bot_guard.php</code></p>'),
    'Sanitizér musí zachovať <sup>, <sub> a <code>'
);
// Žiadny seed článku nesmie použiť značku, ktorú sanitizér rozbalí na text.
$sanitizerTagProbe = '';
foreach (glob(dirname(__DIR__) . '/content/articles/*.php') ?: [] as $seedArticlePath) {
    $seedArticle = require $seedArticlePath;
    foreach ($seedArticle['translations'] as $seedLang => $seedPayload) {
        $seedHtml = (string) ($seedPayload['content'] ?? '');
        preg_match_all('~<([a-z][a-z0-9]*)\b~i', $seedHtml, $seedTags);
        preg_match_all('~<([a-z][a-z0-9]*)\b~i', sanitizeHtmlContent($seedHtml), $cleanTags);
        $lostTags = array_diff(array_unique(array_map('strtolower', $seedTags[1])), array_map('strtolower', $cleanTags[1]));
        if ($lostTags !== []) {
            $sanitizerTagProbe .= basename($seedArticlePath) . " ({$seedLang}): " . implode(', ', $lostTags) . '; ';
        }
    }
}
expectSame('', $sanitizerTagProbe, 'Seed článku obsahuje značky, ktoré sanitizér zahodí');
// Autor dlhé ani krátke pomlčky nepoužíva; publikovaný text, rozhranie
// a šablóny ich nesmú obsahovať (Beh #55).
$dashFiles = array_merge(
    glob(dirname(__DIR__) . '/content/articles/*.php') ?: [],
    glob(dirname(__DIR__) . '/lang/*.php') ?: [],
    glob(dirname(__DIR__) . '/content/library/*/work.json') ?: [],
    glob(dirname(__DIR__) . '/*.php') ?: [],
    glob(dirname(__DIR__) . '/*.html') ?: []
);
$dashHits = [];
foreach ($dashFiles as $dashFile) {
    if (basename($dashFile) === 'deploy_info.php') {
        continue; // generuje ho nasadenie, v gite nie je
    }
    $dashSource = (string) file_get_contents($dashFile);
    if (str_contains($dashSource, "\u{2014}") || str_contains($dashSource, "\u{2013}")) {
        $dashHits[] = basename(dirname($dashFile)) . '/' . basename($dashFile);
    }
}
expectSame([], $dashHits, 'Obsah, preklady a šablóny nesmú obsahovať dlhú ani krátku pomlčku');
$mercuryArticle = require dirname(__DIR__) . '/content/articles/mercury-claude-tri-ulohy-jeden-beh.php';
foreach ($mercuryArticle['translations'] as $mercuryLang => $mercuryPayload) {
    expectSame(
        3,
        substr_count(sanitizeHtmlContent((string) $mercuryPayload['content']), '<table>'),
        "Článok Mercury a Claude ({$mercuryLang}) musí po sanitizácii mať tri tabuľky"
    );
}

// Medzery v ceste URL sa musia zachovať, riadiace znaky nie (Beh #4).
expectSame(
    'https://example.com/môj súbor.pdf',
    normalizeSafeContentUrl('https://example.com/môj súbor.pdf', 'href'),
    'Platná URL s medzerou sa nesmie zlepiť'
);
expectSame(null, normalizeSafeContentUrl("java\tscript:alert(1)", 'href'), 'Obfuskovaná javascript URL musí byť odmietnutá');
expectSame(null, normalizeSafeContentUrl('java script:alert(1)', 'href'), 'Javascript URL s medzerou musí byť odmietnutá');
expectSame(null, normalizeSafeContentUrl('data:text/html,<script>', 'src'), 'Data URL v src musí byť odmietnutá');

// Ukotvené validátory nesmú prepustiť koncový nový riadok (Beh #4).
expectSame(0, preg_match('/^[a-z0-9-]{1,255}$/D', "my-post\n"), 'Slug s koncovým newline musí byť odmietnutý');
expectSame(1, preg_match('/^[a-z0-9-]{1,255}$/D', 'my-post'), 'Platný slug musí prejsť');
expectSame(0, preg_match('/^[a-z0-9_\-]+$/D', "hero_title\n"), 'Kľúč bloku s koncovým newline musí byť odmietnutý');
expectSame(0, preg_match('/^[1-9][0-9]{0,8}$/D', "2\n"), 'Číslo stránky s koncovým newline musí byť odmietnuté');

// Fiktívny hash pri neznámom používateľovi musí mať rovnakú cenu ako reálne hashe,
// inak rozdiel v čase overenia prezradí existenciu účtu (Beh #4).
expectTrue(
    !password_needs_rehash(APP_DUMMY_PASSWORD_HASH, PASSWORD_BCRYPT, appPasswordHashOptions()),
    'APP_DUMMY_PASSWORD_HASH musí mať rovnakú cenu ako hashe z hashAppPassword()'
);

$sessionNow = 100000;
expectSame(
    null,
    authenticatedSessionExpiryReason([
        '_last_activity' => $sessionNow - SESSION_IDLE_TIMEOUT + 1,
        '_session_started_at' => $sessionNow - SESSION_ABSOLUTE_TIMEOUT + 1,
    ], $sessionNow),
    'Aktívna relácia pred limitmi nesmie vypršať'
);
expectSame(
    'idle',
    authenticatedSessionExpiryReason([
        '_last_activity' => $sessionNow - SESSION_IDLE_TIMEOUT,
        '_session_started_at' => $sessionNow - 60,
    ], $sessionNow),
    'Relácia musí vypršať presne po dosiahnutí idle limitu'
);
expectSame(
    'absolute',
    authenticatedSessionExpiryReason([
        '_last_activity' => $sessionNow - 60,
        '_session_started_at' => $sessionNow - SESSION_ABSOLUTE_TIMEOUT,
    ], $sessionNow),
    'Aktivita nesmie predĺžiť reláciu za absolútny limit'
);
$fixtureHashA = '$2y$12$aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa';
$fixtureHashB = '$2y$12$bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb';
expectSame(64, strlen(passwordHashFingerprint($fixtureHashA)), 'Odtlačok hash-u hesla musí byť SHA-256');
expectTrue(
    !hash_equals(passwordHashFingerprint($fixtureHashA), passwordHashFingerprint($fixtureHashB)),
    'Zmena hash-u hesla musí zmeniť odtlačok relácie'
);

// bcrypt odmieta NUL bajt cez \ValueError, nie \InvalidArgumentException.
// Rehash v login.php preto musí chytať \Throwable, inak by úspešné prihlásenie
// skončilo fatálnou chybou (Beh #4).
$nulPasswordError = null;
try {
    hashAppPassword("TestovaciVstup1\0nul");
} catch (\Throwable $e) {
    $nulPasswordError = $e;
}
expectTrue($nulPasswordError instanceof \Throwable, 'Heslo s NUL bajtom musí vyhodiť výnimku');
expectTrue(
    !$nulPasswordError instanceof \InvalidArgumentException,
    'Výnimka pri NUL bajte nie je InvalidArgumentException: catch musí byť širší'
);

// --- Viacjazyčnosť ---

expectSame('sk', normalizeLanguageTag('SK'), 'Jazyková značka sa musí normalizovať na malé písmená');
expectSame('en', normalizeLanguageTag('en-GB'), 'Regionálny variant sa musí zredukovať na základný jazyk');
expectSame('de', normalizeLanguageTag('DE_at'), 'Podčiarkovník musí fungovať ako oddeľovač');
expectSame(null, normalizeLanguageTag('kl'), 'Nepodporovaný jazyk sa nesmie prijať');
expectSame(null, normalizeLanguageTag('../../etc/passwd'), 'Nezmyselný vstup sa nesmie prijať');
expectSame(null, normalizeLanguageTag(''), 'Prázdna značka sa nesmie prijať');

expectSame('de', languageFromAcceptHeader('de-DE,de;q=0.9,en;q=0.8'), 'Accept-Language musí rešpektovať poradie');
expectSame('en', languageFromAcceptHeader('kl;q=1.0,en;q=0.5'), 'Nepodporovaný jazyk s vyššou váhou sa musí preskočiť');
expectSame('fr', languageFromAcceptHeader('en;q=0.3,fr;q=0.9'), 'Rozhodovať musí váha q, nie poradie');
expectSame('cs', languageFromAcceptHeader('cs'), 'Hlavička bez váh musí fungovať');
expectSame(null, languageFromAcceptHeader('en;q=0'), 'Váha q=0 znamená odmietnutie jazyka');
expectSame(null, languageFromAcceptHeader('*'), 'Zástupný znak sám o sebe nič neurčuje');
expectSame(null, languageFromAcceptHeader(null), 'Chýbajúca hlavička nesmie nič vrátiť');

// Návštevník, ktorého jazyk stránka nepozná, dostane angličtinu, nie slovenčinu,
// ktorá je iba zdrojovým jazykom katalógov (Beh #6).
$originalDetectGet = $_GET;
$originalDetectCookie = $_COOKIE;
$originalAcceptLanguage = $_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? null;
$_GET = [];
$_COOKIE = [];
$_SERVER['HTTP_ACCEPT_LANGUAGE'] = 'ja,ko;q=0.8';
expectSame('en', detectAppLanguage(), 'Nepodporovaný jazyk prehliadača musí spadnúť na angličtinu');
unset($_SERVER['HTTP_ACCEPT_LANGUAGE']);
expectSame('en', detectAppLanguage(), 'Chýbajúca hlavička Accept-Language musí spadnúť na angličtinu');
$_SERVER['HTTP_ACCEPT_LANGUAGE'] = 'sk-SK,sk;q=0.9';
expectSame('sk', detectAppLanguage(), 'Podporovaný jazyk prehliadača sa musí zachovať');
$_GET = ['lang' => 'uk'];
expectSame('uk', detectAppLanguage(), 'Explicitná voľba v URL má prednosť');
$_GET = $originalDetectGet;
$_COOKIE = $originalDetectCookie;
if ($originalAcceptLanguage === null) {
    unset($_SERVER['HTTP_ACCEPT_LANGUAGE']);
} else {
    $_SERVER['HTTP_ACCEPT_LANGUAGE'] = $originalAcceptLanguage;
}
expectTrue(isSupportedLanguage(APP_FALLBACK_LANGUAGE), 'Záložný jazyk musí byť medzi podporovanými');

expectSame('sk', languageFromCountryCode('SK'), 'Slovensko sa musí mapovať na slovenčinu');
expectSame('pl', languageFromCountryCode('PL'), 'Poľsko sa musí mapovať na poľštinu');
expectSame('hu', languageFromCountryCode('HU'), 'Maďarsko sa musí mapovať na maďarčinu');
expectSame('it', languageFromCountryCode('IT'), 'Taliansko sa musí mapovať na taliančinu');
expectSame('uk', languageFromCountryCode('UA'), 'Ukrajina sa musí mapovať na ukrajinčinu');
expectSame('es', languageFromCountryCode('mx'), 'Mapovanie krajiny nesmie závisieť od veľkosti písmen');
expectSame(null, languageFromCountryCode('JP'), 'Nepokrytá krajina nesmie nič vrátiť');
expectSame(null, languageFromCountryCode('XX'), 'Neplatný kód krajiny nesmie nič vrátiť');

expectTrue(isSupportedLanguage('sk') && isSupportedLanguage('es'), 'Podporované jazyky musia prejsť');
expectTrue(!isSupportedLanguage('ru'), 'Nepodporovaný jazyk musí byť odmietnutý');

expectSame('Domov', t('nav.home', [], 'sk'), 'Preklad sa musí načítať z katalógu');
expectSame('Home', t('nav.home', [], 'en'), 'Anglický katalóg musí byť použitý');
expectSame('nav.neexistujuci', t('nav.neexistujuci', [], 'en'), 'Chýbajúci kľúč musí vrátiť samotný kľúč');
expectTrue(str_contains(t('common.visit', ['target' => 'example.com'], 'sk'), 'example.com'), 'Zástupný znak sa musí nahradiť');
expectTrue(!str_contains(t('footer.copyright', ['year' => '2026'], 'sk'), ':year'), 'Nenahradený zástupný znak nesmie zostať vo výstupe');

// Katalógy musia byť úplné a konzistentné, inak by na stránke chýbal text.
$skCatalogue = require dirname(__DIR__) . '/lang/sk.php';
foreach (array_keys(appLanguages()) as $catalogueLang) {
    $catalogue = require dirname(__DIR__) . '/lang/' . $catalogueLang . '.php';
    expectSame(
        [],
        array_keys(array_diff_key($skCatalogue, $catalogue)),
        "Katalóg {$catalogueLang} nesmie mať chýbajúce kľúče"
    );
    expectSame(
        [],
        array_keys(array_diff_key($catalogue, $skCatalogue)),
        "Katalóg {$catalogueLang} nesmie mať kľúče navyše"
    );

    // Každý zástupný znak zo slovenčiny musí prežiť aj v preklade.
    $placeholderMismatches = [];
    foreach ($skCatalogue as $key => $value) {
        preg_match_all('/:[a-z_]+/', $value, $skMatches);
        preg_match_all('/:[a-z_]+/', (string) $catalogue[$key], $translatedMatches);
        sort($skMatches[0]);
        sort($translatedMatches[0]);
        if ($skMatches[0] !== $translatedMatches[0]) {
            $placeholderMismatches[] = $key;
        }
    }
    expectSame([], $placeholderMismatches, "Katalóg {$catalogueLang} musí zachovať všetky zástupné znaky");
}

// Katalógy sú text, nie HTML. Väčšina hodnôt sa vypisuje cez te(), ktoré entitu
// zaescapuje, takže by sa zobrazila doslovne („Vzdelanie a&nbsp;kariéra“).
// Typografické znaky sa preto píšu priamo ako UTF-8 (Beh #6).
foreach (array_keys(appLanguages()) as $entityLang) {
    $entityCatalogue = require dirname(__DIR__) . '/lang/' . $entityLang . '.php';
    $withEntities = [];
    foreach ($entityCatalogue as $entityKey => $entityValue) {
        if (preg_match('/&(?:[a-zA-Z][a-zA-Z0-9]*|#\d+|#x[0-9a-fA-F]+);/', (string) $entityValue) === 1) {
            $withEntities[] = $entityKey;
        }
    }
    expectSame([], $withEntities, "Katalóg {$entityLang} nesmie obsahovať HTML entity");
}

// Alt text obrázka je iba názov loga. Slovo „logo“ v ňom čítačka zopakuje
// navyše („obrázok: Logo Crystal Kidney“), preto je hodnota rovnaká vo všetkých
// jazykoch.
foreach (array_keys(appLanguages()) as $altLang) {
    $altCatalogue = require dirname(__DIR__) . '/lang/' . $altLang . '.php';
    expectSame(
        'Crystal Kidney',
        (string) ($altCatalogue['home.logo_alt'] ?? ''),
        "Katalóg {$altLang} musí mať alt text bez slova „logo“"
    );
    expectTrue(
        !array_key_exists('home.hero_eyebrow', $altCatalogue),
        "Katalóg {$altLang} nesmie obsahovať viditeľný popis loga"
    );
}

// Názov Crystal Kidney patrí iba do alt textu obrázka. Samostatný prvok bol
// vizuálne vykreslený verzálkami nad h1, hoci nebol súčasťou obsahu.
$homeTemplate = (string) file_get_contents(dirname(__DIR__) . '/index.php');
$siteStyles = (string) file_get_contents(dirname(__DIR__) . '/css/styles.css');
$staticFallback = (string) file_get_contents(dirname(__DIR__) . '/index.html');
$legacyFallback = (string) file_get_contents(dirname(__DIR__) . '/weblogo/index.html');
$headerTemplate = (string) file_get_contents(dirname(__DIR__) . '/header.php');
expectTrue(!str_contains($homeTemplate, 'home.hero_eyebrow'), 'Domovská šablóna nesmie vypisovať názov loga ako text');
expectTrue(!str_contains($homeTemplate, 'hero-eyebrow'), 'Domovská šablóna nesmie obsahovať prvok hero-eyebrow');
expectTrue(!str_contains($siteStyles, 'hero-eyebrow'), 'CSS nesmie obsahovať nepoužívané štýly hero-eyebrow');
expectTrue(str_contains($staticFallback, 'alt="Crystal Kidney"'), 'Statický fallback musí zachovať alt text loga');
expectTrue(!str_contains($staticFallback, 'alt="Logo Crystal Kidney"'), 'Statický fallback nesmie opakovať slovo logo v alt texte');
expectSame(1, substr_count($staticFallback, 'Crystal Kidney'), 'Statický fallback smie názov loga obsahovať iba v alt texte');
expectTrue(str_contains($legacyFallback, 'alt="Crystal Kidney"'), 'Starší fallback musí zachovať alt text loga');
expectSame(1, substr_count($legacyFallback, 'Crystal Kidney'), 'Starší fallback smie názov loga obsahovať iba v alt texte');

// Štylizovaná fotografia je súčasťou značky v pevnej hlavičke. V odkaze je
// dekoratívna, preto má prázdny alt; zmysel odkazu oznamuje jeho aria-label.
$brandPhotoPath = dirname(__DIR__) . '/pix/lpimg001.webp';
$brandPhotoInfo = is_file($brandPhotoPath) ? getimagesize($brandPhotoPath) : false;
expectTrue(is_file($brandPhotoPath), 'Zdrojová fotografia hlavičky musí existovať');
expectTrue(is_array($brandPhotoInfo), 'Fotografia hlavičky musí byť platný obrázok');
expectSame('image/webp', (string) ($brandPhotoInfo['mime'] ?? ''), 'Fotografia hlavičky musí zostať vo formáte WebP');
expectSame(300, (int) ($brandPhotoInfo[0] ?? 0), 'Fotografia hlavičky musí zachovať pôvodnú šírku');
expectSame(300, (int) ($brandPhotoInfo[1] ?? 0), 'Fotografia hlavičky musí zachovať pôvodnú výšku');
expectSame(1, substr_count($headerTemplate, 'src="pix/lpimg001.webp"'), 'Dynamická hlavička musí obsahovať jednu profilovú fotografiu');
expectTrue(
    preg_match('~<img\s+src="pix/lpimg001\.webp"\s+alt=""\s+class="nav-brand-photo"~', $headerTemplate) === 1
        && str_contains($headerTemplate, 'aria-label="<?= te(\'common.site_name\') ?>"'),
    'Fotografia v dynamickej hlavičke musí byť dekoratívna a odkaz musí mať prístupný názov'
);
foreach (['index.html', 'privacy.html', 'terms.html'] as $staticHeaderFile) {
    $staticHeader = (string) file_get_contents(dirname(__DIR__) . '/' . $staticHeaderFile);
    expectSame(
        1,
        substr_count($staticHeader, 'src="pix/lpimg001.webp"'),
        "{$staticHeaderFile} musí obsahovať jednu profilovú fotografiu v hlavičke"
    );
}

// Dynamické stránky odvodzujú `?v=` z `filemtime()` v `head_meta.php`, statické
// fallbacky ho majú napísaný ručne, a ten sa rozišiel s obsahom (Beh #25):
// `css/styles.css` aj `js/main.js` niesli pin z 2026-07-29, hoci sa medzitým
// zmenili, a `js/consent-default.js` nemal `?v=` vôbec. Fallback sa podáva práve
// pri výpadku databázy, takže vtedy by vracajúci sa návštevník dostal týždne
// starý CSS a JS z vlastnej cache, pri consent skripte s dopadom na GDPR.
// Pin je preto skrátený hash obsahu a drží ho tento test.
foreach (['css/styles.css', 'css/fonts.css', 'css/icons.css', 'js/main.js', 'js/consent-default.js'] as $staticAsset) {
    $expectedAssetVersion = substr(hash_file('sha256', dirname(__DIR__) . '/' . $staticAsset), 0, 8);
    foreach (['index.html', 'privacy.html', 'terms.html'] as $staticAssetFile) {
        $staticAssetMarkup = (string) file_get_contents(dirname(__DIR__) . '/' . $staticAssetFile);
        expectTrue(
            str_contains($staticAssetMarkup, $staticAsset . '?v=' . $expectedAssetVersion),
            "{$staticAssetFile} musí odkazovať na {$staticAsset} s aktuálnym cache-busting pinom ?v={$expectedAssetVersion}"
        );
    }
}
// Plný Font Awesome (86 KB CSS a 214 KB písiem) blokoval vykreslenie každej
// stránky kvôli 26 ikonám. Šablóny preto načítavajú podmnožinu zo
// `scripts/build_fa_subset.py`; nová ikona bez nového behu skriptu by sa
// zobrazila ako prázdny štvorec.
$faSubsetCss = (string) file_get_contents(dirname(__DIR__) . '/css/icons.css');
$faIconSources = array_merge(
    glob(dirname(__DIR__) . '/*.php') ?: [],
    glob(dirname(__DIR__) . '/*.html') ?: [],
    glob(dirname(__DIR__) . '/js/*.js') ?: []
);
$faNonIcons = ['solid', 'regular', 'brands', 'classic', 'fw', 'xs', 'sm', 'lg', 'xl', '2xs', '2xl', 'spin', 'pulse', 'border', 'inverse', 'ul', 'li', 'flip', 'beat', 'fade', 'bounce', 'shake'];
$faUsedIcons = [];
foreach ($faIconSources as $faSource) {
    $faSourceContent = (string) file_get_contents($faSource);
    expectTrue(
        !str_contains($faSourceContent, 'fontawesome-free-7.1.0-web/css/'),
        basename($faSource) . ' má načítať css/icons.css, nie plný balík Font Awesome'
    );
    preg_match_all('~\bfa-([a-z0-9]+(?:-[a-z0-9]+)*)\b~', $faSourceContent, $faMatches);
    foreach ($faMatches[1] as $faName) {
        if (!in_array($faName, $faNonIcons, true) && !preg_match('~^\d+x$|^stack~', $faName)) {
            $faUsedIcons[$faName] = basename($faSource);
        }
    }
}
expectTrue(count($faUsedIcons) >= 20, 'Detekcia ikon Font Awesome v šablónach musí nájsť použité ikony');
foreach ($faUsedIcons as $faName => $faSourceName) {
    expectTrue(
        preg_match('~^\.fa-' . preg_quote($faName, '~') . ' \{\n  --fa: "\\\\[0-9a-f]+";~m', $faSubsetCss) === 1,
        "Ikona fa-{$faName} ({$faSourceName}) chýba v css/icons.css; spusti scripts/build_fa_subset.py"
    );
}
preg_match_all('~url\("\.\./fonts/(icons-[a-z]+\.woff2)\?v=([0-9a-f]{8})"\)~', $faSubsetCss, $faFontUrls, PREG_SET_ORDER);
expectSame(2, count($faFontUrls), 'Podmnožina Font Awesome musí deklarovať písmo solid aj brands');
foreach ($faFontUrls as [, $faFontFile, $faFontVersion]) {
    $faFontPath = dirname(__DIR__) . '/fonts/' . $faFontFile;
    expectTrue(
        is_file($faFontPath) && substr(hash_file('sha256', $faFontPath), 0, 8) === $faFontVersion,
        "Písmo {$faFontFile} musí existovať a jeho ?v= musí zodpovedať obsahu"
    );
}
foreach (['weblogo/index.html', 'weblogo/privacy.html', 'weblogo/terms.html'] as $legacyFontPage) {
    $legacyFontMarkup = (string) file_get_contents(dirname(__DIR__) . '/' . $legacyFontPage);
    $fontVersion = substr(hash_file('sha256', dirname(__DIR__) . '/css/fonts.css'), 0, 8);
    expectTrue(
        str_contains($legacyFontMarkup, '../css/fonts.css?v=' . $fontVersion),
        "{$legacyFontPage} musí odkazovať na zdieľané fonty s aktuálnym hash pinom"
    );
}
foreach (array_merge(
    glob(dirname(__DIR__) . '/*.php') ?: [],
    glob(dirname(__DIR__) . '/*.html') ?: [],
    glob(dirname(__DIR__) . '/lang/*.php') ?: [],
    glob(dirname(__DIR__) . '/weblogo/*.html') ?: [],
    [dirname(__DIR__) . '/.htaccess']
) as $fontSurface) {
    $fontSurfaceContent = (string) file_get_contents($fontSurface);
    expectTrue(
        !str_contains($fontSurfaceContent, 'fonts.googleapis.com')
            && !str_contains($fontSurfaceContent, 'fonts.gstatic.com'),
        basename($fontSurface) . ' nesmie načítavať Google Fonts'
    );
}
$fontStylesheet = (string) file_get_contents(dirname(__DIR__) . '/css/fonts.css');
preg_match_all('~url\("([^"]+\.woff2)"\)~', $fontStylesheet, $fontUrls);
expectSame(18, count($fontUrls[1]), 'Lokálny fontový CSS musí deklarovať všetkých 18 súborov pre podporované skripty a váhy');
foreach ($fontUrls[1] as $fontUrl) {
    expectTrue(
        str_starts_with($fontUrl, '../fonts/')
            && is_file(dirname(__DIR__) . '/' . str_replace('../', '', $fontUrl)),
        "Font {$fontUrl} musí byť dostupný ako lokálny asset"
    );
}
$fontLicenses = [
    dirname(__DIR__) . '/fonts/inter/LICENSE' => 'The Inter Project Authors',
    dirname(__DIR__) . '/fonts/open-sans/LICENSE' => 'The Open Sans Project Authors',
];
foreach ($fontLicenses as $fontLicense => $copyrightHolder) {
    $fontLicenseContent = is_file($fontLicense) ? (string) file_get_contents($fontLicense) : '';
    expectTrue(
        is_file($fontLicense)
            && str_contains($fontLicenseContent, 'SIL OPEN FONT LICENSE Version 1.1')
            && str_contains($fontLicenseContent, $copyrightHolder),
        basename(dirname($fontLicense)) . ' musí obsahovať správnu licenciu SIL Open Font License 1.1'
    );
}
$privacyRetentionMarkers = array_fill_keys(
    ['cs', 'de', 'en', 'es', 'fr', 'hu', 'it', 'pl', 'sk', 'uk'],
    ['90', '48', '365', '180', '72']
);
$gaRetentionMarkers = array_fill_keys(
    ['cs', 'de', 'en', 'es', 'fr', 'hu', 'it', 'pl', 'sk', 'uk'],
    ['14']
);
foreach (glob(dirname(__DIR__) . '/lang/*.php') ?: [] as $languageFile) {
    $privacyLanguage = require $languageFile;
    expectTrue(
        is_array($privacyLanguage)
            && isset(
                $privacyLanguage['privacy.s2_cookies'],
                $privacyLanguage['privacy.s3_item5'],
                $privacyLanguage['privacy.s4_text'],
                $privacyLanguage['privacy.s5_text'],
                $privacyLanguage['privacy.s6_text']
            ),
        basename($languageFile) . ' musí obsahovať všetky privacy preklady'
    );
    expectTrue(
        preg_match('/90/', $privacyLanguage['privacy.s4_text']) === 1,
        basename($languageFile) . ' musí uvádzať 90-dňovú retenciu aplikačných access logov'
    );
    foreach ($gaRetentionMarkers[basename($languageFile, '.php')] as $marker) {
        expectTrue(
            str_contains($privacyLanguage['privacy.s4_text'], $marker),
            basename($languageFile) . ' musí uvádzať overenú GA4 retenciu, obnovovanie a výnimku súhrnných reportov'
        );
    }
    expectTrue(
        str_contains($privacyLanguage['privacy.s4_text'], '__Host-POLASCINSESSID'),
        basename($languageFile) . ' musí pomenovať nevyhnutný session cookie'
    );
    expectTrue(
        str_contains($privacyLanguage['privacy.s4_text'], 'polascin_lang'),
        basename($languageFile) . ' musí uvádzať názov a dobu platnosti jazykového cookie'
    );
    expectTrue(
        str_contains($privacyLanguage['privacy.s5_text'], 'Websupport')
            && str_contains($privacyLanguage['privacy.s5_text'], 'PHP mail()'),
        basename($languageFile) . ' musí uvádzať overené hostingové prostredie a spôsob odosielania newslettera'
    );
    foreach ($privacyRetentionMarkers[basename($languageFile, '.php')] as $marker) {
        expectTrue(
            str_contains($privacyLanguage['privacy.s4_text'], $marker),
            basename($languageFile) . ' musí uvádzať všetky automatizované retenčné lehoty'
        );
    }
    expectTrue(
        preg_match('/6.*1.*f/u', $privacyLanguage['privacy.s3_text']) === 1
            && preg_match('/6.*1.*a/u', $privacyLanguage['privacy.s3_text']) === 1,
        basename($languageFile) . ' musí odlíšiť oprávnený záujem kontaktu od súhlasu newslettera'
    );
    expectTrue(
        str_contains($privacyLanguage['privacy.s5_text'], 'SCC')
            && str_contains($privacyLanguage['privacy.s5_text'], 'EU-US Data Privacy Framework')
            && str_contains($privacyLanguage['privacy.s5_text'], 'GA4'),
        basename($languageFile) . ' musí uvádzať analytiku a referenčné prenosové záruky bez tvrdenia výlučného EHP'
    );
    expectTrue(
        !str_contains($privacyLanguage['privacy.s4_text'], '<code>')
            && !str_contains($privacyLanguage['privacy.s4_text'], '</code>'),
        basename($languageFile) . ' nesmie v escapovanom preklade zobrazovať HTML značky'
    );
}
foreach (['privacy.html' => '180 dňoch', 'weblogo/privacy.html' => '180 days'] as $privacyPath => $contactRetention) {
    $staticPrivacy = (string) file_get_contents(dirname(__DIR__) . '/' . $privacyPath);
    $staticGaMarkers = $gaRetentionMarkers[$privacyPath === 'privacy.html' ? 'sk' : 'en'];
    foreach ($staticGaMarkers as $marker) {
        expectTrue(
            str_contains(preg_replace('/\s+/', ' ', $staticPrivacy), $marker),
            $privacyPath . ' musí uvádzať overenú GA4 retenciu s podmienkami'
        );
    }
    expectTrue(
        str_contains($staticPrivacy, $contactRetention)
            && str_contains($staticPrivacy, 'EU-US')
            && str_contains($staticPrivacy, 'Data Privacy Framework')
            && str_contains($staticPrivacy, 'Websupport'),
        $privacyPath . ' musí obsahovať automatickú retenciu a rovnaké disclosures ako jazykové katalógy'
    );
}
// Microsoft Clarity (Beh #62): skript sa načíta iba po analytickom súhlase,
// iba neprihlásenému návštevníkovi a iba na verejných stránkach s obsahom.
// Zverejnenie spracúvania musí byť v každom jazyku aj v statickej záložnej
// stránke rovnaké, inak súhlas nie je informovaný.
$clarityFooter = (string) file_get_contents(dirname(__DIR__) . '/footer.php');
$clarityTag = [];
expectSame(
    1,
    preg_match(
        '~<script src="/js/clarity-consent\.js\?v=<\?= [^"]*? \?>" data-project="([a-z0-9]{10})" data-consent="external" data-paths="([^"]+)"></script>~',
        $clarityFooter,
        $clarityTag
    ),
    'Pätička musí načítať clarity-consent.js v režime data-consent="external" s 10-znakovým ID projektu'
);
expectTrue(
    preg_match('~<\?php if \(!isLoggedIn\(\)\): \?>.*?clarity-consent\.js.*?<\?php endif; \?>~s', $clarityFooter) === 1,
    'Clarity sa nesmie načítať prihlásenému administrátorovi'
);
$clarityPaths = explode(',', $clarityTag[2] ?? '');
$clarityPublicPaths = ['/', '/index.php', '/articles.php', '/article.php', '/library.php', '/privacy.php', '/terms.php'];
expectSame(
    [],
    array_values(array_diff($clarityPaths, $clarityPublicPaths)),
    'Clarity smie bežať iba na verejných stránkach s obsahom, ktoré uvádza ochrana súkromia'
);
foreach ($clarityPaths as $clarityPath) {
    expectTrue(
        is_file(dirname(__DIR__) . ($clarityPath === '/' ? '/index.php' : $clarityPath)),
        "Clarity data-paths obsahuje neexistujúcu cestu {$clarityPath}"
    );
}
$clarityKeys = [
    'privacy.clarity_text',
    'privacy.clarity_recipient',
    'privacy.clarity_cookies',
    'privacy.clarity_policy_link',
    'privacy.clarity_cookies_link',
];
foreach (glob(dirname(__DIR__) . '/lang/*.php') ?: [] as $clarityLangFile) {
    $clarityCatalog = require $clarityLangFile;
    $clarityName = basename($clarityLangFile);
    foreach ($clarityKeys as $clarityKey) {
        $clarityValue = $clarityCatalog[$clarityKey] ?? null;
        expectTrue(
            is_string($clarityValue) && trim($clarityValue) !== '' && preg_match('/[<>]/', $clarityValue) === 0,
            "{$clarityName} musí obsahovať čistý text kľúča {$clarityKey}"
        );
    }
    $clarityCookiesText = (string) ($clarityCatalog['privacy.clarity_cookies'] ?? '');
    expectTrue(
        str_contains($clarityCookiesText, '_clck')
            && str_contains($clarityCookiesText, '_clsk')
            && str_contains($clarityCookiesText, 'MUID'),
        "{$clarityName} musí pomenovať cookies Clarity"
    );
    $clarityRecipientText = (string) ($clarityCatalog['privacy.clarity_recipient'] ?? '');
    expectTrue(
        str_contains($clarityRecipientText, 'Microsoft Ireland Operations Limited')
            && str_contains($clarityRecipientText, 'SCC')
            && preg_match('/\b30\b/u', $clarityRecipientText) === 1
            && preg_match('/\b9\b/u', $clarityRecipientText) === 1,
        "{$clarityName} musí uvádzať príjemcu, prenosovú záruku a retenciu Clarity"
    );
}
$clarityPrivacyTemplate = (string) file_get_contents(dirname(__DIR__) . '/privacy.php');
foreach ($clarityKeys as $clarityKey) {
    expectTrue(
        str_contains($clarityPrivacyTemplate, "te('{$clarityKey}')"),
        "privacy.php musí vypísať {$clarityKey} cez te()"
    );
}
expectTrue(
    substr_count($clarityPrivacyTemplate, 'Microsoft Clarity') === 1
        && str_contains($clarityPrivacyTemplate, '<h2>Microsoft Clarity</h2>'),
    'privacy.php nesmie mať text o Clarity natvrdo, iba nadpis so značkou'
);
$clarityStaticPrivacy = (string) preg_replace('/\s+/', ' ', (string) file_get_contents(dirname(__DIR__) . '/privacy.html'));
$claritySkCatalog = require dirname(__DIR__) . '/lang/sk.php';
expectTrue(
    str_contains($clarityStaticPrivacy, '<h2>Microsoft Clarity</h2>'),
    'privacy.html musí mať sekciu Microsoft Clarity'
);
foreach ($clarityKeys as $clarityKey) {
    expectTrue(
        str_contains($clarityStaticPrivacy, (string) preg_replace('/\s+/', ' ', (string) $claritySkCatalog[$clarityKey])),
        "privacy.html musí niesť rovnaký text ako lang/sk.php ({$clarityKey})"
    );
}
expectTrue(
    str_contains($clarityStaticPrivacy, strip_tags((string) $claritySkCatalog['privacy.updated'])),
    'privacy.html musí mať rovnaký dátum poslednej aktualizácie ako lang/sk.php'
);
$i18nSource = (string) file_get_contents(dirname(__DIR__) . '/i18n.php');
expectTrue(
    str_contains($i18nSource, 'const APP_LANGUAGE_COOKIE_LIFETIME = 31536000;'),
    'Jednoročná doba jazykového cookie musí zostať doložená implementáciou'
);
$consentScript = (string) file_get_contents(dirname(__DIR__) . '/js/main.js');
expectTrue(
    str_contains($consentScript, 'if (persist && analyticsWasLoaded)')
        && str_contains($consentScript, 'window.location.reload()'),
    'Odvolanie analytického súhlasu po načítaní GA musí reloadom zastaviť ďalšie meranie'
);
$weblogoConsentScript = (string) file_get_contents(dirname(__DIR__) . '/weblogo/js/main.js');
$weblogoLoadFunction = strpos($weblogoConsentScript, 'function loadAnalytics()');
$weblogoScriptSource = strpos($weblogoConsentScript, 'script.src = `https://www.googletagmanager.com/gtag/js');
expectTrue(
    $weblogoLoadFunction !== false
        && $weblogoScriptSource !== false
        && $weblogoScriptSource > $weblogoLoadFunction,
    'Sekundárne statické stránky smú vkladať gtag.js iba vo funkcii načítania po súhlase'
);
foreach (glob(dirname(__DIR__) . '/weblogo/*.html') ?: [] as $weblogoPage) {
    $weblogoMarkup = (string) file_get_contents($weblogoPage);
    expectTrue(
        str_contains($weblogoMarkup, '../js/consent-default.js?v=3eb88f21')
            && str_contains($weblogoMarkup, 'id="cookie-consent-container"')
            && str_contains($weblogoMarkup, 'class="cookie-settings-trigger"'),
        basename($weblogoPage) . ' musí mať predvolené odmietnutie, banner a ovládanie odvolania súhlasu'
    );
}
expectTrue(
    str_contains($siteStyles, '.nav-brand-photo')
        && str_contains($siteStyles, '.nav-brand-text'),
    'CSS musí obsahovať štýly fotografie a textu značky'
);
expectTrue(
    preg_match('~@media \(max-width: 600px\).*?\.nav-brand-text\s*\{\s*display:\s*none;~s', $siteStyles) === 1,
    'Na úzkych displejoch sa musí skryť iba text značky, nie fotografia'
);
expectTrue(
    preg_match('~@media \(max-width: 1320px\)\s*\{\s*\.nav-menu\s*\{\s*position:\s*fixed;~', $siteStyles) === 1,
    'Kompaktná navigácia musí platiť do 1320px, kým sa názvy vo všetkých jazykoch nezmestia do jedného riadka'
);

// Pri vypnutom JavaScripte hamburger menu nemožno otvoriť, preto sa pri
// podporovanom media feature scripting odkazy zobrazia priamo pod značkou.
expectTrue(
    str_contains($siteStyles, '@media (scripting: none)')
        && preg_match('~\.nav-toggle,\s*\.theme-toggle-btn\s*\{\s*display:\s*none;~', $siteStyles) === 1,
    'Bez JavaScriptu sa nesmú zobrazovať nefunkčné prepínače navigácie a témy'
);
expectTrue(
    preg_match(
        '~@media \(max-width: 1320px\) and \(scripting: none\).*?\.navbar\s*\{\s*position:\s*relative;.*?\.nav-menu\s*\{[^}]*position:\s*static;[^}]*visibility:\s*visible;[^}]*pointer-events:\s*auto;~s',
        $siteStyles
    ) === 1,
    'Kompaktná navigácia musí byť bez JavaScriptu viditeľná a dosiahnuteľná'
);

// Pri zväčšenom texte sa minimálna šírka mriežky musí zväčšovať s písmom,
// aby sa karta nezužovala a neorezávala svoj obsah.
expectTrue(
    preg_match('~\.card-grid\s*\{[^}]*grid-template-columns:\s*repeat\(auto-fit,\s*minmax\(min\(100%,\s*18\.75rem\),\s*1fr\)\);~', $siteStyles) === 1,
    'Karty projektov musia mať minimum stĺpca v rem, aby sa pri zväčšení textu rozložili do menšieho počtu stĺpcov'
);
expectTrue(
    preg_match('~\.area-grid\s*\{[^}]*grid-template-columns:\s*repeat\(auto-fit,\s*minmax\(min\(100%,\s*15rem\),\s*1fr\)\);~', $siteStyles) === 1
        && preg_match('~\.admin-cards\s*\{[^}]*grid-template-columns:\s*repeat\(auto-fit,\s*minmax\(min\(100%,\s*13\.75rem\),\s*1fr\)\);~', $siteStyles) === 1,
    'Mriežky oblastí a administračných kariet musia používať škálovateľné minimum stĺpca'
);
expectTrue(
    preg_match('~\.btn\s*\{[^}]*overflow-wrap:\s*anywhere;~', $siteStyles) === 1
        && preg_match('~\.card\s*\{[^}]*overflow-wrap:\s*anywhere;~', $siteStyles) === 1,
    'Dlhé adresy a slová v tlačidlách a kartách sa musia zalomiť namiesto orezania'
);
expectTrue(
    preg_match('~\.about-text\s*\{[^}]*overflow-wrap:\s*anywhere;~', $siteStyles) === 1
        && preg_match('~\.page-content\s*\{[^}]*overflow-wrap:\s*anywhere;~', $siteStyles) === 1
        && preg_match('~a\[href\^="mailto:"\]\s*\{[^}]*overflow-wrap:\s*anywhere;~', $siteStyles) === 1,
    'Dlhé slová v próze a e-mailové adresy sa musia zalomiť aj pri 200% zväčšení'
);
expectTrue(
    preg_match('~\.social-links\s*\{[^}]*flex-wrap:\s*wrap;~', $siteStyles) === 1,
    'Odkazy na sociálne siete sa musia zalomiť pri nedostatočnej šírke'
);

// Navigácia na počítači (nad kompaktnou) musí byť presným opakom kompaktného
// bloku: pri zlomkovej šírke okna (zoom) medzi `max-width: N` a `min-width: N+1`
// by inak neplatilo ani jedno pravidlo. Hodnota 1320px vychádza z merania v
// skutočnom prehliadači (Chrome, klasický posuvník): od 1321px sa všetky
// položky v desiatich jazykoch zmestia do jedného riadka, najužšia je
// maďarčina; pôvodných 1100px nestačilo, názvy sa zalamovali a posledné
// položky sa orezávali mimo obrazovky.
$desktopNavigationBlock = '';
if (preg_match('~@media not all and \(max-width: 1320px\)\s*\{(.*?)\n\}~s', $siteStyles, $desktopNavigationMatch) === 1) {
    $desktopNavigationBlock = $desktopNavigationMatch[1];
}
expectTrue(
    $desktopNavigationBlock !== '',
    'CSS musí mať blok navigácie pre počítač ako presný opak kompaktnej navigácie (not all and (max-width: 1320px))'
);
expectTrue(
    preg_match('~\.nav-link\s*\{[^}]*white-space:\s*nowrap;~', $desktopNavigationBlock) === 1,
    'Položky navigácie na počítači sa nesmú zalamovať vo vnútri názvu'
);
expectTrue(
    preg_match('~\.nav-menu\s*\{[^}]*flex-wrap:\s*wrap;~', $desktopNavigationBlock) === 1,
    'Navigácia na počítači sa musí pri nezmestení zalomiť po celých položkách, nie orezať'
);
expectTrue(
    preg_match('~\.nav-container\s*\{\s*max-width:\s*1440px;~', $desktopNavigationBlock) === 1,
    'Kontajner navigácie na počítači musí byť širší ako obsah (strop 1440px), inak sa maďarské názvy nezmestia'
);

// Breakpoint mobilnej navigácie musí byť v JavaScripte rovnaký ako v CSS:
// openMobileMenu() má guard na mobileNavigationQuery, takže pri nezhode CSS
// zobrazí hamburger, ale kliknutie menu neotvorí a navigácia je v medzipásme
// šírok úplne nedostupná (regresia z commitu b41d628: CSS 1100px, JS 1024px).
$navigationScript = (string) file_get_contents(dirname(__DIR__) . '/js/main.js');
expectTrue(
    str_contains($navigationScript, 'window.matchMedia("(max-width: 1320px)")'),
    'js/main.js musí prepínať mobilnú navigáciu na rovnakej šírke ako CSS (1320px)'
);
expectSame(
    1,
    preg_match_all('~\(max-width:\s*\d+px\)~', $navigationScript),
    'js/main.js nesmie obsahovať ďalší (starý) breakpoint šírky okna okrem navigácie'
);
expectTrue(
    str_contains($navigationScript, '"ResizeObserver" in window'),
    'js/main.js musí synchronizovať --navbar-height s nameranou výškou navigácie'
);

// „Sklenená“ lišta nesmie byť priehľadnejšia, než dovoľuje kontrast stlmeného
// textu (--text-muted: beat a vek v hlavičke). Meranie z pixelov v Chrome pod
// čiernym podkladom vo svetlej a bielym v tmavej téme: pri krytí 84 % to bolo
// 4,14:1 a 3,60:1 (WCAG 1.4.3 vyžaduje 4,5:1), pri 92 % je to 5,01:1 a 4,69:1.
$navbarGlassOpacity = 0;
if (preg_match('~\.navbar\s*\{\s*background:\s*color-mix\(in srgb,\s*var\(--bg-card\)\s*(\d+)%,\s*transparent\);~', $siteStyles, $navbarGlassMatch) === 1) {
    $navbarGlassOpacity = (int) $navbarGlassMatch[1];
}
expectTrue(
    $navbarGlassOpacity >= 92 && $navbarGlassOpacity <= 100,
    'Sklenená navigácia musí kryť aspoň 92 %, inak stlmený text lišty klesne pod kontrast 4,5:1 (nájdené krytie: ' . $navbarGlassOpacity . ' %)'
);

// Pevný cookie banner (position: fixed; bottom: 0) zaberá na mobile až 43 %
// okna. Prvky zaostrené Tabom sa pri minimálnom posune zastavili pod ním
// (skutočný prehliadač, 390 x 844: 44 zo 74 zastavení na domovskej stránke
// bolo celých pod bannerom a ďalších šesť čiastočne; WCAG 2.2, SC 2.4.11
// Focus Not Obscured).
// js/main.js preto výšku banneru zmeria do --cookie-banner-height, CSS ju
// používa ako scroll-padding-bottom a ako spodné odsadenie pätičky (bez neho
// by sa posledné odkazy nedali vyniesť nad banner). Bez banneru je hodnota 0px.
// K scroll-padding-bottom pribúda rezerva --spacing-sm: obrys fokusu presahuje
// prvok o 5 px (offset 2 + šírka 3), takže pri zarovnaní okraja prvku presne na
// banner (alebo na okraj okna) by sa jeho spodná strana stratila pod ním.
expectTrue(
    preg_match('~\nhtml\s*\{[^}]*scroll-padding-bottom:\s*calc\(\s*var\(--cookie-banner-height,\s*0px\)\s*\+\s*var\(--spacing-sm\)\s*\);~s', $siteStyles) === 1,
    'html musí mať scroll-padding-bottom = --cookie-banner-height (bez banneru 0px) + --spacing-sm, inak zaostrený prvok alebo spodná strana jeho obrysu zostane pod bannerom'
);
expectTrue(
    preg_match('~\nfooter\s*\{[^}]*padding-bottom:\s*calc\(var\(--spacing-lg\)\s*\+\s*var\(--cookie-banner-height,\s*0px\)\);~s', $siteStyles) === 1,
    'Pätička musí mať spodné odsadenie zväčšené o --cookie-banner-height, inak posledné odkazy nejde vyniesť nad banner'
);
expectTrue(
    preg_match('~setProperty\(\s*"--cookie-banner-height",~', $navigationScript) === 1
        && str_contains($navigationScript, 'removeProperty("--cookie-banner-height")'),
    'js/main.js musí výšku banneru nastaviť do --cookie-banner-height a po zatvorení banneru ju odstrániť'
);
expectTrue(
    preg_match('~cookieContainer\.appendChild\(banner\);\s*syncBannerOffset\(banner\);~', $navigationScript) === 1
        && str_contains($navigationScript, 'bannerResizeObserver.observe(banner)'),
    'Po vložení banneru musí js/main.js hneď zmerať jeho výšku a sledovať jej zmeny (zalomenie textu pri zmene okna)'
);
expectTrue(
    preg_match('~banner\.remove\(\);\s*\}\s*releaseBannerOffset\(\);~', $navigationScript) === 1,
    'closeCookieBanner musí po odstránení banneru uvoľniť --cookie-banner-height, inak pätička zostane s prázdnym odsadením'
);

// Obrys fokusu leží 2px mimo prvku (outline-offset), teda na pozadí stránky a
// nie na výplni tlačidla. Pravidlá :hover a :focus-visible pre .btn-primary a
// .btn-cookie-accept ho prefarbovali na farbu určenú pre výplň
// (--focus-on-primary): biela na bielom podklade vo svetlej a tmavomodrá na
// tmavom v tmavej téme, teda kontrast 1:1 až 1,26:1 (meranie z pixelov v
// Chrome; WCAG 2.2 SC 1.4.11 vyžaduje 3:1). Obrys preto smie určovať len
// spoločné pravidlo s --focus-color a jeho kontrast voči povrchom stránky sa
// tu počíta z tokenov.
function focusTestTokens(string $css, string $selector): array {
    $tokens = [];
    if (preg_match('~(?:^|\n)' . preg_quote($selector, '~') . '\s*\{([^}]*)\}~', $css, $block) === 1) {
        preg_match_all('~(--[a-z0-9-]+):\s*(#[0-9a-fA-F]{6})\s*;~', $block[1], $pairs, PREG_SET_ORDER);
        foreach ($pairs as $pair) {
            $tokens[$pair[1]] = strtolower($pair[2]);
        }
    }

    return $tokens;
}

function focusTestLuminance(string $hex): float {
    $luminance = 0.0;
    foreach ([1 => 0.2126, 3 => 0.7152, 5 => 0.0722] as $offset => $weight) {
        $channel = hexdec(substr($hex, $offset, 2)) / 255;
        $luminance += $weight * ($channel <= 0.03928 ? $channel / 12.92 : (($channel + 0.055) / 1.055) ** 2.4);
    }

    return $luminance;
}

function focusTestContrast(string $first, string $second): float {
    $firstLuminance = focusTestLuminance($first);
    $secondLuminance = focusTestLuminance($second);

    return (max($firstLuminance, $secondLuminance) + 0.05) / (min($firstLuminance, $secondLuminance) + 0.05);
}

foreach (['vo svetlej' => ':root', 'v tmavej' => '[data-theme="dark"]'] as $themeLabel => $themeSelector) {
    $themeTokens = focusTestTokens($siteStyles, $themeSelector);
    $ringPairs = [
        ['--focus-color', '--bg-body'],
        ['--focus-color', '--bg-surface'],
        ['--focus-color', '--bg-card'],
        ['--footer-text', '--footer-bg'],
    ];
    foreach ($ringPairs as [$ringToken, $surfaceToken]) {
        $ringRatio = isset($themeTokens[$ringToken], $themeTokens[$surfaceToken])
            ? focusTestContrast($themeTokens[$ringToken], $themeTokens[$surfaceToken])
            : 0.0;
        expectTrue(
            $ringRatio >= 3.0,
            'Obrys fokusu (' . $ringToken . ') musí mať ' . $themeLabel . ' téme kontrast aspoň 3:1 voči ' . $surfaceToken
                . ' (WCAG 2.2 SC 1.4.11), nameraný pomer: ' . number_format($ringRatio, 2, ',', '') . ':1'
        );
    }
}

$cssWithoutComments = (string) preg_replace('~/\*.*?\*/~s', '', $siteStyles);
expectTrue(
    preg_match(
        '~\.btn:focus-visible,[^{}]*\.btn-cookie-accept:focus-visible,[^{}]*\{[^{}]*outline:\s*3px solid var\(--focus-color\);[^{}]*outline-offset:\s*2px;~',
        $cssWithoutComments
    ) === 1,
    'Spoločné pravidlo :focus-visible musí pre .btn a .btn-cookie-accept určovať obrys 3px solid var(--focus-color) s odsadením 2px'
);
$buttonOutlineOverrides = [];
if (preg_match_all('~([^{}]+)\{([^{}]*)\}~', $cssWithoutComments, $cssRules, PREG_SET_ORDER) > 0) {
    foreach ($cssRules as $cssRule) {
        $isButtonRule = preg_match('~\.btn-(?:primary|cookie-accept)\b~', $cssRule[1]) === 1;
        $setsOutline = preg_match('~(?:^|[;\s])outline(?:-color)?\s*:~', $cssRule[2]) === 1;
        $isSharedRing = str_contains($cssRule[2], 'outline: 3px solid var(--focus-color);');
        if ($isButtonRule && $setsOutline && !$isSharedRing) {
            $buttonOutlineOverrides[] = trim(preg_replace('~\s+~', ' ', $cssRule[1]) ?? '');
        }
    }
}
expectSame(
    [],
    $buttonOutlineOverrides,
    '.btn-primary a .btn-cookie-accept nesmú mať vlastný obrys: farba výplne na pozadí stránky zanikne (nájdené: ' . implode('; ', $buttonOutlineOverrides) . ')'
);

// Tlač. Prehliadač štandardne netlačí pozadia, takže papier je biely a
// čitateľnosť drží len farba textu. Merané v Chrome (PDF z produkcie): tmavá
// téma tlačila text s kontrastom 1,26:1 až 2,36:1, pätička biely text na
// nevytlačenej fialovej (1:1), nadpis s gradientovou výplňou
// (-webkit-text-fill-color: transparent) a tlačidlá s farbou --on-primary sa
// nevytlačili vôbec, pevná navigácia sa opakovala na každej strane, prvky
// .reveal pod hornou hranou ostali s opacity 0 (JS ich odkrýva až pri posune)
// a vh v tlači znamená výšku strany, takže hero a .page-content zaberali celé
// strany (domovská stránka mala 12 strán A4). Tlačový blok preto musí
// vynútiť svetlú schému, čierny text bez pozadí, viditeľné prvky .reveal,
// skryť pevné a ovládacie prvky a vynulovať výšky odvodené z vh.
function printTestBody(string $css): string {
    $body = '';
    $offset = 0;
    $length = strlen($css);
    while (($start = strpos($css, '@media print', $offset)) !== false) {
        $open = strpos($css, '{', $start);
        if ($open === false) {
            break;
        }
        $depth = 0;
        for ($position = $open; $position < $length; $position++) {
            if ($css[$position] === '{') {
                $depth++;
            } elseif ($css[$position] === '}') {
                $depth--;
                if ($depth === 0) {
                    break;
                }
            }
        }
        $body .= substr($css, $open + 1, $position - $open - 1) . "\n";
        $offset = $position + 1;
    }

    return $body;
}

$printCss = printTestBody($cssWithoutComments);
expectTrue(
    preg_match(
        '~:root,\s*\[data-theme="dark"\]\s*\{[^{}]*color-scheme:\s*light;[^{}]*--navbar-height:\s*0px\s*!important;[^{}]*--cookie-banner-height:\s*0px\s*!important;~',
        $printCss
    ) === 1,
    'Tlačový blok musí v oboch témach vynútiť color-scheme: light a vynulovať --navbar-height aj --cookie-banner-height s !important (JS ich nastavuje inline)'
);
expectTrue(
    preg_match('~setProperty\(\s*"--navbar-height",~', $navigationScript) === 1,
    'js/main.js musí --navbar-height nastavovať inline: tlačové pravidlo ju preto prebíja cez !important, bez neho by sa v tlači zachovala výška navigácie'
);
expectTrue(
    preg_match(
        '~\*,\s*\*::before,\s*\*::after\s*\{[^{}]*background:\s*transparent\s*!important;[^{}]*color:\s*#000\s*!important;[^{}]*-webkit-text-fill-color:\s*currentcolor\s*!important;~',
        $printCss
    ) === 1,
    'Tlačový blok musí mať všeobecné pravidlo: priehľadné pozadie, čierny text a -webkit-text-fill-color: currentcolor, všetko s !important (inak sa v tmavej téme tlačí takmer biely text a gradientový nadpis zmizne)'
);
expectTrue(
    preg_match('~\.reveal\s*\{[^{}]*opacity:\s*1\s*!important;[^{}]*transform:\s*none\s*!important;~', $printCss) === 1,
    'Tlačový blok musí prvky .reveal vynútiť viditeľné (opacity: 1 !important): bez posunu stránky ostáva obsah pod prvým výrezom priehľadný'
);
expectTrue(
    preg_match('~\.hero,\s*\.page-content\s*\{[^{}]*min-height:\s*0;~', $printCss) === 1,
    'Tlačový blok musí vynulovať min-height pre .hero a .page-content: vh sa v tlači rovná výške strany a každá sekcia by zaberala celú stranu'
);
expectTrue(
    preg_match('~main a\[href\^="http"\]::after\s*\{[^{}]*content:\s*" \(" attr\(href\) "\)";~', $printCss) === 1,
    'Tlačový blok musí za externé odkazy v hlavnom obsahu vypísať ich adresu, inak z papiera nejde odkaz nasledovať'
);
$printHidden = [];
if (preg_match_all('~([^{}]+)\{([^{}]*)\}~', $printCss, $printRules, PREG_SET_ORDER) > 0) {
    foreach ($printRules as $printRule) {
        if (preg_match('~display:\s*none\s*!important~', $printRule[2]) === 1) {
            foreach (explode(',', $printRule[1]) as $printSelector) {
                $printHidden[] = trim($printSelector);
            }
        }
    }
}
foreach (['.navbar', '#cookie-consent-container', '.cookie-banner', '.theme-toggle-btn', '.social-links', '.footer-meta', '.hero-buttons', '.contact-form', '.newsletter-form'] as $printControl) {
    expectTrue(
        in_array($printControl, $printHidden, true),
        'Tlačový blok musí skryť ' . $printControl . ' (display: none !important): pevné alebo ovládacie prvky sa na papieri opakujú alebo sú nepoužiteľné'
    );
}

// Swatch Internet Time: stotiny sa orezávajú nadol. Zaokrúhlenie by na konci
// dňa zobrazilo neplatné @1000.00 (beaty bežia od 0.00 po 999.99).
expectSame('@41.66', appSwatchBeat(0), 'appSwatchBeat musí orezávať stotiny nadol');
expectSame('@999.98', appSwatchBeat(82799), 'Posledná sekunda BMT dňa nesmie byť @1000.00');
expectSame('@0.00', appSwatchBeat(82800), 'Polnoc BMT musí byť @0.00');
expectSame('@999.98', appSwatchBeat(-3601), 'appSwatchBeat musí zvládnuť aj záporný unix čas');
$beatClockJs = (string) file_get_contents(dirname(__DIR__) . '/js/main.js');
expectTrue(
    str_contains($beatClockJs, 'beatClock.textContent !== beat')
        && str_contains($beatClockJs, 'window.clearInterval(beatTimer)')
        && str_contains($beatClockJs, '"visibilitychange"'),
    'Hodiny @beat musia zapisovať len zmenu a v skrytej karte stáť (Beh #123)'
);
expectTrue(
    str_contains($navigationScript, '/ 864) / 100'),
    'js/main.js musí beat orezávať nadol rovnakou aritmetikou ako appSwatchBeat'
);
expectTrue(
    !str_contains($navigationScript, '/ 86400).toFixed'),
    'js/main.js nesmie beat zaokrúhľovať cez toFixed nad surovou hodnotou'
);
$footerTemplate = (string) file_get_contents(dirname(__DIR__) . '/footer.php');
expectTrue(
    str_contains($headerTemplate, 'appSwatchBeat(') && str_contains($footerTemplate, 'appSwatchBeat('),
    'Hlavička aj pätička musia beat počítať cez spoločný appSwatchBeat'
);

// Vek v hlavičke: title + skrytý popis dávajú číslam kontext (aj pre čítačky)
// a na úzkych obrazovkách sa beat a presný vek skryjú, aby sa lišta zmestila
// do 320 px (prvky majú white-space: nowrap a pretiekli by mimo viewport).
expectTrue(
    str_contains($headerTemplate, '<span class="visually-hidden"><?= te(\'common.age_title\') ?>')
        && str_contains($headerTemplate, 'title="<?= te(\'common.age_title\') ?>"'),
    'Vek v hlavičke musí mať prístupný popis common.age_title'
);
expectTrue(
    preg_match('~@media \(max-width: 480px\)\s*\{\s*\.nav-beat\s*\{\s*display:\s*none;~s', $siteStyles) === 1,
    'Beat v hlavičke sa musí skryť na obrazovkách do 480 px'
);
expectTrue(
    preg_match('~@media \(max-width: 400px\)\s*\{\s*\.nav-age-exact\s*\{\s*display:\s*none;~s', $siteStyles) === 1,
    'Presný vek v hlavičke sa musí skryť na obrazovkách do 400 px'
);

// deploy_info.php je interný súbor: generátory mu musia vkladať guard proti
// priamemu spusteniu, .htaccess ho musí blokovať a smoke check to overuje.
$deployWorkflow = (string) file_get_contents(dirname(__DIR__) . '/.github/workflows/deploy.yml');
$deployScript = (string) file_get_contents(dirname(__DIR__) . '/hooks/deploy.sh');
$htaccessRules = (string) file_get_contents(dirname(__DIR__) . '/.htaccess');
foreach ([['deploy.yml', $deployWorkflow], ['hooks/deploy.sh', $deployScript]] as [$generatorName, $generatorSource]) {
    expectTrue(
        str_contains($generatorSource, "preg_match('~(?:^|/)deploy_info\\.php(?:/|\$)~i'")
            && str_contains($generatorSource, "exit('Prístup odmietnutý.');"),
        "{$generatorName} musí do deploy_info.php vkladať guard proti priamemu spusteniu"
    );
    expectTrue(
        str_contains($generatorSource, "tr -cd 'A-Za-z0-9._/-'"),
        "{$generatorName} musí sanitizovať názov vetvy pred vložením do PHP reťazca"
    );
}
expectTrue(
    preg_match('~<FilesMatch "[^"]*\|deploy_info\|[^"]*"~', $htaccessRules) === 1,
    '.htaccess musí blokovať priamy prístup na deploy_info.php'
);
expectTrue(
    preg_match('~RewriteRule \^\(privacy\|terms\)/\?\$ /\$1\.php \[R=301,L,NE\]~', $htaccessRules) === 1,
    '.htaccess musí 301-presmerovať aliasy /privacy a /terms na .php'
);
expectTrue(
    preg_match('~RewriteRule \^weblogo\(\?:/\.\*\)\?\$ / \[R=301,L,NE\]~', $htaccessRules) === 1,
    '.htaccess musí 301-presmerovať starý weblogo fallback na koreň'
);
expectTrue(
    preg_match('~RewriteRule \^portfolio\(\?:/\.\*\)\?\$ - \[F,L\]~', $htaccessRules) === 1,
    '.htaccess musí zakázať náhodne nasadený adresár portfolio/'
);
expectTrue(
    preg_match('~RewriteRule \^\([^)]*\|content\|[^)]*\)\(/\\.\\*\)\\?\$ - \[F,L\]~', $htaccessRules) === 1,
    '.htaccess musí zakázať priamy prístup na interný adresár content/'
);
expectTrue(
    preg_match('~<FilesMatch "[^"]*\|txt\)\$"~', $htaccessRules) === 1,
    '.htaccess musí blokovať priamy prístup na .txt súbory'
);
expectTrue(
    str_contains($htaccessRules, 'Header always set Cross-Origin-Resource-Policy "same-origin"'),
    '.htaccess musí posielať CORP aj na statické súbory, nielen PHP odpovede'
);
expectTrue(
    str_contains($htaccessRules, '<Files "robots.txt">')
        && str_contains($htaccessRules, 'Require all granted'),
    'robots.txt musí zostať verejne dostupný napriek zákazu .txt'
);
expectTrue(
    str_contains($deployWorkflow, '"/deploy_info.php"'),
    'Smoke check po nasadení musí overiť nedostupnosť deploy_info.php'
);
expectTrue(
    str_contains($deployWorkflow, '"/content/"'),
    'Smoke check po nasadení musí overiť nedostupnosť adresára content/'
);
// Sieťová politika cloudového prostredia nočnej rutiny `polascin.net` blokuje
// (CONNECT → 403), takže hlavičky z nej overiť nemožno. Kontrolu preto robí
// smoke check v deploy workflowe, ktorý na produkciu dosiahne (Beh #24).
foreach (
    [
        'strict-transport-security',
        'x-content-type-options',
        'x-frame-options',
        'referrer-policy',
        'permissions-policy',
        'cross-origin-opener-policy',
        'cross-origin-resource-policy',
        'x-permitted-cross-domain-policies',
        'content-security-policy',
        'tdm-reservation',
        'x-robots-tag',
    ] as $smokeHeader
) {
    // Od Behu #49 sa nasadzuje lokálne, preto hlavičky stráži aj hooks/deploy.sh.
    foreach (['deploy.yml' => $deployWorkflow, 'hooks/deploy.sh' => $deployScript] as $smokeName => $smokeSource) {
        expectTrue(
            str_contains($smokeSource, '"' . $smokeHeader . '"'),
            'Smoke check v ' . $smokeName . ' musí overiť hlavičku ' . $smokeHeader
        );
    }
}
foreach (['deploy.yml' => $deployWorkflow, 'hooks/deploy.sh' => $deployScript] as $smokeName => $smokeSource) {
    expectTrue(
        str_contains($smokeSource, 'CSP na produkcii neobsahuje nonce-'),
        'Smoke check v ' . $smokeName . ' musí overiť, že CSP na produkcii nesie nonce'
    );
}
expectTrue(
    str_contains($deployScript, "CSP na produkcii povoľuje 'unsafe-inline'"),
    "Smoke check v hooks/deploy.sh musí odmietnuť CSP s 'unsafe-inline'"
);
expectTrue(
    str_contains($deployScript, 'obsahuje atribút style=')
        && str_contains($deployScript, '/neexistujuca-stranka-smoke/')
        && str_contains($deployScript, '*charset=utf-8*')
        && str_contains($deployScript, '/.well-known/security.txt'),
    'Smoke check v hooks/deploy.sh musí overiť style="", vlastnú 404 v UTF-8 a security.txt (Beh #121)'
);
// Bod 5 sekcie „Dokončenie“ v `.doaudit.md` vymenúva kľúčové URL; keďže ich
// nočná rutina overiť nemôže, musia byť v smoke checku (Beh #24).
foreach (['"/"', '"/articles.php"', '"/library.php"', '"/contact.php"', '"/newsletter.php"', '"/sitemap.php"', '"/login.php"', '"/privacy.php"', '"/terms.php"'] as $smokeUrl) {
    expectTrue(
        str_contains($deployWorkflow, $smokeUrl),
        'Smoke check po nasadení musí overiť URL ' . trim($smokeUrl, '"')
    );
}
$robotsTxt = (string) file_get_contents(dirname(__DIR__) . '/robots.txt');
expectTrue(
    str_contains($robotsTxt, 'Disallow: /portfolio/'),
    'robots.txt musí zakazovať crawlovanie adresára portfolio/'
);
expectTrue(
    str_contains($robotsTxt, 'Disallow: /content/'),
    'robots.txt musí zakazovať crawlovanie interného adresára content/'
);

// `robots.txt` vymenúva administrátorské stránky po jednej a zoznam sa pri
// pribudnutí `admin_users.php` (Beh #23) neaktualizoval. Všimol si to až
// Beh #25. Indexovaná nebola, lebo `Disallow: /admin` ju pokryl prefixom,
// ale stránka nazvaná inak by takto prepadla bez povšimnutia. Kontrola preto
// nevychádza z názvu súboru, ale z toho, ktoré stránky žiadajú `requireAdmin()`,
// a overuje skutočnú sémantiku robots.txt, teda zhodu prefixu.
// Pravidlá sa berú výhradne zo skupiny `User-agent: *`. Skupiny pre scrapery
// a AI crawlery majú `Disallow: /`, takže zbieranie všetkých riadkov naraz by
// kontrolu urobilo vždy zelenou.
$robotsDisallowedPaths = [];
$robotsInWildcardGroup = false;
foreach (preg_split('~\r?\n~', $robotsTxt) ?: [] as $robotsLine) {
    if (preg_match('~^\s*User-agent:\s*(\S+)~i', $robotsLine, $robotsAgentMatch) === 1) {
        $robotsInWildcardGroup = $robotsAgentMatch[1] === '*';
        continue;
    }
    if ($robotsInWildcardGroup && preg_match('~^\s*Disallow:\s*(\S+)~i', $robotsLine, $robotsMatch) === 1) {
        $robotsDisallowedPaths[] = $robotsMatch[1];
    }
}
expectTrue($robotsDisallowedPaths !== [], 'Skupina User-agent: * v robots.txt musí obsahovať pravidlá Disallow');
expectTrue(
    in_array('/library_file.php', $robotsDisallowedPaths, true),
    'robots.txt musí zakazovať priame sťahovanie knižnice crawlermi'
);
$uncoveredAdminPages = [];
foreach (glob(dirname(__DIR__) . '/*.php') ?: [] as $rootPagePath) {
    $rootPageSource = (string) file_get_contents($rootPagePath);
    if (!str_contains($rootPageSource, 'requireAdmin()')) {
        continue;
    }
    $rootPageUrl = '/' . basename($rootPagePath);
    foreach ($robotsDisallowedPaths as $disallowedPath) {
        if (str_starts_with($rootPageUrl, $disallowedPath)) {
            continue 2;
        }
    }
    $uncoveredAdminPages[] = basename($rootPagePath);
}
expectSame(
    [],
    $uncoveredAdminPages,
    'robots.txt musí zakazovať každú stránku, ktorá vyžaduje requireAdmin()'
);
// Interné PHP z <FilesMatch> v .htaccess majú byť aj v robots.txt (Beh #93).
$htaccessDeniedPhp = [];
if (
    preg_match(
        '~<FilesMatch "\^\(([^"]+)\)\\\\\.php\$">\s*\r?\n\s*Require all denied~',
        $htaccessRules,
        $htaccessDeniedMatch
    ) === 1
) {
    foreach (explode('|', $htaccessDeniedMatch[1]) as $deniedPhpBase) {
        $htaccessDeniedPhp[] = '/' . $deniedPhpBase . '.php';
    }
}
expectTrue($htaccessDeniedPhp !== [], '.htaccess musí obsahovať FilesMatch so zoznamom interných PHP');
$uncoveredDeniedPhp = [];
foreach ($htaccessDeniedPhp as $deniedPhpPath) {
    if (!in_array($deniedPhpPath, $robotsDisallowedPaths, true)) {
        $uncoveredDeniedPhp[] = $deniedPhpPath;
    }
}
expectSame(
    [],
    $uncoveredDeniedPhp,
    'robots.txt musí zakazovať každé interné PHP zo .htaccess FilesMatch (Beh #93)'
);
$gitignoreRules = (string) file_get_contents(dirname(__DIR__) . '/.gitignore');
$deployIgnoreRules = (string) file_get_contents(dirname(__DIR__) . '/.deployignore');
expectTrue(
    preg_match('~(^|\r?\n)portfolio/(\r?\n|$)~', $gitignoreRules) === 1,
    '.gitignore musí vylúčiť nested adresár portfolio/'
);
expectTrue(
    preg_match('~(^|\r?\n)\.DS_Store(\r?\n|$)~', $gitignoreRules) === 1,
    '.gitignore musí vylúčiť .DS_Store'
);
$websupportSsh = (string) file_get_contents(dirname(__DIR__) . '/hooks/ops/websupport-ssh.sh');
expectTrue(
    str_contains($websupportSsh, 'StrictHostKeyChecking=yes')
        && str_contains($websupportSsh, '-4')
        && str_contains($websupportSsh, 'HostName="$ip"')
        && str_contains($websupportSsh, 'ssh -n')
        && !str_contains($websupportSsh, 'StrictHostKeyChecking=no')
        && !str_contains($websupportSsh, 'ssh-keygen')
        && !str_contains($websupportSsh, 'UserKnownHostsFile=/dev/null'),
    'websupport-ssh.sh skúša IPv4 a nevypína kontrolu host kľúča'
);
$browserAuditPackage = json_decode((string) file_get_contents(dirname(__DIR__) . '/scripts/browser-audit/package.json'), true);
$browserAuditLock = json_decode((string) file_get_contents(dirname(__DIR__) . '/scripts/browser-audit/package-lock.json'), true);
expectSame(
    '^8.23.0',
    $browserAuditPackage['overrides']['ws'] ?? '',
    'browser-audit musí držať ws aspoň na opravenej rade 8.23'
);
expectTrue(
    version_compare((string) ($browserAuditLock['packages']['node_modules/ws']['version'] ?? '0'), '8.23.0', '>='),
    'package-lock browser-audit nesmie vrátiť ws pod 8.23.0'
);
expectTrue(
    preg_match('~(^|\r?\n)portfolio(\r?\n|$)~', $deployIgnoreRules) === 1,
    '.deployignore musí vylúčiť portfolio z nasadenia'
);

// Lokálne konfigurácie editorov a nástrojov nesmú skončiť vo verejnom web roote.
foreach (['.vscode', '.claude', '.codex', '.trunk', '.cursor', '.idea', '.agents'] as $localToolDir) {
    expectTrue(
        preg_match('~(^|\r?\n)' . preg_quote($localToolDir, '~') . '(\r?\n|$)~', $deployIgnoreRules) === 1,
        ".deployignore musí vylúčiť {$localToolDir} z nasadenia"
    );
}

// Súbory, ktoré sa kedysi nasadili, musia deploy skripty aj aktívne zmazať:
// rsync --exclude ich na cieli pred --delete chráni, sám ich nezmaže.
$deployShSource = (string) file_get_contents(dirname(__DIR__) . '/hooks/deploy.sh');
foreach (['deploy.yml' => $deployWorkflow, 'hooks/deploy.sh' => $deployShSource] as $cleanupName => $cleanupSource) {
    expectTrue(
        str_contains($cleanupSource, '.cursor/rules/*.mdc'),
        "{$cleanupName} musí zmazať už nasadené .cursor/rules/*.mdc z web rootu"
    );
}

// Prístupnosť: prepínač jazyka (summary) zdieľa fokusový prstenec stránky,
// formulárové polia majú viditeľný prstenec namiesto outline: none a odkazy
// v súvislom texte sú podčiarknuté, nie odlíšené iba farbou (WCAG 1.4.1).
expectTrue(
    str_contains($siteStyles, 'summary:focus-visible'),
    'Prepínač jazyka (summary) musí mať rovnaký fokusový prstenec ako ostatné prvky'
);
expectTrue(
    preg_match('~\.form-group select:focus\s*\{[^}]*outline:\s*3px solid~s', $siteStyles) === 1,
    'Formulárové polia musia mať pri fokuse viditeľný prstenec'
);
expectTrue(
    preg_match('~main p a:not\(\.btn\),\s*\.article-body a\s*\{[^}]*text-decoration:\s*underline~s', $siteStyles) === 1,
    'Odkazy v súvislom texte musia byť podčiarknuté, nie odlíšené len farbou'
);

// Transplantácia môže mať u vhodných pacientov lepšie výsledky než dlhodobá
// dialýza, no nie je univerzálne „najlepšou liečbou“ pre každého.
expectTrue(
    !str_contains((string) $skCatalogue['home.transplant_text'], 'Najlepšia liečba'),
    'Slovenský text o transplantácii nesmie obsahovať absolútne tvrdenie'
);
$enCatalogue = require dirname(__DIR__) . '/lang/en.php';
expectTrue(
    !str_contains(strtolower((string) $enCatalogue['home.transplant_text']), 'best treatment'),
    'Anglický text o transplantácii nesmie obsahovať absolútne tvrdenie'
);
expectTrue(
    !str_contains(strtolower($legacyFallback), 'best treatment'),
    'Starší fallback nesmie obsahovať absolútne tvrdenie o transplantácii'
);

// Arenibus je nefrologický informačný systém, nie dopravný projekt. Portfólio
// odkazuje na jeho oficiálnu projektovú stránku; verejné demo je dostupné až
// odtiaľ spolu s aktuálnymi informáciami o stave vývoja.
foreach (array_keys(appLanguages()) as $arenibusLang) {
    $arenibusCatalogue = require dirname(__DIR__) . '/lang/' . $arenibusLang . '.php';
    $arenibusDescription = (string) ($arenibusCatalogue['home.project_arenibus_text'] ?? '');
    expectTrue(
        str_contains($arenibusDescription, '.NET') && str_contains($arenibusDescription, 'MVP'),
        "Katalóg {$arenibusLang} musí opisovať technológiu a stav Arenibusu"
    );
}
expectSame(
    2,
    substr_count($homeTemplate, 'https://arenibus.polascin.net/'),
    'Dynamická stránka musí odkazovať na oficiálnu stránku Arenibusu'
);
expectTrue(
    !str_contains($homeTemplate, 'https://demo.arenibus.com/')
        && !str_contains($homeTemplate, 'Arenibus Demo')
        && !str_contains($homeTemplate, 'fa-bus'),
    'Dynamická stránka nesmie prezentovať Arenibus ako dopravné demo'
);
expectSame(
    2,
    substr_count($staticFallback, 'https://arenibus.polascin.net/'),
    'Statický fallback musí odkazovať na oficiálnu stránku Arenibusu'
);
expectTrue(
    !str_contains($staticFallback, 'https://demo.arenibus.com/')
        && !str_contains($staticFallback, 'Arenibus Demo')
        && !str_contains($staticFallback, 'podujatiach a doprave')
        && !str_contains($staticFallback, 'fa-bus'),
    'Statický fallback nesmie prezentovať Arenibus ako dopravné demo'
);

// Odkazy na dialyzačné informácie vedú na konkrétnu stránku pracoviska v
// Bratislave a na aktuálny zoznam stredísk IMPAX. Názvy sa prekladajú, cieľové
// slovenské stránky však zostávajú vo všetkých jazykových verziách rovnaké.
$dialysisLinks = [
    'https://nefro.polascin.net/dialyza-bratislava.php',
    'https://www.impax.sk/dialyzacne-strediska/',
];
foreach ($dialysisLinks as $dialysisLink) {
    expectSame(1, substr_count($homeTemplate, $dialysisLink), "Dynamická stránka musí obsahovať odkaz {$dialysisLink}");
    expectSame(1, substr_count($staticFallback, $dialysisLink), "Statický fallback musí obsahovať odkaz {$dialysisLink}");
    expectSame(1, substr_count($legacyFallback, $dialysisLink), "Starší fallback musí obsahovať odkaz {$dialysisLink}");
}
foreach (array_keys(appLanguages()) as $dialysisLinkLang) {
    $dialysisLinkCatalogue = require dirname(__DIR__) . '/lang/' . $dialysisLinkLang . '.php';
    expectTrue(
        !empty($dialysisLinkCatalogue['home.link_dialysis_bratislava'])
            && !empty($dialysisLinkCatalogue['home.link_impax_centres']),
        "Katalóg {$dialysisLinkLang} musí pomenovať oba dialyzačné odkazy"
    );
}

// Predávané publikácie: katalóg z 2026-12-27 (nefro.polascin.net/publikacie.php
// a profil polascin.gumroad.com, pole products v Inertia JSON). Pri audite sa
// zoznam porovná so živou ponukou a pri zmene sa aktualizuje tu aj na stránke
// (viď .audit.md, sekcia 7). Kontrola hľadá celý href, lebo kratší permalink
// je prefixom dlhšieho (sk-nefro-baza-1 vs -en, -de, -it a -kompendium).
// Talianske kompendium má na Gumroade slug compendio, nie kompendium.
// Pole permalink na Gumroade je pri knihách SK Nefro krátky kód.
// Verejná adresa je url bez query a krátky kód na ňu len presmeruje (Beh #127).
// Prvá stránka profilu nemusí obsahovať všetky produkty: keď je total väčšie
// než počet položiek, zvyšok vráti GET /products/search (Beh #130).
$soldPublicationLinks = [
    'https://nefro.polascin.net/publikacia.php?slug=sk-nefro-baza-1',
    'https://polascin.gumroad.com/l/sk-nefro-baza-1',
    'https://nefro.polascin.net/publikacia.php?slug=sk-nefro-baza-1-en',
    'https://polascin.gumroad.com/l/sk-nefro-baza-1-en',
    'https://nefro.polascin.net/publikacia.php?slug=sk-nefro-baza-1-kompendium',
    'https://polascin.gumroad.com/l/sk-nefro-baza-1-kompendium',
    'https://nefro.polascin.net/publikacia.php?slug=sk-nefro-baza-1-kompendium-en',
    'https://polascin.gumroad.com/l/sk-nefro-baza-1-kompendium-en',
    'https://nefro.polascin.net/publikacia.php?slug=sk-nefro-baza-1-de',
    'https://polascin.gumroad.com/l/sk-nefro-baza-1-de',
    'https://nefro.polascin.net/publikacia.php?slug=sk-nefro-baza-1-kompendium-de',
    'https://polascin.gumroad.com/l/sk-nefro-baza-1-kompendium-de',
    'https://nefro.polascin.net/publikacia.php?slug=sk-nefro-baza-1-it',
    'https://polascin.gumroad.com/l/sk-nefro-baza-1-it',
    'https://nefro.polascin.net/publikacia.php?slug=sk-nefro-baza-1-kompendium-it',
    'https://polascin.gumroad.com/l/sk-nefro-baza-1-compendio-it',
    'https://nefro.polascin.net/publikacia.php?slug=marza-z-krvi',
    'https://polascin.gumroad.com/l/marza-z-krvi',
    'https://polascin.gumroad.com/l/sk-nefro-belegt-wahrscheinlich-offen-de',
    'https://polascin.gumroad.com/l/sk-nefro-dimostrato-probabile-aperto-it',
    'https://polascin.gumroad.com/l/hcilux',
    'https://polascin.gumroad.com/l/veszhk',
];
sort($soldPublicationLinks);
foreach (['index.php' => $homeTemplate, 'index.html' => $staticFallback, 'weblogo/index.html' => $legacyFallback] as $catalogPage => $catalogSource) {
    $sectionId = $catalogPage === 'weblogo/index.html' ? 'products' : 'publications';
    preg_match('~<section\b[^>]*\bid="' . $sectionId . '"[^>]*>(.*?)</section>~s', $catalogSource, $catalogSection);
    preg_match_all('~\bhref="(https://(?:nefro\.polascin\.net/publikacia\.php\?|polascin\.gumroad\.com/l/)[^"]+)"~', $catalogSection[1] ?? '', $catalogLinks);
    $actualPublicationLinks = $catalogLinks[1];
    sort($actualPublicationLinks);
    foreach ($soldPublicationLinks as $soldPublicationLink) {
        expectTrue(in_array($soldPublicationLink, $actualPublicationLinks, true), "{$catalogPage} musí v katalógu obsahovať {$soldPublicationLink}");
    }
    expectSame($soldPublicationLinks, $actualPublicationLinks, "{$catalogPage} musí mať v sekcii predávaných publikácií presný zoznam predajných odkazov");
}
// Sekcia Marža z krvi vedie priamo na produkt, nie na koreň obchodu.
$marzaGumroadHref = 'href="https://polascin.gumroad.com/l/marza-z-krvi"';
foreach (['index.php' => $homeTemplate, 'index.html' => $staticFallback] as $catalogPage => $catalogSource) {
    $beforeCatalog = explode('<section id="publications"', $catalogSource, 2)[0];
    expectSame(1, substr_count($beforeCatalog, $marzaGumroadHref), "{$catalogPage} musí zachovať priamy odkaz na Maržu z krvi pred katalógom");
}
foreach (array_keys(appLanguages()) as $catalogLang) {
    $catalogMessages = require dirname(__DIR__) . '/lang/' . $catalogLang . '.php';
    expectSame('Marža z krvi (Gumroad)', $catalogMessages['home.link_pub_gumroad_marza'] ?? '', "Katalóg {$catalogLang} musí pomenovať titul a predajňu");
    expectTrue(str_contains($catalogMessages['home.project_gumroad_text'] ?? '', 'Marža z krvi'), "Opis Gumroadu v jazyku {$catalogLang} musí uviesť Maržu z krvi");
    expectTrue(
        str_contains($catalogMessages['home.project_gumroad_text'] ?? '', 'Dimostrato, probabile, aperto'),
        "Opis Gumroadu v jazyku {$catalogLang} musí uviesť taliansky titul o miere dôkazu"
    );
    $ebookLabel = $catalogMessages['home.marza_martinus_ebook'] ?? '';
    $printLabel = $catalogMessages['home.marza_martinus_print'] ?? '';
    expectTrue(str_contains($ebookLabel, 'Martinus') && str_contains($printLabel, 'Martinus') && $ebookLabel !== $printLabel, "Odkazy Martinusu musia v jazyku {$catalogLang} rozlíšiť vydania");
}
expectTrue(
    str_contains($staticFallback, 'Dimostrato, probabile, aperto'),
    'Statický fallback musí v opise Gumroadu uviesť taliansky titul o miere dôkazu'
);
// Kex reset hostingu prerušil 2026-10-29 čistenie po nasadení; idempotentné
// kroky sa preto opakujú cez ssh_idempotent.
foreach (
    [
        'ssh_idempotent "test -d',
        "ssh_idempotent \\\n\t\t\"flock -w 900",
        "Odstraňujem staré súbory určené iba pre repozitár...\"\nssh_idempotent",
    ] as $sshRetryNeedle
) {
    expectTrue(
        str_contains($deployScript, $sshRetryNeedle),
        'hooks/deploy.sh musí opakovať idempotentný SSH krok: ' . strtok($sshRetryNeedle, "\n")
    );
}
// Poškodený deploy_info.php nesmie zhodiť pätičku a nesmie sa nasadiť.
$footerSource = (string) file_get_contents(dirname(__DIR__) . '/footer.php');
expectTrue(
    (bool) preg_match('~try \{\s*require_once \$deployInfoFile;\s*\} catch \(ParseError~', $footerSource),
    'footer.php musí zachytiť ParseError z deploy_info.php'
);
expectTrue(
    str_contains($deployScript, 'php -l deploy_info.php'),
    'hooks/deploy.sh musí pred nasadením overiť syntax deploy_info.php'
);
$externalLinkFiles = ['index.html', 'privacy.html', 'terms.html', 'weblogo/index.html', 'weblogo/privacy.html', 'weblogo/terms.html'];
foreach ($externalLinkFiles as $externalLinkFile) {
    $externalLinkHtml = (string) file_get_contents(dirname(__DIR__) . '/' . $externalLinkFile);
    preg_match_all('~<a\b(?=[^>]*target="_blank")(?![^>]*rel="noopener noreferrer")[^>]*>~s', $externalLinkHtml, $unsafeBlankLinks);
    expectSame([], $unsafeBlankLinks[0], "{$externalLinkFile} nesmie otvárať novú kartu bez ochrany opener/referrer");
}
expectTrue(
    !str_contains($homeTemplate, '_gl=')
        && !str_contains($staticFallback, '_gl=')
        && !str_contains($legacyFallback, '_gl='),
    'Odkazy na predávané publikácie nesmú niesť sledovací parameter _gl'
);
$soldPublicationKeys = [
    'home.publications_heading',
    'home.publications_intro',
    'home.link_pub_nefro_baza',
    'home.link_pub_gumroad_baza',
    'home.link_pub_nefro_baza_en',
    'home.link_pub_gumroad_baza_en',
    'home.link_pub_nefro_kompendium',
    'home.link_pub_gumroad_kompendium',
    'home.link_pub_nefro_kompendium_en',
    'home.link_pub_gumroad_kompendium_en',
    'home.link_pub_nefro_baza_de',
    'home.link_pub_gumroad_baza_de',
    'home.link_pub_nefro_kompendium_de',
    'home.link_pub_gumroad_kompendium_de',
    'home.link_pub_nefro_baza_it',
    'home.link_pub_gumroad_baza_it',
    'home.link_pub_nefro_kompendium_it',
    'home.link_pub_gumroad_kompendium_it',
    'home.link_pub_nefro_marza',
    'home.link_pub_gumroad_marza',
    'home.link_pub_evidence_de',
    'home.link_pub_evidence_it',
    'home.link_pub_medicinsky_post',
    'home.link_pub_medical_fasting',
];
foreach (array_keys(appLanguages()) as $soldPublicationLang) {
    $soldPublicationCatalogue = require dirname(__DIR__) . '/lang/' . $soldPublicationLang . '.php';
    $missingPublicationKeys = [];
    foreach ($soldPublicationKeys as $soldPublicationKey) {
        if (!isset($soldPublicationCatalogue[$soldPublicationKey]) || trim((string) $soldPublicationCatalogue[$soldPublicationKey]) === '') {
            $missingPublicationKeys[] = $soldPublicationKey;
        }
    }
    expectSame([], $missingPublicationKeys, "Katalóg {$soldPublicationLang} musí pomenovať predávané publikácie");
}

// Profilové bloky môžu byť upravené cez administráciu. Migračný UPDATE preto
// smie nahradiť iba presne známu starú predvolenú hodnotu, nie ľubovoľný obsah
// s rovnakým kľúčom a jazykom.
$setupScript = (string) file_get_contents(dirname(__DIR__) . '/setup_db.php');
expectTrue(
    str_contains($setupScript, "'2026072902_profile_copy'"),
    'Setup musí obsahovať verziovanú migráciu profilových textov'
);
expectTrue(
    str_contains($setupScript, 'AND BINARY content = BINARY :old_content'),
    'Migrácia profilových textov musí chrániť vlastný redakčný obsah binárne presným porovnaním'
);
expectTrue(
    str_contains($setupScript, 'SET content = :new_content'),
    'Migrácia profilových textov musí používať oddelenú novú hodnotu'
);
expectTrue(
    str_contains($setupScript, '$pdo->beginTransaction()')
        && str_contains($setupScript, '$pdo->rollBack()'),
    'Migrácia profilových textov musí byť transakčná'
);

// Katalógy smú obsahovať iba latinku a cyriliku. Zachytáva to znak, ktorý sa do
// prekladu dostane omylom: pri ukrajinčine takto prešli dva čínske znaky (Beh #6).
foreach (array_keys(appLanguages()) as $scriptLang) {
    $scriptCatalogue = require dirname(__DIR__) . '/lang/' . $scriptLang . '.php';
    $foreignScript = [];
    foreach ($scriptCatalogue as $scriptKey => $scriptValue) {
        if (preg_match('~[^\p{Latin}\p{Cyrillic}\p{Common}\p{Inherited}]~u', (string) $scriptValue) === 1) {
            $foreignScript[] = $scriptKey;
        }
    }
    expectSame([], $foreignScript, "Katalóg {$scriptLang} obsahuje znak z cudzieho písma");
}

// Interné súbory nesmú byť spustiteľné priamo cez web. Produkcia beží na
// OpenResty, ktorý `.htaccess` ignoruje, takže guard v PHP je jediná ochrana.
foreach (array_keys(appLanguages()) as $guardedLang) {
    $catalogueSource = (string) file_get_contents(dirname(__DIR__) . '/lang/' . $guardedLang . '.php');
    expectTrue(
        str_contains($catalogueSource, 'http_response_code(403)'),
        "Katalóg {$guardedLang} musí odmietnuť priame spustenie"
    );
}
foreach (['i18n.php', 'lang_switcher.php'] as $guardedFile) {
    $guardedSource = (string) file_get_contents(dirname(__DIR__) . '/' . $guardedFile);
    expectTrue(
        str_contains($guardedSource, 'require_once __DIR__ . \'/guard.php\'')
            && str_contains($guardedSource, 'guardInternalAccess(__FILE__)'),
        "{$guardedFile} musí použiť guard.php na ochranu pred priamym spustením"
    );
}

// Seedy článkov sa na server nasadzujú (`setup_db.php` ich tam potrebuje),
// takže sú to jediné interné PHP súbory vo web roote, ktoré pribúdajú pri
// každom novom článku. Guard v nich zatiaľ držala len ruka autora: `.htaccess`
// ho na OpenResty nezachráni a nový článok bez guardu by sa dal spustiť priamo.
$guardedArticleSeeds = glob(dirname(__DIR__) . '/content/articles/*.php') ?: [];
expectTrue($guardedArticleSeeds !== [], 'Adresár content/articles musí obsahovať aspoň jeden seed na kontrolu guardu');
foreach ($guardedArticleSeeds as $guardedSeedPath) {
    $guardedSeedSource = (string) file_get_contents($guardedSeedPath);
    expectTrue(
        str_contains($guardedSeedSource, 'http_response_code(403)')
            && str_contains($guardedSeedSource, 'content/articles/'),
        basename($guardedSeedPath) . ' musí odmietnuť priame spustenie cez web'
    );
}

// To isté pre pomocné skripty: nie sú nasadené, ale guard je aj tu jediná
// vrstva, ktorá funguje bez `.htaccess`. Kontrola ide cez glob, aby ju nový
// skript získal automaticky. Doteraz bol testovaný len generátor OG obálok.
$guardedScripts = glob(dirname(__DIR__) . '/scripts/*.php') ?: [];
expectTrue($guardedScripts !== [], 'Adresár scripts musí obsahovať aspoň jeden skript na kontrolu guardu');
foreach ($guardedScripts as $guardedScriptPath) {
    $guardedScriptSource = (string) file_get_contents($guardedScriptPath);
    expectTrue(
        str_contains($guardedScriptSource, "PHP_SAPI !== 'cli'")
            && str_contains($guardedScriptSource, 'http_response_code(403)'),
        basename($guardedScriptPath) . ' musí odmietnuť spustenie cez web'
    );
}

// Kanonická URL: predvolený jazyk bez parametra, ostatné s ním.
expectSame('https://polascin.net/', absoluteLangUrl('sk', 'index.php'), 'Slovenská domovská stránka má čistú kanonickú URL');
expectSame('https://polascin.net/?lang=en', absoluteLangUrl('en', 'index.php'), 'Cudzojazyčná domovská stránka nesie parameter lang');
expectSame('https://polascin.net/contact.php', absoluteLangUrl('sk', 'contact.php'), 'Slovenská podstránka nemá parameter lang');
expectSame(
    'https://polascin.net/article.php?slug=test&lang=de',
    absoluteLangUrl('de', 'article.php', ['slug' => 'test']),
    'Parametre sa musia skombinovať s jazykom'
);
expectSame('https://polascin.net/', absoluteLangUrl('kl', 'index.php'), 'Nepodporovaný jazyk musí spadnúť na predvolený');

// Prepínač jazyka naopak parameter uvádza vždy, inak by sa nedalo prepnúť späť.
expectSame('index.php?lang=sk', langUrl('sk', 'index.php'), 'Prepínač musí uvádzať jazyk aj pre predvolený jazyk');
expectSame('articles.php?page=2&lang=fr', langUrl('fr', 'articles.php', ['page' => 2]), 'Prepínač musí zachovať parametre stránky');

// Regresia: prepínač postavený na kanonických adresách by pre predvolený jazyk
// neniesol parameter `lang` a návštevník by sa už nikdy nevrátil na slovenčinu.
foreach (array_keys(appLanguages()) as $switcherLang) {
    expectTrue(
        str_contains(langUrl($switcherLang, 'index.php'), 'lang=' . $switcherLang),
        "Cieľ prepínača pre {$switcherLang} musí obsahovať parameter lang"
    );
}

// Regresia: prepínač nesmie zahodiť parametre aktuálnej stránky, na
// newsletter.php by sa tým stratil jednorazový token.
$originalGet = $_GET;
$originalScript = $_SERVER['SCRIPT_NAME'] ?? null;
$_SERVER['SCRIPT_NAME'] = '/newsletter.php';
$_GET = ['action' => 'unsubscribe', 'token' => 'abc123', 'lang' => 'de'];
$switcherHref = langUrl('sk');
expectTrue(str_contains($switcherHref, 'action=unsubscribe'), 'Prepínač musí zachovať parameter action');
expectTrue(str_contains($switcherHref, 'token=abc123'), 'Prepínač musí zachovať jednorazový token');
expectTrue(str_contains($switcherHref, 'lang=sk'), 'Prepínač musí prepísať pôvodný jazyk na cieľový');
expectTrue(!str_contains($switcherHref, 'lang=de'), 'Pôvodný jazyk nesmie v cieli zostať');
$_GET = $originalGet;
if ($originalScript === null) {
    unset($_SERVER['SCRIPT_NAME']);
} else {
    $_SERVER['SCRIPT_NAME'] = $originalScript;
}

// Jazykové varianty (hreflang) sa musia odvodzovať z kanonickej URL, nie zo
// `$_GET`, inak by klaster odkazoval na adresy s inou kanonickou URL (Beh #5).
$homeAlternates = languageAlternatesFor('https://polascin.net/');
expectSame('https://polascin.net/', $homeAlternates['sk'], 'Alternatíva pre predvolený jazyk je čistá adresa');
expectSame('https://polascin.net/?lang=en', $homeAlternates['en'], 'Alternatíva pre cudzí jazyk nesie parameter lang');
expectSame(
    array_keys(appLanguages()),
    array_keys($homeAlternates),
    'Klaster musí obsahovať všetky podporované jazyky v pevnom poradí'
);
expectSame(
    'https://polascin.net/article.php?slug=test&lang=de',
    languageAlternatesFor('https://polascin.net/article.php?slug=test')['de'],
    'Parametre kanonickej URL sa musia preniesť do alternatív'
);
expectSame(
    'https://polascin.net/articles.php?page=2&lang=fr',
    languageAlternatesFor('https://polascin.net/articles.php?page=2')['fr'],
    'Stránkovanie sa musí preniesť do alternatív'
);

$articlesPhp = (string) file_get_contents(dirname(__DIR__) . '/articles.php');
expectTrue(
    str_contains($articlesPhp, "preg_match('/^[1-9][0-9]{0,8}\\z/', \$rawPage) === 1"),
    'articles.php musí číslo strany uzavrieť kotvou \\z, aby nový riadok neprešiel'
);
expectTrue(preg_match('/^[1-9][0-9]{0,8}\z/', '2') === 1, 'Číslo strany z číslic je platné');
expectTrue(preg_match('/^[1-9][0-9]{0,8}\z/', "2\n") !== 1, 'Číslo strany s novým riadkom nie je platné');
// Regresia: `articles.php?page=1` má kanonickú URL bez parametra `page` a
// `articles.php?slug=…` parameter `slug` vôbec nepozná. Zo `$_GET` by sa oba
// dostali do hreflang a rozbili by súlad canonical ↔ hreflang.
$originalGet = $_GET;
$_GET = ['page' => '1', 'slug' => 'nepatri-sem', 'utm_source' => 'newsletter'];
$leakAlternates = languageAlternatesFor('https://polascin.net/articles.php');
expectSame('https://polascin.net/articles.php', $leakAlternates['sk'], 'Parametre zo $_GET nesmú preniknúť do alternatív');
expectSame('https://polascin.net/articles.php?lang=es', $leakAlternates['es'], 'Cudzojazyčná alternatíva nesmie niesť parametre zo $_GET');
$_GET = $originalGet;

// Zástupný jazyk v kanonickej URL sa nesmie zdvojiť.
expectSame(
    'https://polascin.net/contact.php?lang=cs',
    languageAlternatesFor('https://polascin.net/contact.php?lang=de')['cs'],
    'Pôvodný parameter lang v kanonickej URL sa musí nahradiť cieľovým jazykom'
);

// Popisy prepínačov idú do JavaScriptu cez data atribúty; bez nich by stránka
// v cudzom jazyku ohlásila tlačidlá po slovensky (Beh #5).
$jsLabelKeys = ['common.open_navigation', 'common.close_navigation', 'common.switch_to_dark', 'common.switch_to_light'];
foreach (array_keys(appLanguages()) as $labelLang) {
    // Číta sa priamo katalóg, nie `t()`: záloha na predvolený jazyk by chýbajúci
    // preklad zamaskovala slovenským reťazcom.
    $labelCatalogue = require dirname(__DIR__) . '/lang/' . $labelLang . '.php';
    $missingLabels = [];
    foreach ($jsLabelKeys as $labelKey) {
        if (!isset($labelCatalogue[$labelKey]) || trim((string) $labelCatalogue[$labelKey]) === '') {
            $missingLabels[] = $labelKey;
        }
    }
    expectSame([], $missingLabels, "Katalóg {$labelLang} musí mať preložené popisy prepínačov");
}
$headerSource = (string) file_get_contents(dirname(__DIR__) . '/header.php');
foreach (['data-label-open', 'data-label-close', 'data-label-dark', 'data-label-light'] as $dataAttribute) {
    expectTrue(
        str_contains($headerSource, $dataAttribute),
        "header.php musí posielať do JavaScriptu atribút {$dataAttribute}"
    );
}
$mainJsSource = (string) file_get_contents(dirname(__DIR__) . '/js/main.js');
foreach (['labelOpen', 'labelClose', 'labelDark', 'labelLight'] as $datasetKey) {
    expectTrue(
        str_contains($mainJsSource, $datasetKey),
        "js/main.js musí čítať preložený popis {$datasetKey}"
    );
}

// Miesta, kde sa preklad zámerne vypisuje bez escapovania. Hodnoty musia zostať
// redakčnými reťazcami s bezpečnou značkou, inak by sa z katalógu stal XSS vektor.
$unescapedKeys = [
    'privacy.s1_text',
    'privacy.s2_technical',
    'privacy.s2_contact',
    'privacy.s2_newsletter',
    'privacy.s2_cookies',
    'privacy.s3_item5',
    'terms.s1_text',
    'terms.s2_important',
];
$foundUnescaped = [];
foreach ((array) glob(dirname(__DIR__) . '/*.php') as $templateFile) {
    if (preg_match_all('/<\?=\s*t\(\s*[\'"]([^\'"]+)[\'"]/', (string) file_get_contents((string) $templateFile), $matches) > 0) {
        foreach ($matches[1] as $unescapedKey) {
            $foundUnescaped[$unescapedKey] = true;
        }
    }
}
expectSame(
    [],
    array_keys(array_diff_key($foundUnescaped, array_flip($unescapedKeys))),
    'Nový neescapovaný t() musí prejsť revíziou a doplniť sa do zoznamu v teste'
);
expectSame(
    [],
    array_values(array_diff($unescapedKeys, array_keys($foundUnescaped))),
    'Zoznam neescapovaných kľúčov nesmie obsahovať kľúče, ktoré sa už escapujú'
);
foreach (array_keys(appLanguages()) as $markupLang) {
    $catalogue = require dirname(__DIR__) . '/lang/' . $markupLang . '.php';
    $unsafeMarkup = [];
    foreach ($unescapedKeys as $unescapedKey) {
        $withoutStrong = str_replace(['<strong>', '</strong>'], '', (string) ($catalogue[$unescapedKey] ?? ''));
        if (str_contains($withoutStrong, '<') || str_contains($withoutStrong, '>')) {
            $unsafeMarkup[] = $unescapedKey;
        }
    }
    expectSame([], $unsafeMarkup, "Katalóg {$markupLang} smie v neescapovaných kľúčoch používať iba <strong>");
}

$testDate = new DateTimeImmutable('2026-07-28 12:00:00');
expectSame('28. júla 2026', formatLocalizedDate($testDate, 'sk'), 'Slovenský dátum');
expectSame('July 28, 2026', formatLocalizedDate($testDate, 'en'), 'Anglický dátum');
expectSame('28. července 2026', formatLocalizedDate($testDate, 'cs'), 'Český dátum');
expectSame('28. Juli 2026', formatLocalizedDate($testDate, 'de'), 'Nemecký dátum');
expectSame('28 juillet 2026', formatLocalizedDate($testDate, 'fr'), 'Francúzsky dátum');
expectSame('28 de julio de 2026', formatLocalizedDate($testDate, 'es'), 'Španielsky dátum používa predložku „de“');
expectSame('28 lipca 2026', formatLocalizedDate($testDate, 'pl'), 'Poľský dátum používa genitív mesiaca');
expectSame('2026. július 28.', formatLocalizedDate($testDate, 'hu'), 'Maďarský dátum ide od najväčšej jednotky');
expectSame('28 luglio 2026', formatLocalizedDate($testDate, 'it'), 'Taliansky dátum');
expectSame('28 липня 2026', formatLocalizedDate($testDate, 'uk'), 'Ukrajinský dátum používa genitív mesiaca');

// Každý podporovaný jazyk musí mať vlastnú sadu názvov mesiacov, inak by dátum
// ticho spadol na slovenské názvy.
foreach (array_keys(appLanguages()) as $monthLang) {
    $months = localizedMonthNames($monthLang);
    expectSame(12, count($months), "Jazyk {$monthLang} musí mať 12 názvov mesiacov");
    expectTrue(
        $monthLang === APP_DEFAULT_LANGUAGE || $months !== localizedMonthNames(APP_DEFAULT_LANGUAGE),
        "Jazyk {$monthLang} nesmie ticho používať slovenské názvy mesiacov"
    );
}

// hreflang x-default patrí jazyku, ktorý dostane návštevník s nepodporovaným
// jazykom: musí byť teda odvodený od APP_FALLBACK_LANGUAGE (Beh #6).
$defaultCluster = languageAlternatesFor('https://polascin.net/');
expectSame(
    'https://polascin.net/?lang=en',
    $defaultCluster[APP_FALLBACK_LANGUAGE],
    'x-default musí ukazovať na anglickú verziu'
);

// PHP by inak k odpovedi pridal vlastné `Expires: 1981` a `Pragma: no-cache`,
// ktoré protirečia `private, max-age=0, must-revalidate` na verejných stránkach.
// O cache rozhoduje výhradne sendSecurityHeaders() (Beh #5).
expectSame(
    '',
    session_cache_limiter(),
    'Session nesmie pridávať vlastné cache hlavičky'
);

$csrf = generateCsrfToken();
expectTrue(!validateCsrfToken('nespravny-token'), 'Neplatný CSRF token musí byť odmietnutý');
expectSame($csrf, generateCsrfToken(), 'Neplatný CSRF pokus nesmie zneplatniť platný token');
expectTrue(validateCsrfToken($csrf), 'Platný CSRF token musí prejsť');
expectTrue(generateCsrfToken() !== $csrf, 'Platný CSRF token sa musí po použití otočiť');

$originalFormProofs = $_SESSION['_form_proofs'] ?? null;
$formProof = generateTimedFormProof('contact');
$_SESSION['_form_proofs']['contact'][$formProof] = time() - 3;
expectTrue(
    consumeTimedFormProof('contact', $formProof, 2, 7200),
    'Dostatočne starý formulárový dôkaz musí prejsť'
);
expectTrue(
    !consumeTimedFormProof('contact', $formProof, 2, 7200),
    'Formulárový dôkaz musí byť jednorazový'
);
$tooFastProof = generateTimedFormProof('contact');
expectTrue(
    !consumeTimedFormProof('contact', $tooFastProof, 2, 7200),
    'Okamžite odoslaný formulár musí byť označený ako automatizovaný'
);
expectTrue(
    !consumeTimedFormProof('contact', "not-a-proof\n", 2, 7200),
    'Neplatný formát formulárového dôkazu nesmie prejsť'
);
if ($originalFormProofs === null) {
    unset($_SESSION['_form_proofs']);
} else {
    $_SESSION['_form_proofs'] = $originalFormProofs;
}

expectTrue(
    httpOriginsMatch('https://polascin.net/contact.php', 'https://polascin.net'),
    'Referer z rovnakej HTTPS domény musí mať zhodný pôvod'
);
expectTrue(
    isTrustedApplicationOrigin('https://www.polascin.net/contact.php'),
    'Verejný www alias aplikácie musí zostať povoleným pôvodom'
);

// Prehliadače posielajú pri POST zo stránky s Referrer-Policy: no-referrer
// (prihlásenie, administrácia) hlavičku Origin: null a žiadny Referer.
$originalOriginHeader = $_SERVER['HTTP_ORIGIN'] ?? null;
$originalRefererHeader = $_SERVER['HTTP_REFERER'] ?? null;
$originalFetchSiteHeader = $_SERVER['HTTP_SEC_FETCH_SITE'] ?? null;
unset($_SERVER['HTTP_REFERER']);
$_SERVER['HTTP_ORIGIN'] = 'null';
$_SERVER['HTTP_SEC_FETCH_SITE'] = 'same-origin';
expectTrue(
    isTrustedStateChangingRequest(),
    'POST s Origin: null a Sec-Fetch-Site: same-origin (prihlásenie pri no-referrer) musí byť dôveryhodný'
);
unset($_SERVER['HTTP_SEC_FETCH_SITE']);
expectTrue(
    isTrustedStateChangingRequest(),
    'POST s Origin: null bez Fetch Metadata musí ostať kompatibilný, chráni ho CSRF token'
);
$_SERVER['HTTP_SEC_FETCH_SITE'] = 'cross-site';
expectTrue(
    !isTrustedStateChangingRequest(),
    'POST s Origin: null z cudzej stránky musí odmietnuť Sec-Fetch-Site: cross-site'
);
$_SERVER['HTTP_SEC_FETCH_SITE'] = 'same-origin';
$_SERVER['HTTP_ORIGIN'] = 'https://attacker.example';
expectTrue(
    !isTrustedStateChangingRequest(),
    'Skutočný cudzí Origin musí byť odmietnutý aj so Sec-Fetch-Site: same-origin'
);
$_SERVER['HTTP_ORIGIN'] = 'https://polascin.net';
expectTrue(isTrustedStateChangingRequest(), 'Origin hlavnej domény musí prejsť');
foreach (['HTTP_ORIGIN' => $originalOriginHeader, 'HTTP_REFERER' => $originalRefererHeader, 'HTTP_SEC_FETCH_SITE' => $originalFetchSiteHeader] as $headerKey => $headerValue) {
    if ($headerValue === null) {
        unset($_SERVER[$headerKey]);
    } else {
        $_SERVER[$headerKey] = $headerValue;
    }
}

// Lokálny vývoj: formuláre sa odosielajú z http://localhost alebo 127.0.0.1,
// hoci APP_BASE_URL smeruje na produkčnú doménu. Vlastný pôvod požiadavky musí
// prejsť, inak každé prihlásenie administrátora skončí chybou tokenu.
$originalHttpHost = $_SERVER['HTTP_HOST'] ?? null;
$originalHttpsFlag = $_SERVER['HTTPS'] ?? null;
$originalServerPort = $_SERVER['SERVER_PORT'] ?? null;
unset($_SERVER['HTTPS']);
$_SERVER['SERVER_PORT'] = '8099';
$_SERVER['HTTP_HOST'] = 'localhost:8099';
$requestScheme = isRequestHttps() ? 'https' : 'http';
expectSame(
    $requestScheme . '://localhost:8099',
    currentRequestOrigin(),
    'Pôvod požiadavky sa skladá zo schémy a hlavičky Host vrátane portu'
);
expectTrue(
    isTrustedApplicationOrigin($requestScheme . '://localhost:8099/login.php'),
    'Prihlásenie z lokálneho vývojového servera musí byť dôveryhodným pôvodom'
);
expectTrue(
    !isTrustedApplicationOrigin($requestScheme . '://localhost:9000/login.php'),
    'Lokálny pôvod s iným portom nesmie prejsť'
);
$_SERVER['HTTP_HOST'] = '127.0.0.1:8099';
expectTrue(
    isTrustedApplicationOrigin($requestScheme . '://127.0.0.1:8099/login.php'),
    'Loopback adresa lokálneho servera musí byť dôveryhodným pôvodom'
);
$_SERVER['HTTP_HOST'] = 'evil.example/x';
expectSame(null, currentRequestOrigin(), 'Syntakticky neplatná hlavička Host nesmie vytvoriť pôvod');
expectTrue(
    !isTrustedLocalDevelopmentOrigin($requestScheme . '://evil.example/x'),
    'Neplatná hlavička Host nesmie legitimizovať pôvod'
);
if (!isAppLocalDev()) {
    $_SERVER['HTTP_HOST'] = 'evil.example';
    expectTrue(
        !isTrustedApplicationOrigin($requestScheme . '://evil.example/login.php'),
        'Mimo lokálneho vývoja nesmie cudzí host prejsť len preto, že sa zhoduje s hlavičkou Host'
    );
}
foreach (['localhost', 'localhost:8080', '127.0.0.1', '127.0.0.1:8099', '[::1]:8099', 'app.localhost', 'polascin.test'] as $devHost) {
    expectTrue(isLocalDevelopmentHost($devHost), "{$devHost} musí byť rozpoznaný ako lokálny vývojový host");
}
foreach (['polascin.net', 'www.polascin.net', 'localhost.attacker.example', '127.0.0.1.attacker.example', 'test', '127.example'] as $publicHost) {
    expectTrue(!isLocalDevelopmentHost($publicHost), "{$publicHost} nesmie byť rozpoznaný ako lokálny vývojový host");
}
if ($originalHttpHost === null) {
    unset($_SERVER['HTTP_HOST']);
} else {
    $_SERVER['HTTP_HOST'] = $originalHttpHost;
}
if ($originalHttpsFlag === null) {
    unset($_SERVER['HTTPS']);
} else {
    $_SERVER['HTTPS'] = $originalHttpsFlag;
}
if ($originalServerPort === null) {
    unset($_SERVER['SERVER_PORT']);
} else {
    $_SERVER['SERVER_PORT'] = $originalServerPort;
}
expectTrue(
    !httpOriginsMatch('https://polascin.net.attacker.example', 'https://polascin.net'),
    'Doména s dôveryhodným prefixom nesmie mať zhodný pôvod'
);
expectTrue(
    !httpOriginsMatch('http://polascin.net', 'https://polascin.net'),
    'Odlišná schéma nesmie mať zhodný pôvod'
);
expectTrue(
    containsDisallowedControlCharacters("text\0payload")
        && !containsDisallowedControlCharacters("Bežný text\nna dvoch riadkoch"),
    'Validácia musí odmietnuť riadiace znaky, ale povoliť nový riadok'
);

// Prehľad projektu v `.audit.md` sa v Behu #19 rozišiel so skutočnosťou: uvádzal
// šesť jazykov, hoci `lang/` má desať katalógov. Dokumentácia je vstupom ďalších
// auditných behov, takže nesmie zaostávať za kódom.
$auditDoc = (string) file_get_contents(dirname(__DIR__) . '/.audit.md');
$missingFromDoc = [];
$missingFromDisk = [];
foreach (array_keys(appLanguages()) as $docLang) {
    if (!is_file(dirname(__DIR__) . '/lang/' . $docLang . '.php')) {
        $missingFromDisk[] = $docLang;
    }
    if (!str_contains($auditDoc, '`lang/' . $docLang . '.php`')) {
        $missingFromDoc[] = $docLang;
    }
}
expectSame([], $missingFromDisk, 'Každý podporovaný jazyk musí mať katalóg v lang/');
expectSame([], $missingFromDoc, 'Prehľad projektu v .audit.md musí uvádzať katalóg každého podporovaného jazyka');

// Kontrola vyššie porovnáva zoznam katalógov, nie počty vypísané slovom. Bod
// o `hreflang` v kontrolnom zozname preto prežil Beh #19 s tvrdením „šesť
// jazykov“ až do Behu #25, hoci ich je desať, a kontrolný zoznam je zadaním
// ďalších behov, takže by budúci beh šesť odkazov pokladal za správny stav.
// Kontroluje sa iba kontrolný zoznam: staršie „Beh #X“ sú záznamom toho, čo
// v danom čase platilo, a prepisovať sa nesmú: vtedy jazykov naozaj bolo šesť.
$checklistSection = '';
if (preg_match('~\n## Kontrolný zoznam auditu\n(.*?)\n## ~s', $auditDoc, $checklistMatch) === 1) {
    $checklistSection = $checklistMatch[1];
}
expectTrue($checklistSection !== '', '.audit.md musí obsahovať sekciu „Kontrolný zoznam auditu“');

$languageWordForms = [
    6 => 'šesť',
    10 => 'desať',
];
$staleLanguageWords = [];
foreach ($languageWordForms as $wordCount => $languageWord) {
    if ($wordCount === count(appLanguages())) {
        continue;
    }
    if (preg_match('~' . $languageWord . '\s+jazykov~ui', $checklistSection) === 1) {
        $staleLanguageWords[] = $languageWord;
    }
}
expectSame(
    [],
    $staleLanguageWords,
    'Kontrolný zoznam v .audit.md nesmie uvádzať iný počet jazykov, než má appLanguages()'
);

// Beh #21 skrátil idle timeout na 30 minút, ale kontrolný zoznam ešte v Behu #26
// tvrdil „1 hodina“. Ďalší beh by to pokladal za správny stav.
$idleMinutes = (int) (SESSION_IDLE_TIMEOUT / 60);
$absoluteHours = (int) (SESSION_ABSOLUTE_TIMEOUT / 3600);
expectTrue(
    $idleMinutes > 0
        && preg_match('~Idle timeout relácie \(' . $idleMinutes . ' minút\)~u', $checklistSection) === 1,
    'Kontrolný zoznam musí uvádzať aktuálny idle timeout relácie odvodený z SESSION_IDLE_TIMEOUT'
);
expectTrue(
    $absoluteHours > 0 && str_contains($checklistSection, (string) $absoluteHours . ' hodín'),
    'Kontrolný zoznam musí uvádzať aktuálny absolútny limit relácie'
);

$headMetaSource = (string) file_get_contents(dirname(__DIR__) . '/head_meta.php');
expectTrue(
    str_contains($headMetaSource, 'name="description"')
        && str_contains($headMetaSource, 'name="author"')
        && str_contains($headMetaSource, 'name="robots"')
        && str_contains($headMetaSource, 'name="theme-color"')
        && !str_contains($headMetaSource, 'name="keywords"'),
    'head_meta.php musí emitovať description/author/robots/theme-color a nesmie emitovať zastaraný keywords'
);
expectTrue(
    !preg_match('~Meta tagy: `description`, `keywords`~', $checklistSection),
    'Kontrolný zoznam nesmie vyžadovať zastaraný meta keywords ako povinný tag'
);

$doAuditDoc = (string) file_get_contents(dirname(__DIR__) . '/.doaudit.md');
expectTrue(
    str_contains($auditDoc, '## Recursive self-improvement (povinné)')
        && str_contains($doAuditDoc, '## Recursive self-improvement (povinné)'),
    '.audit.md aj .doaudit.md musia obsahovať povinnú sekciu recursive self-improvement'
);
expectTrue(
    str_contains($checklistSection, '#### Aktuálnosť dokumentácie')
        && str_contains($doAuditDoc, 'Aktuálnosť dokumentácie')
        && str_contains($doAuditDoc, 'Posledná zdokumentovaná konfigurácia'),
    'Audit musí kontrolovať zastarané tvrdenia a externú konfiguráciu nesmie vydávať za živý overený stav'
);
expectTrue(
    str_contains($auditDoc, 'Fonty sú lokálne')
        && !str_contains($checklistSection, 'Google Fonts'),
    'Živá auditná dokumentácia musí zodpovedať lokálnemu načítavaniu fontov'
);

foreach (glob(dirname(__DIR__) . '/lang/*.php') ?: [] as $cataloguePath) {
    $catalogueCode = basename($cataloguePath, '.php');
    expectTrue(
        isSupportedLanguage($catalogueCode),
        "Katalóg lang/{$catalogueCode}.php musí patriť podporovanému jazyku, inak je mŕtvy kód"
    );
}

// Statický `sitemap.xml` je len záložný index; nesmie sa vrátiť k zoznamu adries,
// ktorý by na produkcii prekryl dynamický `sitemap.php` (Beh #5, nález 6).
$sitemapIndex = (string) file_get_contents(dirname(__DIR__) . '/sitemap.xml');
expectTrue(str_contains($sitemapIndex, '<sitemapindex'), 'sitemap.xml musí zostať sitemap index');
expectTrue(str_contains($sitemapIndex, 'https://polascin.net/sitemap.php'), 'sitemap.xml musí odkazovať na sitemap.php');
expectTrue(!str_contains($sitemapIndex, '<urlset'), 'sitemap.xml nesmie obsahovať vlastný zoznam adries');

// Read-only kontrola DB (`scripts/audit_db_check.php`) beží na produkčnom
// serveri, kde ju nikto neuvidí zlyhať na drobnosti. Jej zabudované zoznamy sa
// preto porovnávajú so schémou a s `appLanguages()` tu, lokálne: keby sa
// rozišli, kontrola by ticho hlásila „OK" na schéme, ktorú vôbec nepozná.
$dbCheckSource = (string) file_get_contents(dirname(__DIR__) . '/scripts/audit_db_check.php');
$setupDbSource = (string) file_get_contents(dirname(__DIR__) . '/setup_db.php');
$retentionSource = (string) file_get_contents(dirname(__DIR__) . '/scripts/retention_cleanup.php');
$retentionWorkflow = (string) file_get_contents(dirname(__DIR__) . '/.github/workflows/retention-cleanup.yml');

expectTrue(
    str_contains($retentionSource, "DELETE FROM contact_messages WHERE created_at < :cutoff")
        && str_contains($retentionSource, "DELETE FROM newsletter_subscribers WHERE is_confirmed = 0 AND created_at < :cutoff")
        && str_contains($retentionSource, "DELETE FROM access_logs WHERE created_at < :cutoff")
        && str_contains($retentionSource, "DELETE FROM admin_audit_log WHERE created_at < :cutoff")
        && str_contains($retentionSource, "DELETE FROM form_rate_limit WHERE last_attempt < :cutoff"),
    'Retenčný skript musí prerezávať všetky osobné a prevádzkové tabuľky podľa času'
);
expectTrue(
    !str_contains($retentionSource, 'DELETE FROM newsletter_subscribers WHERE created_at')
        && str_contains($retentionSource, 'is_confirmed = 0'),
    'Retenčný skript nesmie automaticky mazať potvrdených odberateľov newslettera'
);
expectTrue(
    str_contains($retentionSource, '$pdo->beginTransaction()')
        && str_contains($retentionSource, '$pdo->commit()')
        && str_contains($retentionSource, '$pdo->rollBack()')
        && str_contains($retentionSource, "getenv('RETENTION_DRY_RUN')"),
    'Retenčné mazanie musí byť transakčné a podporovať bezpečný náhľad'
);
expectTrue(
    preg_match('~^\d{1,2} \d{1,2} \* \* \* .*nightly\.sh \| /bin/bash -s retention ~m', (string) file_get_contents(dirname(__DIR__) . '/hooks/ops/crontab.txt')) === 1
        && str_contains($retentionWorkflow, '<scripts/retention_cleanup.php')
        && str_contains($retentionWorkflow, 'group: polascin-production-deploy')
        && str_contains($retentionWorkflow, 'StrictHostKeyChecking=yes'),
    'Retenčné mazanie musí bežať denne z crontabu servera a ručná záloha cez overené SSH'
);

/** Vytiahne prvky z `const NAZOV = [...]` v kontrolnom skripte. */
$dbCheckConstant = static function (string $constantName) use ($dbCheckSource): array {
    if (preg_match('~const\s+' . preg_quote($constantName, '~') . '\s*=\s*\[(.*?)\];~s', $dbCheckSource, $match) !== 1) {
        return [];
    }
    // Všetky tri sledované konštanty sú ploché zoznamy reťazcov, takže stačí
    // vyzbierať uvodzovkované hodnoty; delimiter za poslednou položkou chýba.
    preg_match_all("~'([^']+)'~", $match[1], $items);

    return $items[1];
};

preg_match_all("~^\s{8}'(\d{10}_[a-z0-9_]+)'\s*=>~m", $setupDbSource, $migrationMatches);
expectTrue($migrationMatches[1] !== [], 'V setup_db.php sa musia dať nájsť kľúče migrácií');
expectSame(
    $migrationMatches[1],
    $dbCheckConstant('EXPECTED_MIGRATIONS'),
    'EXPECTED_MIGRATIONS v audit_db_check.php musí zodpovedať migráciám v setup_db.php'
);

preg_match_all('~CREATE TABLE IF NOT EXISTS (\w+)~', $setupDbSource, $tableMatches);
expectTrue($tableMatches[1] !== [], 'V setup_db.php sa musia dať nájsť názvy tabuliek');
$expectedTablesInCheck = $dbCheckConstant('EXPECTED_TABLES');
expectSame([], array_values(array_diff($tableMatches[1], $expectedTablesInCheck)), 'EXPECTED_TABLES v audit_db_check.php nesmie vynechať tabuľku zo setup_db.php');
expectSame([], array_values(array_diff($expectedTablesInCheck, $tableMatches[1])), 'EXPECTED_TABLES v audit_db_check.php nesmie uvádzať tabuľku, ktorú setup_db.php nevytvára');

expectSame(
    array_keys(appLanguages()),
    $dbCheckConstant('EXPECTED_LANGUAGES'),
    'EXPECTED_LANGUAGES v audit_db_check.php musí zodpovedať appLanguages()'
);

// Kontrola musí zostať read-only. Toto je hrubé sito nad zdrojom, nie dôkaz:
// skutočnú ochranu nesie `START TRANSACTION READ ONLY` a odporúčaný DB grant.
foreach (['INSERT ', 'UPDATE ', 'DELETE ', 'DROP ', 'TRUNCATE ', 'ALTER ', 'REPLACE INTO'] as $writeKeyword) {
    expectTrue(
        !str_contains($dbCheckSource, "'" . $writeKeyword) && !str_contains($dbCheckSource, '"' . $writeKeyword),
        "audit_db_check.php nesmie obsahovať zápisové SQL ({$writeKeyword})"
    );
}
expectTrue(
    str_contains($dbCheckSource, 'START TRANSACTION READ ONLY'),
    'audit_db_check.php musí čítať v read-only transakcii'
);

// Report sa commituje do verejného repozitára. Názov databázy a presná verzia
// servera doň nepatria: sú to práve tie údaje, ktoré útočníkovi chýbajú
// k platnému prihláseniu, resp. k exploitu na konkrétnu patch verziu.
expectTrue(
    !str_contains($dbCheckSource, 'SELECT DATABASE()'),
    'audit_db_check.php nesmie čítať názov databázy: report je vo verejnom repozitári'
);
expectTrue(
    str_contains($dbCheckSource, '$serverMajorMinor') && !str_contains($dbCheckSource, '$rawVersion . '),
    'audit_db_check.php musí verziu servera skrátiť na hlavné číslo, nie ju vypísať celú'
);
// Ručné kópie PII tabuliek retenčné čistenie nevidí; ich vek musí ísť do nálezov.
expectTrue(
    str_contains($dbCheckSource, "str_starts_with(\$unexpectedTable, \$piiTable . '_')")
        && str_contains($dbCheckSource, "\$overLimit ? 'STREDNÉ' : 'NÍZKE'"),
    'audit_db_check.php musí hlásiť vek kópií PII tabuliek ako nález'
);
// Retenčná tabuľka reportu sa kreslí v cykle nad PII_TABLES. Akýkoľvek iný
// výstup v tom cykle (napr. súhrn kontaktných správ) Markdown tabuľku ukončí
// a zvyšné riadky v reporte vypadnú ako voľný text (Beh #30).
$piiLoopBody = '';
if (preg_match('~\nforeach \(PII_TABLES as .*?\n\}\n~s', $dbCheckSource, $piiLoopMatch) === 1) {
    $piiLoopBody = $piiLoopMatch[0];
}
expectTrue($piiLoopBody !== '', 'audit_db_check.php musí mať cyklus nad PII_TABLES');
preg_match_all('~\bout\((.{0,4})~', $piiLoopBody, $piiLoopOutputs);
expectTrue($piiLoopOutputs[1] !== [], 'cyklus nad PII_TABLES musí vypisovať riadky tabuľky');
foreach ($piiLoopOutputs[1] as $piiLoopOutputStart) {
    expectTrue(
        str_starts_with($piiLoopOutputStart, "'| "),
        'cyklus nad PII_TABLES smie vypisovať len riadky tabuľky, nie odseky medzi nimi'
    );
}
// Čistenie `form_rate_limit` nesmie byť obmedzené na jednu akciu: predtým
// prerezávalo len práve vykonávanú akciu, takže riadky zriedka používaných
// akcií držali IP adresy 44 dní (Beh #20, nález z nočnej kontroly DB).
$authSource = (string) file_get_contents(dirname(__DIR__) . '/auth.php');
expectTrue(
    str_contains($authSource, "session_name(\$isHttps ? '__Host-POLASCINSESSID' : 'POLASCINSESSID')"),
    'Produkčná session cookie musí používať prefix __Host-'
);
expectTrue(
    str_contains($authSource, 'SESSION_ABSOLUTE_TIMEOUT')
        && str_contains($authSource, 'SESSION_RENEWAL_INTERVAL'),
    'Autentifikovaná relácia musí mať absolútny aj obnovovací časový limit'
);
expectTrue(
    str_contains($authSource, "SELECT username, email, password_hash, is_admin, is_active"),
    'Priebežné overenie účtu musí kontrolovať aj zmenu hash-u hesla'
);
$loginSource = (string) file_get_contents(dirname(__DIR__) . '/login.php');
expectTrue(
    str_contains($loginSource, "logCsrfFailure('login'")
        && str_contains((string) file_get_contents(dirname(__DIR__) . '/logout.php'), "logCsrfFailure('logout'"),
    'Neúspešná CSRF kontrola prihlásenia a odhlásenia musí zapísať dôvod do error logu'
);
$csrfLogFile = tempnam(sys_get_temp_dir(), 'csrflog');
$originalErrorLog = ini_get('error_log');
ini_set('error_log', (string) $csrfLogFile);
$originalCsrfSessionToken = $_SESSION['csrf_token'] ?? null;
$originalHttpHostForLog = $_SERVER['HTTP_HOST'] ?? null;
$_SERVER['HTTP_HOST'] = 'polascin.net';
$_SERVER['HTTP_ORIGIN'] = 'https://attacker.example/evil?csrf_token=secret';
$_SERVER['HTTP_USER_AGENT'] = "Testovac\u{00ed} agent\n s riadiacim znakom";
logCsrfFailure('login', false, 'abc');
unset($_SESSION['csrf_token']);
logCsrfFailure('login', true, 'abc');
$_SESSION['csrf_token'] = 'tajny-token-v-relacii';
logCsrfFailure('login', true, '');
logCsrfFailure('logout', true, 'iny-token');
$csrfLog = (string) file_get_contents((string) $csrfLogFile);
ini_set('error_log', (string) $originalErrorLog);
@unlink((string) $csrfLogFile);
unset($_SERVER['HTTP_ORIGIN'], $_SERVER['HTTP_USER_AGENT']);
if ($originalHttpHostForLog === null) {
    unset($_SERVER['HTTP_HOST']);
} else {
    $_SERVER['HTTP_HOST'] = $originalHttpHostForLog;
}
if ($originalCsrfSessionToken === null) {
    unset($_SESSION['csrf_token']);
} else {
    $_SESSION['csrf_token'] = $originalCsrfSessionToken;
}
expectTrue(
    str_contains($csrfLog, 'CSRF zlyhalo [login]: dovod=nedoveryhodny-povod')
        && str_contains($csrfLog, 'dovod=relacia-bez-tokenu')
        && str_contains($csrfLog, 'dovod=prazdny-token')
        && str_contains($csrfLog, 'CSRF zlyhalo [logout]: dovod=nezhoda-tokenu'),
    'Diagnostika CSRF musí rozlíšiť cudzí pôvod, reláciu bez tokenu, prázdny token a nezhodu tokenu'
);
expectTrue(
    str_contains($csrfLog, 'povod=https://attacker.example:443')
        && !str_contains($csrfLog, 'csrf_token=secret')
        && !str_contains($csrfLog, 'tajny-token-v-relacii')
        && !str_contains($csrfLog, 'iny-token')
        && !str_contains($csrfLog, 'abc'),
    'Diagnostika CSRF nesmie zapísať hodnoty tokenov ani parametre z Origin'
);
expectTrue(
    str_contains($csrfLog, 'ua=Testovac agent s riadiacim znakom'),
    'User-Agent v diagnostike CSRF musí byť zbavený riadiacich a neASCII znakov'
);
expectTrue(
    str_contains($loginSource, "http_response_code(401)")
        && str_contains($loginSource, "http_response_code(429)")
        && str_contains($loginSource, "header('Retry-After: 900')"),
    'Neúspešné prihlásenia musia mať rozlíšiteľné bezpečnostné HTTP stavy a Retry-After'
);
expectTrue(
    str_contains($loginSource, "logAdminAction(\$pdo, 'login_success', 'session')"),
    'Úspešné prihlásenie musí zostať v administrátorskom audite'
);
$logoutSource = (string) file_get_contents(dirname(__DIR__) . '/logout.php');
expectTrue(
    str_contains($logoutSource, "logAdminAction(\$pdo, 'logout', 'session')"),
    'Odhlásenie musí zostať v administrátorskom audite'
);
$adminContactSource = (string) file_get_contents(dirname(__DIR__) . '/admin_contact.php');
expectTrue(
    str_contains($adminContactSource, "\$action === 'delete_all'")
        && str_contains($adminContactSource, "DELETE FROM contact_messages"),
    'Administrácia správ musí podporovať hromadné odstránenie'
);
expectTrue(
    str_contains($adminContactSource, 'name="csrf_token"')
        && str_contains($adminContactSource, 'name="confirmation" value="" data-confirmation-value="delete_all_contact_messages"')
        && str_contains($adminContactSource, 'data-confirm="Natrvalo odstrániť všetky kontaktné správy'),
    'Hromadné odstránenie správ musí vyžadovať CSRF aj výslovné potvrdenie'
);
expectTrue(
    str_contains($adminContactSource, "'contact_delete_all'")
        && str_contains($adminContactSource, "['deleted_count' => \$deletedCount]"),
    'Hromadné odstránenie správ musí zapísať počet zmazaných správ do auditu'
);
$mainJsSource = (string) file_get_contents(dirname(__DIR__) . '/js/main.js');
expectTrue(
    str_contains($mainJsSource, 'confirmationInput.dataset.confirmationValue'),
    'Serverové potvrdenie hromadného odstránenia sa smie aktivovať až po potvrdení dialógu'
);
$adminUsersSource = (string) file_get_contents(dirname(__DIR__) . '/admin_users.php');
expectTrue(
    str_contains($adminUsersSource, 'requireAdmin()')
        && str_contains($adminUsersSource, 'isTrustedStateChangingRequest()')
        && str_contains($adminUsersSource, 'validateCsrfToken('),
    'Správa administrátorov musí vyžadovať admin oprávnenie, dôveryhodný pôvod a CSRF'
);
expectTrue(
    str_contains($adminUsersSource, "password_verify(\$currentPassword, \$currentHash)")
        && str_contains($adminUsersSource, 'SET password_hash = :new_hash, must_change_password = 0')
        && str_contains($adminUsersSource, 'password_hash = :current_hash'),
    'Zmena hesla musí znovu overiť aktuálne heslo a použiť podmienenú aktualizáciu hash-u'
);
expectTrue(
    str_contains($adminUsersSource, 'hashAppPassword($newPassword)')
        && str_contains($adminUsersSource, "'admin_password_change'")
        && str_contains($adminUsersSource, "logAdminAction(\$pdo, 'admin_password_change'"),
    'Zmena hesla musí použiť spoločnú hashovaciu politiku, limit a audit'
);
expectTrue(
    str_contains($adminUsersSource, 'must_change_password)')
        && str_contains($adminUsersSource, 'VALUES (:username, :email, :password_hash, 1, 1, 1)')
        && str_contains($adminUsersSource, "password_verify(\$authorizingPassword, \$currentHash)"),
    'Nový administrátor musí dostať iba hash dočasného hesla a povinnú prvú zmenu po opätovnom overení správcu'
);
expectTrue(
    str_contains($adminUsersSource, "logAdminAction(\$pdo, 'admin_user_create'")
        && str_contains($adminUsersSource, '$pdo->beginTransaction()')
        && str_contains($adminUsersSource, '$pdo->rollBack()'),
    'Vytvorenie administrátora musí byť transakčné a auditované'
);
expectTrue(
    str_contains($authSource, 'must_change_password')
        && str_contains($authSource, "admin_users.php?change_required=1")
        && str_contains($loginSource, "'admin_users.php?change_required=1'"),
    'Prihlásenie s dočasným heslom musí vynútiť prechod na zmenu hesla'
);
$adminDashboardSource = (string) file_get_contents(dirname(__DIR__) . '/admin.php');
$mainNavSource = (string) file_get_contents(dirname(__DIR__) . '/main_nav.php');
expectTrue(
    str_contains($adminDashboardSource, 'href="admin_users.php"')
        && str_contains($mainNavSource, "'admin_users.php'"),
    'Správa administrátorov musí byť dostupná z panela aj admin navigácie'
);
expectTrue(
    str_contains($adminUsersSource, "action === 'totp_begin'")
        && str_contains($adminUsersSource, "action === 'totp_enable'")
        && str_contains($adminUsersSource, "action === 'totp_disable'")
        && str_contains($adminUsersSource, "action === 'totp_cancel'")
        && str_contains($adminUsersSource, 'generateTotpSecret()')
        && str_contains($adminUsersSource, 'verifyTotpCode(')
        && str_contains($adminUsersSource, "\$_SESSION['totp_setup_secret']")
        && str_contains($adminUsersSource, 'totp_enabled = 1')
        && str_contains($adminUsersSource, 'totp_secret = NULL')
        && str_contains($adminUsersSource, 'totp_last_used = NULL')
        && !preg_match('/totp_enable[\s\S]*totp_last_used = :period/', $adminUsersSource)
        && preg_match(
            '/totp_begin[\s\S]*!regenerateSession\(\)[\s\S]*totp_setup_secret/s',
            $adminUsersSource
        ) === 1
        && str_contains($adminUsersSource, 'ADMIN_TOTP_SETUP_TTL_SECONDS')
        && str_contains($adminUsersSource, "totp_setup_started_at")
        && str_contains($adminUsersSource, 'Platnosť setup secretu vypršala'),
    'admin_users.php musí umožniť TOTP, TTL setup secretu, bez totp_last_used pri zapnutí a regeneráciu pred secretom'
);
expectTrue(
    str_contains($adminUsersSource, 'totp_enabled, totp_secret, created_at')
        && str_contains($adminUsersSource, '<th scope="col">2FA</th>')
        && str_contains($adminUsersSource, "\$adminTotpOn ? 'Zapnuté' : 'Vypnuté'"),
    'Zoznam administrátorov musí zobrazovať stav 2FA'
);
expectTrue(
    str_contains($adminUsersSource, "action === 'create_admin'")
        && str_contains($adminUsersSource, 'isEmailDomainValid($newAdminEmail)'),
    'Vytvorenie administrátora musí overiť MX/A domény e-mailu (Beh #91)'
);
expectTrue(
    str_contains($adminUsersSource, '$appendAdminFormError')
        && str_contains($adminUsersSource, "str_starts_with(\$action, 'totp_')")
        && str_contains($adminUsersSource, "\$action === 'create_admin'"),
    'CSRF/dôvera v admin_users.php musí hlásiť chybu pri TOTP alebo create_admin (Beh #94)'
);
$contactSource = (string) file_get_contents(dirname(__DIR__) . '/contact.php');
expectTrue(
    str_contains($contactSource, 'isTrustedStateChangingRequest()')
        && str_contains($contactSource, "consumeTimedFormProof('contact'")
        && str_contains($contactSource, 'name="website"'),
    'Kontaktný formulár musí kontrolovať pôvod, časovaný dôkaz aj honeypot'
);
expectTrue(
    str_contains($contactSource, "'contact_global'")
        && str_contains($contactSource, "'contact_sender'")
        && str_contains($contactSource, "'contact_duplicate'")
        && str_contains($contactSource, 'isEmailDomainValid($email)'),
    'Kontaktný formulár musí obmedzovať distribuovaný spam, odosielateľa aj duplicity'
);
expectTrue(
    str_contains($contactSource, '$rateLimitRetryAfter = 86400')
        && str_contains($contactSource, "header('Retry-After: ' . \$rateLimitRetryAfter)")
        && !preg_match("/contact_sender[\s\S]*header\\('Retry-After: 3600'\\)/s", $contactSource),
    'Retry-After pri contact_sender musí byť 86400 s, nie pevných 3600 (Beh #99)'
);
expectTrue(
    str_contains($contactSource, 'minlength="20"')
        && str_contains($contactSource, "clearFormRateLimit(\$pdo, 'contact_duplicate', \$duplicateKey)"),
    'Správa musí mať minimálnu dĺžku a neúspešný zápis musí uvoľniť deduplikačný limit'
);
expectTrue(
    str_contains($contactSource, "te('contact.privacy_notice')")
        && str_contains($contactSource, "langUrl(\$lang, 'privacy.php')"),
    'Kontaktný formulár musí priamo uvádzať prvú vrstvu informácií o spracúvaní a odkaz na zásady'
);
expectTrue(
    str_contains($mainJsSource, 'form[data-submit-once]')
        && str_contains($mainJsSource, 'submitButton.disabled = true')
        && str_contains($mainJsSource, '"pageshow"')
        && str_contains($mainJsSource, 'event.persisted'),
    'Klient musí zabrániť opakovanému odoslaniu dvojklikom'
);
$stylesSource = (string) file_get_contents(dirname(__DIR__) . '/css/styles.css');
expectTrue(
    str_contains($stylesSource, '.contact-form-trap')
        && preg_match('/\.contact-form-trap\s*\{[^}]*display\s*:\s*none/is', $stylesSource) !== 1,
    'Honeypot musí zostať v DOM a nesmie používať display:none'
);
expectTrue(
    preg_match('~DELETE FROM form_rate_limit\s+WHERE\s+\(blocked_until~', $authSource) === 1,
    'Čistenie form_rate_limit musí prerezávať všetky akcie, nie len tú práve vykonávanú'
);
expectTrue(
    !str_contains($authSource, "DELETE FROM form_rate_limit
                     WHERE action = :action"),
    'Čistenie form_rate_limit sa nesmie vrátiť k obmedzeniu na jednu akciu'
);
// Prerezanie viazané len na `checkFormRateLimit()` sa na stránke s nulovou
// prevádzkou formulárov nespustí nikdy: produkčná DB držala IP adresy 47 dní
// (Beh #24, nález z nočnej kontroly DB). Zápis access logu beží pri každej
// požiadavke, takže housekeeping musí visieť aj na ňom.
expectTrue(
    preg_match(
        '~DELETE FROM access_logs WHERE created_at < :cutoff.*?pruneFormRateLimit\(\$pdo\)~s',
        $authSource
    ) === 1,
    'Prerezanie form_rate_limit musí bežať aj v housekeepingu zápisu access logu'
);
expectTrue(
    preg_match('~const FORM_RATE_LIMIT_MAX_AGE_SECONDS = (\d+);~', $authSource, $rateLimitAgeMatch) === 1
        && (int) $rateLimitAgeMatch[1] >= 2 * 86400,
    'Vek prerezania form_rate_limit musí byť aspoň dvojnásobok najdlhšieho okna (86 400 s)'
);
// Prerezanie nesmie zhodiť zápis access logu: chybu si rieši samo.
expectTrue(
    preg_match(
        '~function pruneFormRateLimit\(PDO \$pdo.*?catch \(\\\\Throwable \$cleanupError\)~s',
        $authSource
    ) === 1,
    'pruneFormRateLimit musí odchytávať vlastné chyby'
);
$longestRateLimitWindow = 0;
foreach (['contact.php', 'newsletter.php', 'login.php', 'admin_users.php'] as $rateLimitCaller) {
    preg_match_all(
        '~checkFormRateLimit\(\$pdo,[^)]*?,\s*(\d+)\)~',
        (string) file_get_contents(dirname(__DIR__) . '/' . $rateLimitCaller),
        $windowMatches
    );
    foreach ($windowMatches[1] as $window) {
        $longestRateLimitWindow = max($longestRateLimitWindow, (int) $window);
    }
}
expectTrue(
    $longestRateLimitWindow > 0 && (int) $rateLimitAgeMatch[1] >= 2 * $longestRateLimitWindow,
    'FORM_RATE_LIMIT_MAX_AGE_SECONDS musí pokryť dvojnásobok skutočne najdlhšieho okna v kóde'
);

$reportPath = dirname(__DIR__) . '/audit-reports/db-latest.md';
if (is_file($reportPath)) {
    $lastReport = (string) file_get_contents($reportPath);
    expectTrue(
        preg_match('~Databáza: `~', $lastReport) !== 1,
        'Commitnutý report nesmie obsahovať názov databázy'
    );
    expectTrue(
        preg_match('~\d+\.\d+\.\d+-MariaDB~', $lastReport) !== 1,
        'Commitnutý report nesmie obsahovať presnú verziu servera'
    );
}

// `POLASCIN_ENV_PATH` nie je nastavené ako tajomstvo, takže oba workflowy si
// cestu k env.ini odvodzujú rovnakým defaultom. Keby sa odvodenie rozišlo,
// nočná kontrola by čítala inú konfiguráciu než tá, s ktorou beží aplikácia.
$verifyWorkflow = (string) file_get_contents(dirname(__DIR__) . '/.github/workflows/verify-db.yml');
$envPathDerivation = 'REMOTE_ENV_PATH="${POLASCIN_ENV_PATH:-${REMOTE_PARENT%/}/private/polascin.env.ini}"';
foreach (['deploy.yml' => $deployWorkflow, 'verify-db.yml' => $verifyWorkflow] as $workflowName => $workflowSource) {
    expectTrue(
        str_contains($workflowSource, $envPathDerivation),
        "{$workflowName} musí odvodzovať cestu k env.ini rovnakým defaultom"
    );
}

// Kontrolný skript ani reporty nesmú skončiť vo verejnom web roote.
foreach (['scripts', 'audit-reports'] as $auditOnlyDir) {
    expectTrue(
        preg_match('~(^|\r?\n)' . preg_quote($auditOnlyDir, '~') . '(\r?\n|$)~', $deployIgnoreRules) === 1,
        ".deployignore musí vylúčiť {$auditOnlyDir} z nasadenia"
    );
}

// `.deployignore` a aktívne mazanie v deploy skriptoch sú len jedna vrstva.
// `.cursor/rules/*.mdc` sa raz nasadiť podarilo (Beh #18), takže predpoklad
// „v web roote to nikdy nebude“ už raz neplatil. `.htaccess` preto musí každý
// interný adresár blokovať aj vtedy, keď tam súbory sú, inak smoke check
// hlási 404 z neprítomnosti, nie 403 zo zákazu. Zoznam v `.htaccess` sa nesmie
// rozísť s tým, čo je interné (Beh #29).
$internalWebRootDirs = [
    '.agents',
    '.claude',
    '.codex',
    '.cursor',
    '.idea',
    '.trunk',
    '.vscode',
    'audit-reports',
    'content',
    'hooks',
    'lang',
    'private',
    'scripts',
    'tests',
];
$blockedDirs = [];
if (preg_match('~RewriteRule \^\(([^)]*)\)\(/\.\*\)\?\$ - \[F,L\]~', $htaccessRules, $blockedDirMatch) === 1) {
    $blockedDirs = array_map(
        static fn(string $dir): string => stripslashes($dir),
        explode('|', $blockedDirMatch[1])
    );
}
expectTrue(
    $blockedDirs !== [],
    '.htaccess musí mať RewriteRule so zoznamom zakázaných interných adresárov'
);
expectSame(
    [],
    array_values(array_diff($internalWebRootDirs, $blockedDirs)),
    '.htaccess musí zakázať priamy prístup na každý interný adresár'
);

// Pravidlá Cursoru majú príponu `.mdc`, ktorú zákaz končiaci na `md$`
// nepokrýval. Zákaz musí platiť pre `.md` aj `.mdc`, kdekoľvek súbor pristane.
expectTrue(
    preg_match('~<FilesMatch "\\\.\([^"]*\|mdc\?\|[^"]*\)\$">~', $htaccessRules) === 1,
    '.htaccess musí blokovať .md aj .mdc súbory'
);

// Interné cesty, ktoré vznikli až pre nočný audit, musí smoke check overovať
// rovnako ako `.cursor/rules/*.mdc`, inak by ich nasadenie nikto nezachytil.
// Beh #31: knižnica textov ukladá nahraté súbory do `private/library/`
// a nasadené do `content/library/`. Čítať sa smú len cez `library_file.php`;
// priamy prístup by HTML súbor podal ako stránku v pôvode webu. Sonda na
// existujúci súbor (nie len adresár) dokazuje zákaz, nie iba neexistenciu.
foreach (['/private/', '/content/library/fosfatovy-roztok/work.json', '/content/library/fosfatovy-roztok/fosfatovy-roztok.pdf'] as $libraryProbePath) {
    expectTrue(
        str_contains($deployWorkflow, '"' . $libraryProbePath . '"'),
        "Smoke check po nasadení musí overiť neprístupnosť {$libraryProbePath}"
    );
}
expectTrue(
    is_file(dirname(__DIR__) . '/content/library/fosfatovy-roztok/work.json')
        && is_file(dirname(__DIR__) . '/content/library/fosfatovy-roztok/fosfatovy-roztok.pdf'),
    'Sonda smoke checku na content/library musí mieriť na existujúci súbor'
);

foreach (['/scripts/audit_db_check.php', '/audit-reports/db-latest.md'] as $auditOnlyPath) {
    expectTrue(
        str_contains($deployWorkflow, '"' . $auditOnlyPath . '"'),
        "Smoke check po nasadení musí overiť neprístupnosť {$auditOnlyPath}"
    );
}

// robots.txt má interné adresáre zakazovať rovnako ako content/ a private/:
// nie je to bezpečnostná vrstva, ale zoznam sa nemá rozchádzať s realitou.
foreach (
    [
        '/scripts/',
        '/hooks/',
        '/tests/',
        '/lang/',
        '/audit-reports/',
        '/.cursor/',
        '/.claude/',
        '/.codex/',
        '/.github/',
        '/.idea/',
        '/.trunk/',
        '/.vscode/',
    ] as $robotsPath
) {
    expectTrue(
        in_array($robotsPath, $robotsDisallowedPaths, true),
        "robots.txt musí v skupine User-agent: * zakazovať {$robotsPath}"
    );
}

// Tréningové crawlery majú vlastnú skupinu s Disallow: /. Nesmú spadnúť pod
// User-agent: *, lebo tá web povoľuje. Vyhľadávacie boty v zozname nie sú.
$aiTrainingAgents = [
    'GPTBot',
    'ClaudeBot',
    'anthropic-ai',
    'CCBot',
    'Google-Extended',
    'Applebot-Extended',
    'Bytespider',
    'Meta-ExternalAgent',
    'FacebookBot',
    'Amazonbot',
    'cohere-ai',
    'Diffbot',
    'ImagesiftBot',
    'AI2Bot',
    'Omgilibot',
    'GoogleOther',
    'CommonCrawl',
];
foreach ($aiTrainingAgents as $aiTrainingAgent) {
    expectTrue(
        preg_match(
            '~User-agent:\s*' . preg_quote($aiTrainingAgent, '~') . '\r?\nDisallow:\s*/\s*\r?\n~',
            $robotsTxt
        ) === 1,
        "robots.txt musí tréningovému crawleru {$aiTrainingAgent} zakázať celý web"
    );
}
expectTrue(
    !preg_match('~User-agent:\s*Googlebot\s*\r?\nDisallow:\s*/~', $robotsTxt),
    'robots.txt nesmie zakázať vyhľadávací Googlebot'
);
expectTrue(
    str_contains($authSource, "header('TDM-Reservation: 1');")
        && str_contains($authSource, "header('X-Robots-Tag: noai, noimageai');")
        && str_contains($authSource, "library_file.php"),
    'Každá PHP odpoveď musí niesť TDM Reservation a noai, okrem súboru knižnice'
);
expectTrue(
    str_contains((string) file_get_contents(dirname(__DIR__) . '/head_meta.php'), 'name="tdm-reservation" content="1"')
        && str_contains((string) file_get_contents(dirname(__DIR__) . '/head_meta.php'), 'content="noai, noimageai"'),
    'HTML hlavička musí niesť meta tdm-reservation aj noai'
);
expectTrue(
    str_contains($htaccessRules, 'Header always set TDM-Reservation "1"')
        && str_contains($htaccessRules, 'Header always setifempty X-Robots-Tag "noai, noimageai"'),
    '.htaccess musí výhradu TDM a noai posielať aj na statické súbory'
);
expectTrue(
    str_contains($authSource, "['GET', 'HEAD', 'POST']")
        && str_contains($authSource, 'http_response_code(405);')
        && str_contains($authSource, "header('Allow: GET, HEAD, POST');")
        && strpos($authSource, 'http_response_code(405);') < strpos($authSource, 'session_start()'),
    'auth.php musí odmietnuť iné metódy než GET, HEAD a POST ešte pred session'
);
expectTrue(
    str_contains($authSource, "str_starts_with(\$requestPath, \$scriptPath . '/')")
        && strpos($authSource, "\$scriptPath . '/')") < strpos($authSource, 'session_start()'),
    'auth.php musí adresy s PATH_INFO presmerovať na čistý skript ešte pred session'
);
// Alias /privacy a /terms .htaccess presmeruje 301; vlastné odkazy idú priamo (Beh #48).
expectTrue(
    preg_match("~langUrl\\([^)]*'/(privacy|terms)'~", (string) file_get_contents(dirname(__DIR__) . '/footer.php')) !== 1
        && !str_contains((string) file_get_contents(dirname(__DIR__) . '/js/main.js'), '"/privacy"'),
    'Pätička a cookie banner musia odkazovať priamo na privacy.php a terms.php'
);
// CrystalKidney.png má 1 MB; hero a ikony musia mať zmenšené verzie (Beh #46).
expectTrue(
    !str_contains((string) file_get_contents(dirname(__DIR__) . '/head_meta.php'), 'CrystalKidney.png')
        && !str_contains((string) file_get_contents(dirname(__DIR__) . '/index.php'), 'CrystalKidney.png')
        && is_file(dirname(__DIR__) . '/CrystalKidney-640.webp')
        && filesize(dirname(__DIR__) . '/CrystalKidney-640.webp') < 150000,
    'Šablóny nesmú načítavať 1 MB CrystalKidney.png'
);
// Apache `Header always set` prepíše hlavičku, ktorú poslalo PHP. Na produkcii
// tak súbory knižnice strácali noindex a admin stránky X-Frame-Options DENY.
foreach (['X-Frame-Options', 'Referrer-Policy', 'X-Robots-Tag'] as $phpOwnedHeader) {
    expectTrue(
        preg_match('/^\s*Header\s+(always\s+)?set\s+' . preg_quote($phpOwnedHeader, '/') . '\b/mi', $htaccessRules) !== 1
            && str_contains($htaccessRules, 'Header always setifempty ' . $phpOwnedHeader . ' '),
        ".htaccess nesmie prepísať hlavičku {$phpOwnedHeader}, ktorú nastavuje PHP"
    );
}
foreach (['index.html', 'privacy.html', 'terms.html'] as $tdmFallback) {
    expectTrue(
        str_contains((string) file_get_contents(dirname(__DIR__) . '/' . $tdmFallback), 'name="tdm-reservation" content="1"')
            && str_contains((string) file_get_contents(dirname(__DIR__) . '/' . $tdmFallback), 'content="noai, noimageai"'),
        "{$tdmFallback} musí niesť meta tdm-reservation aj noai"
    );
}
expectTrue(
    str_contains((string) file_get_contents(dirname(__DIR__) . '/library_file.php'), "require_once __DIR__ . '/auth.php';")
        && str_contains((string) file_get_contents(dirname(__DIR__) . '/library_file.php'), 'noindex, noai, noimageai'),
    'Súbor knižnice musí niesť TDM cez auth.php a vlastný X-Robots-Tag noindex/noai'
);

// Nočná kontrola sa musí spustiť pred behom auditnej rutiny (00:00 UTC), inak
// rutina číta report z predchádzajúceho dňa. Samotné „pred polnocou“ nestačí:
// GitHub plánované behy odkladá aj o ~2 h (behy #5 až #7 štartovali 01:27 až 01:45
// UTC namiesto 23:50), preto sa vyžaduje rezerva aspoň 2 hodiny (Beh #24).
// Nočné úlohy bežia v crontabe servera, nie v GitHub Actions (Beh #49).
// Server je v Europe/Bratislava, rutina štartuje o 03:10 miestneho času.
$opsCrontab = (string) file_get_contents(dirname(__DIR__) . '/hooks/ops/crontab.txt');
$opsNightly = (string) file_get_contents(dirname(__DIR__) . '/hooks/ops/nightly.sh');
preg_match_all('~^(\d{1,2}) (\d{1,2}) \* \* \* .*nightly\.sh \| /bin/bash -s (retention|verify-db) ~m', $opsCrontab, $opsJobs, PREG_SET_ORDER);
$opsMinutes = [];
foreach ($opsJobs as $opsJob) {
    $opsMinutes[$opsJob[3]] = (int) $opsJob[2] * 60 + (int) $opsJob[1];
    expectTrue((int) $opsJob[1] !== 0, "cron {$opsJob[3]} nesmie sedieť na celej hodine");
}
expectTrue(
    isset($opsMinutes['retention'], $opsMinutes['verify-db'])
        && $opsMinutes['retention'] < $opsMinutes['verify-db']
        && $opsMinutes['verify-db'] >= 18 * 60,
    'Crontab musí spúšťať retenciu pred večernou kontrolou DB'
);
expectTrue(
    str_contains($opsCrontab, 'show main:hooks/ops/nightly.sh')
        && str_contains($opsNightly, 'show "main:${script_path}"')
        && str_contains($opsNightly, 'scripts/audit_db_check.php')
        && str_contains($opsNightly, 'scripts/retention_cleanup.php'),
    'Nočné úlohy musia brať skripty z vetvy main v repozitári na serveri, nie z web rootu'
);
expectTrue(
    str_contains($opsNightly, 'flock -w 900 9')
        && str_contains($deployScript, "flock -w 900 '\${REMOTE_PARENT%/}/private/ops.lock'"),
    'Nočná kontrola a nasadenie musia zdieľať zámok, aby sa nikdy neprekryli'
);
expectTrue(
    str_contains($opsNightly, 'STATUS: ZLYHANIE') && str_contains($opsNightly, 'git pull -q --rebase origin main'),
    'Nočná kontrola musí pri zlyhaní zapísať report ZLYHANIE a push reportu opakovať'
);
expectTrue(
    str_contains($opsNightly, 'git commit -q -m')
        && !preg_match('~(?:user\.(?:name|email)|GIT_(?:AUTHOR|COMMITTER)_(?:NAME|EMAIL)|--author\b)~i', $opsNightly),
    'Nočná kontrola musí pre autora aj zapisovateľa použiť identitu Git účtu na hostingu'
);
foreach (['deploy.yml' => $deployWorkflow, 'verify-db.yml' => $verifyWorkflow, 'retention-cleanup.yml' => $retentionWorkflow] as $manualWorkflowName => $manualWorkflow) {
    expectTrue(
        preg_match('~^on:\s*\n(\s+workflow_dispatch:.*\n)(?!\s+(push|schedule):)~m', $manualWorkflow) === 1
            && preg_match('~^\s+(push|schedule):~m', $manualWorkflow) !== 1,
        "{$manualWorkflowName} smie byť iba ručná záloha bez push a schedule spúšťača"
    );
}
expectTrue(
    str_contains($deployScript, 'git archive --format=tar HEAD')
        && str_contains($deployScript, 'git status --porcelain --untracked-files=no')
        && str_contains($deployScript, '--dry-run --itemize-changes')
        && str_contains($deployScript, "--exclude-from='\${STAGE}/.deployignore'"),
    'hooks/deploy.sh musí vedieť nasadiť commitnutý HEAD bez lokálneho rsync a so suchým behom'
);
expectTrue(
    preg_match('~\nsmoke_check\n\necho "\[deploy\] Hotovo!~', $deployScript) === 1
        && str_contains($deployScript, '--smoke-only')
        && str_contains($deployScript, '"/newsletter.php" "/login.php" "/privacy.php" "/terms.php"')
        && str_contains($deployScript, '"/deploy_info.php"')
        && str_contains($deployScript, "article\\.php?slug="),
    'hooks/deploy.sh musí po nasadení overiť produkciu ako predtým deploy.yml'
);

// Beh #24: SSH krok „Create remote environment config“ raz padol na
// `Connection closed by <host>` bez zmeny kódu. Keepalive a opakovaný pokus
// musia byť vo všetkých SSH cestách, inak sa prechodný výpadok hostingu vráti.
foreach (
    [
        'deploy.yml' => $deployWorkflow,
        'verify-db.yml' => $verifyWorkflow,
        'hooks/deploy.sh' => $deployScript,
    ] as $sshSourceName => $sshSource
) {
    expectTrue(
        str_contains($sshSource, 'ServerAliveInterval=15')
            && str_contains($sshSource, 'ServerAliveCountMax=4')
            && str_contains($sshSource, 'ConnectionAttempts=3'),
        "{$sshSourceName} musí na SSH používať keepalive a opakované pripojenie"
    );
}
expectTrue(
    str_contains($deployWorkflow, 'SSH zlyhalo po ${attempts} pokusoch pri zápise vzdialenej konfigurácie.'),
    'deploy.yml musí pri zápise env.ini zopakovať SSH po prechodnom dropnutí'
);
expectTrue(
    str_contains($verifyWorkflow, 'ssh_ok=0')
        && str_contains($verifyWorkflow, 'while (( attempts < 3 )); do'),
    'verify-db.yml musí SSH kontrolu DB zopakovať po prechodnom dropnutí'
);

$articleSeedFiles = glob(dirname(__DIR__) . '/content/articles/*.php') ?: [];
expectTrue($articleSeedFiles !== [], 'Adresár content/articles musí obsahovať aspoň jeden blogový príspevok');
foreach ($articleSeedFiles as $articleSeedPath) {
    $articleSeed = require $articleSeedPath;
    $articleFile = basename($articleSeedPath);
    expectTrue(
        is_array($articleSeed)
            && preg_match('/^[a-z0-9-]+$/', (string) ($articleSeed['slug'] ?? '')) === 1
            && array_diff(array_keys(appLanguages()), array_keys($articleSeed['translations'] ?? [])) === [],
        "{$articleFile} musí mať slug a preklad v každom jazyku stránky"
    );
    foreach (array_keys(appLanguages()) as $articleLang) {
        $payload = $articleSeed['translations'][$articleLang];
        $clean = sanitizeHtmlContent((string) ($payload['content'] ?? ''));
        expectTrue(
            trim((string) ($payload['title'] ?? '')) !== ''
                && appTextLength((string) ($payload['title'] ?? '')) <= 255
                && trim((string) ($payload['excerpt'] ?? '')) !== ''
                && $clean !== '',
            "{$articleFile} ({$articleLang}) musí mať názov, úryvok aj bezpečný HTML obsah"
        );
        expectTrue(
            !str_contains(strtolower($clean), '<script')
                && !str_contains($clean, 'contact.php'),
            "{$articleFile} ({$articleLang}) nesmie po sanitizácii obsahovať skript ani výzvu na kontakt"
        );
        expectTrue(
            trim((string) ($payload['image_alt'] ?? '')) !== ''
                && appTextLength((string) $payload['image_alt']) <= 255,
            "{$articleFile} ({$articleLang}) musí mať alt text obálky do 255 znakov"
        );
    }
    $coverPath = normalizeArticleCoverPath((string) ($articleSeed['image'] ?? ''));
    $slug = (string) $articleSeed['slug'];
    expectTrue(
        $coverPath === 'images/articles/' . $slug . '.webp'
            && is_file(dirname(__DIR__) . '/' . $coverPath),
        "{$articleFile} musí mať obálku images/articles/{$slug}.webp"
    );
    $coverInfo = getimagesize(dirname(__DIR__) . '/' . $coverPath);
    expectTrue(
        is_array($coverInfo)
            && (string) ($coverInfo['mime'] ?? '') === 'image/webp'
            && (int) $coverInfo[0] >= 1200
            && (int) $coverInfo[1] >= 675,
        "{$articleFile} musí mať širokú WebP obálku"
    );
    expectTrue(
        str_contains($setupDbSource, $articleFile),
        "setup_db.php musí {$articleFile} vložiť idempotentnou migráciou"
    );
    // Seed sa vkladá pri nasadení a verejné dotazy filtrujú `published_at <= NOW()`.
    // Čas v budúcnosti teda článok po nasadení skryje a doteraz si zakaždým
    // vyžiadal samostatnú opravnú migráciu (2026092403, 2026092406). Pipeline
    // článkov predpisuje „teraz“; tento test beží v deploy.yml ešte pred nasadením.
    $seedPublishedAt = DateTimeImmutable::createFromFormat(
        'Y-m-d H:i:s',
        (string) ($articleSeed['published_at'] ?? ''),
        new DateTimeZone('Europe/Bratislava')
    );
    expectTrue(
        $seedPublishedAt instanceof DateTimeImmutable
            && $seedPublishedAt <= new DateTimeImmutable('now', new DateTimeZone('Europe/Bratislava')),
        "{$articleFile} musí mať published_at vo formáte Y-m-d H:i:s a nie v budúcnosti, inak ho verejné stránky po nasadení skryjú"
    );
}
expectTrue(
    str_contains($setupDbSource, 'function seedPublishedArticleFromFile'),
    'setup_db.php musí články vkladať spoločnou funkciou, nie kopírovať INSERT do každej migrácie'
);
expectTrue(
    str_contains($setupDbSource, '2026091706_article_all_language_translations'),
    'setup_db.php musí jazykové mutácie článkov vložiť migráciou'
);
expectTrue(
    normalizeArticleCoverPath('../etc/passwd') === null
        && normalizeArticleCoverPath('https://evil.example/x.webp') === null
        && normalizeArticleCoverPath('images/articles/not-a-slug.webp') === 'images/articles/not-a-slug.webp',
    'Cesta obálky smie byť len súbor v images/articles/'
);
expectTrue(
    articleCoverSrc(null, 'lekar-ako-pacient-glp1-a-kortikosteroidy')
        === 'images/articles/lekar-ako-pacient-glp1-a-kortikosteroidy.webp',
    'Obálka sa musí dať nájsť podľa slugu, aj keď stĺpec image ešte nie je v SELECT'
);
$articleTemplate = (string) file_get_contents(dirname(__DIR__) . '/article.php');
$articlesTemplate = (string) file_get_contents(dirname(__DIR__) . '/articles.php');
expectTrue(
    preg_match('/\$perPage\s*=\s*21\s*;/', $articlesTemplate) === 1,
    'Blog musí stránkovať zoznam po 21 článkoch'
);
$homeTemplate = (string) file_get_contents(dirname(__DIR__) . '/index.php');
$articleCss = (string) file_get_contents(dirname(__DIR__) . '/css/styles.css');
expectTrue(
    str_contains($articleTemplate, 'articleCoverHtml(')
        && str_contains($articleTemplate, 'class="article-cover"')
        && str_contains($articlesTemplate, 'articleCoverHtml(')
        && str_contains($homeTemplate, 'articleCoverHtml('),
    'Detail, zoznam aj homepage musia vykresliť obálku článku'
);
expectTrue(
    str_contains($articleCss, '.article-cover')
        && str_contains($articleCss, '.card-cover'),
    'CSS musí mať štýly pre obálku v detaile aj na kartách'
);

// ── Beh #27: obálky článkov, cache statických prostriedkov, kotva `$` ────────
// Migrácia `2026091705_article_cover_images` pridala stĺpce `image`
// a `image_alt` a seeder ich plní vo všetkých desiatich jazykoch, ale čítacia
// cesta ich nevyberala. Obálka sa preto našla len vďaka tomu, že sa súbor volá
// rovnako ako slug, a jazykovo špecifický alt text (aj `og:image:alt`) sa nikdy
// nepoužil: namiesto neho sa opakoval titulok článku. Rovnaký vzor drift ako
// „stĺpec je v schéme, ale nie v SELECTe“ stráži tento test v oboch smeroch.
$helpersSource = (string) file_get_contents(dirname(__DIR__) . '/helpers.php');
expectTrue(
    preg_match('~SELECT id, title, slug, excerpt, image, image_alt, author, lang~', $helpersSource) === 1,
    'getPublishedArticles() musí vyberať aj stĺpce image a image_alt'
);
expectTrue(
    preg_match('~ORDER BY is_top DESC, published_at DESC, id DESC~', $helpersSource) === 1,
    'getPublishedArticles() musí dať Top navrch a zvyšok radiť od najnovšieho'
);
expectTrue(
    preg_match('~\$columns = "id, title, slug, excerpt, image, image_alt, content, author~', $helpersSource) === 1,
    'getArticleBySlug() musí vyberať aj stĺpce image a image_alt'
);
expectTrue(
    str_contains($setupDbSource, 'image VARCHAR(255) NULL')
        && str_contains($setupDbSource, 'image_alt VARCHAR(255) NULL'),
    'setup_db.php musí mať stĺpce obálky aj v CREATE TABLE pre čistú inštaláciu'
);
expectTrue(
    articleCoverSrc('images/articles/lekar-ako-pacient-glp1-a-kortikosteroidy.webp', null)
        === 'images/articles/lekar-ako-pacient-glp1-a-kortikosteroidy.webp',
    'Obálka sa musí dať nájsť podľa stĺpca image aj bez slugu'
);

// Kotva `$` bez modifikátora `D` prepúšťa vstup zakončený novým riadkom.
// Tu to nebolo zneužiteľné (is_file, prepared statements), ale validácia má
// platiť presne tak, ako je napísaná.
expectTrue(
    articleCoverSrc(null, "lekar-ako-pacient-glp1-a-kortikosteroidy\n") === null,
    'Slug zakončený novým riadkom nesmie prejsť validáciou obálky'
);
$newsletterSource = (string) file_get_contents(dirname(__DIR__) . '/newsletter.php');
expectTrue(
    str_contains($newsletterSource, "te('newsletter.privacy_notice')")
        && str_contains($newsletterSource, "langUrl(\$lang, 'privacy.php')"),
    'Newsletter musí priamo uvádzať prvú vrstvu informácií o súhlase, retencii a odhlásení'
);
expectTrue(
    str_contains($newsletterSource, "consumeTimedFormProof('newsletter'")
        && str_contains($newsletterSource, 'name="website"')
        && str_contains($newsletterSource, "generateTimedFormProof('newsletter')")
        && str_contains($newsletterSource, 'data-submit-once'),
    'Odber newslettera musí mať časovaný dôkaz, honeypot a ochranu pred dvojklikom (Beh #95)'
);
foreach (array_keys(appLanguages()) as $noticeLang) {
    $noticeCatalogue = require dirname(__DIR__) . '/lang/' . $noticeLang . '.php';
    expectTrue(
        !empty($noticeCatalogue['contact.privacy_notice'])
            && !empty($noticeCatalogue['newsletter.privacy_notice']),
        "Katalóg {$noticeLang} musí obsahovať informačné texty pri oboch formulároch"
    );
}
expectSame(
    4,
    preg_match_all('~preg_match\(\'/\^\[a-f0-9\]\{48\}\$/\'~', $newsletterSource),
    'Kontroly newsletterových tokenov by nemali používať nepotrebný modifikátor D'
);
expectSame(
    0,
    preg_match_all('~preg_match\(\'/\^\[a-f0-9\]\{48\}\$/D\'~', $newsletterSource),
    'V newsletter.php sa nepoužíva modifikátor D'
);

// Statické prostriedky sa podávali bez Cache-Control, takže každá návšteva
// ťahala CSS, JS aj obálky článkov znova. CSS a JS sú verziované cez
// `?v=<filemtime>` (a v statických fallbackoch pinom, ktorý stráži test vyššie),
// takže smú byť immutable; obrázky a fonty verziované nie sú.
expectTrue(
    preg_match('~<FilesMatch "\\\\\.\(css\|js\)\$">\s*\n\s*Header always set Cache-Control "public, max-age=31536000, immutable"~', $htaccessRules) === 1,
    '.htaccess musí verziované CSS a JS cachovať natrvalo'
);
expectTrue(
    preg_match('~<FilesMatch "\\\\\.\(webp\|avif\|png\|jpe\?g\|gif\|svg\|ico\|woff2\?\|ttf\|otf\|eot\)\$">\s*\n\s*Header always set Cache-Control "public, max-age=2592000"~', $htaccessRules) === 1,
    '.htaccess musí neverziované obrázky a fonty cachovať konzervatívne (30 dní)'
);
expectTrue(
    str_contains($deployWorkflow, 'article\.php?slug=')
        && str_contains($deployWorkflow, 'Detail článku vracia'),
    'Smoke check musí overiť aj detail článku, nielen zoznam'
);
expectTrue(
    str_contains($deployWorkflow, '/css/styles.css')
        && str_contains($deployWorkflow, 'bez hlavičky Cache-Control'),
    'Smoke check musí overiť Cache-Control na statickom prostriedku'
);

// ── Obálka v admin rozhraní a JPEG variant pre Open Graph ────────────────────
// Beh #27 nechal obe veci ako odporúčanie: obálku nebolo možné nastaviť
// z admina (stĺpce boli len v seederi) a `og:image` bol WebP, ktorý LinkedIn
// nezobrazí. Testy držia obe doplnenia na mieste.
$adminArticles = (string) file_get_contents(dirname(__DIR__) . '/admin_articles.php');
expectTrue(
    str_contains($adminArticles, 'image = :image, image_alt = :image_alt')
        && str_contains($adminArticles, 'INSERT INTO articles (title, slug, excerpt, image, image_alt, content'),
    'Admin musí obálku zapisovať pri úprave aj pri vytvorení článku'
);
expectTrue(
    str_contains($adminArticles, "action === 'toggle_top'")
        && str_contains($adminArticles, 'Top (Navrchu)')
        && str_contains($adminArticles, 'translation_group = :group')
        && str_contains($adminArticles, 'lang-chips'),
    'Admin musí spravovať článok ako skupinu jazykov a vedieť ju označiť ako Top (Navrchu)'
);
expectTrue(
    str_contains($adminArticles, 'name="image"')
        && str_contains($adminArticles, 'name="image_alt"')
        && str_contains($adminArticles, 'availableArticleCovers()'),
    'Admin formulár musí mať pole obálky aj alternatívneho textu z ponuky súborov'
);
expectTrue(
    str_contains($adminArticles, 'normalizeArticleCoverPath($image)')
        && str_contains($adminArticles, "!is_file(__DIR__ . '/' . \$image)"),
    'Admin musí zvolenú obálku validovať cestou aj existenciou súboru'
);
expectTrue(
    str_contains($adminArticles, '$coverMissing'),
    'Admin musí uloženú obálku ponechať v ponuke aj keď súbor na disku chýba'
);
// Ponuka sa berie z disku, takže do stĺpca `image` sa nedá dostať nič,
// čo by `normalizeArticleCoverPath()` odmietla.
foreach (availableArticleCovers() as $offeredCover) {
    expectTrue(
        normalizeArticleCoverPath($offeredCover) === $offeredCover
            && is_file(dirname(__DIR__) . '/' . $offeredCover),
        "Ponúkaná obálka {$offeredCover} musí prejsť validáciou aj existovať"
    );
}
expectTrue(
    !in_array('images/articles/og', availableArticleCovers(), true)
        && array_filter(availableArticleCovers(), static fn(string $c): bool => str_contains($c, '/og/')) === [],
    'JPEG odvodeniny z podadresára og/ sa nesmú ponúkať ako obálka'
);

// Každá WebP obálka musí mať JPEG dvojičku pre Open Graph, inak by nový článok
// prišiel o náhľad na sieťach, ktoré WebP nevykreslia.
$coverSources = glob(dirname(__DIR__) . '/images/articles/*.webp') ?: [];
expectTrue($coverSources !== [], 'V images/articles/ musí byť aspoň jedna obálka');
foreach ($coverSources as $coverSource) {
    $coverName = basename($coverSource, '.webp');
    $ogTwin = dirname(__DIR__) . '/images/articles/og/' . $coverName . '.jpg';
    expectTrue(
        is_file($ogTwin),
        "Obálka {$coverName}.webp musí mať JPEG dvojičku v images/articles/og/ (php scripts/make_og_covers.php)"
    );
    if (is_file($ogTwin)) {
        $ogInfo = getimagesize($ogTwin);
        expectTrue(
            is_array($ogInfo) && $ogInfo['mime'] === 'image/jpeg' && $ogInfo[0] >= 1200 && $ogInfo[1] >= 630,
            "JPEG dvojička {$coverName}.jpg musí byť skutočný JPEG s rozmermi aspoň 1200×630"
        );
    }
    expectTrue(
        articleCoverSocialSrc('images/articles/' . $coverName . '.webp', null)
            === 'images/articles/og/' . $coverName . '.jpg',
        "Open Graph musí pre {$coverName} podsunúť JPEG, nie WebP"
    );
}
// Karty na úvodnej stránke a v zozname článkov ťahali plnú obálku 1600 px
// (až 124 kB) do miesta širokého okolo 400 px. Každá obálka preto potrebuje
// zmenšeniny pre `srcset` a karty ich musia aj ponúknuť.
expectSame(
    'const CARD_WIDTHS = [' . implode(', ', ARTICLE_CARD_COVER_WIDTHS) . '];',
    preg_match('~const CARD_WIDTHS = \[[0-9, ]+\];~', (string) file_get_contents(dirname(__DIR__) . '/scripts/make_og_covers.php'), $cardWidthsMatch) === 1 ? $cardWidthsMatch[0] : '',
    'Šírky zmenšenín v make_og_covers.php sa musia zhodovať s ARTICLE_CARD_COVER_WIDTHS'
);
foreach ($coverSources as $coverSource) {
    $coverName = basename($coverSource, '.webp');
    $coverWidth = (int) (getimagesize($coverSource)[0] ?? 0);
    foreach (ARTICLE_CARD_COVER_WIDTHS as $cardWidth) {
        $cardVariant = dirname(__DIR__) . '/images/articles/card/' . $coverName . '-' . $cardWidth . '.webp';
        $cardInfo = is_file($cardVariant) ? getimagesize($cardVariant) : false;
        expectTrue(
            is_array($cardInfo) && $cardInfo['mime'] === 'image/webp' && $cardInfo[0] === $cardWidth,
            "Obálka {$coverName}.webp musí mať zmenšeninu card/{$coverName}-{$cardWidth}.webp (php scripts/make_og_covers.php)"
        );
    }
    $cardHtml = articleCoverHtml(['slug' => $coverName], 'card-cover', true, true, CARD_COVER_SIZES);
    expectTrue(
        str_contains($cardHtml, 'srcset="images/articles/card/' . $coverName . '-480.webp 480w, images/articles/card/' . $coverName . '-960.webp 960w, images/articles/' . $coverName . '.webp ' . $coverWidth . 'w"')
            && str_contains($cardHtml, 'sizes="' . CARD_COVER_SIZES . '"'),
        "Karta s obálkou {$coverName} musí ponúknuť srcset so zmenšeninami"
    );
}
expectTrue(
    !str_contains(articleCoverHtml(['slug' => basename($coverSources[0] ?? '', '.webp')], 'article-cover-img', false), 'srcset='),
    'Obálka bez parametra sizes zostáva bez srcset'
);
expectTrue(
    str_contains((string) file_get_contents(dirname(__DIR__) . '/article.php'), "articleCoverHtml(\$article, 'article-cover-img', false, false, ARTICLE_COVER_SIZES)"),
    'Detail článku musí obálke posielať ARTICLE_COVER_SIZES, aby menšie displeje nesťahovali 1600 px'
);
foreach (['index.php', 'articles.php'] as $cardTemplate) {
    expectTrue(
        str_contains((string) file_get_contents(dirname(__DIR__) . '/' . $cardTemplate), "articleCoverHtml(\$article, 'card-cover', true, true, CARD_COVER_SIZES)"),
        "{$cardTemplate} musí kartám posielať CARD_COVER_SIZES"
    );
}
expectTrue(
    articleCoverSocialSrc(null, 'neexistujuci-slug') === null,
    'Bez obálky nesmie articleCoverSocialSrc() nič vymyslieť'
);
$headMetaSource = (string) file_get_contents(dirname(__DIR__) . '/head_meta.php');
expectTrue(
    str_contains($headMetaSource, 'property="og:image:type"')
        && str_contains($headMetaSource, "\$ogImageType = \$ogImageType ?? 'image/jpeg'"),
    'head_meta.php musí emitovať og:image:type s JPEG predvoľbou'
);
expectTrue(
    str_contains((string) file_get_contents(dirname(__DIR__) . '/article.php'), 'articleCoverSocialSrc('),
    'Detail článku musí do og:image posielať sociálny variant obálky'
);
$ogGenerator = (string) file_get_contents(dirname(__DIR__) . '/scripts/make_og_covers.php');
expectTrue(
    str_contains($ogGenerator, "PHP_SAPI !== 'cli'"),
    'Generátor OG obálok musí odmietnuť spustenie cez web'
);
// Rúra do `head` zavrie predchádzajúcemu príkazu výstup a zelený smoke check
// potom hlási `curl: (23)` alebo „Broken pipe“: vyzerá to ako chyba nasadenia.
// Stalo sa to dvakrát (Beh #27 pri sitemape, Beh #28 pri og:image), preto
// vzor v smoke checku stráži test. Namiesto rúry: `grep -m 1` a expanzia.
$deployHeadPipes = [];
foreach (explode("\n", $deployWorkflow) as $lineNumber => $deployLine) {
    $trimmed = ltrim($deployLine);
    if ($trimmed === '' || str_starts_with($trimmed, '#')) {
        continue;
    }
    if (preg_match('~\|\s*head\b~', $deployLine) === 1) {
        $deployHeadPipes[] = $lineNumber + 1;
    }
}
expectSame(
    [],
    $deployHeadPipes,
    'deploy.yml nesmie rúrou posielať výstup do head (Broken pipe v zelenom behu)'
);
expectTrue(
    str_contains($deployWorkflow, 'grep -m 1 -o'),
    'Smoke check musí prvý výskyt brať cez grep -m 1, nie cez head'
);
expectTrue(
    str_contains($deployWorkflow, 'property="og:image" content=')
        && str_contains($deployWorkflow, 'og:image nie je dostupný ako obrázok'),
    'Smoke check musí overiť, že og:image z detailu článku je na produkcii dostupný'
);
$pipelineRule = (string) file_get_contents(dirname(__DIR__) . '/.cursor/rules/blog-article-pipeline.mdc');
expectTrue(
    str_contains($pipelineRule, 'scripts/make_og_covers.php'),
    'Pipeline blogu musí generovanie OG obálky spomínať, inak ju ďalší článok vynechá'
);

function libraryTestRemoveTree(string $dir): void {
    if (!is_dir($dir)) {
        return;
    }
    $items = scandir($dir);
    if (!is_array($items)) {
        return;
    }
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        $path = $dir . DIRECTORY_SEPARATOR . $item;
        if (is_dir($path) && !is_link($path)) {
            libraryTestRemoveTree($path);
            continue;
        }
        unlink($path);
    }
    rmdir($dir);
}

$libraryTestRoot = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'polascin-library-' . bin2hex(random_bytes(4));
$libraryShipped = $libraryTestRoot . DIRECTORY_SEPARATOR . 'shipped';
$libraryUploads = $libraryTestRoot . DIRECTORY_SEPARATOR . 'uploads';
try {
    libraryUseRoots([
        'shipped' => $libraryShipped,
        'uploads' => $libraryUploads,
    ]);

    expectSame(null, libraryFind('..'), 'Knižnica nesmie načítať slug s cestou nahor');
    expectSame(null, libraryFind('Nie'), 'Knižnica nesmie načítať slug s veľkými písmenami');

    $libraryText = libraryInstallWork('shipped', 'Poznámka', 'md', "# Nadpis\n\nAhoj <script>alert(1)</script> a [web](https://polascin.net/).\n");
    expectTrue($libraryText['ok'], 'Markdown sa musí dať uložiť');
    $libraryTextWork = libraryFind((string) $libraryText['slug']);
    expectTrue(is_array($libraryTextWork), 'Uložený markdown sa musí nájsť');
    $libraryRendered = is_array($libraryTextWork) ? (string) libraryReadableHtml($libraryTextWork) : '';
    expectTrue(str_contains($libraryRendered, '<h2>Nadpis</h2>'), 'Markdown nadpis sa musí vykresliť');
    expectTrue(str_contains($libraryRendered, 'https://polascin.net/'), 'Markdown odkaz musí zostať');
    expectTrue(!str_contains($libraryRendered, '<script>'), 'Markdown nesmie prepustiť HTML zo súboru');
    expectTrue(str_contains($libraryRendered, '&lt;script&gt;'), 'Markdown musí HTML escapovať');
    // Beh #31: `*` v URL sa menila na `<em>` vnútri atribútu `href`.
    $libraryStarLink = libraryRenderMarkdown("Pozri [**zdroj**](https://example.com/a*b*c) a *kurzíva*.\n");
    expectTrue(str_contains($libraryStarLink, 'href="https://example.com/a*b*c"'), 'Markdown nesmie meniť hviezdičky v URL odkazu');
    expectTrue(str_contains($libraryStarLink, '<strong>zdroj</strong></a>'), 'Markdown musí zvýrazniť popis odkazu');
    expectTrue(str_contains($libraryStarLink, '<em>kurzíva</em>'), 'Markdown musí zvýrazniť text mimo odkazu');

    $libraryHtml = libraryInstallWork('uploads', 'Stránka', 'html', '<p>Ahoj</p><script>alert(1)</script>');
    expectTrue($libraryHtml['ok'], 'HTML sa musí dať uložiť');
    $libraryHtmlWork = libraryFind((string) $libraryHtml['slug']);
    $libraryHtmlRendered = is_array($libraryHtmlWork) ? (string) libraryReadableHtml($libraryHtmlWork) : '';
    expectTrue(str_contains($libraryHtmlRendered, 'Ahoj'), 'Sanitizované HTML musí ponechať text');
    expectTrue(!str_contains($libraryHtmlRendered, '<script'), 'Sanitizované HTML nesmie obsahovať script');
    expectTrue(!str_contains($libraryHtmlRendered, 'alert'), 'Sanitizované HTML nesmie ponechať obsah scriptu');

    $libraryPdf = libraryInstallWork('shipped', 'Dokument', 'pdf', "%PDF-1.4\n1 0 obj\n");
    expectTrue($libraryPdf['ok'], 'PDF sa musí dať uložiť');
    $libraryPdfWork = libraryFind((string) $libraryPdf['slug']);
    expectSame('pdf', is_array($libraryPdfWork) ? (string) $libraryPdfWork['kind'] : '', 'PDF musí mať druh pdf');
    expectSame(null, is_array($libraryPdfWork) ? libraryReadableHtml($libraryPdfWork) : 'x', 'PDF sa nesmie vykresliť ako HTML');
    expectSame(APP_DEFAULT_LANGUAGE, is_array($libraryPdfWork) ? (string) $libraryPdfWork['lang'] : '', 'Dielo bez jazyka je v predvolenom jazyku');
    $libraryGerman = libraryInstallWork('shipped', 'Deutsch', 'txt', "Text\n", ['lang' => 'DE']);
    $libraryGermanWork = $libraryGerman['ok'] ? libraryFind((string) $libraryGerman['slug']) : null;
    expectSame('de', is_array($libraryGermanWork) ? (string) $libraryGermanWork['lang'] : '', 'Jazyk diela sa uloží a načíta normalizovaný');
    $libraryUnknownLang = libraryInstallWork('shipped', 'Neznámy', 'txt', "Text\n", ['lang' => 'xx']);
    $libraryUnknownLangWork = $libraryUnknownLang['ok'] ? libraryFind((string) $libraryUnknownLang['slug']) : null;
    expectSame(APP_DEFAULT_LANGUAGE, is_array($libraryUnknownLangWork) ? (string) $libraryUnknownLangWork['lang'] : '', 'Nepodporovaný jazyk diela padne na predvolený');

    expectTrue(!libraryInstallWork('shipped', 'Binárka', 'txt', "text\0skryty")['ok'], 'Text s nulovým bajtom sa nesmie uložiť');
    expectTrue(!libraryInstallWork('shipped', 'Falošné PDF', 'pdf', '<html>nie pdf</html>')['ok'], 'Súbor bez PDF hlavičky sa nesmie uložiť ako PDF');

    $librarySecretDir = $libraryShipped . DIRECTORY_SEPARATOR . 'tajne';
    mkdir($librarySecretDir, 0755, true);
    file_put_contents($libraryShipped . DIRECTORY_SEPARATOR . 'secret.txt', 'TAJOMSTVO');
    file_put_contents(
        $librarySecretDir . DIRECTORY_SEPARATOR . 'work.json',
        json_encode([
            'title' => 'Únik',
            'filename' => '../secret.txt',
            'added_at' => '2026-09-26',
        ], JSON_THROW_ON_ERROR)
    );
    expectSame(null, libraryFind('tajne'), 'Knižnica nesmie čítať súbor mimo priečinka diela');
    expectSame([], array_values(array_filter(
        libraryList(),
        static fn(array $item): bool => (string) $item['slug'] === 'tajne'
    )), 'Neplatné dielo nesmie byť v zozname');

    $libraryUpload = libraryInstallWork('uploads', 'Nahraté', 'txt', "Riadok\n");
    expectTrue($libraryUpload['ok'] && libraryDeleteUpload((string) $libraryUpload['slug']), 'Nahratý text sa musí dať zmazať');
    expectSame(null, libraryFind((string) $libraryUpload['slug']), 'Zmazaný text sa už nesmie nájsť');
    expectTrue(!libraryDeleteUpload((string) $libraryText['slug']), 'Text nasadený s webom sa z administrácie nesmie zmazať');
    expectTrue(is_array(libraryFind((string) $libraryText['slug'])), 'Text nasadený s webom musí po pokuse o zmazanie zostať');

    $libraryDisposition = libraryContentDisposition(false, "zly\r\nX-Injected: 1.pdf");
    expectTrue(!str_contains($libraryDisposition, "\r") && !str_contains($libraryDisposition, "\n"), 'Content-Disposition nesmie obsahovať nový riadok');
    expectTrue(str_contains($libraryDisposition, 'attachment;'), 'Sťahovanie musí byť príloha');
    expectSame(
        'bezpecne.pdf',
        libraryDownloadName([
            'slug' => 'bezpecne',
            'extension' => 'pdf',
            'original_name' => 'evil.php.pdf',
        ]),
        'Názov na stiahnutie nesmie obsahovať .php'
    );
    expectTrue(str_contains(libraryFileUrl('poznamka', true), 'download=1'), 'Odkaz na stiahnutie musí žiadať prílohu');

    $libraryEtagWork = ['slug' => 'poznamka', 'filename' => 'a.pdf', 'bytes' => 10, 'mtime' => 1700000000];
    $libraryEtagInline = libraryEtag($libraryEtagWork, true);
    expectTrue(preg_match('/^"[0-9a-f]{32}"$/', $libraryEtagInline) === 1, 'ETag knižnice musí byť silný a v úvodzovkách');
    expectTrue($libraryEtagInline !== libraryEtag($libraryEtagWork, false), 'Inline PDF a príloha musia mať iný ETag');
    expectTrue(
        $libraryEtagInline !== libraryEtag(['mtime' => 1700000001] + $libraryEtagWork, true),
        'Zmena súboru musí zmeniť ETag'
    );
    expectTrue(libraryRequestIsFresh($libraryEtagInline, 1700000000, ['HTTP_IF_NONE_MATCH' => '"x", ' . $libraryEtagInline]), 'Zhodný ETag zo zoznamu musí dať 304');
    expectTrue(libraryRequestIsFresh($libraryEtagInline, 1700000000, ['HTTP_IF_NONE_MATCH' => 'W/' . $libraryEtagInline]), 'Slabé porovnanie ETag musí dať 304');
    expectTrue(!libraryRequestIsFresh($libraryEtagInline, 1700000000, ['HTTP_IF_NONE_MATCH' => '"iny"']), 'Iný ETag nesmie dať 304');
    expectTrue(
        !libraryRequestIsFresh($libraryEtagInline, 1700000000, [
            'HTTP_IF_NONE_MATCH' => '"iny"',
            'HTTP_IF_MODIFIED_SINCE' => gmdate('D, d M Y H:i:s', 1800000000) . ' GMT',
        ]),
        'If-None-Match má prednosť pred If-Modified-Since'
    );
    expectTrue(libraryRequestIsFresh($libraryEtagInline, 1700000000, ['HTTP_IF_MODIFIED_SINCE' => gmdate('D, d M Y H:i:s', 1700000000) . ' GMT']), 'Nezmenený súbor od dátumu musí dať 304');
    expectTrue(!libraryRequestIsFresh($libraryEtagInline, 1700000000, ['HTTP_IF_MODIFIED_SINCE' => gmdate('D, d M Y H:i:s', 1699999999) . ' GMT']), 'Novší súbor nesmie dať 304');
    expectTrue(!libraryRequestIsFresh($libraryEtagInline, 1700000000, ['HTTP_IF_MODIFIED_SINCE' => 'nezmysel']), 'Neplatný dátum nesmie dať 304');
    expectTrue(!libraryRequestIsFresh($libraryEtagInline, 1700000000, []), 'Bez podmienky sa súbor posiela celý');
    expectTrue(is_int(libraryFind((string) $libraryText['slug'])['mtime'] ?? null), 'Dielo knižnice musí niesť čas zmeny súboru');
} finally {
    libraryUseRoots(null);
    libraryTestRemoveTree($libraryTestRoot);
}

expectTrue(requestBodyExceededPostLimit(['CONTENT_LENGTH' => '9000'], [], [], 8000), 'Telo nad post_max_size sa musí rozpoznať');
expectTrue(!requestBodyExceededPostLimit(['CONTENT_LENGTH' => '7000'], [], [], 8000), 'Telo pod limitom nie je pretečenie');
expectTrue(!requestBodyExceededPostLimit(['CONTENT_LENGTH' => '9000'], ['csrf_token' => 'x'], [], 8000), 'Prijatý POST nie je pretečenie');
expectTrue(!requestBodyExceededPostLimit(['CONTENT_LENGTH' => 'abc'], [], [], 8000), 'Neplatná dĺžka nie je pretečenie');
expectTrue(!requestBodyExceededPostLimit([], [], [], 8000), 'Bez Content-Length nie je pretečenie');
$sitemapSource = (string) file_get_contents(dirname(__DIR__) . '/sitemap.php');
expectTrue(
    str_contains($sitemapSource, "'lists_articles' => true")
        && str_contains($sitemapSource, '$latestArticleByLang[$language]')
        && str_contains($sitemapSource, "'lists_library' => true")
        && strpos($sitemapSource, '$articleRows = $articleStmt->fetchAll()') < strpos($sitemapSource, '$staticPages = ['),
    'lastmod domovskej stránky, zoznamu článkov a knižnice musí rásť s najnovším obsahom'
);
$renderHeadMetaForTest = static function (array $vars): string {
    extract($vars);
    ob_start();
    include dirname(__DIR__) . '/head_meta.php';

    return (string) ob_get_clean();
};
$headSingleLanguage = $renderHeadMetaForTest(['languageAlternates' => [], 'ogLocaleLang' => 'en']);
expectTrue(str_contains($headSingleLanguage, '<meta property="og:locale" content="en_US">'), 'og:locale musí byť jazyk obsahu, nie rozhrania');
expectTrue(!str_contains($headSingleLanguage, 'og:locale:alternate'), 'Obsah bez prekladu nesmie ohlasovať og:locale:alternate');
$headAllLanguages = $renderHeadMetaForTest([]);
expectSame(count(appLanguages()) - 1, substr_count($headAllLanguages, 'og:locale:alternate'), 'Stránka vo všetkých jazykoch ohlási ostatné lokality');
expectTrue(str_contains((string) file_get_contents(dirname(__DIR__) . '/article.php'), '$ogLocaleLang = $articleLang;'), 'Článok musí nastaviť og:locale podľa jazyka článku');
$contentBlockPdo = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
$contentBlockPdo->exec("CREATE TABLE content_blocks (block_key TEXT, content TEXT, lang TEXT, is_active INTEGER)");
$contentBlockPdo->exec("INSERT INTO content_blocks VALUES ('hero_title', '<b>Ahoj</b> &amp; svet', 'sk', 1), ('hero_title', 'Hello', 'en', 1), ('about_who', 'Skryté', 'sk', 0), ('about_intro', '', 'sk', 1)");
expectSame('Ahoj & svet', getContentBlock($contentBlockPdo, 'hero_title', 'x', 'sk'), 'Blok obsahu sa číta podľa jazyka a bez HTML');
expectSame('Hello', getContentBlock($contentBlockPdo, 'hero_title', 'x', 'en'), 'Iný jazyk má vlastný blok');
expectSame('Predvolené', getContentBlock($contentBlockPdo, 'about_who', 'Predvolené', 'sk'), 'Neaktívny blok sa nahradí prekladom');
expectSame('Predvolené', getContentBlock($contentBlockPdo, 'about_intro', 'Predvolené', 'sk'), 'Prázdny blok sa nahradí prekladom');
expectSame('Náhrada', getContentBlock($contentBlockPdo, 'chyba', 'Náhrada', 'de'), 'Jazyk bez blokov dá predvolený text');
$contentBlockPdo->exec("DROP TABLE content_blocks");
expectSame('Ahoj & svet', getContentBlock($contentBlockPdo, 'hero_title', 'x', 'sk'), 'Bloky jazyka sa v jednej požiadavke načítajú len raz');
$brokenContentPdo = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
// Očakávaná chyba DB nemá zašpiniť výstup testov.
$previousErrorLog = ini_set('error_log', PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null');
expectSame('Záloha', getContentBlock($brokenContentPdo, 'hero_title', 'Záloha', 'sk'), 'Chyba DB musí vrátiť predvolený text');
ini_set('error_log', $previousErrorLog === false ? '' : $previousErrorLog);
$securityTxt = (string) @file_get_contents(dirname(__DIR__) . '/.well-known/security.txt');
expectTrue(str_contains($securityTxt, "Contact: mailto:lubomir@polascin.net\n"), 'security.txt musí mať Contact (RFC 9116)');
expectTrue(str_contains($securityTxt, "Canonical: https://polascin.net/.well-known/security.txt\n"), 'security.txt musí mať Canonical');
expectTrue(preg_match('/^[\x09\x0A\x20-\x7E]+$/', $securityTxt) === 1, 'security.txt musí byť ASCII bez skrytých znakov');
$securityTxtExpires = preg_match('/^Expires: (\S+)$/m', $securityTxt, $securityTxtMatch) === 1 ? strtotime($securityTxtMatch[1]) : false;
expectTrue(
    $securityTxtExpires !== false && $securityTxtExpires > time() + 30 * 86400 && $securityTxtExpires < time() + 400 * 86400,
    'security.txt Expires musí byť o 30 až 400 dní; pred vypršaním ho obnov'
);
expectTrue(
    str_contains((string) file_get_contents(dirname(__DIR__) . '/.htaccess'), '<Files "security.txt">'),
    '.htaccess musí povoliť security.txt napriek zákazu .txt'
);
// CSP style-src nemá 'unsafe-inline', preto atribút style="" prehliadač
// ignoruje. Šablóna banneru skrytá cez style="display:none" tak ostala na
// každej stránke viditeľná a prázdna (Beh #116).
foreach (glob(dirname(__DIR__) . '/*.php') ?: [] as $templateFile) {
    $templateSource = (string) file_get_contents($templateFile);
    expectTrue(
        preg_match('/<[a-z][^>]*\sstyle\s*=/i', $templateSource) !== 1,
        basename($templateFile) . ' nesmie mať HTML atribút style="", CSP ho zablokuje'
    );
}
// Zásady súkromia nesmú verejne ukazovať nedokončené body (Beh #124).
foreach (glob(dirname(__DIR__) . '/lang/*.php') ?: [] as $privacyCatalogFile) {
    $privacyCatalog = require $privacyCatalogFile;
    foreach (['privacy.s3_item5', 'privacy.s5_text'] as $privacyKey) {
        expectTrue(
            preg_match('/treba doložiť|třeba doložit|still need|noch belegt|restent? à documenter|deben acreditarse|debe documentarse|dokumentálni kell|igazolni kell|ancora (essere )?documentat|wymaga(ją)? (jeszcze )?(udokumentowania|dokumentacji)|потребує підтвердження|потрібно документально/u', (string) ($privacyCatalog[$privacyKey] ?? '')) !== 1
                && str_contains((string) ($privacyCatalog[$privacyKey] ?? ''), 'Google'),
            basename($privacyCatalogFile) . ' ' . $privacyKey . ' nesmie obsahovať nedokončený bod a musí menovať Google'
        );
    }
}
expectTrue(!str_contains((string) file_get_contents(dirname(__DIR__) . '/privacy.html'), 'treba doložiť'), 'privacy.html nesmie obsahovať „treba doložiť“');
$footerSource = (string) file_get_contents(dirname(__DIR__) . '/footer.php');
expectTrue(
    str_contains($footerSource, '<template id="cookie-banner-template">')
        && str_contains($footerSource, '</template>')
        && str_contains((string) file_get_contents(dirname(__DIR__) . '/js/main.js'), 'template.content'),
    'Šablóna cookie banneru musí byť <template> a main.js ju musí klonovať z .content'
);
// Partnerský rámec Martinusu je výnimka z frame-src len na úvodnej stránke.
// Skripty v rámci ostávajú zakázané (sandbox bez allow-scripts).
$authCspSource = (string) file_get_contents(dirname(__DIR__) . '/auth.php');
expectTrue(
    str_contains($authCspSource, "frame-src 'self'")
        && str_contains($authCspSource, "\$robotsTagScript === 'index.php' ? \" https://partner.mrtns.eu\" : ''")
        && substr_count($authCspSource, 'partner.mrtns.eu') === 1,
    'frame-src smie povoliť partner.mrtns.eu iba na index.php'
);
foreach (['4304111', '4471909'] as $bannerItem) {
    expectTrue(
        preg_match('~<iframe\b[^>]*\ssrc="https://partner\.mrtns\.eu/banners/generator\.php\?uItem=' . $bannerItem . '&amp;[^\r\n]*\ssandbox="allow-same-origin" inert tabindex="-1"~', $homeTemplate) === 1,
        'Rámec Martinusu zobrazuje grafiku bez samostatného zastavenia klávesnice'
    );
    expectTrue(
        preg_match('~<a href="https://www\.martinus\.sk/\?uItem=' . $bannerItem . '&amp;[^\r\n]*class="martinus-banner-link"[^\r\n]*rel="noopener noreferrer" aria-label=~', $homeTemplate) === 1,
        'Odkaz cez rámec musí viesť na príslušné vydanie a mať prístupný názov'
    );
}
expectTrue(
    str_contains($homeTemplate, 'js/responsive-banner.js?v=')
        && str_contains($homeTemplate, "assetVersion('js/responsive-banner.js')"),
    'Skript pre rámce Martinusu musí používať verziu pre cache'
);
$responsiveBanner = (string) file_get_contents(dirname(__DIR__) . '/js/responsive-banner.js');
expectTrue(
    str_contains($responsiveBanner, 'scale(${scale})')
        && !str_contains($responsiveBanner, 'innerHTML')
        && !str_contains($responsiveBanner, 'eval('),
    'js/responsive-banner.js škáluje rámec a nevkladá HTML'
);
$bannerStyles = (string) file_get_contents(dirname(__DIR__) . '/css/styles.css');
expectTrue(
    preg_match('/\.martinus-banner-container\s*\{[^}]*position:\s*relative\b[^}]*aspect-ratio:\s*1\s*;/', $bannerStyles) === 1
        && preg_match('/\.martinus-banner-clip\s*\{[^}]*overflow:\s*hidden\b/', $bannerStyles) === 1
        && preg_match('/\.martinus-banner\s*\{[^}]*position:\s*absolute\b/', $bannerStyles) === 1,
    'Natívna výška rámca Martinusu nesmie zväčšiť štvorcový kontajner na mobile'
);
expectTrue(
    preg_match_all('~<div class="martinus-banner-clip">\s*<iframe[^\r\n]+\s*</div>\s*<a[^\r\n]+class="martinus-banner-link"~', $homeTemplate) === 2,
    'Orezáva sa iba rámec, obrys odkazu Martinusu ostáva mimo orezania'
);
$staticHome = (string) file_get_contents(dirname(__DIR__) . '/index.html');
expectTrue(
    preg_match('/<video\b[^>]*\sautoplay\b/', $homeTemplate) !== 1
        && preg_match('/<video\b[^>]*\sautoplay\b/', $staticHome) !== 1,
    'Ukážka Marža z krvi nesmie mať autoplay v HTML. Spúšťa ju skript, a to len bez reduced motion'
);
expectTrue(
    preg_match('~<a\b[^>]*class="marza-video-link"[^>]*>.*?</a>\s*<div class="marza-video-controls">~s', $homeTemplate) === 1
        && str_contains($homeTemplate, 'class="marza-video-pause"')
        && str_contains($homeTemplate, 'class="marza-video-sound"')
        && str_contains($homeTemplate, "te('home.marza_video_pause')")
        && str_contains($homeTemplate, "te('home.marza_video_play')")
        && str_contains($staticHome, 'class="marza-video-pause"')
        && !str_contains($responsiveBanner, 'if (!video.muted && video.paused)'),
    'Pozastavenie a zvuk ukážky sú mimo odkazu a zapnutie zvuku prehrávanie nespúšťa'
);
expectTrue(
    str_contains($responsiveBanner, 'prefers-reduced-motion')
        && str_contains($responsiveBanner, 'marza-video-pause')
        && preg_match('/\.marza-video-sound,\s*\.marza-video-pause\s*\{[^}]*min-height:\s*44px;/', $bannerStyles) === 1
        && preg_match('/@media print\s*\{[^}]*\.marza-video,/', $bannerStyles) === 1,
    'Ovládanie ukážky má cieľ 44 px, rešpektuje reduced motion a v tlači sa video skryje'
);
$auditLivingRules = explode('## Beh #1', (string) file_get_contents(dirname(__DIR__) . '/.audit.md'), 2)[0];
expectTrue(
    !str_contains($auditLivingRules, 'spúšťa GitHub Actions deploy')
        && str_contains($auditLivingRules, 'hooks/deploy.sh'),
    'Živá časť .audit.md musí nasadenie viesť cez hooks/deploy.sh, nie cez push'
);
foreach ([
    'footer.php', 'index.html', 'privacy.html', 'terms.html',
    'weblogo/index.html', 'weblogo/privacy.html', 'weblogo/terms.html',
] as $settingsPage) {
    $markup = (string) file_get_contents(dirname(__DIR__) . '/' . $settingsPage);
    expectTrue(
        preg_match('/<button\b[^>]*class="cookie-settings-trigger"[^>]*aria-haspopup="dialog"[^>]*>/', $markup) === 1
            && !str_contains($markup, 'aria-controls="cookie-consent-container"'),
        $settingsPage . ': nastavenia cookies otvárajú dialóg v dynamickom obale'
    );
}
$notFoundPage = (string) file_get_contents(dirname(__DIR__) . '/404.php');
expectTrue(
    str_contains((string) file_get_contents(dirname(__DIR__) . '/.htaccess'), 'ErrorDocument 404 /404.php')
        && str_contains($notFoundPage, 'http_response_code(404);')
        && str_contains($notFoundPage, 'noindex, follow')
        && str_contains($notFoundPage, 'error404.heading')
        && str_contains($notFoundPage, '<base href=')
        && str_contains($notFoundPage, '$skipLinkHref = ')
        && str_contains($notFoundPage, 'REDIRECT_QUERY_STRING')
        && str_contains((string) file_get_contents(dirname(__DIR__) . '/header.php'), ": '#main-content';"),
    'Neexistujúca adresa musí dostať lokalizovanú stránku 404 s kódom 404 a noindex'
);
$libraryPage = (string) file_get_contents(dirname(__DIR__) . '/library.php');
$libraryFilePage = (string) file_get_contents(dirname(__DIR__) . '/library_file.php');
$libraryAdminPage = (string) file_get_contents(dirname(__DIR__) . '/admin_library.php');
expectTrue(str_contains($libraryPage, 'data-print'), 'Čítacia stránka musí mať tlačidlo tlače');
expectTrue(str_contains($libraryPage, 'libraryReadableHtml'), 'Čítacia stránka musí text vykresliť sanitizovane');
expectSame(4, substr_count($libraryPage, '(string) $work[\'lang\']'), 'Názov, popis a text diela a JSON-LD inLanguage musia niesť jazyk diela');
expectSame(2, substr_count($libraryPage, '(string) $item[\'lang\']'), 'Názov a popis diela v katalógu musia niesť jazyk diela');
expectTrue(str_contains($libraryPage, '\'inLanguage\' => (string) $work[\'lang\']'), 'JSON-LD diela musí mať inLanguage');
expectTrue(
    str_contains($libraryFilePage, 'X-Content-Type-Options: nosniff')
        && str_contains($libraryFilePage, 'libraryContentDisposition')
        && str_contains($libraryFilePage, "\$kind === 'html'")
        && str_contains($libraryFilePage, 'text/plain; charset=UTF-8'),
    'Súbor knižnice sa musí podávať s nosniff a HTML nie ako stránka'
);
expectTrue(
    str_contains($libraryFilePage, 'libraryRequestIsFresh')
        && str_contains($libraryFilePage, 'http_response_code(304)')
        && str_contains($libraryFilePage, "header('ETag: '")
        && str_contains($libraryFilePage, 'Allow: GET, HEAD'),
    'Súbor knižnice musí podporovať podmienené GET a odmietnuť iné metódy'
);
expectTrue(str_contains($libraryAdminPage, 'requireAdmin()'), 'Správa knižnice musí byť len pre administrátora');
expectTrue(str_contains($libraryAdminPage, 'validateCsrfToken'), 'Správa knižnice musí overovať CSRF');
expectTrue(
    str_contains($libraryAdminPage, 'name="lang"')
        && str_contains($libraryAdminPage, '$form[\'topic\'], $form[\'lang\']);')
        && str_contains($libraryAdminPage, 'isSupportedLanguage($form[\'lang\'])'),
    'Nahrávanie diela musí ponúknuť a overiť jazyk textu'
);
expectTrue(str_contains($libraryAdminPage, 'requestBodyExceededPostLimit(') && str_contains($libraryAdminPage, 'http_response_code(413)'), 'Príliš veľký upload musí hlásiť limit, nie CSRF');
expectTrue(
    str_contains((string) file_get_contents(dirname(__DIR__) . '/sitemap.php'), 'libraryList()'),
    'Sitemap musí uvádzať diela knižnice'
);
expectTrue(str_contains($libraryPage, 'libraryGroups'), 'Katalóg knižnice musí diela radiť po témach');
$libraryGroups = libraryGroups();
expectSame(
    ['nefrologia', 'magistraliter', 'vyziva', 'metafyzika', 'etnografia', 'other'],
    array_map(static fn(array $group): string => (string) $group['topic'], $libraryGroups),
    'Katalóg knižnice musí mať témy v pevnom poradí'
);
$libraryByTopic = [];
foreach ($libraryGroups as $libraryGroup) {
    $libraryByTopic[(string) $libraryGroup['topic']] = array_map(
        static fn(array $work): string => (string) $work['slug'],
        $libraryGroup['works']
    );
}
expectSame(
    [
        'sk-nefro-dokazane-pravdepodobne-otvorene',
        'sk-nefro-proven-probable-open',
        'sk-nefro-belegt-wahrscheinlich-offen',
        'sk-nefro-dimostrato-probabile-aperto',
        'nefrologicke-posudenie-bylinnej-zmesi-pri-ckd',
    ],
    $libraryByTopic['nefrologia'] ?? [],
    'Nefrologické vydania musia ísť slovenské, anglické, nemecké, talianske, potom rozbor bylinnej zmesi'
);
expectSame(
    ['metafyzika', 'metafyzika-2', 'metafyzika-3', 'metafyzika-4', 'metafyzika-5'],
    $libraryByTopic['metafyzika'] ?? [],
    'Metafyzika musí ísť od prvého dielu k piatemu'
);
expectSame(
    ['generacie-v-dejinach-a-v-sucasnosti'],
    $libraryByTopic['other'] ?? [],
    'Štúdia o generáciách musí byť v ostatných textoch'
);
expectTrue(
    str_contains((string) file_get_contents(dirname(__DIR__) . '/main_nav.php'), "t('nav.library')"),
    'Navigácia musí obsahovať knižnicu'
);

// ── Beh #42: konzistentná ochrana admin/POST stránok, responzívne tabuľky a živá dokumentácia ──
$originalScriptForNoRef = $_SERVER['SCRIPT_NAME'] ?? null;
foreach (glob(dirname(__DIR__) . '/*.php') ?: [] as $rootPhpFile) {
    $rootPhpName = basename($rootPhpFile);
    $rootPhpSource = (string) file_get_contents($rootPhpFile);
    if (
        preg_match('~(?<!function\s)\brequireAdmin\(\)~', $rootPhpSource) === 1
        || in_array($rootPhpName, ['login.php', 'logout.php', 'newsletter.php'], true)
    ) {
        $_SERVER['SCRIPT_NAME'] = '/' . $rootPhpName;
        expectTrue(
            requestNeedsNoReferrer(),
            "{$rootPhpName} musí cez requestNeedsNoReferrer() dostávať prísne hlavičky no-referrer, DENY a no-store"
        );
    }
    if (str_contains($rootPhpSource, "\$_SERVER['REQUEST_METHOD'] === 'POST'")) {
        expectTrue(
            str_contains($rootPhpSource, 'isTrustedStateChangingRequest()'),
            "{$rootPhpName} musí pri POST požiadavke overovať dôveryhodný pôvod cez isTrustedStateChangingRequest()"
        );
        if ($rootPhpName !== 'contact.php') {
            expectTrue(
                str_contains($rootPhpSource, 'validateCsrfToken('),
                "{$rootPhpName} musí pri POST požiadavke overovať aj CSRF token"
            );
        }
    }
}
foreach (['index.php', 'articles.php', 'article.php', 'library.php', 'contact.php', 'privacy.php', 'terms.php', 'sitemap.php'] as $publicPageName) {
    $_SERVER['SCRIPT_NAME'] = '/' . $publicPageName;
    expectTrue(
        !requestNeedsNoReferrer(),
        "Verejná stránka {$publicPageName} nesmie spadať pod requestNeedsNoReferrer()"
    );
}
if ($originalScriptForNoRef === null) {
    unset($_SERVER['SCRIPT_NAME']);
} else {
    $_SERVER['SCRIPT_NAME'] = $originalScriptForNoRef;
}

foreach (
    [
        'config_loader.php',
        'db_config.php',
        'auth.php',
        'helpers.php',
        'i18n.php',
        'head_meta.php',
        'header.php',
        'main_nav.php',
        'lang_switcher.php',
        'footer.php',
    ] as $internalPhpFile
) {
    $internalPhpSource = (string) file_get_contents(dirname(__DIR__) . '/' . $internalPhpFile);
    expectTrue(
        str_contains($internalPhpSource, 'require_once __DIR__ . \'/guard.php\'')
            && str_contains($internalPhpSource, 'guardInternalAccess(__FILE__)'),
        "Interný súbor {$internalPhpFile} musí použiť guard.php na ochranu pred priamym spustením"
    );
}

foreach (glob(dirname(__DIR__) . '/admin_*.php') ?: [] as $adminSubpagePath) {
    $adminSubpageName = basename($adminSubpagePath);
    $adminSubpageSource = (string) file_get_contents($adminSubpagePath);
    expectTrue(
        str_contains($adminSubpageSource, 'href="admin.php"'),
        "{$adminSubpageName} musí obsahovať odkaz späť na hlavný admin panel"
    );
    if (str_contains($adminSubpageSource, 'class="admin-table')) {
        expectTrue(
            str_contains($adminSubpageSource, '<div class="table-responsive">')
                && !str_contains($adminSubpageSource, 'admin-table-wrap'),
            "{$adminSubpageName} musí obaľovať admin-table do <div class=\"table-responsive\"> bez neexistujúcej triedy admin-table-wrap"
        );
    }
}
expectTrue(
    str_contains($libraryAdminPage, 'data-confirm="Odstrániť tento text z knižnice?"')
        && str_contains($libraryAdminPage, 'btn-danger'),
    'Odstránenie nahratého diela v admin_library.php musí mať potvrdzovací dialóg a btn-danger'
);

$staticPrivacyHtml = (string) file_get_contents(dirname(__DIR__) . '/privacy.html');
$staticTermsHtml = (string) file_get_contents(dirname(__DIR__) . '/terms.html');
$weblogoPrivacyHtml = (string) file_get_contents(dirname(__DIR__) . '/weblogo/privacy.html');
expectTrue(
    str_contains(preg_replace('/\s+/', ' ', $staticPrivacyHtml), 'za posledných 14 dní')
        && !str_contains($staticPrivacyHtml, 'zostáva neoverená'),
    'Statický privacy.html musí uvádzať 14-dňovú dostupnosť záloh serverových logov Websupportu rovnako ako lang/sk.php'
);
expectTrue(
    str_contains(preg_replace('/\s+/', ' ', $weblogoPrivacyHtml), 'last 14 days')
        && !str_contains($weblogoPrivacyHtml, 'remains unverified'),
    'Statický weblogo/privacy.html musí uvádzať 14-dňovú dostupnosť záloh serverových logov Websupportu rovnako ako lang/en.php'
);
foreach (['privacy.html' => $staticPrivacyHtml, 'terms.html' => $staticTermsHtml] as $staticLegalName => $staticLegalHtml) {
    expectTrue(
        str_contains($staticLegalHtml, 'href="library.php"')
            && str_contains($staticLegalHtml, 'href="index.html#projects"')
            && str_contains($staticLegalHtml, 'href="index.html#links"'),
        "{$staticLegalName} musí mať v navigácii rovnaké položky (Projekty, Knižnica, Odkazy) ako index.html"
    );
}

$liveAuditRules = explode("\n## Beh #", $auditDoc, 2)[0];
expectTrue(
    !str_contains($liveAuditRules, 'Merriweather')
        && !str_contains($liveAuditRules, 'rel="preconnect"')
        && str_contains($liveAuditRules, 'css/fonts.css')
        && str_contains($liveAuditRules, 'sitemap.php')
        && str_contains($liveAuditRules, 'isTrustedStateChangingRequest()'),
    'Živá časť .audit.md nesmie uvádzať neexistujúci font Merriweather ani preconnect na externé fonty a musí uvádzať aktuálne súbory jadra'
);
expectTrue(
    str_contains($doAuditDoc, 'hooks/ops/crontab.txt')
        && str_contains($doAuditDoc, 'scripts/retention_cleanup.php')
        && str_contains($doAuditDoc, 'PII_TABLES'),
    '.doaudit.md musí dokumentovať dennú retenciu v crontabe servera a všetky tabuľky PII_TABLES'
);

// Chrome stiahne každú ikonu rel="icon" pri prvej návšteve; päť PNG ikon
// spolu s fontmi prekračovalo limit hostingu na IP (Beh #70).
foreach (['head_meta.php', 'index.html'] as $iconTemplate) {
    $iconSource = (string) file_get_contents(dirname(__DIR__) . '/' . $iconTemplate);
    preg_match_all('/<link\s+rel="icon"[^>]*>/', $iconSource, $iconLinks);
    expectSame(2, count($iconLinks[0]), "{$iconTemplate} má mať práve dve ikony rel=\"icon\"");
    expectTrue(
        str_contains($iconSource, 'favicon-32x32.png') && str_contains($iconSource, 'favicon-196x196.png'),
        "{$iconTemplate} musí ponechať ikony 32 px a 196 px"
    );
}
// Zadanie nočnej rutiny sa v paneli mení ručne; repozitár drží predlohu
// a runbook, ktorý má prednosť (Beh #68, #74).
$routinePrompt = (string) file_get_contents(dirname(__DIR__) . '/hooks/ops/nightly-routine-prompt.md');
expectTrue(
    str_contains($doAuditDoc, 'hooks/ops/mirror-origin.ps1')
        && str_contains($doAuditDoc, 'hooks/ops/nightly-routine-prompt.md')
        && str_contains($routinePrompt, '21:37 Europe/Bratislava')
        && str_contains($routinePrompt, 'vetvu tejto relácie s PR')
        && !str_contains($routinePrompt, 'gh run watch')
        && !str_contains($routinePrompt, '20:37 UTC'),
    'Runbook a predloha zadania nočnej rutiny musia opisovať crontab o 21:37, zrkadlo na GitHub a push na vetvu s PR, nie gh run watch'
);

// Cookie banner: na malých a nízkych oknách kompaktný, v poradí Tabu hneď
// za odkazom na preskočenie navigácie (Beh #74).
$bannerCss = (string) file_get_contents(dirname(__DIR__) . '/css/styles.css');
$bannerJs = (string) file_get_contents(dirname(__DIR__) . '/js/main.js');
expectTrue(
    str_contains($bannerCss, '@media (max-width: 480px), (max-height: 500px) {')
        && str_contains($bannerCss, '@media (max-height: 500px) and (min-width: 560px) {'),
    'css/styles.css musí mať kompaktný cookie banner pre úzke a nízke okná'
);
expectTrue(
    str_contains($bannerJs, 'skipLink.after(cookieContainer)')
        && strpos($bannerJs, 'skipLink.after(cookieContainer)') < strpos($bannerJs, 'cookieContainer.appendChild(banner)'),
    'js/main.js musí pred vložením banneru presunúť jeho kontajner za odkaz .skip-link'
);

// Pozvánka discord.gg/MsGmMZbz vypršala (API Discordu: Unknown Invite, Beh #71).
// Nová smie pribudnúť len ako trvalá pozvánka overená cez API.
foreach (['footer.php', 'index.html'] as $socialTemplate) {
    expectTrue(
        !str_contains((string) file_get_contents(dirname(__DIR__) . '/' . $socialTemplate), 'discord.gg/MsGmMZbz'),
        "{$socialTemplate} nesmie odkazovať na neplatnú pozvánku Discord"
    );
}
foreach (['index.html', 'privacy.html', 'terms.html'] as $staticIconPage) {
    expectTrue(
        !str_contains((string) file_get_contents(dirname(__DIR__) . '/' . $staticIconPage), 'href="CrystalKidney.png"'),
        "{$staticIconPage} nesmie používať 1 MB CrystalKidney.png ako ikonu"
    );
}

// Beh #75: query cache sa musí invalidovať pri zmenách článkov; reporting
// hlavičky bez zbieracieho endpointu sa neposielajú; 2FA overí is_active;
// guard porovnáva SCRIPT_FILENAME s chráneným súborom, nie s guard.php.
$authSourceForHeaders = (string) file_get_contents(dirname(__DIR__) . '/auth.php');
expectTrue(
    !preg_match("/header\\(\\s*['\"]Expect-CT:/", $authSourceForHeaders)
        && !preg_match("/header\\(\\s*['\"]NEL:/", $authSourceForHeaders)
        && !preg_match("/header\\(\\s*['\"]Report-To:/", $authSourceForHeaders)
        && !preg_match("/header\\(\\s*['\"]Content-Security-Policy-Report-Only/", $authSourceForHeaders)
        && !preg_match("/header\\([^\\n]*(?:\\.well-known\\/reporting|\\.well-known\\/csp-report)/", $authSourceForHeaders),
    'auth.php nesmie posielať Expect-CT, NEL, Report-To ani CSP-RO bez existujúceho zbieracieho endpointu'
);
$adminArticlesCache = (string) file_get_contents(dirname(__DIR__) . '/admin_articles.php');
expectTrue(
    substr_count($adminArticlesCache, 'queryCacheClear()') >= 4,
    'admin_articles.php musí po každej mutácii článkov vyvolať queryCacheClear()'
);
$setupDbSource = (string) file_get_contents(dirname(__DIR__) . '/setup_db.php');
expectTrue(
    str_contains($setupDbSource, 'queryCacheClear()'),
    'setup_db.php musí po seede vyvolať queryCacheClear()'
);
$loginSource = (string) file_get_contents(dirname(__DIR__) . '/login.php');
expectTrue(
    str_contains($loginSource, "totp_secret, totp_last_used FROM users")
        && str_contains($loginSource, "(int) (\$user['is_active'] ?? 0) !== 1"),
    'login.php musí pri 2FA kroku znova overiť is_active'
);
expectTrue(
    str_contains($loginSource, 'totp_enabled, totp_secret FROM users')
        && str_contains($loginSource, "\$totpArmed = (int) (\$user['totp_enabled'] ?? 0) === 1")
        && str_contains($loginSource, "(\$user['totp_secret'] ?? '') !== ''"),
    'login.php musí 2FA spustiť len pri totp_enabled=1 a neprázdnom totp_secret'
);
expectTrue(
    str_contains($loginSource, 'Po overení hesla pred 2FA sa nepodarilo obnoviť ID relácie')
        && preg_match(
            '/if \(\$totpArmed\) \{.*?if \(!regenerateSession\(\)\).*?\$_SESSION\[\'totp_pending_user_id\'\]/s',
            $loginSource
        ) === 1,
    'login.php musí pred uložením totp_pending_user_id obnoviť ID relácie'
);
expectTrue(
    str_contains($loginSource, 'Po overení TOTP sa nepodarilo obnoviť ID relácie')
        && preg_match(
            '/Po overení TOTP sa nepodarilo obnoviť ID relácie\.[\s\S]*?totp_last_used = :period[\s\S]*?clearFormRateLimit\(\$pdo, \'login_account\'/s',
            $loginSource
        ) === 1,
    'login.php musí po TOTP najprv obnoviť reláciu, až potom stamplovať totp_last_used a vyčistiť login_account'
);
expectTrue(
    str_contains($loginSource, 'LOGIN_TOTP_PENDING_TTL_SECONDS')
        && str_contains($loginSource, "totp_pending_started_at")
        && str_contains($loginSource, 'login.error_totp_expired')
        && str_contains($loginSource, '!$totpPendingExpired'),
    'login.php musí limitovať totp_pending TTL a po expirácii nesmie spadnúť do heslového POST'
);
foreach (array_keys(appLanguages()) as $totpExpiredLang) {
    $totpExpiredCatalog = loadTranslations($totpExpiredLang);
    expectTrue(
        isset($totpExpiredCatalog['login.error_totp_expired'])
            && is_string($totpExpiredCatalog['login.error_totp_expired'])
            && $totpExpiredCatalog['login.error_totp_expired'] !== '',
        "login.error_totp_expired musí existovať v jazyku {$totpExpiredLang}"
    );
}
$testKey = queryCacheKey('cache-test', [bin2hex(random_bytes(16))]);
$testCache = queryCacheDir() . '/' . $testKey . '.cache';
try {
    foreach ([0, false, 1.0, [['title' => 'Článok', 'image' => null]]] as $sample) {
        queryCacheSet($testKey, $sample);
        expectTrue(queryCacheGet($testKey) === $sample, 'Cache musí zachovať hodnoty aj ich typy');
    }
    queryCacheSet($testKey, [['item' => new stdClass()]]);
    expectTrue(queryCacheGet($testKey) === $sample, 'Cache nesmie zapísať vnorený objekt');

    $recursive = [];
    $recursive['self'] = &$recursive;
    queryCacheSet($testKey, $recursive);
    expectTrue(queryCacheGet($testKey) === $sample, 'Cyklické pole nesmie prepísať záznam cache');
    unset($recursive['self']);

    expectTrue(queryCacheGet('../cache/' . $testKey) === null, 'Kľúč cache nesmie obsahovať cestu');
    queryCacheSet('../cache/' . $testKey, 'invalid');
    expectTrue(queryCacheGet($testKey) === $sample, 'Neplatný kľúč nesmie prepísať záznam cache');

    // Otvorený čitateľ vidí pôvodný súbor, nový čitateľ dostane novú hodnotu.
    if (PHP_OS_FAMILY !== 'Windows') {
        $reader = fopen($testCache, 'rb');
        try {
            queryCacheSet($testKey, 'nová hodnota');
            expectTrue(
                json_decode(stream_get_contents($reader), true) === $sample,
                'Prepísanie cache nesmie zmeniť už otvorený záznam'
            );
            expectTrue(queryCacheGet($testKey) === 'nová hodnota', 'Nový čitateľ musí dostať nový záznam');
        } finally {
            fclose($reader);
        }
    }

    touch($testCache, time() - QUERY_CACHE_TTL - 1);
    expectTrue(queryCacheGet($testKey) === null, 'Expirovaná cache nesmie vrátiť hodnotu');
    expectTrue(is_file($testCache), 'Čítanie nesmie mazať cestu, ktorú môže obnoviť iný proces');
    foreach ([serialize([new stdClass()]), serialize(42), '{"broken":'] as $invalid) {
        file_put_contents($testCache, $invalid);
        expectTrue(queryCacheGet($testKey) === null, 'Cache musí odmietnuť staré aj poškodené záznamy');
    }
} finally {
    if (is_file($testCache)) {
        unlink($testCache);
    }
}
$authRedirectSource = (string) file_get_contents(dirname(__DIR__) . '/auth.php');
expectTrue(
    substr_count(
        $authRedirectSource,
        "header('Location: ' . langUrl(currentLang(), 'login.php'), true, 303);"
    ) >= 8
        && !preg_match("/header\\('Location: login\\.php'/", $authRedirectSource),
    'auth.php musí pri odhlásení/revalidácii ísť na login cez langUrl a 303'
);
expectTrue(
    preg_match(
        '/if \(isLoggedIn\(\)\) \{[\s\S]*?must_change_password[\s\S]*?admin_users\.php\?change_required=1[\s\S]*?admin\.php[\s\S]*?header\(\'Location: \' \. \$destination, true, 303\);/s',
        $loginSource
    ) === 1,
    'login.php musí pri už prihlásenom používateľovi rešpektovať must_change_password (Beh #92)'
);
expectTrue(
    substr_count($loginSource, 'class="login-form" data-submit-once') === 2,
    'login.php musí na hesle aj TOTP zabrániť dvojitému odoslaniu (Beh #97)'
);
$adminArticlesSource = (string) file_get_contents(dirname(__DIR__) . '/admin_articles.php');
$adminContentSource = (string) file_get_contents(dirname(__DIR__) . '/admin_content.php');
expectTrue(
    str_contains($adminArticlesSource, 'class="admin-form" data-submit-once')
        && str_contains($adminContentSource, 'class="admin-form" data-submit-once'),
    'Ukladanie článku a obsahového bloku musí mať data-submit-once (Beh #97)'
);
$mainNavSourceForSubmit = (string) file_get_contents(dirname(__DIR__) . '/main_nav.php');
$newsletterSourceForSubmit = (string) file_get_contents(dirname(__DIR__) . '/newsletter.php');
$adminContactSource = (string) file_get_contents(dirname(__DIR__) . '/admin_contact.php');
$adminNewsletterSource = (string) file_get_contents(dirname(__DIR__) . '/admin_newsletter.php');
expectTrue(
    str_contains($mainNavSourceForSubmit, 'nav-logout-form" data-submit-once')
        && str_contains($newsletterSourceForSubmit, 'form_action" value="unsubscribe"')
        && substr_count($newsletterSourceForSubmit, 'newsletter-form" data-submit-once') >= 2
        && substr_count($adminArticlesSource, 'inline-form" data-submit-once') >= 2
        && str_contains($adminContentSource, 'inline-form" data-submit-once')
        && substr_count($adminContactSource, 'data-submit-once') >= 3
        && str_contains($adminNewsletterSource, 'inline-form" data-submit-once'),
    'Logout, unsubscribe a admin inline akcie musia mať data-submit-once (Beh #98)'
);
$contactSource = (string) file_get_contents(dirname(__DIR__) . '/contact.php');
expectTrue(
    substr_count($contactSource, "langUrl(currentLang(), 'contact.php')") >= 2
        && !preg_match("/header\\('Location: contact\\.php'/", $contactSource),
    'contact.php musí po POST PRG zachovať jazyk cez langUrl'
);
$newsletterSource = (string) file_get_contents(dirname(__DIR__) . '/newsletter.php');
expectTrue(
    substr_count($newsletterSource, "langUrl(\$lang, 'newsletter.php')") >= 2
        && !preg_match("/header\\('Location: newsletter\\.php'/", $newsletterSource),
    'newsletter.php musí po POST PRG zachovať jazyk cez langUrl'
);
$logoutSourceForLang = (string) file_get_contents(dirname(__DIR__) . '/logout.php');
expectTrue(
    str_contains($logoutSourceForLang, "langUrl(currentLang(), 'index.php')")
        && !preg_match("/header\\('Location: index\\.php'/", $logoutSourceForLang),
    'logout.php musí po odhlásení zachovať jazyk cez langUrl'
);
expectTrue(
    str_contains($logoutSourceForLang, 'must_change_password')
        && str_contains($logoutSourceForLang, 'admin_users.php?change_required=1'),
    'logout.php musí pri zlyhaní CSRF rešpektovať must_change_password (Beh #93)'
);
$mainNavSource = (string) file_get_contents(dirname(__DIR__) . '/main_nav.php');
expectTrue(
    str_contains($mainNavSource, "langUrl(\$_navLang, 'logout.php')")
        && !preg_match('/action="logout\\.php"/', $mainNavSource),
    'main_nav.php musí odhlasovací formulár posielať s langUrl'
);
expectTrue(
    substr_count($newsletterSource, "langUrl(\$lang, 'newsletter.php')") >= 3
        && !preg_match('/action="newsletter\\.php"/', $newsletterSource),
    'newsletter.php musí aj unsubscribe potvrdenie posielať s langUrl'
);
$guardSource = (string) file_get_contents(dirname(__DIR__) . '/guard.php');
expectTrue(
    str_contains($guardSource, 'realpath($filename)')
        && str_contains($guardSource, '$executedFile === $protectedFile')
        && !preg_match('/^\s*\$executedFile\s*===\s*__FILE__/m', $guardSource),
    'guard.php musí porovnávať SCRIPT_FILENAME s realpath chráneného súboru, nie s __FILE__ guard.php'
);
// Flash typu info mal triedu alert-success (Beh #78); info → alert-info.
$headerFlashSource = (string) file_get_contents(dirname(__DIR__) . '/header.php');
expectTrue(
    str_contains($headerFlashSource, "\$flashType === 'info' => 'alert-info'")
        && str_contains($headerFlashSource, "in_array(\$flashType, ['error', 'warning'], true) => 'alert-error'")
        && str_contains($headerFlashSource, "default => 'alert-success'"),
    'header.php musí mapovať flash info na alert-info, error/warning na alert-error a ostatné na alert-success'
);

if ($failures !== []) {
    fwrite(STDERR, "Zlyhané kontroly:\n- " . implode("\n- ", $failures) . "\n");
    exit(1);
}

fwrite(STDOUT, "OK: {$assertions} kontrol prešlo.\n");

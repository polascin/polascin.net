<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Prístup odmietnutý. Spustite cez príkazový riadok.");
}

require_once __DIR__ . '/db_config.php';
require_once __DIR__ . '/helpers.php';

/** @var PDO $pdo */

function runSql(PDO $pdo, string $sql): void {
    foreach (array_filter(array_map('trim', explode(';', $sql))) as $statement) {
        $pdo->exec($statement);
    }
}

function indexExists(PDO $pdo, string $table, string $index): bool {
    $stmt = $pdo->prepare(
        "SELECT COUNT(*)
         FROM INFORMATION_SCHEMA.STATISTICS
         WHERE TABLE_SCHEMA = DATABASE()
           AND TABLE_NAME = :table_name
           AND INDEX_NAME = :index_name"
    );
    $stmt->execute([':table_name' => $table, ':index_name' => $index]);
    return (int) $stmt->fetchColumn() > 0;
}

function columnExists(PDO $pdo, string $table, string $column): bool {
    $stmt = $pdo->prepare(
        "SELECT COUNT(*)
         FROM INFORMATION_SCHEMA.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE()
           AND TABLE_NAME = :table_name
           AND COLUMN_NAME = :column_name"
    );
    $stmt->execute([':table_name' => $table, ':column_name' => $column]);
    return (int) $stmt->fetchColumn() > 0;
}

/**
 * Nájde názov jedinečného indexu postaveného presne nad jedným zadaným stĺpcom.
 *
 * Implicitný index z `UNIQUE` v CREATE TABLE sa síce zvyčajne volá rovnako ako
 * stĺpec, ale spoliehať sa na to nemožno: pri migrácii by sa potom starý index
 * ticho nezrušil.
 */
function findSingleColumnUniqueIndex(PDO $pdo, string $table, string $column, array $ignore = []): ?string {
    $stmt = $pdo->prepare(
        "SELECT INDEX_NAME
         FROM INFORMATION_SCHEMA.STATISTICS
         WHERE TABLE_SCHEMA = DATABASE()
           AND TABLE_NAME = :table_name
           AND NON_UNIQUE = 0
           AND INDEX_NAME <> 'PRIMARY'
         GROUP BY INDEX_NAME
         HAVING COUNT(*) = 1
            AND MAX(COLUMN_NAME) = :column_name"
    );
    $stmt->execute([':table_name' => $table, ':column_name' => $column]);

    foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $indexName) {
        if (!in_array((string) $indexName, $ignore, true)) {
            return (string) $indexName;
        }
    }
    return null;
}

/**
 * Vloží publikovaný článok zo súboru v `content/articles/`, ak daný slug
 * v jazyku ešte neexistuje. Text v administrácii sa neprepisuje; obalový
 * obrázok sa na existujúcich riadkoch obnoví zo súboru.
 */
function seedPublishedArticleFromFile(PDO $pdo, string $articlePath): void {
    if (!is_file($articlePath)) {
        throw new RuntimeException('Chýba súbor článku ' . $articlePath);
    }
    $article = require $articlePath;
    if (!is_array($article) || !isset($article['slug'], $article['translations']) || !is_array($article['translations'])) {
        throw new RuntimeException('Súbor článku má neplatný tvar.');
    }

    $slug = (string) $article['slug'];
    $author = trim((string) ($article['author'] ?? ''));
    $category = (string) ($article['category'] ?? 'blog');
    $isTop = !empty($article['is_top']) ? 1 : 0;
    $publishedAt = (string) ($article['published_at'] ?? date('Y-m-d H:i:s'));
    if (!in_array($category, ['blog', 'news'], true)) {
        $category = 'blog';
    }
    $image = normalizeArticleCoverPath((string) ($article['image'] ?? ''));
    if ($image === null || !is_file(__DIR__ . '/' . $image)) {
        throw new RuntimeException("Článok {$slug} nemá platný obalový obrázok.");
    }

    $existingStmt = $pdo->prepare(
        'SELECT id, lang, translation_group FROM articles WHERE slug = :slug'
    );
    $existingStmt->execute([':slug' => $slug]);
    $byLang = [];
    $group = null;
    foreach ($existingStmt->fetchAll() as $row) {
        $byLang[(string) $row['lang']] = $row;
        if ($row['translation_group'] !== null) {
            $group = (int) $row['translation_group'];
        }
    }

    $hasCoverColumns = columnExists($pdo, 'articles', 'image') && columnExists($pdo, 'articles', 'image_alt');
    $insert = $hasCoverColumns
        ? $pdo->prepare(
            'INSERT INTO articles (
                title, slug, excerpt, image, image_alt, content, author, lang, translation_group,
                category, is_published, is_top, sort_order, published_at
             ) VALUES (
                :title, :slug, :excerpt, :image, :image_alt, :content, :author, :lang, :translation_group,
                :category, 1, :is_top, 0, :published_at
             )'
        )
        : $pdo->prepare(
            'INSERT INTO articles (
                title, slug, excerpt, content, author, lang, translation_group,
                category, is_published, is_top, sort_order, published_at
             ) VALUES (
                :title, :slug, :excerpt, :content, :author, :lang, :translation_group,
                :category, 1, :is_top, 0, :published_at
             )'
        );
    $updateCover = $hasCoverColumns
        ? $pdo->prepare(
            'UPDATE articles SET image = :image, image_alt = :image_alt WHERE slug = :slug AND lang = :lang'
        )
        : null;

    foreach ($article['translations'] as $lang => $payload) {
        if (!is_string($lang) || !isSupportedLanguage($lang) || !is_array($payload)) {
            continue;
        }

        $title = trim((string) ($payload['title'] ?? ''));
        $excerpt = strip_tags(trim((string) ($payload['excerpt'] ?? '')));
        $content = sanitizeHtmlContent((string) ($payload['content'] ?? ''));
        $imageAlt = trim((string) ($payload['image_alt'] ?? ''));
        if ($imageAlt === '') {
            $imageAlt = $title;
        }
        if (appTextLength($imageAlt) > 255) {
            $imageAlt = rtrim(appTextSlice($imageAlt, 0, 255));
        }
        if ($title === '' || $content === '') {
            throw new RuntimeException("Článok {$slug} ({$lang}) nemá názov alebo obsah.");
        }

        if (isset($byLang[$lang])) {
            if ($updateCover !== null) {
                $updateCover->execute([
                    ':image' => $image,
                    ':image_alt' => $imageAlt,
                    ':slug' => $slug,
                    ':lang' => $lang,
                ]);
            }
            continue;
        }

        $insertValues = [
            ':title' => $title,
            ':slug' => $slug,
            ':excerpt' => $excerpt,
            ':content' => $content,
            ':author' => $author,
            ':lang' => $lang,
            ':translation_group' => $group,
            ':category' => $category,
            ':is_top' => $isTop,
            ':published_at' => $publishedAt,
        ];
        if ($hasCoverColumns) {
            $insertValues[':image'] = $image;
            $insertValues[':image_alt'] = $imageAlt;
        }
        $insert->execute($insertValues);
        $id = (int) $pdo->lastInsertId();
        if ($group === null) {
            $group = $id;
            $assignGroup = $pdo->prepare(
                'UPDATE articles SET translation_group = :group WHERE id = :id'
            );
            $assignGroup->execute([':group' => $group, ':id' => $id]);
        }
    }
}

/** Prepíše title, excerpt a content existujúcich jazykových riadkov zo seed súboru. */
function refreshPublishedArticleTextFromFile(PDO $pdo, string $articlePath): void {
    if (!is_file($articlePath)) {
        throw new RuntimeException('Chýba súbor článku ' . $articlePath);
    }
    $article = require $articlePath;
    if (!is_array($article) || !isset($article['slug'], $article['translations']) || !is_array($article['translations'])) {
        throw new RuntimeException('Súbor článku má neplatný tvar.');
    }

    $slug = (string) $article['slug'];
    $update = $pdo->prepare(
        'UPDATE articles
         SET title = :title, excerpt = :excerpt, content = :content
         WHERE slug = :slug AND lang = :lang'
    );

    foreach ($article['translations'] as $lang => $payload) {
        if (!is_string($lang) || !isSupportedLanguage($lang) || !is_array($payload)) {
            continue;
        }
        $title = trim((string) ($payload['title'] ?? ''));
        $excerpt = strip_tags(trim((string) ($payload['excerpt'] ?? '')));
        $content = sanitizeHtmlContent((string) ($payload['content'] ?? ''));
        if ($title === '' || $content === '') {
            throw new RuntimeException("Článok {$slug} ({$lang}) nemá názov alebo obsah.");
        }
        $update->execute([
            ':title' => $title,
            ':excerpt' => $excerpt,
            ':content' => $content,
            ':slug' => $slug,
            ':lang' => $lang,
        ]);
    }
}

function applySchemaMigrations(PDO $pdo): void {
    // Poradie kľúčov určuje poradie aplikovania. Drž ho chronologicky.
    $migrations = [
        '2026072801_security_indexes' => static function (PDO $pdo): void {
            $indexes = [
                ['form_rate_limit', 'idx_action_last_attempt', 'ALTER TABLE form_rate_limit ADD INDEX idx_action_last_attempt (action, last_attempt)'],
                ['newsletter_subscribers', 'idx_confirm_token', 'ALTER TABLE newsletter_subscribers ADD INDEX idx_confirm_token (confirm_token_hash(64))'],
                ['newsletter_subscribers', 'idx_unsubscribe_token', 'ALTER TABLE newsletter_subscribers ADD INDEX idx_unsubscribe_token (unsubscribe_token_hash(64))'],
            ];
            foreach ($indexes as [$table, $index, $sql]) {
                if (!indexExists($pdo, $table, $index)) {
                    $pdo->exec($sql);
                }
            }
        },
        '2026072901_multilingual_content' => static function (PDO $pdo): void {
            // Články dostávajú jazyk a skupinu prekladov. Existujúci obsah je
            // slovenský, preto sa dopĺňa 'sk'.
            if (!columnExists($pdo, 'articles', 'lang')) {
                $pdo->exec("ALTER TABLE articles ADD COLUMN lang VARCHAR(5) NOT NULL DEFAULT 'sk' AFTER author");
            }
            if (!columnExists($pdo, 'articles', 'translation_group')) {
                $pdo->exec("ALTER TABLE articles ADD COLUMN translation_group INT NULL AFTER lang");
            }
            // Doplnenie hodnôt beží mimo guardov, aby prerušená migrácia po opätovnom
            // spustení dokončila aj to, čo pri páde stihla vynechať.
            $pdo->exec("UPDATE articles SET lang = 'sk' WHERE lang IS NULL OR TRIM(lang) = ''");
            // Každý existujúci článok tvorí vlastnú skupinu; preklady sa k nemu
            // pripoja neskôr nastavením rovnakej hodnoty.
            $pdo->exec("UPDATE articles SET translation_group = id WHERE translation_group IS NULL");

            // Slug musí byť jedinečný v rámci jazyka, nie globálne, inak by ten istý
            // článok nemohol mať preklad s rovnakým slugom.
            $oldSlugIndex = findSingleColumnUniqueIndex($pdo, 'articles', 'slug', ['uniq_slug_lang']);
            if ($oldSlugIndex !== null) {
                $pdo->exec('ALTER TABLE articles DROP INDEX `' . str_replace('`', '``', $oldSlugIndex) . '`');
            }
            if (!indexExists($pdo, 'articles', 'uniq_slug_lang')) {
                $pdo->exec("ALTER TABLE articles ADD UNIQUE KEY uniq_slug_lang (slug, lang)");
            }
            if (!indexExists($pdo, 'articles', 'idx_lang_published')) {
                $pdo->exec("ALTER TABLE articles ADD INDEX idx_lang_published (lang, is_published, published_at)");
            }
            if (!indexExists($pdo, 'articles', 'idx_translation_group')) {
                $pdo->exec("ALTER TABLE articles ADD INDEX idx_translation_group (translation_group)");
            }

            // Obsahové bloky už stĺpec lang majú, ale s predvolenou hodnotou 'en'
            // a jedinečným kľúčom bez jazyka.

            // Hodnoty sa upratujú ešte pred zavedením NOT NULL, inak by v striktnom
            // sql_mode ALTER na existujúcich NULL riadkoch zlyhal.
            $pdo->exec("UPDATE content_blocks SET lang = 'sk' WHERE lang IS NULL OR TRIM(lang) = ''");
            // Starý stĺpec bol voľný text, takže mohol obsahovať regionálne varianty
            // („sk-SK“) aj jazyky, ktoré stránka nepodporuje. Bez normalizácie by
            // taký blok zostal navždy neviditeľný a v novom admine neuložiteľný.
            $pdo->exec("UPDATE content_blocks SET lang = LOWER(SUBSTRING_INDEX(lang, '-', 1))");

            $supportedLangs = array_keys(appLanguages());
            $placeholders = implode(', ', array_fill(0, count($supportedLangs), '?'));
            $normalize = $pdo->prepare(
                "UPDATE content_blocks SET lang = '" . APP_DEFAULT_LANGUAGE . "' WHERE lang NOT IN ({$placeholders})"
            );
            $normalize->execute($supportedLangs);

            // Historicky bola predvolená hodnota 'en', hoci obsah bol slovenský.
            // Prepíše sa len vtedy, keď pre daný kľúč slovenská verzia ešte neexistuje,
            // aby sa nezmazal skutočný anglický preklad ani nevznikol konflikt kľúčov.
            $pdo->exec(
                "UPDATE content_blocks AS target
                 LEFT JOIN (SELECT DISTINCT block_key FROM content_blocks WHERE lang = 'sk') AS existing
                        ON existing.block_key = target.block_key
                 SET target.lang = 'sk'
                 WHERE target.lang = 'en' AND existing.block_key IS NULL"
            );

            // Duplicity, ktoré by novému unikátnemu kľúču bránili, sa musia odstrániť
            // pred jeho vytvorením. Ponecháva sa najnovšie upravený záznam.
            $pdo->exec(
                "DELETE older FROM content_blocks AS older
                 JOIN content_blocks AS newer
                   ON older.block_key = newer.block_key
                  AND older.lang = newer.lang
                  AND (older.updated_at < newer.updated_at
                       OR (older.updated_at = newer.updated_at AND older.id < newer.id))"
            );

            $pdo->exec("ALTER TABLE content_blocks MODIFY COLUMN lang VARCHAR(5) NOT NULL DEFAULT 'sk'");

            $oldBlockKeyIndex = findSingleColumnUniqueIndex($pdo, 'content_blocks', 'block_key', ['uniq_block_key_lang']);
            if ($oldBlockKeyIndex !== null) {
                $pdo->exec('ALTER TABLE content_blocks DROP INDEX `' . str_replace('`', '``', $oldBlockKeyIndex) . '`');
            }
            if (!indexExists($pdo, 'content_blocks', 'uniq_block_key_lang')) {
                $pdo->exec("ALTER TABLE content_blocks ADD UNIQUE KEY uniq_block_key_lang (block_key, lang)");
            }
        },
        '2026072902_profile_copy' => static function (PDO $pdo): void {
            // Tieto slovenské bloky pochádzajú zo seedu a majú prednosť pred
            // jazykovým katalógom. Migrácia mení iba presnú známu predvolenú
            // hodnotu. Text upravený cez administráciu preto zostane zachovaný.
            // Staré aj nové hodnoty sú zámerne nemennou súčasťou migrácie.
            $changes = [
                [
                    'hero_title',
                    'Presná nefrológia. Ľudská starostlivosť. Zmysluplné technológie.',
                    'MUDr. Ľubomír Polaščín',
                ],
                [
                    'hero_subtitle',
                    'Som nefrológ a internista s dlhoročnou praxou v dialýze a liečbe ochorení obličiek. Klinickú skúsenosť prepájam s odborným písaním, vzdelávaním a tvorbou digitálnych riešení pre medicínu.',
                    'Som nefrológ a internista, medicínsky pedagóg a autor. Dlhoročnú skúsenosť s dialýzou prepájam s odborným písaním, prekladmi a tvorbou praktických digitálnych nástrojov.',
                ],
                [
                    'about_intro',
                    'Som lekár so špecializáciou v nefrológii a internej medicíne. Väčšinu svojho profesijného života sa venujem ochoreniam obličiek, dialýze a starostlivosti o pacientov, ktorých liečba si vyžaduje nielen odbornú presnosť, ale aj dôveru, zrozumiteľnú komunikáciu a rešpektovanie individuálnych potrieb.',
                    'Som lekár so špecializáciou v nefrológii a vnútornom lekárstve. Moja profesijná práca sa sústreďuje na dialýzu a ochorenia obličiek; viedol som dve dialyzačné pracoviská v Bratislave a pôsobil v medicínskom vzdelávaní.',
                ],
                [
                    'about_who',
                    'Popri klinickej práci píšem odborné aj literárne texty, venujem sa medicínskym prekladom a tvorím webové stránky a aplikácie. Programovanie a umelú inteligenciu nevnímam ako samoúčelné novinky. Sú to pre mňa praktické nástroje, ktoré môžu sprístupniť poznanie, zjednodušiť prácu a podporiť kvalitnejšie rozhodovanie v medicíne.',
                    'Píšem odborné aj literárne texty, prekladám medicínsky obsah medzi slovenčinou a angličtinou a tvorím webové stránky a aplikácie. Technológie a umelú inteligenciu posudzujem podľa praktického prínosu: či sprístupnia poznanie, zjednodušia prácu alebo zvýšia kvalitu výsledku.',
                ],
                [
                    'contact_intro',
                    'Neváhajte ma kontaktovať s otázkami alebo ohľadom spolupráce.',
                    'Pre odbornú spoluprácu, prednášku, medicínsky preklad alebo digitálny projekt mi napíšte. Tento kontakt neslúži na urgentné zdravotné otázky.',
                ],
            ];
            $update = $pdo->prepare(
                "UPDATE content_blocks
                 SET content = :new_content
                 WHERE block_key = :block_key
                   AND lang = 'sk'
                   AND BINARY content = BINARY :old_content"
            );

            $pdo->beginTransaction();
            try {
                foreach ($changes as [$blockKey, $oldContent, $newContent]) {
                    $update->execute([
                        ':new_content' => $newContent,
                        ':block_key' => $blockKey,
                        ':old_content' => $oldContent,
                    ]);
                }
                $pdo->commit();
            } catch (Throwable $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                throw $e;
            }
        },
        '2026091101_admin_password_rotation' => static function (PDO $pdo): void {
            if (!columnExists($pdo, 'users', 'must_change_password')) {
                $pdo->exec(
                    "ALTER TABLE users
                     ADD COLUMN must_change_password TINYINT(1) NOT NULL DEFAULT 0 AFTER is_active"
                );
            }
        },
        '2026091701_glp1_steroid_food_noise_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/lekar-ako-pacient-glp1-a-kortikosteroidy.php'
            );
        },
        '2026091702_arenibus_ai_security_audit_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/ai-agent-bezpecnostny-audit-arenibus.php'
            );
        },
        '2026091703_via_practica_vld_algorithm_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/hypertenzia-oblicky-algoritmus-pre-vld.php'
            );
        },
        '2026091704_ai_model_freedom_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/ai-modely-ako-nastroje-nie-operacny-system.php'
            );
        },
        '2026091705_article_cover_images' => static function (PDO $pdo): void {
            if (!columnExists($pdo, 'articles', 'image')) {
                $pdo->exec("ALTER TABLE articles ADD COLUMN image VARCHAR(255) NULL AFTER excerpt");
            }
            if (!columnExists($pdo, 'articles', 'image_alt')) {
                $pdo->exec("ALTER TABLE articles ADD COLUMN image_alt VARCHAR(255) NULL AFTER image");
            }
            foreach ([
                'lekar-ako-pacient-glp1-a-kortikosteroidy.php',
                'ai-agent-bezpecnostny-audit-arenibus.php',
                'hypertenzia-oblicky-algoritmus-pre-vld.php',
                'ai-modely-ako-nastroje-nie-operacny-system.php',
            ] as $articleFile) {
                seedPublishedArticleFromFile($pdo, __DIR__ . '/content/articles/' . $articleFile);
            }
        },
        '2026091706_article_all_language_translations' => static function (PDO $pdo): void {
            foreach ([
                'lekar-ako-pacient-glp1-a-kortikosteroidy.php',
                'ai-agent-bezpecnostny-audit-arenibus.php',
                'hypertenzia-oblicky-algoritmus-pre-vld.php',
                'ai-modely-ako-nastroje-nie-operacny-system.php',
            ] as $articleFile) {
                seedPublishedArticleFromFile($pdo, __DIR__ . '/content/articles/' . $articleFile);
            }
        },
        '2026092001_ai_author_phishing_email_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/ai-generovany-email-o-knihe-je-scam.php'
            );
        },
        '2026092401_ai_receptionist_twelve_questions_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/ai-recepcna-dvanast-otazok.php'
            );
        },
        '2026092402_cloudflare_disallow_ai_training_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/cloudflare-zakaz-ai-trenovania.php'
            );
        },
        '2026092403_cloudflare_article_published_at_fix' => static function (PDO $pdo): void {
            $stmt = $pdo->prepare(
                "UPDATE articles
                 SET published_at = '2026-09-24 17:15:00', is_published = 1
                 WHERE slug = 'cloudflare-zakaz-ai-trenovania'"
            );
            $stmt->execute();
        },
        '2026092404_secret_scanner_shell_history_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/skener-tajomstiev-shell-historia.php'
            );
        },
        '2026092405_arenibus_google_4177_tests_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/arenibus-v-google-4177-testov.php'
            );
        },
        '2026092406_arenibus_article_published_at_fix' => static function (PDO $pdo): void {
            $stmt = $pdo->prepare(
                "UPDATE articles
                 SET published_at = '2026-09-24 17:40:00', is_published = 1
                 WHERE slug = 'arenibus-v-google-4177-testov'"
            );
            $stmt->execute();
        },
        '2026092501_anonymize_blog_personal_names' => static function (PDO $pdo): void {
            foreach ([
                'hypertenzia-oblicky-algoritmus-pre-vld.php',
                'ai-recepcna-dvanast-otazok.php',
                'ai-generovany-email-o-knihe-je-scam.php',
            ] as $articleFile) {
                refreshPublishedArticleTextFromFile(
                    $pdo,
                    __DIR__ . '/content/articles/' . $articleFile
                );
            }
        },
        '2026092502_ai_book_trailer_scam_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/ai-book-trailer-ponuka-je-scam.php'
            );
        },
        '2026092503_atlas_agents_cold_email_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/atlas-agents-studeny-email-z-icloud.php'
            );
        },
        '2026092504_awai_two_page_story_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/awai-dvojstranovy-pribeh-za-1500.php'
            );
        },
        '2026092505_awai_figel_wording' => static function (PDO $pdo): void {
            refreshPublishedArticleTextFromFile(
                $pdo,
                __DIR__ . '/content/articles/awai-dvojstranovy-pribeh-za-1500.php'
            );
        },
        '2026092506_good_sceptic_probabilia_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/dobry-skeptik-viac-nez-pochybnost.php'
            );
        },
        '2026100101_ceresare_kyjov_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/ceresare-z-kyjova.php'
            );
        },
        '2026100301_web_guard_own_ai_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/ochrana-webu-pred-ai-aj-pred-vlastnou.php'
            );
        },
        '2026100302_efficiency_refilled_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/efektivita-sa-doplni.php'
            );
        },
        '2026100303_incremental_hd_odds_ratio_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/inkrementalna-hemodialyza-nie-je-skratka.php'
            );
        },
        '2026100304_pipeline_i_sign_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/pipeline-ktory-podpisujem.php'
            );
        },
        '2026100305_three_unsolicited_offers_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/tri-ponuky-za-tyzden-nikto-necital.php'
            );
        },
        '2026100401_what_exists_sunday_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/co-jestvuje-ked-nic-nezjestvuje.php'
            );
        },
        '2026100402_experience_starting_point_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/prezivanie-je-vychodisko-nie-odpoved.php'
            );
        },
        '2026100801_human_skill_md_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/aj-clovek-ma-svoj-skill-md.php'
            );
        },
        '2026100802_remove_blog_contact_ctas' => static function (PDO $pdo): void {
            foreach (glob(__DIR__ . '/content/articles/*.php') ?: [] as $articlePath) {
                refreshPublishedArticleTextFromFile($pdo, $articlePath);
            }
        },
        '2026101001_blog_prose_pass' => static function (PDO $pdo): void {
            foreach (glob(__DIR__ . '/content/articles/*.php') ?: [] as $articlePath) {
                refreshPublishedArticleTextFromFile($pdo, $articlePath);
            }
        },
        '2026101501_buy_for_bottleneck_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/kup-na-uzke-miesto.php'
            );
        },
        '2026101502_death_cancellation_rule_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/pravidlo-zrusenia-po-umrti.php'
            );
        },
        '2026101503_right_number_wrong_currency_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/spravne-cislo-zla-mena.php'
            );
        },
        '2026101504_fewer_reports_not_less_work_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/menej-hlaseni-nie-menej-prace.php'
            );
        },
        '2026101505_largest_version_usefulness_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/najvacsia-verzia-nie-je-najuzitocnejsia.php'
            );
        },
        '2026101506_curiosity_without_borrowed_authority_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/zvedavost-bez-pozicanej-autority.php'
            );
        },
        '2026101901_normal_results_missing_uacr_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/v-norme-chyba-uacr.php'
            );
        },
        '2026102001_pneumococcal_ckd_eight_weeks_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/zlyhanie-oblicky-interval-osem-tyzdnov.php'
            );
        },
        '2026102401_consent_two_conditions_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/ohrozenie-zivota-samo-suhlas-nenahradi.php'
            );
        },
        '2026102501_names_are_not_reading_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/pozna-moje-mena-este-nie-je-citanie.php'
            );
        },
        '2026102502_mercury_token_limit_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/sestnast-tokenov-na-rozmyslanie.php'
            );
        },
        '2026102503_same_death_three_acts_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/ta-ista-smrt-moze-byt-tri-ciny.php'
            );
        },
        '2026102504_same_death_three_acts_title' => static function (PDO $pdo): void {
            $article = require __DIR__ . '/content/articles/ta-ista-smrt-moze-byt-tri-ciny.php';
            $update = $pdo->prepare(
                'UPDATE articles SET title = :title WHERE slug = :slug AND lang = :lang'
            );
            foreach ($article['translations'] as $lang => $payload) {
                $update->execute([
                    ':title' => trim((string) ($payload['title'] ?? '')),
                    ':slug' => (string) $article['slug'],
                    ':lang' => (string) $lang,
                ]);
            }
        },
        '2026102601_mercury_claude_three_tasks_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/mercury-claude-tri-ulohy-jeden-beh.php'
            );
        },
        // Ručné zálohy z 2026-10-24 niesli kópie IP adries a User-Agentov mimo
        // retenčného čistenia; majiteľ ich po overení schválil zmazať.
        '2026102701_drop_manual_pii_backups' => static function (PDO $pdo): void {
            $pdo->exec('DROP TABLE IF EXISTS `access_logs_backup_2026_10_24_tests`');
            $pdo->exec('DROP TABLE IF EXISTS `form_rate_limit_backup_2026_10_24_tests`');
        },
        // Sanitizér rozbaľoval tabuľky, `<sup>`, `<sub>`, `<code>` a `<small>`:
        // tabuľky v článku Mercury a Claude sa zliali do textu a 1 − 0,95^10
        // sa zobrazovalo ako „1 − 0,9510“. Pred migráciou sa všetkých 350
        // riadkov v DB zhodovalo so seedmi (Beh #47), obnova nič neprepíše.
        '2026102702_sanitizer_tags_refresh' => static function (PDO $pdo): void {
            foreach (glob(__DIR__ . '/content/articles/*.php') ?: [] as $articlePath) {
                refreshPublishedArticleTextFromFile($pdo, $articlePath);
            }
        },
        '2026102703_cheaper_token_higher_bill_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/lacnejsi-token-drazsi-ucet.php'
            );
        },
        '2026102704_cheaper_token_ramp_not_gartner' => static function (PDO $pdo): void {
            refreshPublishedArticleTextFromFile(
                $pdo,
                __DIR__ . '/content/articles/lacnejsi-token-drazsi-ucet.php'
            );
        },
        '2026102801_generated_is_not_delivered_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/vygenerovane-nie-je-dorucene.php'
            );
        },
        '2026102803_checkout_before_diagnosis_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/pokladna-pred-diagnozou.php'
            );
        },
        '2026102804_right_answer_bad_reason_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/spravna-odpoved-zo-zleho-dovodu.php'
            );
        },
        '2026102805_typesetting_package_not_print_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/balik-pre-sadzbu-este-nie-je-tlac.php'
            );
        },
        '2026102901_month_of_verification_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/mesiac-v-ktorom-sa-overovalo-vsetko.php'
            );
        },
        '2026102902_context_comes_in_batches_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/kontext-prichadza-po-davkach.php'
            );
        },
        '2026102903_month_of_verification_closing' => static function (PDO $pdo): void {
            refreshPublishedArticleTextFromFile(
                $pdo,
                __DIR__ . '/content/articles/mesiac-v-ktorom-sa-overovalo-vsetko.php'
            );
        },
        // Pomlčky v textoch článkov sú nahradené interpunkciou. Pred migráciou
        // sa všetkých 420 riadkov v DB zhodovalo so seedmi (Beh #55), obnova
        // teda neprepíše úpravy z administrácie.
        '2026103101_replace_dashes_in_articles' => static function (PDO $pdo): void {
            foreach (glob(__DIR__ . '/content/articles/*.php') ?: [] as $articlePath) {
                refreshPublishedArticleTextFromFile($pdo, $articlePath);
            }
        },
        // Redakčný prechod všetkých seedov: humanizácia, korektúra, odstránenie
        // kalkov a šablón; bez textGrain. Obnova zhodných riadkov DB so seedmi.
        '2026110101_humanize_all_article_texts' => static function (PDO $pdo): void {
            foreach (glob(__DIR__ . '/content/articles/*.php') ?: [] as $articlePath) {
                refreshPublishedArticleTextFromFile($pdo, $articlePath);
            }
        },
        '2026110102_who_owns_release_record_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/kto-vlastni-zaznam-o-vydani.php'
            );
        },
        '2026110103_verify_target_before_verdict_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/pred-verdiktom-over-ciel.php'
            );
        },
        '2026110104_release_record_ownership_polish' => static function (PDO $pdo): void {
            refreshPublishedArticleTextFromFile(
                $pdo,
                __DIR__ . '/content/articles/kto-vlastni-zaznam-o-vydani.php'
            );
        },
        '2026110105_release_record_crosslink_mutation' => static function (PDO $pdo): void {
            refreshPublishedArticleTextFromFile(
                $pdo,
                __DIR__ . '/content/articles/kto-vlastni-zaznam-o-vydani.php'
            );
        },
        '2026110106_smaller_quote_not_discount_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/mensia-suma-nie-je-zlava.php'
            );
        },
        '2026110107_recommendation_is_not_permission_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/odporucanie-nie-je-povolenie.php'
            );
        },
        // Anonymizácia tretích strán a osobných identifikátorov v starších seedoch
        // (fiktívne náhrady). Obnova title/excerpt/content zo seed súborov.
        '2026110108_anonymize_third_party_article_details' => static function (PDO $pdo): void {
            foreach (glob(__DIR__ . '/content/articles/*.php') ?: [] as $articlePath) {
                refreshPublishedArticleTextFromFile($pdo, $articlePath);
            }
        },
        '2026110109_what_after_congress_better_for_patient_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/co-po-kongrese-lepsie-pre-pacienta.php'
            );
        },
        '2026110110_congress_program_polish' => static function (PDO $pdo): void {
            refreshPublishedArticleTextFromFile(
                $pdo,
                __DIR__ . '/content/articles/co-po-kongrese-lepsie-pre-pacienta.php'
            );
        },
        '2026110501_totp_2fa_support' => static function (PDO $pdo): void {
            // TOTP secret pre dvojfaktorové overenie (Base32, 32 znakov)
            if (!columnExists($pdo, 'users', 'totp_secret')) {
                $pdo->exec("ALTER TABLE users ADD COLUMN totp_secret VARCHAR(64) NULL AFTER must_change_password");
            }
            // Zapnuté 2FA - ak je 1, používateľ musí zadávať TOTP kód pri prihlásení
            if (!columnExists($pdo, 'users', 'totp_enabled')) {
                $pdo->exec("ALTER TABLE users ADD COLUMN totp_enabled TINYINT(1) NOT NULL DEFAULT 0 AFTER totp_secret");
            }
            // Posledné použitie TOTP kódu (na zabránenie replay útoku)
            if (!columnExists($pdo, 'users', 'totp_last_used')) {
                $pdo->exec("ALTER TABLE users ADD COLUMN totp_last_used INT UNSIGNED NULL AFTER totp_enabled");
            }
        },
        '2026110601_low_sodium_salt_kidney_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/sol-so-znizenym-obsahom-sodika-a-oblicky.php'
            );
        },
        '2026110801_congress_2026_tailored_care_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/kongres-nefrologia-2026-piat-otazok.php'
            );
        },
        '2026110802_congress_2026_opening_refresh' => static function (PDO $pdo): void {
            refreshPublishedArticleTextFromFile(
                $pdo,
                __DIR__ . '/content/articles/kongres-nefrologia-2026-piat-otazok.php'
            );
        },
        '2026110803_missed_dialysis_outreach_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/preco-zostane-dialyzacne-kreslo-prazdne.php'
            );
        },
        '2026110804_ckd_stages_explained_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/co-znamenaju-stadia-chronickej-choroby-obliciek.php'
            );
        },
        '2026110805_missed_dialysis_howto_polish' => static function (PDO $pdo): void {
            refreshPublishedArticleTextFromFile(
                $pdo,
                __DIR__ . '/content/articles/preco-zostane-dialyzacne-kreslo-prazdne.php'
            );
        },
        '2026111001_ai_medical_learning_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/co-zostane-ked-ai-stichne.php'
            );
        },
        '2026111002_ai_medical_learning_polish' => static function (PDO $pdo): void {
            refreshPublishedArticleTextFromFile(
                $pdo,
                __DIR__ . '/content/articles/co-zostane-ked-ai-stichne.php'
            );
        },
        '2026111401_growth_worsens_access_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/rast-ktory-zhorsi-pristup.php'
            );
        },
        '2026111402_growth_worsens_access_polish' => static function (PDO $pdo): void {
            refreshPublishedArticleTextFromFile(
                $pdo,
                __DIR__ . '/content/articles/rast-ktory-zhorsi-pristup.php'
            );
        },
        '2026111403_growth_worsens_access_fictional_frame' => static function (PDO $pdo): void {
            refreshPublishedArticleTextFromFile(
                $pdo,
                __DIR__ . '/content/articles/rast-ktory-zhorsi-pristup.php'
            );
        },
        '2026111404_who_audits_investigator_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/kto-kontroluje-vysetrovatela.php'
            );
        },
        '2026111405_portable_intent_local_permissions_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/prenosny-zamer-miestne-opravnenia.php'
            );
        },
        '2026111406_portable_intent_local_permissions_polish' => static function (PDO $pdo): void {
            refreshPublishedArticleTextFromFile(
                $pdo,
                __DIR__ . '/content/articles/prenosny-zamer-miestne-opravnenia.php'
            );
        },
        '2026111407_anomaly_not_introspection_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/anomalia-este-nie-je-introspekcia.php'
            );
        },
        '2026111408_anomaly_not_introspection_polish' => static function (PDO $pdo): void {
            refreshPublishedArticleTextFromFile(
                $pdo,
                __DIR__ . '/content/articles/anomalia-este-nie-je-introspekcia.php'
            );
        },
        '2026111409_no_shown_difference_not_equality_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/neukazany-rozdiel-nie-je-dokaz-rovnosti.php'
            );
        },
        '2026111410_two_valid_edits_silent_loss_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/dve-platne-upravy-jedna-strata.php'
            );
        },
        '2026111411_two_valid_edits_silent_loss_polish' => static function (PDO $pdo): void {
            refreshPublishedArticleTextFromFile(
                $pdo,
                __DIR__ . '/content/articles/dve-platne-upravy-jedna-strata.php'
            );
        },
        '2026111412_student_needs_ai_exam_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/ak-student-potrebuje-ai-na-skusku.php'
            );
        },
        '2026111413_student_needs_ai_exam_polish' => static function (PDO $pdo): void {
            refreshPublishedArticleTextFromFile(
                $pdo,
                __DIR__ . '/content/articles/ak-student-potrebuje-ai-na-skusku.php'
            );
        },
        '2026111414_signature_not_yet_launch_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/podpis-este-nie-je-vydanie.php'
            );
        },
        '2026111701_most_useful_ai_drew_map_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/najuzitocnejsia-ai-kreslila-mapu.php'
            );
        },
        '2026112101_health_promise_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/slub-nie-je-vysledok.php'
            );
        },
        '2026112102_stage_before_switch_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/najprv-priprav-potom-prepni.php'
            );
        },
        '2026112103_privacy_inference_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/meno-chyba-clovek-zostava.php'
            );
        },
        '2026112104_minutes_novel_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/minuty-ktore-v-tabulke-nevidno.php'
            );
        },
        '2026112105_minutes_novel_polish' => static function (PDO $pdo): void {
            refreshPublishedArticleTextFromFile(
                $pdo,
                __DIR__ . '/content/articles/minuty-ktore-v-tabulke-nevidno.php'
            );
        },
        '2026112106_four_essays_language_privacy_refresh' => static function (PDO $pdo): void {
            refreshPublishedArticleTextFromFile(
                $pdo,
                __DIR__ . '/content/articles/slub-nie-je-vysledok.php'
            );
            refreshPublishedArticleTextFromFile(
                $pdo,
                __DIR__ . '/content/articles/najprv-priprav-potom-prepni.php'
            );
            refreshPublishedArticleTextFromFile(
                $pdo,
                __DIR__ . '/content/articles/meno-chyba-clovek-zostava.php'
            );
            refreshPublishedArticleTextFromFile(
                $pdo,
                __DIR__ . '/content/articles/minuty-ktore-v-tabulke-nevidno.php'
            );
        },
        '2026112107_deployment_essay_alt_refresh' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/najprv-priprav-potom-prepni.php'
            );
        },
        '2026112801_memory_metabolism_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/co-drzi-spomienku-pohromade.php'
            );
        },
        '2026112802_clause_is_not_proof_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/klauzula-nie-je-dokaz.php'
            );
        },
        '2026112803_biotin_before_blood_draw_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/biotin-pred-odberom-krvi.php'
            );
        },
        '2026112804_devs_is_deus_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/devs-sa-vyslovuje-deus.php'
            );
        },
        '2026112805_prompt_is_not_a_vault_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/prompt-nie-je-trezor.php'
            );
        },
        '2026112901_uncertainty_kierkegaard_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/predtym-nez-vieme-ako-to-dopadne.php'
            );
        },
        '2026120501_patient_instructions_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/prve-rano-druhe-rano.php'
            );
        },
        '2026120502_preliminary_results_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile($pdo, __DIR__ . '/content/articles/oznamenie-unesie-uzsi-titulok.php');
        },
        '2026120503_lab_import_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile($pdo, __DIR__ . '/content/articles/policko-ktore-ostalo-prazdne.php');
        },
        '2026120504_print_proof_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile($pdo, __DIR__ . '/content/articles/ktora-verzia-sa-dostala-na-papier.php');
        },
        '2026120505_piano_roll_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile($pdo, __DIR__ . '/content/articles/co-sa-zmesti-na-dierovanu-pasku.php');
        },
        '2026120506_piano_roll_ending' => static function (PDO $pdo): void {
            refreshPublishedArticleTextFromFile($pdo, __DIR__ . '/content/articles/co-sa-zmesti-na-dierovanu-pasku.php');
        },
        '2026120507_three_essays_revision' => static function (PDO $pdo): void {
            refreshPublishedArticleTextFromFile($pdo, __DIR__ . '/content/articles/oznamenie-unesie-uzsi-titulok.php');
            refreshPublishedArticleTextFromFile($pdo, __DIR__ . '/content/articles/policko-ktore-ostalo-prazdne.php');
            refreshPublishedArticleTextFromFile($pdo, __DIR__ . '/content/articles/ktora-verzia-sa-dostala-na-papier.php');
        },
        '2026121001_home_hd_access_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile($pdo, __DIR__ . '/content/articles/uhrada-este-nie-je-liecba-doma.php');
        },
        '2026121002_deploy_commit_snapshot_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile($pdo, __DIR__ . '/content/articles/nasadzuj-commit-nie-notebook.php');
        },
        '2026121003_deposit_receipt_milestone_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile($pdo, __DIR__ . '/content/articles/milnik-vydania-ktory-si-nikto-nefoti.php');
        },
        '2026121004_three_essays_polish' => static function (PDO $pdo): void {
            refreshPublishedArticleTextFromFile($pdo, __DIR__ . '/content/articles/uhrada-este-nie-je-liecba-doma.php');
            refreshPublishedArticleTextFromFile($pdo, __DIR__ . '/content/articles/nasadzuj-commit-nie-notebook.php');
            refreshPublishedArticleTextFromFile($pdo, __DIR__ . '/content/articles/milnik-vydania-ktory-si-nikto-nefoti.php');
        },
        '2026121201_kierkegaard_stillness_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/ticho-ktore-si-nedame-sami.php'
            );
        },
        '2026121202_mach_question_mark_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/otaznik-za-machom.php'
            );
        },
        '2026121203_genetic_consent_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/suhlas-ktory-sa-da-vziat-spat.php'
            );
        },
        '2026121204_last_visit_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/posledna-navsteva-sa-pozna-spatne.php'
            );
        },
        '2026121501_ai_history_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile(
                $pdo,
                __DIR__ . '/content/articles/na-co-sa-neopytal.php'
            );
        },
        '2026121601_referral_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile($pdo, __DIR__ . '/content/articles/kto-sa-ozve-pacientovi.php');
        },
        '2026121602_frames_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile($pdo, __DIR__ . '/content/articles/dva-prazdne-ramy.php');
        },
        '2026121603_edition_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile($pdo, __DIR__ . '/content/articles/druha-kniha-v-kosiku.php');
        },
        '2026122001_riveted_body_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile($pdo, __DIR__ . '/content/articles/pri-lozku-filozofia-mlci.php');
        },
        '2026122002_moral_certainty_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile($pdo, __DIR__ . '/content/articles/pycha-ktora-sa-tvari-ako-svedomie.php');
        },
        '2026122003_riveted_body_text_refresh' => static function (PDO $pdo): void {
            refreshPublishedArticleTextFromFile($pdo, __DIR__ . '/content/articles/pri-lozku-filozofia-mlci.php');
        },
        '2026122004_moral_certainty_text_refresh' => static function (PDO $pdo): void {
            refreshPublishedArticleTextFromFile($pdo, __DIR__ . '/content/articles/pycha-ktora-sa-tvari-ako-svedomie.php');
        },
        '2026122101_ai_feedback_education_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile($pdo, __DIR__ . '/content/articles/podrobnejsie-nie-je-spravnejsie.php');
        },
        '2026122102_ai_feedback_education_text_refresh' => static function (PDO $pdo): void {
            refreshPublishedArticleTextFromFile($pdo, __DIR__ . '/content/articles/podrobnejsie-nie-je-spravnejsie.php');
        },
        '2026122301_permission_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile($pdo, __DIR__ . '/content/articles/povolenie-ktore-prezilo-pokus.php');
        },
        '2026122302_third_try_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile($pdo, __DIR__ . '/content/articles/na-treti-raz-to-preslo.php');
        },
        '2026122303_withdrawn_number_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile($pdo, __DIR__ . '/content/articles/cislo-ktore-som-prestal-ukazovat.php');
        },
        '2026122304_remorse_repair_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile($pdo, __DIR__ . '/content/articles/dve-osoby-a-obe-som-ja.php');
        },
        '2026122305_third_try_text_refresh' => static function (PDO $pdo): void {
            refreshPublishedArticleTextFromFile($pdo, __DIR__ . '/content/articles/na-treti-raz-to-preslo.php');
        },
        '2026122901_ai_resistance_education_article' => static function (PDO $pdo): void {
            seedPublishedArticleFromFile($pdo, __DIR__ . '/content/articles/pacient-ktory-suhlasil-prilis-rychlo.php');
        },
        '2026122902_ai_resistance_education_text_refresh' => static function (PDO $pdo): void {
            refreshPublishedArticleTextFromFile($pdo, __DIR__ . '/content/articles/pacient-ktory-suhlasil-prilis-rychlo.php');
        },
    ];

    $applied = $pdo->query("SELECT version FROM schema_migrations")->fetchAll(PDO::FETCH_COLUMN);
    $appliedLookup = array_fill_keys(array_map('strval', $applied), true);
    $record = $pdo->prepare("INSERT INTO schema_migrations (version) VALUES (:version)");

    foreach ($migrations as $version => $migration) {
        if (isset($appliedLookup[$version])) {
            continue;
        }
        $migration($pdo);
        $record->execute([':version' => $version]);
    }
}

$schema = <<<SQL
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) UNIQUE NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    is_admin TINYINT(1) DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    must_change_password TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL,
    excerpt TEXT,
    image VARCHAR(255) NULL,
    image_alt VARCHAR(255) NULL,
    content LONGTEXT,
    author VARCHAR(255),
    lang VARCHAR(5) NOT NULL DEFAULT 'sk',
    translation_group INT NULL,
    category ENUM('blog', 'news') DEFAULT 'blog',
    is_published TINYINT(1) DEFAULT 0,
    is_top TINYINT(1) DEFAULT 0,
    sort_order INT DEFAULT 0,
    published_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_slug_lang (slug, lang),
    INDEX idx_published (is_published, published_at),
    INDEX idx_lang_published (lang, is_published, published_at),
    INDEX idx_translation_group (translation_group),
    INDEX idx_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS content_blocks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    block_key VARCHAR(64) NOT NULL,
    title VARCHAR(255),
    content LONGTEXT,
    lang VARCHAR(5) NOT NULL DEFAULT 'sk',
    is_active TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_block_key_lang (block_key, lang),
    INDEX idx_key (block_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(255),
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_read (is_read, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS newsletter_subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    is_confirmed TINYINT(1) DEFAULT 0,
    confirm_token_hash VARCHAR(255) NULL,
    unsubscribe_token_hash VARCHAR(255) NULL,
    confirmed_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_confirmed (is_confirmed, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS access_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    username VARCHAR(255) NULL,
    method VARCHAR(10) NOT NULL,
    request_uri VARCHAR(2048) NOT NULL,
    query_string VARCHAR(2048) NULL,
    http_status SMALLINT NOT NULL,
    client_ip VARCHAR(45) NOT NULL,
    user_agent VARCHAR(500) NULL,
    referer VARCHAR(2048) NULL,
    host VARCHAR(255) NULL,
    response_time_ms INT NULL,
    is_bot TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_created (created_at),
    INDEX idx_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS admin_audit_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_user_id INT NOT NULL,
    action VARCHAR(120) NOT NULL,
    target_type VARCHAR(60) NULL,
    target_id INT NULL,
    details TEXT NULL,
    client_ip VARCHAR(45) NULL,
    user_agent VARCHAR(500) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_admin (admin_user_id, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS form_rate_limit (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ip VARCHAR(45) NOT NULL,
    action VARCHAR(64) NOT NULL,
    attempt_count INT DEFAULT 0,
    first_attempt DATETIME DEFAULT CURRENT_TIMESTAMP,
    last_attempt DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    blocked_until DATETIME NULL,
    UNIQUE KEY unique_ip_action (ip, action),
    INDEX idx_blocked (blocked_until)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS schema_migrations (
    version VARCHAR(128) PRIMARY KEY,
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL;

runSql($pdo, $schema);
applySchemaMigrations($pdo);

$defaultBlocks = [
    ['hero_title', '', 'MUDr. Ľubomír Polaščín', 'sk', 0],
    ['hero_subtitle', '', 'Som nefrológ a internista, medicínsky pedagóg a autor. Dlhoročnú skúsenosť s dialýzou prepájam s odborným písaním, prekladmi a tvorbou praktických digitálnych nástrojov.', 'sk', 1],
    ['about_intro', '', 'Som lekár so špecializáciou v nefrológii a vnútornom lekárstve. Moja profesijná práca sa sústreďuje na dialýzu a ochorenia obličiek; viedol som dve dialyzačné pracoviská v Bratislave a pôsobil v medicínskom vzdelávaní.', 'sk', 2],
    ['about_who', '', 'Píšem odborné aj literárne texty, prekladám medicínsky obsah medzi slovenčinou a angličtinou a tvorím webové stránky a aplikácie. Technológie a umelú inteligenciu posudzujem podľa praktického prínosu: či sprístupnia poznanie, zjednodušia prácu alebo zvýšia kvalitu výsledku.', 'sk', 3],
    ['contact_intro', '', 'Pre odbornú spoluprácu, prednášku, medicínsky preklad alebo digitálny projekt mi napíšte. Tento kontakt neslúži na urgentné zdravotné otázky.', 'sk', 4],
];

$stmt = $pdo->prepare(
    "INSERT IGNORE INTO content_blocks (block_key, title, content, lang, sort_order)
     VALUES (:block_key, :title, :content, :lang, :sort_order)"
);

foreach ($defaultBlocks as $block) {
    $stmt->execute([
        ':block_key' => $block[0],
        ':title' => $block[1],
        ':content' => $block[2],
        ':lang' => $block[3],
        ':sort_order' => $block[4],
    ]);
}

$adminEmail = getenv('POLASCIN_ADMIN_EMAIL') ?: 'admin@polascin.net';
$adminUsername = 'admin@polascin.net';

if (!filter_var($adminEmail, FILTER_VALIDATE_EMAIL) || appTextLength($adminEmail) > 255) {
    fwrite(STDERR, "Chyba: POLASCIN_ADMIN_EMAIL nie je platná e-mailová adresa.\n");
    exit(1);
}

$existing = $pdo->prepare("SELECT id FROM users WHERE username = :username LIMIT 1");
$existing->execute([':username' => $adminUsername]);
$quiet = getenv('POLASCIN_SETUP_QUIET') === '1';

if (!$existing->fetch()) {
    $password = getenv('POLASCIN_ADMIN_PASSWORD');
    if ($password === false || $password === '') {
        if ($quiet) {
            fwrite(STDERR, "Chyba: chýbajúci admin účet a premenná POLASCIN_ADMIN_PASSWORD nie je nastavená.\n");
            exit(1);
        }
        $password = bin2hex(random_bytes(10)) . 'Aa1';
    }
    try {
        $hash = hashAppPassword($password);
    } catch (\Throwable) {
        // Okrem pravidiel pre heslo odmieta bcrypt aj NUL bajt, a to cez
        // \ValueError. Užší catch by inicializáciu zhodil fatálnou chybou.
        fwrite(STDERR, "Chyba: administrátorské heslo musí mať " . APP_PASSWORD_MIN_BYTES . " až " . APP_PASSWORD_MAX_BYTES . " bajtov a obsahovať malé písmeno, veľké písmeno a číslicu.\n");
        exit(1);
    }

    $stmt = $pdo->prepare(
        "INSERT INTO users (username, email, password_hash, is_admin, is_active)
         VALUES (:username, :email, :password_hash, 1, 1)"
    );
    $stmt->execute([
        ':username' => $adminUsername,
        ':email' => $adminEmail,
        ':password_hash' => $hash,
    ]);

    if (!$quiet) {
        echo "Vytvorený admin účet: {$adminUsername}\n";
        echo "Heslo: {$password}\n";
        echo "Uložte si ho, v databáze nie je uchované v čitateľnej podobe.\n";
    }
} elseif (!$quiet) {
    echo "Admin účet už existuje.\n";
}

queryCacheClear();

if (!$quiet) {
    echo "Inicializácia databázy polascin.net dokončená.\n";
}

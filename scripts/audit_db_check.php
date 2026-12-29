<?php

declare(strict_types=1);

/**
 * Read-only kontrola produkčnej databázy pre nočný audit.
 *
 * Na serveri ho spúšťa crontab cez `hooks/ops/nightly.sh verify-db` (ručnou
 * zálohou je workflow `verify-db.yml` cez SSH) a skript dostane na štandardnom
 * vstupe, takže sa na server nič nezapisuje, ani dočasne do web rootu. Preto
 * sa `db_config.php` načítava z `getcwd()`, nie z `__DIR__`: pri čítaní zo
 * stdin je `__DIR__` pracovný adresár a ten nastavuje volajúci (`nightly.sh`
 * alebo workflow) na web root.
 *
 *   cd <webroot> && POLASCIN_ENV_PATH=<...> php < scripts/audit_db_check.php
 *
 * Skript zámerne nevypisuje žiadne prihlasovacie údaje ani obsah osobných
 * údajov: len agregáty, počty a veky najstarších záznamov. Report končí
 * v repozitári, takže nesmie obsahovať nič, čo by sa nemalo commitnúť.
 *
 * Vlastné zápisy sú vylúčené trojako: transakciou `READ ONLY`, absenciou
 * akéhokoľvek iného SQL než `SELECT`/`SHOW`, a odporúčaným samostatným DB
 * užívateľom s grantom `SELECT` (viď `.doaudit.md`).
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Prístup odmietnutý.");
}

$appRoot = getcwd();
if ($appRoot === false || !is_file($appRoot . '/db_config.php')) {
    fwrite(STDERR, "Chyba: pracovný adresár nie je web root aplikácie (chýba db_config.php).\n");
    exit(1);
}

require $appRoot . '/db_config.php';
/** @var PDO $pdo */

/** Očakávané migrácie. Zhodu s `setup_db.php` stráži test v `tests/run.php`. */
const EXPECTED_MIGRATIONS = [
    '2026072801_security_indexes',
    '2026072901_multilingual_content',
    '2026072902_profile_copy',
    '2026091101_admin_password_rotation',
    '2026091701_glp1_steroid_food_noise_article',
    '2026091702_arenibus_ai_security_audit_article',
    '2026091703_via_practica_vld_algorithm_article',
    '2026091704_ai_model_freedom_article',
    '2026091705_article_cover_images',
    '2026091706_article_all_language_translations',
    '2026092001_ai_author_phishing_email_article',
    '2026092401_ai_receptionist_twelve_questions_article',
    '2026092402_cloudflare_disallow_ai_training_article',
    '2026092403_cloudflare_article_published_at_fix',
    '2026092404_secret_scanner_shell_history_article',
    '2026092405_arenibus_google_4177_tests_article',
    '2026092406_arenibus_article_published_at_fix',
    '2026092501_anonymize_blog_personal_names',
    '2026092502_ai_book_trailer_scam_article',
    '2026092503_atlas_agents_cold_email_article',
    '2026092504_awai_two_page_story_article',
    '2026092505_awai_figel_wording',
    '2026092506_good_sceptic_probabilia_article',
    '2026100101_ceresare_kyjov_article',
    '2026100301_web_guard_own_ai_article',
    '2026100302_efficiency_refilled_article',
    '2026100303_incremental_hd_odds_ratio_article',
    '2026100304_pipeline_i_sign_article',
    '2026100305_three_unsolicited_offers_article',
    '2026100401_what_exists_sunday_article',
    '2026100402_experience_starting_point_article',
    '2026100801_human_skill_md_article',
    '2026100802_remove_blog_contact_ctas',
    '2026101001_blog_prose_pass',
    '2026101501_buy_for_bottleneck_article',
    '2026101502_death_cancellation_rule_article',
    '2026101503_right_number_wrong_currency_article',
    '2026101504_fewer_reports_not_less_work_article',
    '2026101505_largest_version_usefulness_article',
    '2026101506_curiosity_without_borrowed_authority_article',
    '2026101901_normal_results_missing_uacr_article',
    '2026102001_pneumococcal_ckd_eight_weeks_article',
    '2026102401_consent_two_conditions_article',
    '2026102501_names_are_not_reading_article',
    '2026102502_mercury_token_limit_article',
    '2026102503_same_death_three_acts_article',
    '2026102504_same_death_three_acts_title',
    '2026102601_mercury_claude_three_tasks_article',
    '2026102701_drop_manual_pii_backups',
    '2026102702_sanitizer_tags_refresh',
    '2026102703_cheaper_token_higher_bill_article',
    '2026102704_cheaper_token_ramp_not_gartner',
    '2026102801_generated_is_not_delivered_article',
    '2026102803_checkout_before_diagnosis_article',
    '2026102804_right_answer_bad_reason_article',
    '2026102805_typesetting_package_not_print_article',
    '2026102901_month_of_verification_article',
    '2026102902_context_comes_in_batches_article',
    '2026102903_month_of_verification_closing',
    '2026103101_replace_dashes_in_articles',
    '2026110101_humanize_all_article_texts',
    '2026110102_who_owns_release_record_article',
    '2026110103_verify_target_before_verdict_article',
    '2026110104_release_record_ownership_polish',
    '2026110105_release_record_crosslink_mutation',
    '2026110106_smaller_quote_not_discount_article',
    '2026110107_recommendation_is_not_permission_article',
    '2026110108_anonymize_third_party_article_details',
    '2026110109_what_after_congress_better_for_patient_article',
    '2026110110_congress_program_polish',
    '2026110501_totp_2fa_support',
    '2026110601_low_sodium_salt_kidney_article',
    '2026110801_congress_2026_tailored_care_article',
    '2026110802_congress_2026_opening_refresh',
    '2026110803_missed_dialysis_outreach_article',
    '2026110804_ckd_stages_explained_article',
    '2026110805_missed_dialysis_howto_polish',
    '2026111001_ai_medical_learning_article',
    '2026111002_ai_medical_learning_polish',
    '2026111401_growth_worsens_access_article',
    '2026111402_growth_worsens_access_polish',
    '2026111403_growth_worsens_access_fictional_frame',
    '2026111404_who_audits_investigator_article',
    '2026111405_portable_intent_local_permissions_article',
    '2026111406_portable_intent_local_permissions_polish',
    '2026111407_anomaly_not_introspection_article',
    '2026111408_anomaly_not_introspection_polish',
    '2026111409_no_shown_difference_not_equality_article',
    '2026111410_two_valid_edits_silent_loss_article',
    '2026111411_two_valid_edits_silent_loss_polish',
    '2026111412_student_needs_ai_exam_article',
    '2026111413_student_needs_ai_exam_polish',
    '2026111414_signature_not_yet_launch_article',
    '2026111701_most_useful_ai_drew_map_article',
    '2026112101_health_promise_article',
    '2026112102_stage_before_switch_article',
    '2026112103_privacy_inference_article',
    '2026112104_minutes_novel_article',
    '2026112105_minutes_novel_polish',
    '2026112106_four_essays_language_privacy_refresh',
    '2026112107_deployment_essay_alt_refresh',
    '2026112801_memory_metabolism_article',
    '2026112802_clause_is_not_proof_article',
    '2026112803_biotin_before_blood_draw_article',
    '2026112804_devs_is_deus_article',
    '2026112805_prompt_is_not_a_vault_article',
    '2026112901_uncertainty_kierkegaard_article',
    '2026120501_patient_instructions_article',
    '2026120502_preliminary_results_article',
    '2026120503_lab_import_article',
    '2026120504_print_proof_article',
    '2026120505_piano_roll_article',
    '2026120506_piano_roll_ending',
    '2026120507_three_essays_revision',
    '2026121001_home_hd_access_article',
    '2026121002_deploy_commit_snapshot_article',
    '2026121003_deposit_receipt_milestone_article',
    '2026121004_three_essays_polish',
    '2026121201_kierkegaard_stillness_article',
    '2026121202_mach_question_mark_article',
    '2026121203_genetic_consent_article',
    '2026121204_last_visit_article',
    '2026121501_ai_history_article',
    '2026121601_referral_article',
    '2026121602_frames_article',
    '2026121603_edition_article',
    '2026122001_riveted_body_article',
    '2026122002_moral_certainty_article',
    '2026122003_riveted_body_text_refresh',
    '2026122004_moral_certainty_text_refresh',
    '2026122101_ai_feedback_education_article',
    '2026122102_ai_feedback_education_text_refresh',
    '2026122301_permission_article',
    '2026122302_third_try_article',
    '2026122303_withdrawn_number_article',
    '2026122304_remorse_repair_article',
    '2026122305_third_try_text_refresh',
    '2026122901_ai_resistance_education_article',
    '2026122902_ai_resistance_education_text_refresh',
];

/** Očakávané tabuľky. Zhodu s `setup_db.php` stráži test v `tests/run.php`. */
const EXPECTED_TABLES = [
    'users',
    'articles',
    'content_blocks',
    'contact_messages',
    'newsletter_subscribers',
    'access_logs',
    'admin_audit_log',
    'form_rate_limit',
    'schema_migrations',
];

/** Podporované jazyky. Zhodu s `appLanguages()` stráži test v `tests/run.php`. */
const EXPECTED_LANGUAGES = ['sk', 'en', 'cs', 'de', 'fr', 'es', 'pl', 'hu', 'it', 'uk'];

/** Tabuľky s osobnými údajmi a ich časová značka pre kontrolu retencie. */
const PII_TABLES = [
    'access_logs' => 'created_at',
    'contact_messages' => 'created_at',
    'newsletter_subscribers' => 'created_at',
    'admin_audit_log' => 'created_at',
    'form_rate_limit' => 'last_attempt',
];

$findings = [];
$header = [];
$lines = [];

function out(string $line = ''): void {
    global $lines;
    $lines[] = $line;
}

function head(string $line = ''): void {
    global $header;
    $header[] = $line;
}

function finding(string $severity, string $text): void {
    global $findings;
    $findings[] = ['severity' => $severity, 'text' => $text];
}

/** Jediná cesta k dátam: nič iné než SELECT/SHOW skript nespúšťa. */
function fetchAll(PDO $pdo, string $sql, array $params = []): array {
    $statement = $pdo->prepare($sql);
    $statement->execute($params);

    return $statement->fetchAll();
}

function fetchOne(PDO $pdo, string $sql, array $params = []): mixed {
    $statement = $pdo->prepare($sql);
    $statement->execute($params);

    return $statement->fetchColumn();
}

// Transakcia READ ONLY: ak by sa do skriptu niekedy dostal zápis, server ho
// odmietne namiesto toho, aby ho ticho vykonal.
$pdo->exec('START TRANSACTION READ ONLY');

$generatedAt = (new DateTimeImmutable('now'))->format('Y-m-d H:i:s T');

// Report sa commituje do **verejného** repozitára, takže názov databázy ani
// presná verzia servera doň nepatria: sú to práve tie údaje, ktoré útočníkovi
// chýbajú k platnému prihláseniu, resp. k namierenému exploitu na konkrétnu
// patch verziu. Do reportu ide len to, čo treba na posúdenie stavu:
// hlavné číslo verzie a či server hlási MariaDB alebo MySQL.
$rawVersion = (string) fetchOne($pdo, 'SELECT VERSION()');
$serverFamily = stripos($rawVersion, 'mariadb') !== false ? 'MariaDB' : 'MySQL';
$serverMajorMinor = preg_match('~^(\d+\.\d+)~', $rawVersion, $versionMatch) === 1
    ? $versionMatch[1] . '.x'
    : 'neznáma';

head('# Kontrola produkčnej databázy: polascin.net');
head();
head('Generované: ' . $generatedAt . '  ');
head('Server: `' . $serverFamily . ' ' . $serverMajorMinor . '`  ');
head('Režim: read-only transakcia, iba `SELECT`/`SHOW`');
head();
head('Názov databázy a presná verzia servera sa do reportu zámerne nepíšu:');
head('repozitár je verejný.');
head();

// ── Tabuľky, engine, charset ────────────────────────────────────────────────
out('## Tabuľky');
out();

$tableRows = fetchAll(
    $pdo,
    'SELECT table_name, engine, table_collation, table_rows
       FROM information_schema.tables
      WHERE table_schema = DATABASE() AND table_type = \'BASE TABLE\'
      ORDER BY table_name'
);
$presentTables = [];
foreach ($tableRows as $tableRow) {
    $presentTables[] = (string) $tableRow['table_name'];
}

foreach (EXPECTED_TABLES as $expectedTable) {
    if (!in_array($expectedTable, $presentTables, true)) {
        finding('KRITICKÉ', "Tabuľka `{$expectedTable}` v databáze chýba: schéma nie je kompletná.");
    }
}
$unexpectedTables = array_diff($presentTables, EXPECTED_TABLES);
foreach ($unexpectedTables as $unexpectedTable) {
    finding('INFO', "Tabuľka `{$unexpectedTable}` nie je v schéme `setup_db.php`: zvyšok po migrácii?");
}

out('| Tabuľka | Engine | Collation | Riadkov (presne) |');
out('| --- | --- | --- | --- |');
foreach ($tableRows as $tableRow) {
    $tableName = (string) $tableRow['table_name'];
    $engine = (string) ($tableRow['engine'] ?? '?');
    $collation = (string) ($tableRow['table_collation'] ?? '?');

    // `information_schema.table_rows` je u InnoDB len odhad, preto presný COUNT.
    // Názov tabuľky pochádza z information_schema, nie zo vstupu, a navyše sa
    // overuje proti zoznamu známych tabuliek: identifikátor sa viazať nedá.
    $exactCount = in_array($tableName, $presentTables, true)
        ? (int) fetchOne($pdo, 'SELECT COUNT(*) FROM `' . str_replace('`', '', $tableName) . '`')
        : 0;

    if ($engine !== 'InnoDB') {
        finding('VYSOKÉ', "Tabuľka `{$tableName}` používa engine `{$engine}` namiesto InnoDB: bez transakcií a FK.");
    }
    if (!str_starts_with($collation, 'utf8mb4')) {
        finding('VYSOKÉ', "Tabuľka `{$tableName}` má collation `{$collation}` namiesto utf8mb4: riziko poškodenia diakritiky.");
    }

    out('| `' . $tableName . '` | ' . $engine . ' | ' . $collation . ' | ' . $exactCount . ' |');
}
out();

// ── Migrácie ───────────────────────────────────────────────────────────────
out('## Migrácie schémy');
out();

$appliedMigrations = [];
if (in_array('schema_migrations', $presentTables, true)) {
    foreach (fetchAll($pdo, 'SELECT version, applied_at FROM schema_migrations ORDER BY version') as $migrationRow) {
        $appliedMigrations[(string) $migrationRow['version']] = (string) $migrationRow['applied_at'];
    }
}

foreach (EXPECTED_MIGRATIONS as $expectedMigration) {
    if (!array_key_exists($expectedMigration, $appliedMigrations)) {
        finding('KRITICKÉ', "Migrácia `{$expectedMigration}` nie je aplikovaná: nasadený kód počíta so schémou, ktorú DB nemá.");
        out('- ❌ `' . $expectedMigration . '`: **neaplikovaná**');
        continue;
    }
    out('- ✅ `' . $expectedMigration . '`: ' . $appliedMigrations[$expectedMigration]);
}
foreach (array_keys($appliedMigrations) as $appliedVersion) {
    if (!in_array($appliedVersion, EXPECTED_MIGRATIONS, true)) {
        finding('STREDNÉ', "V DB je migrácia `{$appliedVersion}`, ktorú `setup_db.php` nepozná: DB je pred kódom.");
        out('- ⚠️ `' . $appliedVersion . '`: v DB, ale nie v `setup_db.php`');
    }
}
out();

// ── Indexy z migrácie bezpečnostných indexov ───────────────────────────────
out('## Indexy strážené migráciou');
out();

$requiredIndexes = [
    ['form_rate_limit', 'idx_action_last_attempt'],
    ['newsletter_subscribers', 'idx_confirm_token'],
    ['newsletter_subscribers', 'idx_unsubscribe_token'],
];
foreach ($requiredIndexes as [$indexTable, $indexName]) {
    if (!in_array($indexTable, $presentTables, true)) {
        continue;
    }
    $indexCount = (int) fetchOne(
        $pdo,
        'SELECT COUNT(*) FROM information_schema.statistics
          WHERE table_schema = DATABASE() AND table_name = ? AND index_name = ?',
        [$indexTable, $indexName]
    );
    if ($indexCount === 0) {
        finding('VYSOKÉ', "Index `{$indexName}` na `{$indexTable}` chýba: vyhľadávanie tokenov a rate-limit bežia bez indexu.");
        out('- ❌ `' . $indexTable . '.' . $indexName . '`: chýba');
        continue;
    }
    out('- ✅ `' . $indexTable . '.' . $indexName . '`');
}
out();

// ── Admin účty ─────────────────────────────────────────────────────────────
out('## Prístupové účty');
out();

if (in_array('users', $presentTables, true)) {
    $activeAdmins = (int) fetchOne($pdo, 'SELECT COUNT(*) FROM users WHERE is_admin = 1 AND is_active = 1');
    $inactiveAdmins = (int) fetchOne($pdo, 'SELECT COUNT(*) FROM users WHERE is_admin = 1 AND is_active = 0');
    $nonAdmins = (int) fetchOne($pdo, 'SELECT COUNT(*) FROM users WHERE is_admin = 0');
    $weakHashes = (int) fetchOne($pdo, 'SELECT COUNT(*) FROM users WHERE password_hash NOT LIKE \'$2y$%\' AND password_hash NOT LIKE \'$argon2%\'');

    out('- Aktívnych administrátorov: **' . $activeAdmins . '**');
    out('- Deaktivovaných administrátorov: ' . $inactiveAdmins);
    out('- Neadministrátorských účtov: ' . $nonAdmins);

    if ($activeAdmins === 0) {
        finding('KRITICKÉ', 'V DB nie je žiadny aktívny administrátor: do admin rozhrania sa nedá prihlásiť.');
    }
    if ($activeAdmins > 1) {
        finding('STREDNÉ', "Aktívnych administrátorov je {$activeAdmins}; projekt má jediného správcu, preto over, či ide o zámer.");
    }
    if ($weakHashes > 0) {
        finding('KRITICKÉ', "{$weakHashes} účtov nemá bcrypt ani argon2 hash hesla: možný zvyšok po ručnom zásahu do DB.");
    }
}
out();

// ── Obsah a jazyky ─────────────────────────────────────────────────────────
out('## Obsah a jazyky');
out();

if (in_array('articles', $presentTables, true)) {
    $publishedArticles = (int) fetchOne($pdo, 'SELECT COUNT(*) FROM articles WHERE is_published = 1');
    out('- Publikovaných článkov: ' . $publishedArticles);

    $duplicateSlugs = fetchAll(
        $pdo,
        'SELECT slug, lang, COUNT(*) AS pocet FROM articles GROUP BY slug, lang HAVING COUNT(*) > 1'
    );
    foreach ($duplicateSlugs as $duplicateSlug) {
        finding(
            'VYSOKÉ',
            'Duplicitný slug `' . (string) $duplicateSlug['slug'] . '` v jazyku `'
            . (string) $duplicateSlug['lang'] . '` (' . (int) $duplicateSlug['pocet']
            . 'x): `article.php` vráti nedeterministický článok.'
        );
    }

    out('- Články podľa jazyka:');
    foreach (fetchAll($pdo, 'SELECT lang, COUNT(*) AS pocet FROM articles GROUP BY lang ORDER BY lang') as $langRow) {
        $langCode = (string) $langRow['lang'];
        out('  - `' . $langCode . '`: ' . (int) $langRow['pocet']);
        if (!in_array($langCode, EXPECTED_LANGUAGES, true)) {
            finding('STREDNÉ', "Články majú jazyk `{$langCode}`, ktorý aplikácia nepodporuje: nezobrazia sa nikde.");
        }
    }
}

if (in_array('content_blocks', $presentTables, true)) {
    $blockLanguages = fetchAll(
        $pdo,
        'SELECT lang, COUNT(*) AS pocet FROM content_blocks GROUP BY lang ORDER BY lang'
    );
    out('- Obsahové bloky podľa jazyka:');
    foreach ($blockLanguages as $blockRow) {
        $blockLang = (string) $blockRow['lang'];
        out('  - `' . $blockLang . '`: ' . (int) $blockRow['pocet']);
        if (!in_array($blockLang, EXPECTED_LANGUAGES, true)) {
            finding('STREDNÉ', "Obsahové bloky majú jazyk `{$blockLang}`, ktorý aplikácia nepodporuje.");
        }
    }
}
out();

// ── Retencia osobných údajov (GDPR) ────────────────────────────────────────
out('## Retencia osobných údajov');
out();

$retentionDays = (int) ($env['ACCESS_LOG_RETENTION_DAYS'] ?? 90);
if ($retentionDays <= 0) {
    $retentionDays = 90;
}
$contactRetentionDays = max(30, (int) ($env['CONTACT_MESSAGE_RETENTION_DAYS'] ?? 180));
$pendingNewsletterHours = max(48, (int) ($env['NEWSLETTER_PENDING_RETENTION_HOURS'] ?? 72));
$auditRetentionDays = max(30, (int) ($env['ADMIN_AUDIT_LOG_RETENTION_DAYS'] ?? 365));
$rateLimitRetentionHours = max(48, (int) ($env['FORM_RATE_LIMIT_RETENTION_HOURS'] ?? 48));
$contactCutoff = date('Y-m-d H:i:s', time() - ($contactRetentionDays * 86400));
$pendingNewsletterCutoff = date('Y-m-d H:i:s', time() - ($pendingNewsletterHours * 3600));
out('Nastavená retencia access logov: **' . $retentionDays . ' dní** (`ACCESS_LOG_RETENTION_DAYS`).');
out('Kontaktné správy: **' . $contactRetentionDays . ' dní**; nepotvrdený newsletter: **' . $pendingNewsletterHours . ' hodín**; administrátorský audit: **' . $auditRetentionDays . ' dní**.');
out();
out('| Tabuľka | Riadkov | Najstarší záznam | Vek (dní) |');
out('| --- | --- | --- | --- |');

$contactSummary = [];
foreach (PII_TABLES as $piiTable => $timestampColumn) {
    if (!in_array($piiTable, $presentTables, true)) {
        continue;
    }
    $rowCount = (int) fetchOne($pdo, 'SELECT COUNT(*) FROM `' . $piiTable . '`');
    if ($rowCount === 0) {
        out('| `' . $piiTable . '` | 0 | - | - |');
        continue;
    }

    $oldest = (string) fetchOne($pdo, 'SELECT MIN(`' . $timestampColumn . '`) FROM `' . $piiTable . '`');
    $ageDays = (int) fetchOne(
        $pdo,
        'SELECT TIMESTAMPDIFF(DAY, MIN(`' . $timestampColumn . '`), NOW()) FROM `' . $piiTable . '`'
    );
    out('| `' . $piiTable . '` | ' . $rowCount . ' | ' . $oldest . ' | ' . $ageDays . ' |');

    if ($piiTable === 'access_logs' && $ageDays > $retentionDays) {
        finding(
            'VYSOKÉ',
            "V `access_logs` sú záznamy staré {$ageDays} dní, hoci retencia je {$retentionDays} dní: "
            . 'čistenie logov sa nevykonáva a IP adresy sa držia dlhšie, než sľubuje zásada ochrany údajov.'
        );
    }
    // Zásada ochrany údajov sľubuje: „Kontaktné správy uchovávam iba po dobu
    // potrebnú na vybavenie komunikácie.“ Mazanie je ručné (`admin_contact.php`),
    // takže sľub drží len to, či sa vybavené správy naozaj mažú. Bez pevnej
    // lhoty v zásade je pol roka najmiernejší obhájiteľný prah.
    if ($piiTable === 'contact_messages') {
        $handled = (int) fetchOne($pdo, 'SELECT COUNT(*) FROM contact_messages WHERE is_read = 1');
        $pending = (int) fetchOne($pdo, 'SELECT COUNT(*) FROM contact_messages WHERE is_read = 0');
        $staleContact = (int) fetchOne(
            $pdo,
            'SELECT COUNT(*) FROM contact_messages WHERE created_at < :cutoff',
            ['cutoff' => $contactCutoff]
        );
        $staleUnhandled = (int) fetchOne(
            $pdo,
            'SELECT COUNT(*) FROM contact_messages WHERE is_read = 0 AND created_at < (NOW() - INTERVAL 30 DAY)'
        );

        // Súhrn ide až pod tabuľku: odsek vložený medzi jej riadky by Markdown
        // tabuľku ukončil a zvyšné tabuľky by v reporte vypadli ako voľný text.
        $contactSummary = [
            'Kontaktné správy: **' . $handled . '** vybavených, **' . $pending . '** nevybavených',
            '(z toho **' . $staleUnhandled . '** nevybavených dlhšie ako 30 dní, **'
                . $staleContact . '** správ prekročilo retenčnú lehotu ' . $contactRetentionDays . ' dní).',
        ];

        if ($staleContact > 0) {
            finding(
                'STREDNÉ',
                "{$staleContact} kontaktných správ prekročilo nastavenú retenciu {$contactRetentionDays} dní. "
                . 'Automatické retenčné mazanie neprebehlo alebo zlyhalo.'
            );
        }

        // Prah na vybavené správy sám nestačí: keď sa správy nevybavujú vôbec,
        // nikdy sa nepreklopia do `is_read = 1` a nahromadené osobné údaje by
        // žiadny nález neohlásil. Nevybavená pošta je zároveň signál, že sa
        // kontaktný formulár zaplavuje spamom.
        if ($staleUnhandled >= 50) {
            finding(
                'STREDNÉ',
                "{$staleUnhandled} kontaktných správ je nevybavených dlhšie ako 30 dní. Buď sa pošta "
                . 'neprezerá, alebo formulár zbiera spam; v oboch prípadoch sa v DB hromadia osobné údaje, '
                . 'ktoré zásada ochrany údajov sľubuje držať len po dobu potrebnú na vybavenie.'
            );
        }
    }
    if ($piiTable === 'newsletter_subscribers') {
        $stalePending = (int) fetchOne(
            $pdo,
            'SELECT COUNT(*) FROM newsletter_subscribers WHERE is_confirmed = 0 AND created_at < :cutoff',
            ['cutoff' => $pendingNewsletterCutoff]
        );
        if ($stalePending > 0) {
            finding('STREDNÉ', "{$stalePending} nepotvrdených registrácií newslettera prekročilo retenciu {$pendingNewsletterHours} hodín.");
        }
    }
    if ($piiTable === 'admin_audit_log' && $ageDays > $auditRetentionDays) {
        finding('STREDNÉ', "Administrátorský audit obsahuje záznamy staršie ako nastavená retencia {$auditRetentionDays} dní.");
    }
    if ($piiTable === 'form_rate_limit' && ($ageDays * 24) > $rateLimitRetentionHours) {
        finding(
            'STREDNÉ',
            "`form_rate_limit` drží záznamy staršie ako nastavená retencia {$rateLimitRetentionHours} hodín."
        );
    }
}

// Ručné kópie PII tabuliek (napr. `access_logs_backup_…`) retenčné čistenie
// nevidí, takže osobné údaje v nich môžu prežiť sľúbenú lehotu. Vek najstaršieho
// záznamu ide preto do nálezov, nie len do INFO o neznámej tabuľke.
$piiRetentionDays = [
    'access_logs' => $retentionDays,
    'contact_messages' => $contactRetentionDays,
    'admin_audit_log' => $auditRetentionDays,
    'form_rate_limit' => intdiv($rateLimitRetentionHours, 24),
];
foreach ($unexpectedTables as $unexpectedTable) {
    if (preg_match('~^[A-Za-z0-9_]+$~', $unexpectedTable) !== 1) {
        continue;
    }
    foreach (PII_TABLES as $piiTable => $timestampColumn) {
        if (!str_starts_with($unexpectedTable, $piiTable . '_')) {
            continue;
        }
        $hasTimestamp = (int) fetchOne(
            $pdo,
            'SELECT COUNT(*) FROM information_schema.columns
              WHERE table_schema = DATABASE() AND table_name = :table AND column_name = :column',
            ['table' => $unexpectedTable, 'column' => $timestampColumn]
        );
        $copyRows = (int) fetchOne($pdo, 'SELECT COUNT(*) FROM `' . $unexpectedTable . '`');
        if ($copyRows === 0) {
            break;
        }
        $copyAgeDays = $hasTimestamp > 0
            ? (int) fetchOne(
                $pdo,
                'SELECT TIMESTAMPDIFF(DAY, MIN(`' . $timestampColumn . '`), NOW()) FROM `' . $unexpectedTable . '`'
            )
            : null;
        out('| `' . $unexpectedTable . '` (kópia) | ' . $copyRows . ' | - | ' . ($copyAgeDays ?? '?') . ' |');

        $limitDays = $piiRetentionDays[$piiTable] ?? null;
        $overLimit = $copyAgeDays !== null && $limitDays !== null && $copyAgeDays > $limitDays;
        finding(
            $overLimit ? 'STREDNÉ' : 'NÍZKE',
            "Kópia `{$unexpectedTable}` z tabuľky `{$piiTable}` (počet záznamov: {$copyRows}; "
            . 'vek najstaršieho: ' . ($copyAgeDays === null ? 'neznámy' : "{$copyAgeDays} d.")
            . ($limitDays !== null ? "; retencia: {$limitDays} d." : '')
            . ') nepodlieha retenčnému čisteniu. Po overení ju treba zmazať.'
        );
        break;
    }
}
out();
if ($contactSummary !== []) {
    foreach ($contactSummary as $line) {
        out($line);
    }
    out();
}

// ── Súhrn ──────────────────────────────────────────────────────────────────
$pdo->exec('COMMIT');

$severityOrder = ['KRITICKÉ' => 0, 'VYSOKÉ' => 1, 'STREDNÉ' => 2, 'NÍZKE' => 3, 'INFO' => 4];
usort(
    $findings,
    static fn(array $a, array $b): int => ($severityOrder[$a['severity']] ?? 9) <=> ($severityOrder[$b['severity']] ?? 9)
);

$blocking = array_filter($findings, static fn(array $f): bool => $f['severity'] !== 'INFO');
$status = $blocking === [] ? 'OK' : 'NÁLEZY';

// `STATUS:` a `NALEZOV:` sú strojovo čitateľné značky: `hooks/ops/nightly.sh`
// (resp. záložný workflow) podľa nich nastavuje výsledok behu a nočná rutina
// ich cituje v e-maile.
$summary = [];
$summary[] = 'STATUS: ' . $status;
$summary[] = 'NALEZOV: ' . count($blocking);
$summary[] = '';
$summary[] = '## Súhrn';
$summary[] = '';
if ($findings === []) {
    $summary[] = 'Bez nálezov: schéma, migrácie, indexy, účty aj retencia sú v očakávanom stave.';
} else {
    foreach ($findings as $singleFinding) {
        $summary[] = '- **' . $singleFinding['severity'] . '**: ' . $singleFinding['text'];
    }
}
$summary[] = '';

fwrite(STDOUT, implode("\n", array_merge($header, $summary, $lines)) . "\n");
exit(0);

<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db_config.php';
require_once __DIR__ . '/helpers.php';
requireAdmin();

/** @var PDO $pdo */

$errors = [];
$success = '';
$editing = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfToken = $_POST['csrf_token'] ?? '';
    if (!isTrustedStateChangingRequest() || !validateCsrfToken($csrfToken)) {
        http_response_code(400);
        $errors[] = 'Neplatný bezpečnostný token.';
    } else {
        $action = $_POST['action'] ?? '';
        $deleteId = $action === 'delete' ? requestPositiveInt($_POST, 'id') : null;
        if ($action === 'delete' && $deleteId === null) {
            $errors[] = 'Blok na odstránenie nie je platný.';
        }
        if ($deleteId !== null) {
            $stmt = $pdo->prepare("DELETE FROM content_blocks WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $deleteId]);
            logAdminAction($pdo, 'content_delete', 'content_block', $deleteId);
            header('Location: admin_content.php', true, 303);
            exit;
        }

        if ($action === 'save') {
            $id = requestPositiveInt($_POST, 'id');
            if ($id === null && array_key_exists('id', $_POST)) {
                $errors[] = 'Identifikátor bloku nie je platný.';
            }
            $blockKey = trim(requestString($_POST, 'block_key'));
            $title = trim(requestString($_POST, 'title'));
            $rawContent = trim(requestString($_POST, 'content'));
            $content = appTextLength($rawContent) <= 100000 ? sanitizeHtmlContent($rawContent) : '';
            $blockLang = array_key_exists('lang', $_POST) && !is_string($_POST['lang'])
                ? ''
                : trim(requestString($_POST, 'lang', APP_DEFAULT_LANGUAGE));
            $sortOrder = requestWholeInt($_POST, 'sort_order');
            if ($sortOrder === null) {
                $errors[] = 'Poradie musí byť celé číslo.';
                $sortOrder = 0;
            }
            $active = requestCheckbox($_POST, 'is_active');
            if ($active === null) {
                $errors[] = 'Neplatný stav bloku.';
            }
            $isActive = (int) $active;
            if (!is_string($_POST['title'] ?? null) || !is_string($_POST['content'] ?? null)) {
                $errors[] = 'Názov a obsah bloku musia byť textové hodnoty.';
            }

            if (!preg_match('/^[a-z0-9_\-]+$/', $blockKey) || appTextLength($blockKey) > 64) {
                $errors[] = 'Kľúč bloku je povinný a musí obsahovať iba malé písmená, čísla, podčiarkovníky a pomlčky.';
            }
            if (appTextLength($title) > 255) {
                $errors[] = 'Názov môže mať najviac 255 znakov.';
            }
            if (!isSupportedLanguage($blockLang)) {
                $errors[] = 'Zvolený jazyk nie je podporovaný.';
            }
            if (appTextLength($rawContent) > 100000) {
                $errors[] = 'Obsah je príliš dlhý (max 100 000 znakov).';
            }

            if (empty($errors)) {
                // Ten istý kľúč smie existovať raz pre každý jazyk.
                $dupStmt = $pdo->prepare("SELECT id FROM content_blocks WHERE block_key = :block_key AND lang = :lang AND id != :id LIMIT 1");
                $dupStmt->execute([':block_key' => $blockKey, ':lang' => $blockLang, ':id' => $id ?? 0]);
                if ($dupStmt->fetch()) {
                    $errors[] = 'Kľúč bloku už v tomto jazyku existuje.';
                } else {
                    if ($id) {
                        $stmt = $pdo->prepare(
                            "UPDATE content_blocks SET block_key = :block_key, title = :title, content = :content,
                             lang = :lang, sort_order = :sort_order, is_active = :is_active WHERE id = :id"
                        );
                        $stmt->execute([
                            ':block_key' => $blockKey, ':title' => $title, ':content' => $content,
                            ':lang' => $blockLang, ':sort_order' => $sortOrder, ':is_active' => $isActive, ':id' => $id,
                        ]);
                        logAdminAction($pdo, 'content_update', 'content_block', $id);
                    } else {
                        $stmt = $pdo->prepare(
                            "INSERT INTO content_blocks (block_key, title, content, lang, sort_order, is_active)
                             VALUES (:block_key, :title, :content, :lang, :sort_order, :is_active)"
                        );
                        $stmt->execute([
                            ':block_key' => $blockKey, ':title' => $title, ':content' => $content,
                            ':lang' => $blockLang, ':sort_order' => $sortOrder, ':is_active' => $isActive,
                        ]);
                        $id = (int) $pdo->lastInsertId();
                        logAdminAction($pdo, 'content_create', 'content_block', $id);
                    }
                    header('Location: admin_content.php?edit=' . $id . '&saved=1', true, 303);
                    exit;
                }
            }
        }
    }
}

$editId = requestPositiveInt($_GET, 'edit');
if ($editId !== null) {
    $stmt = $pdo->prepare("SELECT * FROM content_blocks WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $editId]);
    $editing = $stmt->fetch();
}

if (isset($_GET['saved']) && $editing) {
    $success = 'Obsahový blok bol úspešne uložený.';
}

$allBlocks = $pdo->query("SELECT * FROM content_blocks ORDER BY block_key ASC, lang ASC")->fetchAll();

$baseUrl = getAppBaseUrl();
$pageTitle = 'Správa obsahu | MUDr. Ľubomír Polaščín';
$seoDescription = 'Správa obsahových blokov na Polascin.net.';
$robotsMeta = 'noindex, nofollow';
$canonicalUrl = $baseUrl . '/admin_content.php';
?>
<!DOCTYPE html>
<html lang="sk">
<head>
<?php include __DIR__ . '/head_meta.php'; ?>
</head>
<body>
<?php include __DIR__ . '/header.php'; ?>
<main id="main-content" tabindex="-1" aria-label="Správa obsahových blokov">
  <section class="admin-section">
    <div class="container">
      <h1>Správa obsahových blokov</h1>
      <p><a href="admin.php" class="btn btn-secondary btn-sm">Späť na panel</a></p>
      <?php if ($success): ?><div class="alert alert-success"><p><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></p></div><?php endif; ?>
      <?php foreach ($errors as $error): ?><div class="alert alert-error"><p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p></div><?php endforeach; ?>

      <form method="post" action="admin_content.php" class="admin-form" data-submit-once>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generateCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="action" value="save">
        <?php if ($editing): ?><input type="hidden" name="id" value="<?= (int) $editing['id'] ?>"><?php endif; ?>
        <div class="form-group">
          <label for="block_key">Kľúč bloku</label>
          <input type="text" id="block_key" name="block_key" value="<?= htmlspecialchars((string) ($editing['block_key'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required maxlength="64" placeholder="e.g. hero_title">
        </div>
        <div class="form-group">
          <label for="title">Názov</label>
          <input type="text" id="title" name="title" value="<?= htmlspecialchars((string) ($editing['title'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" maxlength="255">
        </div>
        <div class="form-group">
          <label for="content">Obsah</label>
          <textarea id="content" name="content" rows="8" maxlength="100000"><?= htmlspecialchars((string) ($editing['content'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>
        <div class="form-group">
          <label for="lang"><?= te('admin.language') ?></label>
          <select id="lang" name="lang" required aria-describedby="lang-hint">
            <?php $editingBlockLang = (string) ($editing['lang'] ?? APP_DEFAULT_LANGUAGE); ?>
            <?php foreach (appLanguages() as $code => $meta): ?>
              <option value="<?= htmlspecialchars($code, ENT_QUOTES, 'UTF-8') ?>" <?= $code === $editingBlockLang ? 'selected' : '' ?>>
                <?= htmlspecialchars((string) $meta['native'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($code, ENT_QUOTES, 'UTF-8') ?>)
              </option>
            <?php endforeach; ?>
          </select>
          <small id="lang-hint" class="form-hint"><?= te('admin.language_hint') ?></small>
        </div>
        <div class="form-group">
          <label for="sort_order">Poradie</label>
          <input type="number" id="sort_order" name="sort_order" value="<?= (int) ($editing['sort_order'] ?? 0) ?>">
        </div>
        <div class="form-checks">
          <label><input type="checkbox" name="is_active" value="1" <?= !isset($editing['is_active']) || (int) $editing['is_active'] === 1 ? 'checked' : '' ?>> Aktívny</label>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn btn-primary">Uložiť blok</button>
          <?php if ($editing): ?><a href="admin_content.php" class="btn btn-secondary">Nový blok</a><?php endif; ?>
        </div>
      </form>

      <h2>Existujúce bloky</h2>
      <div class="table-responsive">
      <table class="admin-table">
        <thead><tr><th>Kľúč</th><th>Názov</th><th>Jazyk</th><th>Aktívny</th><th>Akcie</th></tr></thead>
        <tbody>
          <?php foreach ($allBlocks as $block): ?>
          <tr>
            <td><?= htmlspecialchars((string) $block['block_key'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string) $block['title'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string) $block['lang'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= (int) $block['is_active'] === 1 ? 'Áno' : 'Nie' ?></td>
            <td class="actions">
              <a href="admin_content.php?edit=<?= (int) $block['id'] ?>" class="btn btn-sm btn-secondary">Upraviť</a>
              <form method="post" action="admin_content.php" class="inline-form" data-submit-once data-confirm="Odstrániť tento blok?">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generateCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int) $block['id'] ?>">
                <button type="submit" class="btn btn-sm btn-danger">Odstrániť</button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      </div>
    </div>
  </section>
</main>
<?php include __DIR__ . '/footer.php'; ?>
</body>
</html>

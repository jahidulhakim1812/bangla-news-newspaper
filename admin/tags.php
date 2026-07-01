<?php
require_once __DIR__ . '/includes/auth.php';
requireAdminLogin();
$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['csrf_token'] ?? '')) {
    $name_en = trim($_POST['name_en'] ?? '');
    $name_bn = trim($_POST['name_bn'] ?? '');
    if ($name_en && $name_bn) {
        $slug = slugify($name_en);
        $stmt = $db->prepare("INSERT INTO tags (name_en, name_bn, slug) VALUES (?,?,?)");
        $stmt->execute([$name_en, $name_bn, $slug]);
        flashSet('success', 'Tag added.');
    } else {
        flashSet('error', 'Both names are required.');
    }
    header('Location: ' . ADMIN_URL . '/tags.php');
    exit;
}

if (isset($_GET['delete']) && verifyCsrf($_GET['token'] ?? '')) {
    $db->prepare("DELETE FROM tags WHERE id = ?")->execute([(int)$_GET['delete']]);
    flashSet('success', 'Tag deleted.');
    header('Location: ' . ADMIN_URL . '/tags.php');
    exit;
}

$tags = $db->query("SELECT t.*, (SELECT COUNT(*) FROM news_tags WHERE tag_id=t.id) AS usage_count FROM tags t ORDER BY name_en")->fetchAll();

$pageTitleAdmin = 'Tags';
$activeMenu = 'tags';
require __DIR__ . '/includes/admin_header.php';
?>

<div class="grid-2">
  <div class="panel">
    <div class="panel-head"><h3>All Tags</h3></div>
    <div class="panel-body" style="padding:0;">
      <table class="data-table">
        <thead><tr><th>Tag</th><th>Used In</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($tags as $t): ?>
          <tr>
            <td><?= e($t['name_en']) ?> / <?= e($t['name_bn']) ?></td>
            <td><?= $t['usage_count'] ?> articles</td>
            <td class="actions-cell">
              <a href="?delete=<?= $t['id'] ?>&token=<?= csrfToken() ?>" class="btn btn-danger btn-sm confirm-delete" data-confirm="Delete this tag?">Delete</a>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($tags)): ?>
            <tr><td colspan="3" style="text-align:center;color:var(--ink-soft);padding:24px;">No tags created yet.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="panel">
    <div class="panel-head"><h3>Add Tag</h3></div>
    <div class="panel-body">
      <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <div class="form-group">
          <label>Name (English)</label>
          <input type="text" name="name_en" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Name (Bengali)</label>
          <input type="text" name="name_bn" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Add Tag</button>
      </form>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>

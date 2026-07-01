<?php
require_once __DIR__ . '/includes/auth.php';
requireAdminLogin();
$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['csrf_token'] ?? '')) {
    $title = trim($_POST['title'] ?? '');
    $position = $_POST['position'] ?? 'sidebar';
    $link_url = trim($_POST['link_url'] ?? '');
    $image = null;

    if (!empty($_FILES['image']['name'])) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg','jpeg','png','webp','gif'])) {
            $image = 'ad_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], UPLOAD_PATH . $image);
        }
    }

    if ($title && $image) {
        $stmt = $db->prepare("INSERT INTO ad_banners (title, position, image, link_url) VALUES (?,?,?,?)");
        $stmt->execute([$title, $position, $image, $link_url]);
        flashSet('success', 'Ad banner created.');
    } else {
        flashSet('error', 'Title and image are required.');
    }
    header('Location: ' . ADMIN_URL . '/ads.php');
    exit;
}

if (isset($_GET['delete']) && verifyCsrf($_GET['token'] ?? '')) {
    $db->prepare("DELETE FROM ad_banners WHERE id = ?")->execute([(int)$_GET['delete']]);
    flashSet('success', 'Ad banner deleted.');
    header('Location: ' . ADMIN_URL . '/ads.php');
    exit;
}

if (isset($_GET['toggle']) && verifyCsrf($_GET['token'] ?? '')) {
    $db->prepare("UPDATE ad_banners SET status = IF(status='active','inactive','active') WHERE id = ?")->execute([(int)$_GET['toggle']]);
    header('Location: ' . ADMIN_URL . '/ads.php');
    exit;
}

$ads = $db->query("SELECT * FROM ad_banners ORDER BY created_at DESC")->fetchAll();

$pageTitleAdmin = 'Ad Banners';
$activeMenu = 'ads';
require __DIR__ . '/includes/admin_header.php';
?>

<div class="grid-2">
  <div class="panel">
    <div class="panel-head"><h3>All Banners</h3></div>
    <div class="panel-body" style="padding:0;">
      <table class="data-table">
        <thead><tr><th>Banner</th><th>Position</th><th>Stats</th><th>Status</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($ads as $ad): ?>
          <tr>
            <td><img class="table-thumb" src="<?= UPLOAD_URL . e($ad['image']) ?>"> <?= e($ad['title']) ?></td>
            <td><?= e(ucfirst(str_replace('_',' ',$ad['position']))) ?></td>
            <td><?= $ad['impressions'] ?> views &middot; <?= $ad['clicks'] ?> clicks</td>
            <td><span class="badge badge-<?= $ad['status']==='active'?'approved':'trash' ?>"><?= e($ad['status']) ?></span></td>
            <td class="actions-cell">
              <a href="?toggle=<?= $ad['id'] ?>&token=<?= csrfToken() ?>" class="btn btn-secondary btn-sm">Toggle</a>
              <a href="?delete=<?= $ad['id'] ?>&token=<?= csrfToken() ?>" class="btn btn-danger btn-sm confirm-delete" data-confirm="Delete this banner?">Delete</a>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($ads)): ?>
            <tr><td colspan="5" style="text-align:center;color:var(--ink-soft);padding:30px;">No ad banners yet.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="panel">
    <div class="panel-head"><h3>Add Banner</h3></div>
    <div class="panel-body">
      <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <div class="form-group">
          <label>Title</label>
          <input type="text" name="title" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Position</label>
          <select name="position" class="form-control">
            <option value="header">Header</option>
            <option value="sidebar">Sidebar</option>
            <option value="in_article">In-Article</option>
            <option value="footer">Footer</option>
          </select>
        </div>
        <div class="form-group">
          <label>Link URL</label>
          <input type="url" name="link_url" class="form-control" placeholder="https://">
        </div>
        <div class="form-group">
          <label>Banner Image</label>
          <input type="file" name="image" class="form-control" accept="image/*" required>
        </div>
        <button type="submit" class="btn btn-primary">Add Banner</button>
      </form>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>

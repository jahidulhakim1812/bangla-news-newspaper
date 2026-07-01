<?php
require_once __DIR__ . '/includes/auth.php';
requireAdminLogin();
$db = getDB();

// Handle delete
if (isset($_GET['delete']) && verifyCsrf($_GET['token'] ?? '')) {
    $stmt = $db->prepare("DELETE FROM news WHERE id = ?");
    $stmt->execute([(int)$_GET['delete']]);
    flashSet('success', 'Article deleted successfully.');
    header('Location: ' . ADMIN_URL . '/news_list.php');
    exit;
}

$status = $_GET['status'] ?? '';
$catId = $_GET['category'] ?? '';
$q = trim($_GET['q'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 15;
$offset = ($page - 1) * $perPage;

$where = [];
$params = [];
if ($status) { $where[] = "n.status = ?"; $params[] = $status; }
if ($catId) { $where[] = "n.category_id = ?"; $params[] = $catId; }
if ($q) { $where[] = "(n.title_en LIKE ? OR n.title_bn LIKE ?)"; $params[] = "%$q%"; $params[] = "%$q%"; }
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$countStmt = $db->prepare("SELECT COUNT(*) FROM news n $whereSql");
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$totalPages = max(1, ceil($total / $perPage));

$sql = "SELECT n.*, c.name_en AS cat_en, a.full_name AS author_name
        FROM news n JOIN categories c ON n.category_id=c.id JOIN admin_users a ON n.author_id=a.id
        $whereSql ORDER BY n.created_at DESC LIMIT $perPage OFFSET $offset";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$newsList = $stmt->fetchAll();

$categories = $db->query("SELECT * FROM categories ORDER BY display_order")->fetchAll();

$pageTitleAdmin = 'All News';
$activeMenu = 'news';
require __DIR__ . '/includes/admin_header.php';
?>

<div class="panel">
  <div class="panel-head">
    <h3>Manage Articles (<?= $total ?>)</h3>
    <a href="<?= ADMIN_URL ?>/news_form.php" class="btn btn-primary btn-sm">+ Add News</a>
  </div>
  <div class="panel-body">
    <form class="filter-bar" method="GET">
      <input type="text" name="q" class="form-control search-input" placeholder="Search by title..." value="<?= e($q) ?>">
      <select name="category" class="form-control">
        <option value="">All Categories</option>
        <?php foreach ($categories as $c): ?>
          <option value="<?= $c['id'] ?>" <?= $catId == $c['id'] ? 'selected' : '' ?>><?= e($c['name_en']) ?></option>
        <?php endforeach; ?>
      </select>
      <select name="status" class="form-control">
        <option value="">All Status</option>
        <?php foreach (['draft','published','scheduled','archived'] as $s): ?>
          <option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="btn btn-secondary">Filter</button>
      <a href="<?= ADMIN_URL ?>/news_list.php" class="btn btn-secondary">Reset</a>
    </form>

    <table class="data-table">
      <thead><tr><th>Title</th><th>Category</th><th>Author</th><th>Status</th><th>Views</th><th>Date</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($newsList as $n): ?>
        <tr>
          <td class="table-title">
            <?= e($n['title_en']) ?>
            <small><?= e($n['title_bn']) ?></small>
            <?php if ($n['is_breaking']): ?><span class="badge badge-archived" style="margin-left:4px;">Breaking</span><?php endif; ?>
            <?php if ($n['is_featured']): ?><span class="badge badge-approved" style="margin-left:4px;">Featured</span><?php endif; ?>
          </td>
          <td><?= e($n['cat_en']) ?></td>
          <td><?= e($n['author_name']) ?></td>
          <td><span class="badge badge-<?= e($n['status']) ?>"><?= e($n['status']) ?></span></td>
          <td><?= number_format($n['views']) ?></td>
          <td><?= date('d M Y', strtotime($n['created_at'])) ?></td>
          <td class="actions-cell">
            <a href="<?= SITE_URL ?>/news.php?slug=<?= e($n['slug']) ?>" target="_blank" class="btn btn-secondary btn-sm">View</a>
            <a href="<?= ADMIN_URL ?>/news_form.php?id=<?= $n['id'] ?>" class="btn btn-secondary btn-sm">Edit</a>
            <a href="?delete=<?= $n['id'] ?>&token=<?= csrfToken() ?>" class="btn btn-danger btn-sm confirm-delete" data-confirm="Delete this article permanently?">Delete</a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($newsList)): ?>
          <tr><td colspan="7" style="text-align:center;color:var(--ink-soft);padding:30px;">No articles found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>

    <?php if ($totalPages > 1): ?>
    <div class="pagination">
      <?php for ($p = 1; $p <= $totalPages; $p++): ?>
        <?php $qs = http_build_query(array_merge($_GET, ['page' => $p])); ?>
        <?php if ($p === $page): ?><span class="current"><?= $p ?></span><?php else: ?><a href="?<?= $qs ?>"><?= $p ?></a><?php endif; ?>
      <?php endfor; ?>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>

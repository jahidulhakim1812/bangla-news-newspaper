<?php
require_once __DIR__ . '/includes/auth.php';
requireAdminLogin();
$db = getDB();

if (isset($_GET['action']) && isset($_GET['id']) && verifyCsrf($_GET['token'] ?? '')) {
    $cid = (int)$_GET['id'];
    $action = $_GET['action'];
    if (in_array($action, ['approve','spam','trash','delete'])) {
        if ($action === 'delete') {
            $db->prepare("DELETE FROM comments WHERE id = ?")->execute([$cid]);
            flashSet('success', 'Comment permanently deleted.');
        } else {
            $statusMap = ['approve' => 'approved', 'spam' => 'spam', 'trash' => 'trash'];
            $db->prepare("UPDATE comments SET status = ? WHERE id = ?")->execute([$statusMap[$action], $cid]);
            flashSet('success', 'Comment status updated.');
        }
    }
    header('Location: ' . ADMIN_URL . '/comments.php?status=' . ($_GET['status'] ?? ''));
    exit;
}

$status = $_GET['status'] ?? 'pending';
$where = $status ? "WHERE c.status = :status" : "";
$sql = "SELECT c.*, n.title_en, n.slug FROM comments c JOIN news n ON c.news_id = n.id $where ORDER BY c.created_at DESC LIMIT 100";
$stmt = $db->prepare($sql);
if ($status) $stmt->bindValue(':status', $status);
$stmt->execute();
$comments = $stmt->fetchAll();

$counts = $db->query("SELECT status, COUNT(*) AS c FROM comments GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);

$pageTitleAdmin = 'Comments';
$activeMenu = 'comments';
require __DIR__ . '/includes/admin_header.php';
?>

<div class="filter-bar">
  <a href="?status=pending" class="btn <?= $status==='pending'?'btn-primary':'btn-secondary' ?> btn-sm">Pending (<?= $counts['pending'] ?? 0 ?>)</a>
  <a href="?status=approved" class="btn <?= $status==='approved'?'btn-primary':'btn-secondary' ?> btn-sm">Approved (<?= $counts['approved'] ?? 0 ?>)</a>
  <a href="?status=spam" class="btn <?= $status==='spam'?'btn-primary':'btn-secondary' ?> btn-sm">Spam (<?= $counts['spam'] ?? 0 ?>)</a>
  <a href="?status=trash" class="btn <?= $status==='trash'?'btn-primary':'btn-secondary' ?> btn-sm">Trash (<?= $counts['trash'] ?? 0 ?>)</a>
  <a href="?status=" class="btn <?= $status===''?'btn-primary':'btn-secondary' ?> btn-sm">All</a>
</div>

<div class="panel">
  <div class="panel-body" style="padding:0;">
    <table class="data-table">
      <thead><tr><th>Author</th><th>Comment</th><th>On Article</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($comments as $c): ?>
        <tr>
          <td><strong><?= e($c['name']) ?></strong><br><small style="color:var(--ink-soft);"><?= e($c['email']) ?></small></td>
          <td style="max-width:320px;"><?= e($c['comment']) ?></td>
          <td><a href="<?= SITE_URL ?>/news.php?slug=<?= e($c['slug']) ?>" target="_blank" style="color:var(--primary);"><?= e(mb_substr($c['title_en'], 0, 35)) ?>...</a></td>
          <td><span class="badge badge-<?= e($c['status']) ?>"><?= e($c['status']) ?></span></td>
          <td><?= date('d M Y, H:i', strtotime($c['created_at'])) ?></td>
          <td class="actions-cell">
            <?php if ($c['status'] !== 'approved'): ?>
              <a href="?action=approve&id=<?= $c['id'] ?>&status=<?= e($status) ?>&token=<?= csrfToken() ?>" class="btn btn-success btn-sm">Approve</a>
            <?php endif; ?>
            <?php if ($c['status'] !== 'spam'): ?>
              <a href="?action=spam&id=<?= $c['id'] ?>&status=<?= e($status) ?>&token=<?= csrfToken() ?>" class="btn btn-secondary btn-sm">Spam</a>
            <?php endif; ?>
            <a href="?action=delete&id=<?= $c['id'] ?>&status=<?= e($status) ?>&token=<?= csrfToken() ?>" class="btn btn-danger btn-sm confirm-delete" data-confirm="Permanently delete this comment?">Delete</a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($comments)): ?>
          <tr><td colspan="6" style="text-align:center;color:var(--ink-soft);padding:30px;">No comments found in this view.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>

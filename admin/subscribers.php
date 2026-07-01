<?php
require_once __DIR__ . '/includes/auth.php';
requireAdminLogin();
$db = getDB();

if (isset($_GET['delete']) && verifyCsrf($_GET['token'] ?? '')) {
    $db->prepare("DELETE FROM newsletter_subscribers WHERE id = ?")->execute([(int)$_GET['delete']]);
    flashSet('success', 'Subscriber removed.');
    header('Location: ' . ADMIN_URL . '/subscribers.php');
    exit;
}

if (isset($_GET['export'])) {
    $rows = $db->query("SELECT email, status, subscribed_at FROM newsletter_subscribers ORDER BY subscribed_at DESC")->fetchAll();
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="subscribers.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Email', 'Status', 'Subscribed At']);
    foreach ($rows as $r) fputcsv($out, $r);
    fclose($out);
    exit;
}

$subscribers = $db->query("SELECT * FROM newsletter_subscribers ORDER BY subscribed_at DESC LIMIT 200")->fetchAll();
$total = $db->query("SELECT COUNT(*) FROM newsletter_subscribers WHERE status='subscribed'")->fetchColumn();

$pageTitleAdmin = 'Subscribers';
$activeMenu = 'subscribers';
require __DIR__ . '/includes/admin_header.php';
?>

<div class="panel">
  <div class="panel-head">
    <h3>Newsletter Subscribers (<?= $total ?> active)</h3>
    <a href="?export=1" class="btn btn-secondary btn-sm">Export CSV</a>
  </div>
  <div class="panel-body" style="padding:0;">
    <table class="data-table">
      <thead><tr><th>Email</th><th>Status</th><th>Subscribed On</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($subscribers as $s): ?>
        <tr>
          <td><?= e($s['email']) ?></td>
          <td><span class="badge badge-<?= $s['status']==='subscribed'?'approved':'trash' ?>"><?= e($s['status']) ?></span></td>
          <td><?= date('d M Y', strtotime($s['subscribed_at'])) ?></td>
          <td class="actions-cell">
            <a href="?delete=<?= $s['id'] ?>&token=<?= csrfToken() ?>" class="btn btn-danger btn-sm confirm-delete" data-confirm="Remove this subscriber?">Remove</a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($subscribers)): ?>
          <tr><td colspan="4" style="text-align:center;color:var(--ink-soft);padding:30px;">No subscribers yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>

<?php
require_once __DIR__ . '/includes/auth.php';
requireAdminLogin();
$db = getDB();

$totalNews = (int)$db->query("SELECT COUNT(*) FROM news")->fetchColumn();
$publishedNews = (int)$db->query("SELECT COUNT(*) FROM news WHERE status='published'")->fetchColumn();
$draftNews = (int)$db->query("SELECT COUNT(*) FROM news WHERE status='draft'")->fetchColumn();
$totalViews = (int)$db->query("SELECT COALESCE(SUM(views),0) FROM news")->fetchColumn();
$pendingComments = (int)$db->query("SELECT COUNT(*) FROM comments WHERE status='pending'")->fetchColumn();
$totalSubscribers = (int)$db->query("SELECT COUNT(*) FROM newsletter_subscribers WHERE status='subscribed'")->fetchColumn();
$totalUsers = (int)$db->query("SELECT COUNT(*) FROM admin_users")->fetchColumn();

$recentNews = $db->query("SELECT n.*, c.name_en AS cat_en, a.full_name AS author_name
                           FROM news n JOIN categories c ON n.category_id=c.id JOIN admin_users a ON n.author_id=a.id
                           ORDER BY n.created_at DESC LIMIT 8")->fetchAll();

$recentComments = $db->query("SELECT c.*, n.title_en, n.slug FROM comments c JOIN news n ON c.news_id = n.id
                               ORDER BY c.created_at DESC LIMIT 5")->fetchAll();

// 7-day views trend (mock-safe even with little data)
$viewsTrend = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $stmt = $db->prepare("SELECT COALESCE(SUM(view_count),0) FROM news_views_log WHERE view_date = ?");
    $stmt->execute([$date]);
    $viewsTrend[] = ['label' => date('D', strtotime($date)), 'value' => (int)$stmt->fetchColumn()];
}
$chartLabels = json_encode(array_column($viewsTrend, 'label'));
$chartValues = json_encode(array_column($viewsTrend, 'value'));

$pageTitleAdmin = 'Dashboard';
$activeMenu = 'dashboard';
require __DIR__ . '/includes/admin_header.php';
?>

<div class="stat-grid">
  <div class="stat-card">
    <div class="stat-icon" style="background:#fde7e7;color:#D14343;">&#128240;</div>
    <div class="stat-value"><?= $totalNews ?></div>
    <div class="stat-label">Total Articles</div>
    <div class="stat-trend trend-up"><?= $publishedNews ?> published &middot; <?= $draftNews ?> drafts</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:#e3f6ea;color:#1E8E5A;">&#128065;</div>
    <div class="stat-value"><?= number_format($totalViews) ?></div>
    <div class="stat-label">Total Views</div>
    <div class="stat-trend trend-up">Across all published articles</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:#fff3da;color:#C57E00;">&#128172;</div>
    <div class="stat-value"><?= $pendingComments ?></div>
    <div class="stat-label">Pending Comments</div>
    <div class="stat-trend <?= $pendingComments > 0 ? 'trend-down' : 'trend-up' ?>">
      <?= $pendingComments > 0 ? 'Needs moderation' : 'All caught up' ?>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:#e8f0fe;color:#1d4ed8;">&#128231;</div>
    <div class="stat-value"><?= $totalSubscribers ?></div>
    <div class="stat-label">Newsletter Subscribers</div>
    <div class="stat-trend trend-up"><?= $totalUsers ?> staff accounts</div>
  </div>
</div>

<div class="grid-2">
  <div class="panel">
    <div class="panel-head">
      <h3>Views — Last 7 Days</h3>
    </div>
    <div class="panel-body">
      <canvas data-chart='<?= e(json_encode(["labels" => json_decode($chartLabels), "values" => json_decode($chartValues)])) ?>' style="width:100%;height:220px;"></canvas>
    </div>
  </div>

  <div class="panel">
    <div class="panel-head">
      <h3>Recent Comments</h3>
      <a href="<?= ADMIN_URL ?>/comments.php" class="btn btn-secondary btn-sm">View All</a>
    </div>
    <div class="panel-body" style="padding-top:0;">
      <?php if (empty($recentComments)): ?>
        <p style="color:var(--ink-soft);font-size:13.5px;">No comments yet.</p>
      <?php endif; ?>
      <?php foreach ($recentComments as $c): ?>
        <div style="padding:12px 0;border-bottom:1px solid var(--border);">
          <div style="display:flex;justify-content:space-between;">
            <strong style="font-size:13.5px;"><?= e($c['name']) ?></strong>
            <span class="badge badge-<?= e($c['status']) ?>"><?= e($c['status']) ?></span>
          </div>
          <p style="margin:6px 0;font-size:13px;color:var(--ink-soft);"><?= e(mb_substr($c['comment'], 0, 90)) ?>...</p>
          <span style="font-size:12px;color:#9aa0ab;">on "<?= e(mb_substr($c['title_en'], 0, 40)) ?>"</span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<div class="panel">
  <div class="panel-head">
    <h3>Recent Articles</h3>
    <a href="<?= ADMIN_URL ?>/news_form.php" class="btn btn-primary btn-sm">+ Add News</a>
  </div>
  <div class="panel-body" style="padding:0;">
    <table class="data-table">
      <thead><tr><th>Title</th><th>Category</th><th>Author</th><th>Status</th><th>Views</th><th>Date</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($recentNews as $n): ?>
        <tr>
          <td class="table-title"><?= e($n['title_en']) ?></td>
          <td><?= e($n['cat_en']) ?></td>
          <td><?= e($n['author_name']) ?></td>
          <td><span class="badge badge-<?= e($n['status']) ?>"><?= e($n['status']) ?></span></td>
          <td><?= number_format($n['views']) ?></td>
          <td><?= date('d M Y', strtotime($n['created_at'])) ?></td>
          <td class="actions-cell">
            <a href="<?= ADMIN_URL ?>/news_form.php?id=<?= $n['id'] ?>" class="btn btn-secondary btn-sm">Edit</a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($recentNews)): ?>
          <tr><td colspan="7" style="text-align:center;color:var(--ink-soft);padding:30px;">No articles yet. <a href="<?= ADMIN_URL ?>/news_form.php" style="color:var(--primary);font-weight:600;">Create your first one</a>.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>

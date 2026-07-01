<?php
require_once __DIR__ . '/includes/auth.php';
requireAdminLogin();
$db = getDB();

// 30-day views trend
$views30 = [];
for ($i = 29; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $stmt = $db->prepare("SELECT COALESCE(SUM(view_count),0) FROM news_views_log WHERE view_date = ?");
    $stmt->execute([$date]);
    $views30[] = ['label' => date('d/m', strtotime($date)), 'value' => (int)$stmt->fetchColumn()];
}

// Top articles by views
$topArticles = $db->query("SELECT n.title_en, n.slug, n.views, c.name_en AS cat
                            FROM news n JOIN categories c ON n.category_id=c.id
                            WHERE n.status='published' ORDER BY n.views DESC LIMIT 10")->fetchAll();

// Top categories
$topCats = $db->query("SELECT c.name_en, SUM(n.views) AS total_views, COUNT(n.id) AS article_count
                        FROM categories c LEFT JOIN news n ON c.id=n.category_id AND n.status='published'
                        GROUP BY c.id ORDER BY total_views DESC LIMIT 8")->fetchAll();

// Comments by status
$commentStats = $db->query("SELECT status, COUNT(*) AS c FROM comments GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);

$pageTitleAdmin = 'Analytics';
$activeMenu = 'analytics';
require __DIR__ . '/includes/admin_header.php';
?>

<div class="stat-grid">
  <div class="stat-card">
    <div class="stat-icon" style="background:#fde7e7;color:#D14343;">&#128065;</div>
    <div class="stat-value"><?= number_format(array_sum(array_column($views30, 'value'))) ?></div>
    <div class="stat-label">Views — Last 30 Days</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:#e3f6ea;color:#1E8E5A;">&#128240;</div>
    <div class="stat-value"><?= (int)$db->query("SELECT COUNT(*) FROM news WHERE status='published'")->fetchColumn() ?></div>
    <div class="stat-label">Published Articles</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:#fff3da;color:#C57E00;">&#128172;</div>
    <div class="stat-value"><?= (int)($commentStats['approved'] ?? 0) ?></div>
    <div class="stat-label">Approved Comments</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:#e8f0fe;color:#1d4ed8;">&#128231;</div>
    <div class="stat-value"><?= (int)$db->query("SELECT COUNT(*) FROM newsletter_subscribers WHERE status='subscribed'")->fetchColumn() ?></div>
    <div class="stat-label">Newsletter Subscribers</div>
  </div>
</div>

<div class="panel">
  <div class="panel-head"><h3>Page Views — Last 30 Days</h3></div>
  <div class="panel-body">
    <canvas data-chart='<?= e(json_encode(["labels"=>array_column($views30,'label'),"values"=>array_column($views30,'value')])) ?>' style="width:100%;height:260px;"></canvas>
  </div>
</div>

<div class="grid-2">
  <div class="panel">
    <div class="panel-head"><h3>Top 10 Articles by Views</h3></div>
    <div class="panel-body" style="padding:0;">
      <table class="data-table">
        <thead><tr><th>#</th><th>Article</th><th>Category</th><th>Views</th></tr></thead>
        <tbody>
          <?php foreach ($topArticles as $i => $a): ?>
          <tr>
            <td><?= $i+1 ?></td>
            <td><a href="<?= SITE_URL ?>/news.php?slug=<?= e($a['slug']) ?>" target="_blank" style="color:var(--primary);"><?= e(mb_substr($a['title_en'],0,55)) ?>...</a></td>
            <td><?= e($a['cat']) ?></td>
            <td><strong><?= number_format($a['views']) ?></strong></td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($topArticles)): ?>
            <tr><td colspan="4" style="text-align:center;color:var(--ink-soft);padding:24px;">No data yet.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="panel">
    <div class="panel-head"><h3>Views by Category</h3></div>
    <div class="panel-body" style="padding:0;">
      <table class="data-table">
        <thead><tr><th>Category</th><th>Articles</th><th>Total Views</th></tr></thead>
        <tbody>
          <?php foreach ($topCats as $c): ?>
          <tr>
            <td><?= e($c['name_en']) ?></td>
            <td><?= $c['article_count'] ?></td>
            <td><?= number_format($c['total_views'] ?? 0) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>

<?php
require_once __DIR__ . '/includes/functions.php';

$slug = $_GET['slug'] ?? '';
$category = $slug ? getCategoryBySlug($slug) : null;
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = (int)getSetting('articles_per_page', 12);
$offset = ($page - 1) * $perPage;

if ($slug && !$category) {
    http_response_code(404);
}

$categories = getCategories();

if ($category) {
    $articles = getNewsByCategory($category['id'], $perPage, $offset);
    $total = countNewsByCategory($category['id']);
    $pageTitle = t($category['name_en'], $category['name_bn']);
} else {
    $articles = getLatestNews($perPage, $offset);
    $db = getDB();
    $total = (int)$db->query("SELECT COUNT(*) FROM news WHERE status='published'")->fetchColumn();
    $pageTitle = t('All News', 'সব সংবাদ');
}
$totalPages = max(1, ceil($total / $perPage));

require __DIR__ . '/includes/header.php';
?>

<div class="container">
  <div class="breadcrumb">
    <a href="<?= SITE_URL ?>/index.php"><?= t('Home', 'হোম') ?></a> / <?= e($pageTitle) ?>
  </div>

  <div class="section-head">
    <div class="section-title">
      <span class="bar" style="background:<?= e($category['color'] ?? '#8E1B2E') ?>"></span>
      <?= e($pageTitle) ?>
    </div>
    <span class="card-meta"><?= $total ?> <?= t('articles', 'টি নিবন্ধ') ?></span>
  </div>

  <div class="news-grid">
    <?php foreach ($articles as $n): ?>
    <div class="card">
      <a href="<?= SITE_URL ?>/news.php?slug=<?= e($n['slug']) ?>">
        <img class="card-img" src="<?= $n['featured_image'] ? UPLOAD_URL . e($n['featured_image']) : 'https://images.unsplash.com/photo-1495020689067-958852a7765e?w=500&q=80' ?>" alt="">
      </a>
      <div class="card-body">
        <span class="cat-tag" style="background:<?= e($n['cat_color']) ?>"><?= e(t($n['cat_en'], $n['cat_bn'])) ?></span>
        <h3><a href="<?= SITE_URL ?>/news.php?slug=<?= e($n['slug']) ?>"><?= e(field($n, 'title')) ?></a></h3>
        <p class="excerpt"><?= e(excerptText(field($n, 'excerpt') ?: field($n, 'content'), 100)) ?></p>
        <div class="card-meta">
          <span><?= timeAgo($n['published_at']) ?></span>
          <span>&middot;</span>
          <span><?= formatViews($n['views']) ?> <?= t('views', 'ভিউ') ?></span>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
    <?php if (empty($articles)): ?>
      <div class="empty-state"><?= t('No articles found in this category yet.', 'এই বিভাগে এখনো কোনো সংবাদ নেই।') ?></div>
    <?php endif; ?>
  </div>

  <?php if ($totalPages > 1): ?>
  <div class="pagination">
    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
      <?php if ($p === $page): ?>
        <span class="current"><?= $p ?></span>
      <?php else: ?>
        <a href="?slug=<?= e($slug) ?>&page=<?= $p ?>"><?= $p ?></a>
      <?php endif; ?>
    <?php endfor; ?>
  </div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

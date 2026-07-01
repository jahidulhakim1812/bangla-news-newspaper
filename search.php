<?php
require_once __DIR__ . '/includes/functions.php';

$q = trim($_GET['q'] ?? '');
$results = $q ? searchNews($q, 30) : [];
$pageTitle = t('Search Results', 'অনুসন্ধান ফলাফল');
require __DIR__ . '/includes/header.php';
?>

<div class="container">
  <div class="breadcrumb"><a href="<?= SITE_URL ?>/index.php"><?= t('Home', 'হোম') ?></a> / <?= t('Search', 'অনুসন্ধান') ?></div>

  <div class="section-head">
    <div class="section-title"><span class="bar"></span><?= t('Results for', 'অনুসন্ধান ফলাফল') ?> &ldquo;<?= e($q) ?>&rdquo;</div>
    <span class="card-meta"><?= count($results) ?> <?= t('found', 'টি পাওয়া গেছে') ?></span>
  </div>

  <div class="news-grid">
    <?php foreach ($results as $n): ?>
    <div class="card">
      <a href="<?= SITE_URL ?>/news.php?slug=<?= e($n['slug']) ?>">
        <img class="card-img" src="<?= $n['featured_image'] ? UPLOAD_URL . e($n['featured_image']) : 'https://images.unsplash.com/photo-1495020689067-958852a7765e?w=500&q=80' ?>" alt="">
      </a>
      <div class="card-body">
        <span class="cat-tag" style="background:<?= e($n['cat_color']) ?>"><?= e(t($n['cat_en'], $n['cat_bn'])) ?></span>
        <h3><a href="<?= SITE_URL ?>/news.php?slug=<?= e($n['slug']) ?>"><?= e(field($n, 'title')) ?></a></h3>
        <p class="excerpt"><?= e(excerptText(field($n, 'excerpt') ?: field($n, 'content'), 100)) ?></p>
        <div class="card-meta"><span><?= timeAgo($n['published_at']) ?></span></div>
      </div>
    </div>
    <?php endforeach; ?>
    <?php if ($q && empty($results)): ?>
      <div class="empty-state"><?= t('No articles matched your search.', 'আপনার অনুসন্ধানের সাথে মিলে এমন কোনো নিবন্ধ পাওয়া যায়নি।') ?></div>
    <?php endif; ?>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

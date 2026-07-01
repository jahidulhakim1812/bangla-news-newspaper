<?php
require_once __DIR__ . '/includes/functions.php';

$featured = getFeaturedNews(5);
$mainFeature = $featured[0] ?? null;
$sideFeatures = array_slice($featured, 1, 4);
$excludeIds = array_column($featured, 'id');

$trending = getTrendingNews(5);
$latest = getLatestNews(9, 0, $excludeIds);
$categories = getCategories();

$pageTitle = t('Home', 'হোম');
require __DIR__ . '/includes/header.php';
?>

<div class="container">

  <?php if ($mainFeature): ?>
  <div class="hero-grid">
    <a href="<?= SITE_URL ?>/news.php?slug=<?= e($mainFeature['slug']) ?>" class="hero-main">
      <img src="<?= $mainFeature['featured_image'] ? UPLOAD_URL . e($mainFeature['featured_image']) : 'https://images.unsplash.com/photo-1495020689067-958852a7765e?w=900&q=80' ?>" alt="<?= e(field($mainFeature, 'title')) ?>">
      <div class="overlay">
        <span class="hero-cat-pill" style="background:<?= e($mainFeature['cat_color']) ?>"><?= e(t($mainFeature['cat_en'], $mainFeature['cat_bn'])) ?></span>
        <h2><?= e(field($mainFeature, 'title')) ?></h2>
        <div class="hero-meta">
          <span><?= timeAgo($mainFeature['published_at']) ?></span>
          <span><?= formatViews($mainFeature['views']) ?> <?= t('views', 'ভিউ') ?></span>
        </div>
      </div>
    </a>
    <div class="hero-side">
      <?php foreach ($sideFeatures as $f): ?>
      <div class="hero-side-item">
        <img src="<?= $f['featured_image'] ? UPLOAD_URL . e($f['featured_image']) : 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?w=200&q=80' ?>" alt="">
        <div>
          <span class="cat-tag"><?= e(t($f['cat_en'], $f['cat_bn'])) ?></span>
          <h3><a href="<?= SITE_URL ?>/news.php?slug=<?= e($f['slug']) ?>"><?= e(field($f, 'title')) ?></a></h3>
          <span class="card-meta"><?= timeAgo($f['published_at']) ?></span>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

  <div class="layout-2col">
    <div>
      <div class="section-head">
        <div class="section-title"><span class="bar"></span><?= t('Latest News', 'সর্বশেষ সংবাদ') ?></div>
        <a href="<?= SITE_URL ?>/category.php" class="section-more"><?= t('View All', 'সব দেখুন') ?> &rarr;</a>
      </div>
      <div class="news-grid">
        <?php foreach ($latest as $n): ?>
        <div class="card">
          <a href="<?= SITE_URL ?>/news.php?slug=<?= e($n['slug']) ?>">
            <img class="card-img" src="<?= $n['featured_image'] ? UPLOAD_URL . e($n['featured_image']) : 'https://images.unsplash.com/photo-1495020689067-958852a7765e?w=500&q=80' ?>" alt="<?= e(field($n,'title')) ?>">
          </a>
          <div class="card-body">
            <span class="cat-tag" style="background:<?= e($n['cat_color']) ?>"><?= e(t($n['cat_en'], $n['cat_bn'])) ?></span>
            <h3><a href="<?= SITE_URL ?>/news.php?slug=<?= e($n['slug']) ?>"><?= e(field($n, 'title')) ?></a></h3>
            <p class="excerpt"><?= e(excerptText(field($n, 'excerpt') ?: field($n, 'content'), 90)) ?></p>
            <div class="card-meta">
              <span><?= timeAgo($n['published_at']) ?></span>
              <span>&middot;</span>
              <span><?= formatViews($n['views']) ?> <?= t('views', 'ভিউ') ?></span>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
        <?php if (empty($latest)): ?>
          <div class="empty-state"><?= t('No articles published yet.', 'এখনো কোনো সংবাদ প্রকাশিত হয়নি।') ?></div>
        <?php endif; ?>
      </div>
    </div>

    <aside>
      <div class="sidebar-box">
        <div class="sidebar-title"><?= t('Trending Now', 'এখন ট্রেন্ডিং') ?></div>
        <?php foreach ($trending as $i => $tr): ?>
        <div class="trend-item">
          <span class="trend-num"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span>
          <div>
            <h4><a href="<?= SITE_URL ?>/news.php?slug=<?= e($tr['slug']) ?>"><?= e(field($tr, 'title')) ?></a></h4>
            <span class="card-meta"><?= formatViews($tr['views']) ?> <?= t('views', 'ভিউ') ?></span>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="sidebar-box newsletter-box">
        <div class="sidebar-title"><?= t('Newsletter', 'নিউজলেটার') ?></div>
        <p><?= t('Get the top stories delivered to your inbox every morning.', 'প্রতি সকালে সেরা খবরগুলো পান আপনার ইনবক্সে।') ?></p>
        <form action="<?= SITE_URL ?>/subscribe.php" method="POST">
          <input type="email" name="email" placeholder="<?= t('Your email address', 'আপনার ইমেইল ঠিকানা') ?>" required>
          <button type="submit"><?= t('Subscribe', 'সাবস্ক্রাইব করুন') ?></button>
        </form>
      </div>

      <div class="sidebar-box">
        <div class="sidebar-title"><?= t('Categories', 'বিভাগসমূহ') ?></div>
        <?php foreach ($categories as $c): ?>
        <div class="trend-item">
          <div style="width:6px;height:34px;background:<?= e($c['color']) ?>;border-radius:2px;flex-shrink:0;"></div>
          <div>
            <h4><a href="<?= SITE_URL ?>/category.php?slug=<?= e($c['slug']) ?>"><?= e(t($c['name_en'], $c['name_bn'])) ?></a></h4>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </aside>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

<?php
require_once __DIR__ . '/includes/functions.php';

$slug = $_GET['slug'] ?? '';
$article = getNewsBySlug($slug);

if (!$article) {
    http_response_code(404);
    $pageTitle = t('Article Not Found', 'নিবন্ধ পাওয়া যায়নি');
    require __DIR__ . '/includes/header.php';
    echo '<div class="container"><div class="empty-state"><h2>' . t('404 - Article Not Found', '৪০৪ - নিবন্ধ পাওয়া যায়নি') . '</h2><p>' . t('The article you are looking for does not exist or has been removed.', 'আপনি যে নিবন্ধটি খুঁজছেন তা বিদ্যমান নেই বা সরিয়ে ফেলা হয়েছে।') . '</p><a href="' . SITE_URL . '/index.php" class="section-more">' . t('Back to Home', 'হোমে ফিরে যান') . '</a></div></div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

incrementViews($article['id']);

$relatedNews = getRelatedNews($article['category_id'], $article['id'], 4);
$comments = getApprovedComments($article['id']);

// Get tags for this article
$db = getDB();
$stmt = $db->prepare("SELECT t.* FROM tags t JOIN news_tags nt ON t.id = nt.tag_id WHERE nt.news_id = ?");
$stmt->execute([$article['id']]);
$articleTags = $stmt->fetchAll();

$commentSuccess = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment_submit'])) {
    if (verifyCsrf($_POST['csrf_token'] ?? '')) {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $commentText = trim($_POST['comment'] ?? '');
        if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && $commentText) {
            submitComment($article['id'], $name, $email, $commentText);
            $commentSuccess = true;
        }
    }
}

$pageTitle = $article['meta_title'] ?: field($article, 'title');
$pageDescription = $article['meta_description'] ?: excerptText(field($article, 'excerpt') ?: field($article, 'content'), 160);
require __DIR__ . '/includes/header.php';
?>

<div class="container">
  <div class="breadcrumb">
    <a href="<?= SITE_URL ?>/index.php"><?= t('Home', 'হোম') ?></a> /
    <a href="<?= SITE_URL ?>/category.php?slug=<?= e($article['cat_slug']) ?>"><?= e(t($article['cat_en'], $article['cat_bn'])) ?></a> /
    <?= e(excerptText(field($article, 'title'), 40)) ?>
  </div>

  <div class="article-header">
    <a href="<?= SITE_URL ?>/category.php?slug=<?= e($article['cat_slug']) ?>" class="article-cat" style="background:<?= e($article['cat_color']) ?>"><?= e(t($article['cat_en'], $article['cat_bn'])) ?></a>
    <h1 class="article-title"><?= e(field($article, 'title')) ?></h1>
    <?php if (field($article, 'excerpt')): ?>
    <p class="article-excerpt"><?= e(field($article, 'excerpt')) ?></p>
    <?php endif; ?>
    <div class="article-byline">
      <div class="author-avatar"><?= e(mb_substr($article['author_name'], 0, 1)) ?></div>
      <div>
        <strong><?= e($article['author_name']) ?></strong><br>
        <span><?= timeAgo($article['published_at']) ?> &middot; <?= formatViews($article['views']) ?> <?= t('views', 'ভিউ') ?></span>
      </div>
      <div class="article-share">
        <a class="share-btn" target="_blank" rel="noopener" href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(SITE_URL . '/news.php?slug=' . $article['slug']) ?>">f</a>
        <a class="share-btn" target="_blank" rel="noopener" href="https://twitter.com/intent/tweet?url=<?= urlencode(SITE_URL . '/news.php?slug=' . $article['slug']) ?>">𝕏</a>
        <a class="share-btn" href="https://wa.me/?text=<?= urlencode(SITE_URL . '/news.php?slug=' . $article['slug']) ?>">w</a>
      </div>
    </div>
  </div>

  <?php if ($article['featured_image']): ?>
  <div class="article-featured-img">
    <img src="<?= UPLOAD_URL . e($article['featured_image']) ?>" alt="<?= e(field($article, 'title')) ?>">
    <?php if ($article['image_caption']): ?><div class="img-caption"><?= e($article['image_caption']) ?></div><?php endif; ?>
  </div>
  <?php endif; ?>

  <div class="article-body">
    <?= field($article, 'content') ?>
  </div>

  <?php if (!empty($articleTags)): ?>
  <div class="tag-list">
    <?php foreach ($articleTags as $tag): ?>
      <a href="<?= SITE_URL ?>/search.php?q=<?= e(t($tag['name_en'], $tag['name_bn'])) ?>">#<?= e(t($tag['name_en'], $tag['name_bn'])) ?></a>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <?php if (!empty($relatedNews)): ?>
  <div class="section-head" style="max-width:760px;margin-left:auto;margin-right:auto;">
    <div class="section-title"><span class="bar"></span><?= t('Related Articles', 'সম্পর্কিত নিবন্ধ') ?></div>
  </div>
  <div class="news-grid" style="max-width:760px;margin:0 auto 20px;">
    <?php foreach ($relatedNews as $r): ?>
    <div class="card">
      <a href="<?= SITE_URL ?>/news.php?slug=<?= e($r['slug']) ?>">
        <img class="card-img" src="<?= $r['featured_image'] ? UPLOAD_URL . e($r['featured_image']) : 'https://images.unsplash.com/photo-1495020689067-958852a7765e?w=500&q=80' ?>" alt="">
      </a>
      <div class="card-body">
        <h3><a href="<?= SITE_URL ?>/news.php?slug=<?= e($r['slug']) ?>"><?= e(field($r, 'title')) ?></a></h3>
        <span class="card-meta"><?= timeAgo($r['published_at']) ?></span>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <div class="comments-section">
    <div class="section-head">
      <div class="section-title"><span class="bar"></span><?= t('Comments', 'মন্তব্য') ?> (<?= count($comments) ?>)</div>
    </div>

    <?php if ($commentSuccess): ?>
      <div class="alert-success"><?= t('Your comment has been submitted and is awaiting moderation.', 'আপনার মন্তব্যটি জমা হয়েছে এবং মডারেশনের অপেক্ষায় আছে।') ?></div>
    <?php endif; ?>

    <form class="comment-form" method="POST" action="<?= SITE_URL ?>/news.php?slug=<?= e($article['slug']) ?>#comments">
      <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
      <div class="row">
        <input type="text" name="name" placeholder="<?= t('Your Name', 'আপনার নাম') ?>" required>
        <input type="email" name="email" placeholder="<?= t('Your Email', 'আপনার ইমেইল') ?>" required>
      </div>
      <textarea name="comment" placeholder="<?= t('Write your comment...', 'আপনার মন্তব্য লিখুন...') ?>" required></textarea>
      <button type="submit" name="comment_submit"><?= t('Post Comment', 'মন্তব্য পোস্ট করুন') ?></button>
      <div class="form-note"><?= t('Comments are moderated and will appear after approval.', 'মন্তব্যগুলো অনুমোদনের পর প্রদর্শিত হবে।') ?></div>
    </form>

    <div id="comment-list">
      <?php foreach ($comments as $c): ?>
      <div class="comment-item">
        <div class="author-avatar"><?= e(mb_substr($c['name'], 0, 1)) ?></div>
        <div>
          <span class="comment-author"><?= e($c['name']) ?><span class="comment-date"><?= timeAgo($c['created_at']) ?></span></span>
          <div class="comment-text"><?= e($c['comment']) ?></div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if (empty($comments)): ?>
        <p class="form-note"><?= t('Be the first to comment.', 'প্রথম মন্তব্যকারী হোন।') ?></p>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

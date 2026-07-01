<?php
// includes/header.php
// Expects optional $pageTitle, $pageDescription, $bodyClassExtra set by including page.
$lang = currentLang();
$categories = getCategories();
$breaking = getBreakingNews(8);
$siteNameEn = getSetting('site_name_en', 'BanglaNews');
$siteNameBn = getSetting('site_name_bn', 'বাংলা নিউজ');
$tagline = t(getSetting('site_tagline_en'), getSetting('site_tagline_bn'));

$title = isset($pageTitle) ? $pageTitle . ' | ' . t($siteNameEn, $siteNameBn) : t($siteNameEn, $siteNameBn) . ' — ' . $tagline;
$desc = isset($pageDescription) ? $pageDescription : t('Trusted news coverage from Bangladesh and around the world.', 'বাংলাদেশ ও বিশ্বজুড়ে নির্ভরযোগ্য সংবাদ কভারেজ।');
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<link rel="icon" type="image/png" href="<?= SITE_URL ?>/assets/img/favicon.png">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:type" content="website">
</head>
<body class="lang-<?= $lang ?> <?= $bodyClassExtra ?? '' ?>">

<div class="topbar">
  <div class="container">
    <div class="topbar-date"><?= t(date('l, F j, Y'), date('l, F j, Y')) ?></div>
    <div class="topbar-links">
      <a href="<?= SITE_URL ?>/about.php"><?= t('About', 'আমাদের সম্পর্কে') ?></a>
      <a href="<?= SITE_URL ?>/contact.php"><?= t('Contact', 'যোগাযোগ') ?></a>
      <div class="lang-switch">
        <a href="?lang=en" class="<?= $lang === 'en' ? 'active' : '' ?>">EN</a>
        <a href="?lang=bn" class="<?= $lang === 'bn' ? 'active' : '' ?>">বাং</a>
      </div>
    </div>
  </div>
</div>

<header class="masthead">
  <div class="container">
    <div class="masthead-edition">
      <?= t('Today\'s Edition', 'আজকের সংস্করণ') ?>
      <div class="stamp"><?= date('d M Y') ?></div>
    </div>
    <div class="brand">
      <a href="<?= SITE_URL ?>/index.php">
        <div class="brand-name">Bangla<span>News</span></div>
      </a>
      <div class="brand-tagline"><?= e($tagline) ?></div>
    </div>
    <div class="masthead-search">
      <button class="search-toggle" aria-label="<?= t('Search', 'অনুসন্ধান') ?>">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      </button>
    </div>
  </div>
</header>

<nav class="navbar">
  <div class="container">
    <div class="nav-breaking-tag"><span class="dot"></span> <?= t('Breaking', 'জরুরি') ?></div>
    <ul class="nav-list">
      <li><a href="<?= SITE_URL ?>/index.php" class="<?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>"><?= t('Home', 'হোম') ?></a></li>
      <?php foreach ($categories as $cat): ?>
      <li><a href="<?= SITE_URL ?>/category.php?slug=<?= e($cat['slug']) ?>" class="<?= (($_GET['slug'] ?? '') === $cat['slug']) ? 'active' : '' ?>"><?= e(t($cat['name_en'], $cat['name_bn'])) ?></a></li>
      <?php endforeach; ?>
    </ul>
    <button class="mobile-toggle" aria-label="Menu">&#9776;</button>
  </div>
</nav>

<?php if (!empty($breaking)): ?>
<div class="ticker-wrap">
  <div class="container">
    <div class="ticker-track">
      <?php foreach ($breaking as $b): ?>
        <a href="<?= SITE_URL ?>/news.php?slug=<?= e($b['slug']) ?>">🔴 <?= e(t($b['title_en'], $b['title_bn'])) ?></a>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php endif; ?>

<div class="search-overlay">
  <div class="search-box">
    <span class="search-close">&times; <?= t('Close', 'বন্ধ') ?></span>
    <form action="<?= SITE_URL ?>/search.php" method="GET">
      <input type="text" name="q" placeholder="<?= t('Search news...', 'সংবাদ খুঁজুন...') ?>" required>
    </form>
  </div>
</div>

<main>

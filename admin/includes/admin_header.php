<?php
// admin/includes/admin_header.php
// Expects $pageTitleAdmin to be set, $activeMenu to be set by including page.
requireAdminLogin();
$flash = flashGet();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitleAdmin ?? 'Dashboard') ?> | BanglaNews Admin</title>
<link rel="stylesheet" href="<?= ADMIN_URL ?>/assets/css/admin.css">
</head>
<body>
<div class="admin-wrap">
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">Bangla<span>News</span></div>
    <nav class="sidebar-nav">
      <div class="sidebar-section">Overview</div>
      <a href="<?= ADMIN_URL ?>/index.php" class="<?= ($activeMenu ?? '') === 'dashboard' ? 'active' : '' ?>"><span class="icon">&#9632;</span> Dashboard</a>
      <a href="<?= ADMIN_URL ?>/analytics.php" class="<?= ($activeMenu ?? '') === 'analytics' ? 'active' : '' ?>"><span class="icon">&#128202;</span> Analytics</a>

      <div class="sidebar-section">Content</div>
      <a href="<?= ADMIN_URL ?>/news_list.php" class="<?= ($activeMenu ?? '') === 'news' ? 'active' : '' ?>"><span class="icon">&#128240;</span> All News</a>
      <a href="<?= ADMIN_URL ?>/news_form.php" class="<?= ($activeMenu ?? '') === 'news_new' ? 'active' : '' ?>"><span class="icon">&#10133;</span> Add News</a>
      <a href="<?= ADMIN_URL ?>/categories.php" class="<?= ($activeMenu ?? '') === 'categories' ? 'active' : '' ?>"><span class="icon">&#128193;</span> Categories</a>
      <a href="<?= ADMIN_URL ?>/tags.php" class="<?= ($activeMenu ?? '') === 'tags' ? 'active' : '' ?>"><span class="icon">&#127991;</span> Tags</a>

      <div class="sidebar-section">Engagement</div>
      <a href="<?= ADMIN_URL ?>/comments.php" class="<?= ($activeMenu ?? '') === 'comments' ? 'active' : '' ?>"><span class="icon">&#128172;</span> Comments</a>
      <a href="<?= ADMIN_URL ?>/subscribers.php" class="<?= ($activeMenu ?? '') === 'subscribers' ? 'active' : '' ?>"><span class="icon">&#128231;</span> Subscribers</a>
      <a href="<?= ADMIN_URL ?>/ads.php" class="<?= ($activeMenu ?? '') === 'ads' ? 'active' : '' ?>"><span class="icon">&#128249;</span> Ad Banners</a>

      <?php if ($_SESSION['admin_role'] === 'admin'): ?>
      <div class="sidebar-section">Administration</div>
      <a href="<?= ADMIN_URL ?>/users.php" class="<?= ($activeMenu ?? '') === 'users' ? 'active' : '' ?>"><span class="icon">&#128101;</span> Staff Users</a>
      <a href="<?= ADMIN_URL ?>/settings.php" class="<?= ($activeMenu ?? '') === 'settings' ? 'active' : '' ?>"><span class="icon">&#9881;</span> Site Settings</a>
      <?php endif; ?>

      <div class="sidebar-section">Account</div>
      <a href="<?= ADMIN_URL ?>/profile.php" class="<?= ($activeMenu ?? '') === 'profile' ? 'active' : '' ?>"><span class="icon">&#128100;</span> My Profile</a>
      <a href="<?= ADMIN_URL ?>/logout.php"><span class="icon">&#128274;</span> Logout</a>
    </nav>
    <div class="sidebar-foot">v1.0 &middot; &copy; <?= date('Y') ?> BanglaNews</div>
  </aside>

  <div class="main">
    <div class="topbar">
      <h1><?= e($pageTitleAdmin ?? 'Dashboard') ?></h1>
      <div class="topbar-right">
        <a href="<?= SITE_URL ?>/index.php" target="_blank" class="view-site-link">View Site &#8599;</a>
        <div class="admin-profile">
          <div class="admin-avatar"><?= e(mb_substr($_SESSION['admin_name'], 0, 1)) ?></div>
          <div class="admin-name-role">
            <strong><?= e($_SESSION['admin_name']) ?></strong>
            <span><?= e(ucfirst($_SESSION['admin_role'])) ?></span>
          </div>
        </div>
      </div>
    </div>
    <div class="content">
      <?php if ($flash): ?>
        <div class="alert alert-<?= $flash['type'] === 'error' ? 'error' : 'success' ?>"><?= e($flash['msg']) ?></div>
      <?php endif; ?>

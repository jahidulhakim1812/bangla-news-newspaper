<?php
require_once __DIR__ . '/includes/functions.php';
$sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['csrf_token'] ?? '')) {
    // In production, send email here. For now we just acknowledge.
    $sent = true;
}
$pageTitle = t('Contact Us', 'যোগাযোগ');
require __DIR__ . '/includes/header.php';
?>
<div class="container">
  <div class="breadcrumb"><a href="<?= SITE_URL ?>/index.php"><?= t('Home', 'হোম') ?></a> / <?= t('Contact', 'যোগাযোগ') ?></div>
  <div class="comments-section" style="max-width:600px;">
    <h1 style="font-family:var(--font-display);font-size:32px;"><?= t('Get in Touch', 'যোগাযোগ করুন') ?></h1>
    <p style="font-family:var(--font-ui);color:var(--ink-soft);"><?= e(t(getSetting('site_address_en'), getSetting('site_address_bn'))) ?> &middot; <?= e(getSetting('site_email')) ?> &middot; <?= e(getSetting('site_phone')) ?></p>

    <?php if ($sent): ?>
      <div class="alert-success"><?= t('Thank you. Your message has been sent.', 'ধন্যবাদ। আপনার বার্তা পাঠানো হয়েছে।') ?></div>
    <?php endif; ?>

    <form class="comment-form" method="POST">
      <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
      <div class="row">
        <input type="text" name="name" placeholder="<?= t('Your Name', 'আপনার নাম') ?>" required>
        <input type="email" name="email" placeholder="<?= t('Your Email', 'আপনার ইমেইল') ?>" required>
      </div>
      <textarea name="message" placeholder="<?= t('Your Message...', 'আপনার বার্তা...') ?>" required></textarea>
      <button type="submit"><?= t('Send Message', 'বার্তা পাঠান') ?></button>
    </form>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

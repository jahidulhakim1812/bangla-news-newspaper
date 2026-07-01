<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = t('Privacy Policy', 'গোপনীয়তা নীতি');
require __DIR__ . '/includes/header.php';
?>
<div class="container">
  <div class="breadcrumb"><a href="<?= SITE_URL ?>/index.php"><?= t('Home', 'হোম') ?></a> / <?= t('Privacy Policy', 'গোপনীয়তা নীতি') ?></div>
  <div class="article-body" style="max-width:760px;margin:30px auto;">
    <h1 style="font-family:var(--font-display);font-size:32px;"><?= t('Privacy Policy', 'গোপনীয়তা নীতি') ?></h1>
    <p><?= t('We respect your privacy. Information collected through comments or newsletter subscriptions is used solely to operate this website and is never sold to third parties.', 'আমরা আপনার গোপনীয়তাকে সম্মান করি। মন্তব্য বা নিউজলেটার সাবস্ক্রিপশনের মাধ্যমে সংগৃহীত তথ্য কেবল এই ওয়েবসাইট পরিচালনার জন্য ব্যবহৃত হয় এবং কখনোই তৃতীয় পক্ষের কাছে বিক্রি করা হয় না।') ?></p>
    <p><?= t('Cookies may be used to remember your language preference. You can clear cookies anytime through your browser settings.', 'আপনার ভাষা পছন্দ মনে রাখতে কুকিজ ব্যবহার করা হতে পারে। আপনি আপনার ব্রাউজার সেটিংসের মাধ্যমে যেকোনো সময় কুকিজ মুছে ফেলতে পারেন।') ?></p>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

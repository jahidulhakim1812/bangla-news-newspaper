<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = t('About Us', 'আমাদের সম্পর্কে');
require __DIR__ . '/includes/header.php';
?>
<div class="container">
  <div class="breadcrumb"><a href="<?= SITE_URL ?>/index.php"><?= t('Home', 'হোম') ?></a> / <?= t('About Us', 'আমাদের সম্পর্কে') ?></div>
  <div class="article-body" style="max-width:760px;margin:30px auto;">
    <h1 style="font-family:var(--font-display);font-size:36px;"><?= t('About BanglaNews', 'বাংলা নিউজ সম্পর্কে') ?></h1>
    <p><?= t('BanglaNews is an independent digital newspaper committed to delivering accurate, timely, and unbiased news coverage to readers in Bangladesh and around the world. Founded with a mission to inform and empower citizens, we cover national affairs, international developments, politics, sports, entertainment, business, and technology.', 'বাংলা নিউজ একটি স্বাধীন ডিজিটাল সংবাদপত্র যা বাংলাদেশ এবং বিশ্বজুড়ে পাঠকদের কাছে নির্ভুল, সময়োপযোগী এবং নিরপেক্ষ সংবাদ পরিবেশন করতে প্রতিশ্রুতিবদ্ধ। নাগরিকদের তথ্য প্রদান এবং ক্ষমতায়নের লক্ষ্যে প্রতিষ্ঠিত, আমরা জাতীয় বিষয়, আন্তর্জাতিক ঘটনা, রাজনীতি, খেলাধুলা, বিনোদন, ব্যবসা এবং প্রযুক্তি কভার করি।') ?></p>
    <p><?= t('Our team of dedicated journalists and editors work around the clock to bring you stories that matter. We believe in the power of factual, balanced reporting to strengthen democracy and civic engagement.', 'আমাদের নিবেদিত সাংবাদিক এবং সম্পাদকদের দল আপনার কাছে গুরুত্বপূর্ণ খবর পৌঁছে দিতে সার্বক্ষণিক কাজ করে। আমরা বিশ্বাস করি যে সত্যনিষ্ঠ, নিরপেক্ষ প্রতিবেদন গণতন্ত্র ও নাগরিক সম্পৃক্ততাকে শক্তিশালী করতে পারে।') ?></p>
    <p><?= t('Got a tip or story idea? Reach out to our newsroom anytime — we welcome contributions from our community.', 'কোনো টিপস বা সংবাদ ধারণা আছে? যেকোনো সময় আমাদের নিউজরুমের সাথে যোগাযোগ করুন — আমরা আমাদের কমিউনিটির অবদান স্বাগত জানাই।') ?></p>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

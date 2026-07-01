<?php
// includes/footer.php
$siteNameEn = getSetting('site_name_en', 'BanglaNews');
$siteNameBn = getSetting('site_name_bn', 'বাংলা নিউজ');
$footerCats = getCategories();
?>
</main>

<footer class="site-footer">
  <div class="container">
    <div class="footer-top">
      <div class="footer-brand">
        <div class="brand-name">Bangla<span>News</span></div>
        <p><?= t('Independent journalism bringing you accurate, timely, and balanced news coverage from Bangladesh and beyond.', 'বাংলাদেশ ও বিশ্বের নির্ভুল, সময়োপযোগী এবং নিরপেক্ষ সংবাদ আপনার কাছে পৌঁছে দিতে স্বাধীন সাংবাদিকতা।') ?></p>
        <div class="footer-social">
          <a href="<?= e(getSetting('facebook_url', '#')) ?>" aria-label="Facebook">f</a>
          <a href="<?= e(getSetting('twitter_url', '#')) ?>" aria-label="Twitter">𝕏</a>
          <a href="<?= e(getSetting('youtube_url', '#')) ?>" aria-label="YouTube">▶</a>
        </div>
      </div>
      <div class="footer-col">
        <h4><?= t('Categories', 'বিভাগ') ?></h4>
        <ul>
          <?php foreach (array_slice($footerCats, 0, 6) as $c): ?>
          <li><a href="<?= SITE_URL ?>/category.php?slug=<?= e($c['slug']) ?>"><?= e(t($c['name_en'], $c['name_bn'])) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="footer-col">
        <h4><?= t('Company', 'প্রতিষ্ঠান') ?></h4>
        <ul>
          <li><a href="<?= SITE_URL ?>/about.php"><?= t('About Us', 'আমাদের সম্পর্কে') ?></a></li>
          <li><a href="<?= SITE_URL ?>/contact.php"><?= t('Contact', 'যোগাযোগ') ?></a></li>
          <li><a href="<?= SITE_URL ?>/privacy.php"><?= t('Privacy Policy', 'গোপনীয়তা নীতি') ?></a></li>
          <li><a href="<?= ADMIN_URL ?>/login.php"><?= t('Staff Login', 'স্টাফ লগইন') ?></a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4><?= t('Contact', 'যোগাযোগ') ?></h4>
        <ul>
          <li><?= e(t(getSetting('site_address_en'), getSetting('site_address_bn'))) ?></li>
          <li><?= e(getSetting('site_email')) ?></li>
          <li><?= e(getSetting('site_phone')) ?></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      &copy; <?= date('Y') ?> <?= e(t($siteNameEn, $siteNameBn)) ?>. <?= e(t(getSetting('footer_text_en'), getSetting('footer_text_bn'))) ?>
    </div>
  </div>
</footer>

<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>

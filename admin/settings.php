<?php
require_once __DIR__ . '/includes/auth.php';
requireRole('admin');
$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['csrf_token'] ?? '')) {
    $keys = ['site_name_en','site_name_bn','site_tagline_en','site_tagline_bn','site_email','site_phone',
             'site_address_en','site_address_bn','facebook_url','twitter_url','youtube_url',
             'default_language','articles_per_page','footer_text_en','footer_text_bn'];
    foreach ($keys as $k) {
        $val = trim($_POST[$k] ?? '');
        $stmt = $db->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?,?) ON DUPLICATE KEY UPDATE setting_value=?");
        $stmt->execute([$k, $val, $val]);
    }
    flashSet('success', 'Settings saved successfully.');
    header('Location: ' . ADMIN_URL . '/settings.php');
    exit;
}

$settings = [];
foreach ($db->query("SELECT setting_key, setting_value FROM site_settings") as $row) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
$sv = fn($k, $d='') => e($settings[$k] ?? $d);

$pageTitleAdmin = 'Site Settings';
$activeMenu = 'settings';
require __DIR__ . '/includes/admin_header.php';
?>

<form method="POST">
  <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
  <div class="grid-2">
    <div>
      <div class="panel">
        <div class="panel-head"><h3>General</h3></div>
        <div class="panel-body">
          <div class="form-row">
            <div class="form-group"><label>Site Name (English)</label><input type="text" name="site_name_en" class="form-control" value="<?= $sv('site_name_en','BanglaNews') ?>"></div>
            <div class="form-group"><label>Site Name (Bengali)</label><input type="text" name="site_name_bn" class="form-control" value="<?= $sv('site_name_bn','বাংলা নিউজ') ?>"></div>
          </div>
          <div class="form-row">
            <div class="form-group"><label>Tagline (English)</label><input type="text" name="site_tagline_en" class="form-control" value="<?= $sv('site_tagline_en') ?>"></div>
            <div class="form-group"><label>Tagline (Bengali)</label><input type="text" name="site_tagline_bn" class="form-control" value="<?= $sv('site_tagline_bn') ?>"></div>
          </div>
          <div class="form-row">
            <div class="form-group"><label>Contact Email</label><input type="email" name="site_email" class="form-control" value="<?= $sv('site_email') ?>"></div>
            <div class="form-group"><label>Phone</label><input type="text" name="site_phone" class="form-control" value="<?= $sv('site_phone') ?>"></div>
          </div>
          <div class="form-row">
            <div class="form-group"><label>Address (English)</label><input type="text" name="site_address_en" class="form-control" value="<?= $sv('site_address_en') ?>"></div>
            <div class="form-group"><label>Address (Bengali)</label><input type="text" name="site_address_bn" class="form-control" value="<?= $sv('site_address_bn') ?>"></div>
          </div>
        </div>
      </div>

      <div class="panel">
        <div class="panel-head"><h3>Social Media</h3></div>
        <div class="panel-body">
          <div class="form-group"><label>Facebook URL</label><input type="url" name="facebook_url" class="form-control" value="<?= $sv('facebook_url') ?>"></div>
          <div class="form-group"><label>Twitter / X URL</label><input type="url" name="twitter_url" class="form-control" value="<?= $sv('twitter_url') ?>"></div>
          <div class="form-group"><label>YouTube URL</label><input type="url" name="youtube_url" class="form-control" value="<?= $sv('youtube_url') ?>"></div>
        </div>
      </div>
    </div>

    <div>
      <div class="panel">
        <div class="panel-head"><h3>Display Preferences</h3></div>
        <div class="panel-body">
          <div class="form-group">
            <label>Default Language</label>
            <select name="default_language" class="form-control">
              <option value="bn" <?= ($settings['default_language']??'bn')==='bn'?'selected':'' ?>>Bengali (বাংলা)</option>
              <option value="en" <?= ($settings['default_language']??'bn')==='en'?'selected':'' ?>>English</option>
            </select>
          </div>
          <div class="form-group"><label>Articles Per Page</label><input type="number" name="articles_per_page" class="form-control" value="<?= $sv('articles_per_page','12') ?>" min="4" max="50"></div>
          <div class="form-row">
            <div class="form-group"><label>Footer Text (EN)</label><input type="text" name="footer_text_en" class="form-control" value="<?= $sv('footer_text_en') ?>"></div>
            <div class="form-group"><label>Footer Text (BN)</label><input type="text" name="footer_text_bn" class="form-control" value="<?= $sv('footer_text_bn') ?>"></div>
          </div>
        </div>
      </div>

      <div class="panel">
        <div class="panel-head"><h3>Database Info</h3></div>
        <div class="panel-body">
          <p style="font-size:13.5px;color:var(--ink-soft);">Host: <strong><?= DB_HOST ?></strong><br>Database: <strong><?= DB_NAME ?></strong></p>
          <div class="alert alert-info" style="margin:0;">To change DB credentials, edit <code>includes/config.php</code> directly.</div>
        </div>
      </div>
    </div>
  </div>
  <button type="submit" class="btn btn-primary" style="padding:12px 36px;">Save All Settings</button>
</form>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>

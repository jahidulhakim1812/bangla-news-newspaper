<?php
require_once __DIR__ . '/includes/auth.php';
requireAdminLogin();
$db = getDB();

$stmt = $db->prepare("SELECT * FROM admin_users WHERE id = ?");
$stmt->execute([$_SESSION['admin_id']]);
$user = $stmt->fetch();

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['csrf_token'] ?? '')) {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $current_password = $_POST['current_password'] ?? '';

    if (!$full_name || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Name and valid email are required.';
    }

    if ($new_password) {
        if (!password_verify($current_password, $user['password'])) {
            $errors[] = 'Current password is incorrect.';
        } elseif (strlen($new_password) < 8) {
            $errors[] = 'New password must be at least 8 characters.';
        } elseif ($new_password !== $confirm_password) {
            $errors[] = 'New passwords do not match.';
        }
    }

    if (empty($errors)) {
        if ($new_password) {
            $stmt = $db->prepare("UPDATE admin_users SET full_name=?,email=?,bio=?,password=? WHERE id=?");
            $stmt->execute([$full_name, $email, $bio, password_hash($new_password, PASSWORD_BCRYPT), $_SESSION['admin_id']]);
        } else {
            $stmt = $db->prepare("UPDATE admin_users SET full_name=?,email=?,bio=? WHERE id=?");
            $stmt->execute([$full_name, $email, $bio, $_SESSION['admin_id']]);
        }
        $_SESSION['admin_name'] = $full_name;
        flashSet('success', 'Profile updated successfully.');
        header('Location: ' . ADMIN_URL . '/profile.php');
        exit;
    }
}

$pageTitleAdmin = 'My Profile';
$activeMenu = 'profile';
require __DIR__ . '/includes/admin_header.php';
?>

<?php foreach ($errors as $err): ?>
  <div class="alert alert-error"><?= e($err) ?></div>
<?php endforeach; ?>

<div style="max-width:600px;">
  <div class="panel">
    <div class="panel-head"><h3>Profile Details</h3></div>
    <div class="panel-body">
      <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <div style="display:flex;align-items:center;gap:18px;margin-bottom:22px;">
          <div class="admin-avatar" style="width:64px;height:64px;font-size:28px;"><?= e(mb_substr($user['full_name'],0,1)) ?></div>
          <div><strong style="font-size:17px;"><?= e($user['full_name']) ?></strong><br><span style="color:var(--ink-soft);"><?= e(ucfirst($user['role'])) ?> · <?= e($user['username']) ?></span></div>
        </div>
        <div class="form-group"><label>Full Name</label><input type="text" name="full_name" class="form-control" value="<?= e($user['full_name']) ?>" required></div>
        <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" value="<?= e($user['email']) ?>" required></div>
        <div class="form-group"><label>Bio</label><textarea name="bio" class="form-control" style="min-height:80px;"><?= e($user['bio']) ?></textarea></div>
        <hr style="border-color:var(--border);margin:20px 0;">
        <h4 style="margin:0 0 14px;">Change Password</h4>
        <div class="form-group"><label>Current Password</label><input type="password" name="current_password" class="form-control"></div>
        <div class="form-row">
          <div class="form-group"><label>New Password</label><input type="password" name="new_password" class="form-control"></div>
          <div class="form-group"><label>Confirm New Password</label><input type="password" name="confirm_password" class="form-control"></div>
        </div>
        <button type="submit" class="btn btn-primary">Save Changes</button>
      </form>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>

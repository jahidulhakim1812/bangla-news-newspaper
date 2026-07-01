<?php
require_once __DIR__ . '/includes/auth.php';
requireRole('admin');
$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['csrf_token'] ?? '')) {
    $full_name = trim($_POST['full_name'] ?? '');
    $username  = trim($_POST['username'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $role      = $_POST['role'] ?? 'author';
    $password  = $_POST['password'] ?? '';
    $editId    = (int)($_POST['edit_id'] ?? 0);

    if ($full_name && $username && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        if ($editId) {
            if ($password) {
                $stmt = $db->prepare("UPDATE admin_users SET full_name=?,username=?,email=?,role=?,password=? WHERE id=?");
                $stmt->execute([$full_name, $username, $email, $role, password_hash($password, PASSWORD_BCRYPT), $editId]);
            } else {
                $stmt = $db->prepare("UPDATE admin_users SET full_name=?,username=?,email=?,role=? WHERE id=?");
                $stmt->execute([$full_name, $username, $email, $role, $editId]);
            }
            flashSet('success', 'User updated.');
        } else {
            if (!$password) { flashSet('error', 'Password required for new users.'); header('Location: ' . ADMIN_URL . '/users.php'); exit; }
            $stmt = $db->prepare("INSERT INTO admin_users (full_name,username,email,role,password) VALUES (?,?,?,?,?)");
            $stmt->execute([$full_name, $username, $email, $role, password_hash($password, PASSWORD_BCRYPT)]);
            flashSet('success', 'User created.');
        }
    } else {
        flashSet('error', 'All fields except password (for edit) are required.');
    }
    header('Location: ' . ADMIN_URL . '/users.php');
    exit;
}

if (isset($_GET['delete']) && verifyCsrf($_GET['token'] ?? '')) {
    $uid = (int)$_GET['delete'];
    if ($uid === (int)$_SESSION['admin_id']) { flashSet('error', 'You cannot delete your own account.'); }
    else { $db->prepare("DELETE FROM admin_users WHERE id=?")->execute([$uid]); flashSet('success', 'User deleted.'); }
    header('Location: ' . ADMIN_URL . '/users.php');
    exit;
}

$users = $db->query("SELECT * FROM admin_users ORDER BY created_at DESC")->fetchAll();

$pageTitleAdmin = 'Staff Users';
$activeMenu = 'users';
require __DIR__ . '/includes/admin_header.php';
?>

<div class="grid-2">
  <div class="panel">
    <div class="panel-head"><h3>All Staff (<?= count($users) ?>)</h3></div>
    <div class="panel-body" style="padding:0;">
      <table class="data-table">
        <thead><tr><th>Name</th><th>Role</th><th>Status</th><th>Last Login</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($users as $u): ?>
          <tr>
            <td><strong><?= e($u['full_name']) ?></strong><br><small style="color:var(--ink-soft);"><?= e($u['username']) ?> &middot; <?= e($u['email']) ?></small></td>
            <td><span class="badge badge-<?= e($u['role']) ?>"><?= e(ucfirst($u['role'])) ?></span></td>
            <td><span class="badge badge-<?= $u['status']==='active'?'approved':'trash' ?>"><?= e($u['status']) ?></span></td>
            <td><?= $u['last_login'] ? date('d M Y', strtotime($u['last_login'])) : 'Never' ?></td>
            <td class="actions-cell">
              <button type="button" class="btn btn-secondary btn-sm" onclick='fillUser(<?= htmlspecialchars(json_encode($u), ENT_QUOTES) ?>)'>Edit</button>
              <?php if ($u['id'] !== (int)$_SESSION['admin_id']): ?>
              <a href="?delete=<?= $u['id'] ?>&token=<?= csrfToken() ?>" class="btn btn-danger btn-sm confirm-delete" data-confirm="Delete this user?">Delete</a>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="panel">
    <div class="panel-head"><h3 id="userFormTitle">Add Staff User</h3></div>
    <div class="panel-body">
      <form method="POST" id="userForm">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <input type="hidden" name="edit_id" id="u_edit_id" value="">
        <div class="form-group"><label>Full Name</label><input type="text" name="full_name" id="u_name" class="form-control" required></div>
        <div class="form-group"><label>Username</label><input type="text" name="username" id="u_username" class="form-control" required></div>
        <div class="form-group"><label>Email</label><input type="email" name="email" id="u_email" class="form-control" required></div>
        <div class="form-group">
          <label>Role</label>
          <select name="role" id="u_role" class="form-control">
            <option value="author">Author</option>
            <option value="editor">Editor</option>
            <option value="admin">Admin</option>
          </select>
        </div>
        <div class="form-group"><label>Password <span id="pwHint" style="font-weight:400;color:var(--ink-soft);">(required)</span></label><input type="password" name="password" id="u_password" class="form-control"></div>
        <button type="submit" class="btn btn-primary" id="u_submit">Add User</button>
        <button type="button" class="btn btn-secondary" onclick="resetUser()" id="u_cancel" style="display:none;">Cancel</button>
      </form>
    </div>
  </div>
</div>

<script>
function fillUser(u) {
  document.getElementById('userFormTitle').innerText = 'Edit User';
  document.getElementById('u_edit_id').value = u.id;
  document.getElementById('u_name').value = u.full_name;
  document.getElementById('u_username').value = u.username;
  document.getElementById('u_email').value = u.email;
  document.getElementById('u_role').value = u.role;
  document.getElementById('u_password').value = '';
  document.getElementById('pwHint').innerText = '(leave blank to keep current)';
  document.getElementById('u_submit').innerText = 'Update User';
  document.getElementById('u_cancel').style.display = 'inline-flex';
  window.scrollTo({top:0, behavior:'smooth'});
}
function resetUser() {
  document.getElementById('userForm').reset();
  document.getElementById('userFormTitle').innerText = 'Add Staff User';
  document.getElementById('u_edit_id').value = '';
  document.getElementById('pwHint').innerText = '(required)';
  document.getElementById('u_submit').innerText = 'Add User';
  document.getElementById('u_cancel').style.display = 'none';
}
</script>
<?php require __DIR__ . '/includes/admin_footer.php'; ?>

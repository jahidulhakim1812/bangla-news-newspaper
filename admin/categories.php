<?php
require_once __DIR__ . '/includes/auth.php';
requireAdminLogin();
$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['csrf_token'] ?? '')) {
    $name_en = trim($_POST['name_en'] ?? '');
    $name_bn = trim($_POST['name_bn'] ?? '');
    $color = trim($_POST['color'] ?? '#8E1B2E');
    $editId = (int)($_POST['edit_id'] ?? 0);

    if ($name_en && $name_bn) {
        $slug = slugify($name_en);
        if ($editId) {
            $stmt = $db->prepare("UPDATE categories SET name_en=?, name_bn=?, slug=?, color=? WHERE id=?");
            $stmt->execute([$name_en, $name_bn, $slug, $color, $editId]);
            flashSet('success', 'Category updated.');
        } else {
            $stmt = $db->prepare("INSERT INTO categories (name_en, name_bn, slug, color, display_order) VALUES (?,?,?,?,(SELECT COALESCE(MAX(display_order),0)+1 FROM categories c2))");
            $stmt->execute([$name_en, $name_bn, $slug, $color]);
            flashSet('success', 'Category added.');
        }
    } else {
        flashSet('error', 'Both English and Bengali names are required.');
    }
    header('Location: ' . ADMIN_URL . '/categories.php');
    exit;
}

if (isset($_GET['delete']) && verifyCsrf($_GET['token'] ?? '')) {
    $cid = (int)$_GET['delete'];
    $check = $db->prepare("SELECT COUNT(*) FROM news WHERE category_id = ?");
    $check->execute([$cid]);
    if ((int)$check->fetchColumn() > 0) {
        flashSet('error', 'Cannot delete category with existing articles. Reassign them first.');
    } else {
        $db->prepare("DELETE FROM categories WHERE id = ?")->execute([$cid]);
        flashSet('success', 'Category deleted.');
    }
    header('Location: ' . ADMIN_URL . '/categories.php');
    exit;
}

$categories = $db->query("SELECT c.*, (SELECT COUNT(*) FROM news WHERE category_id=c.id) AS article_count
                           FROM categories c ORDER BY display_order")->fetchAll();

$pageTitleAdmin = 'Categories';
$activeMenu = 'categories';
require __DIR__ . '/includes/admin_header.php';
?>

<div class="grid-2">
  <div class="panel">
    <div class="panel-head"><h3>All Categories</h3></div>
    <div class="panel-body" style="padding:0;">
      <table class="data-table">
        <thead><tr><th>Name</th><th>Slug</th><th>Articles</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($categories as $c): ?>
          <tr>
            <td><span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:<?= e($c['color']) ?>;margin-right:8px;"></span><?= e($c['name_en']) ?> / <?= e($c['name_bn']) ?></td>
            <td><?= e($c['slug']) ?></td>
            <td><?= $c['article_count'] ?></td>
            <td class="actions-cell">
              <button type="button" class="btn btn-secondary btn-sm" onclick='fillEdit(<?= htmlspecialchars(json_encode($c), ENT_QUOTES) ?>)'>Edit</button>
              <a href="?delete=<?= $c['id'] ?>&token=<?= csrfToken() ?>" class="btn btn-danger btn-sm confirm-delete" data-confirm="Delete this category?">Delete</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="panel">
    <div class="panel-head"><h3 id="formTitle">Add Category</h3></div>
    <div class="panel-body">
      <form method="POST" id="catForm">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <input type="hidden" name="edit_id" id="edit_id" value="">
        <div class="form-group">
          <label>Name (English)</label>
          <input type="text" name="name_en" id="name_en" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Name (Bengali)</label>
          <input type="text" name="name_bn" id="name_bn" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Color</label>
          <input type="color" name="color" id="color" class="form-control" value="#8E1B2E" style="height:42px;">
        </div>
        <button type="submit" class="btn btn-primary" id="submitBtn">Add Category</button>
        <button type="button" class="btn btn-secondary" onclick="resetForm()" style="display:none;" id="cancelBtn">Cancel</button>
      </form>
    </div>
  </div>
</div>

<script>
function fillEdit(cat) {
  document.getElementById('formTitle').innerText = 'Edit Category';
  document.getElementById('edit_id').value = cat.id;
  document.getElementById('name_en').value = cat.name_en;
  document.getElementById('name_bn').value = cat.name_bn;
  document.getElementById('color').value = cat.color;
  document.getElementById('submitBtn').innerText = 'Update Category';
  document.getElementById('cancelBtn').style.display = 'inline-flex';
  window.scrollTo({top: 0, behavior: 'smooth'});
}
function resetForm() {
  document.getElementById('catForm').reset();
  document.getElementById('formTitle').innerText = 'Add Category';
  document.getElementById('edit_id').value = '';
  document.getElementById('submitBtn').innerText = 'Add Category';
  document.getElementById('cancelBtn').style.display = 'none';
}
</script>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>

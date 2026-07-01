<?php
require_once __DIR__ . '/includes/auth.php';
requireAdminLogin();
$db = getDB();

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$article = null;
$selectedTags = [];

if ($id) {
    $stmt = $db->prepare("SELECT * FROM news WHERE id = ?");
    $stmt->execute([$id]);
    $article = $stmt->fetch();
    if (!$article) { flashSet('error', 'Article not found.'); header('Location: ' . ADMIN_URL . '/news_list.php'); exit; }

    $tstmt = $db->prepare("SELECT tag_id FROM news_tags WHERE news_id = ?");
    $tstmt->execute([$id]);
    $selectedTags = array_column($tstmt->fetchAll(), 'tag_id');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Security token expired. Please resubmit the form.';
    } else {
        $title_en = trim($_POST['title_en'] ?? '');
        $title_bn = trim($_POST['title_bn'] ?? '');
        $slug = trim($_POST['slug'] ?? '') ?: slugify($title_en);
        $category_id = (int)($_POST['category_id'] ?? 0);
        $excerpt_en = trim($_POST['excerpt_en'] ?? '');
        $excerpt_bn = trim($_POST['excerpt_bn'] ?? '');
        $content_en = $_POST['content_en'] ?? '';
        $content_bn = $_POST['content_bn'] ?? '';
        $status = $_POST['status'] ?? 'draft';
        $is_breaking = isset($_POST['is_breaking']) ? 1 : 0;
        $is_featured = isset($_POST['is_featured']) ? 1 : 0;
        $is_trending = isset($_POST['is_trending']) ? 1 : 0;
        $meta_title = trim($_POST['meta_title'] ?? '');
        $meta_description = trim($_POST['meta_description'] ?? '');
        $meta_keywords = trim($_POST['meta_keywords'] ?? '');
        $image_caption = trim($_POST['image_caption'] ?? '');
        $tagIds = $_POST['tags'] ?? [];

        if (!$title_en || !$title_bn) $errors[] = 'Both English and Bengali titles are required.';
        if (!$category_id) $errors[] = 'Please select a category.';
        if (!$content_en || !$content_bn) $errors[] = 'Both English and Bengali content are required.';

        // Handle image upload
        $featured_image = $article['featured_image'] ?? null;
        if (!empty($_FILES['featured_image']['name'])) {
            $ext = strtolower(pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','webp','gif'];
            if (in_array($ext, $allowed)) {
                $newName = 'news_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                if (move_uploaded_file($_FILES['featured_image']['tmp_name'], UPLOAD_PATH . $newName)) {
                    $featured_image = $newName;
                }
            } else {
                $errors[] = 'Invalid image format. Use JPG, PNG, WEBP, or GIF.';
            }
        }

        // Check slug uniqueness
        if (empty($errors)) {
            $slugCheck = $db->prepare("SELECT id FROM news WHERE slug = ? AND id != ?");
            $slugCheck->execute([$slug, $id ?? 0]);
            if ($slugCheck->fetch()) {
                $slug = $slug . '-' . substr(md5(time()), 0, 5);
            }
        }

        if (empty($errors)) {
            $publishedAt = ($status === 'published') ? ($article['published_at'] ?? date('Y-m-d H:i:s')) : null;
            if ($status === 'published' && empty($article['published_at'])) {
                $publishedAt = date('Y-m-d H:i:s');
            } elseif ($status === 'published') {
                $publishedAt = $article['published_at'] ?? date('Y-m-d H:i:s');
            }

            if ($id) {
                $sql = "UPDATE news SET category_id=?, title_en=?, title_bn=?, slug=?, excerpt_en=?, excerpt_bn=?,
                        content_en=?, content_bn=?, featured_image=?, image_caption=?, is_breaking=?, is_featured=?, is_trending=?,
                        status=?, meta_title=?, meta_description=?, meta_keywords=?, published_at=? WHERE id=?";
                $stmt = $db->prepare($sql);
                $stmt->execute([$category_id, $title_en, $title_bn, $slug, $excerpt_en, $excerpt_bn,
                                 $content_en, $content_bn, $featured_image, $image_caption, $is_breaking, $is_featured, $is_trending,
                                 $status, $meta_title, $meta_description, $meta_keywords, $publishedAt, $id]);
                $newsId = $id;
            } else {
                $sql = "INSERT INTO news (category_id, author_id, title_en, title_bn, slug, excerpt_en, excerpt_bn,
                        content_en, content_bn, featured_image, image_caption, is_breaking, is_featured, is_trending,
                        status, meta_title, meta_description, meta_keywords, published_at)
                        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
                $stmt = $db->prepare($sql);
                $stmt->execute([$category_id, $_SESSION['admin_id'], $title_en, $title_bn, $slug, $excerpt_en, $excerpt_bn,
                                 $content_en, $content_bn, $featured_image, $image_caption, $is_breaking, $is_featured, $is_trending,
                                 $status, $meta_title, $meta_description, $meta_keywords, $publishedAt]);
                $newsId = $db->lastInsertId();
            }

            // Sync tags
            $db->prepare("DELETE FROM news_tags WHERE news_id = ?")->execute([$newsId]);
            if (!empty($tagIds)) {
                $tagStmt = $db->prepare("INSERT INTO news_tags (news_id, tag_id) VALUES (?, ?)");
                foreach ($tagIds as $tid) {
                    $tagStmt->execute([$newsId, (int)$tid]);
                }
            }

            flashSet('success', $id ? 'Article updated successfully.' : 'Article created successfully.');
            header('Location: ' . ADMIN_URL . '/news_list.php');
            exit;
        }
    }
}

$categories = $db->query("SELECT * FROM categories ORDER BY display_order")->fetchAll();
$allTags = $db->query("SELECT * FROM tags ORDER BY name_en")->fetchAll();

$v = function ($key, $default = '') use ($article) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') return e($_POST[$key] ?? $default);
    return e($article[$key] ?? $default);
};

$pageTitleAdmin = $id ? 'Edit Article' : 'Add News';
$activeMenu = $id ? 'news' : 'news_new';
require __DIR__ . '/includes/admin_header.php';
?>

<?php foreach ($errors as $err): ?>
  <div class="alert alert-error"><?= e($err) ?></div>
<?php endforeach; ?>

<form method="POST" enctype="multipart/form-data">
  <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

  <div class="grid-2">
    <div>
      <div class="panel">
        <div class="panel-head"><h3>Article Content</h3></div>
        <div class="panel-body">

          <div class="lang-tabs" data-group="content">
            <button type="button" class="lang-tab-btn active" data-group="content" data-lang="en">English</button>
            <button type="button" class="lang-tab-btn" data-group="content" data-lang="bn">বাংলা (Bengali)</button>
          </div>

          <div class="lang-panel active" data-group="content" data-lang="en">
            <div class="form-group">
              <label>Title (English) *</label>
              <input type="text" id="title_en_input" name="title_en" class="form-control" value="<?= $v('title_en') ?>" required>
            </div>
            <div class="form-group">
              <label>Excerpt (English)</label>
              <textarea name="excerpt_en" class="form-control" style="min-height:70px;" placeholder="Short summary shown on listing pages..."><?= $v('excerpt_en') ?></textarea>
            </div>
            <div class="form-group">
              <label>Content (English) *</label>
              <textarea name="content_en" class="form-control" style="min-height:300px;" required><?= $v('content_en') ?></textarea>
              <div class="hint">Basic HTML allowed: &lt;p&gt;, &lt;h2&gt;, &lt;blockquote&gt;, &lt;img&gt;, &lt;a&gt;, etc.</div>
            </div>
          </div>

          <div class="lang-panel" data-group="content" data-lang="bn">
            <div class="form-group">
              <label>শিরোনাম (Bengali) *</label>
              <input type="text" name="title_bn" class="form-control" value="<?= $v('title_bn') ?>" required>
            </div>
            <div class="form-group">
              <label>সংক্ষিপ্তসার (Bengali)</label>
              <textarea name="excerpt_bn" class="form-control" style="min-height:70px;"><?= $v('excerpt_bn') ?></textarea>
            </div>
            <div class="form-group">
              <label>বিস্তারিত (Bengali) *</label>
              <textarea name="content_bn" class="form-control" style="min-height:300px;" required><?= $v('content_bn') ?></textarea>
            </div>
          </div>

        </div>
      </div>

      <div class="panel">
        <div class="panel-head"><h3>SEO Settings</h3></div>
        <div class="panel-body">
          <div class="form-group">
            <label>Meta Title</label>
            <input type="text" name="meta_title" class="form-control" value="<?= $v('meta_title') ?>" placeholder="Defaults to article title if left empty">
          </div>
          <div class="form-group">
            <label>Meta Description</label>
            <textarea name="meta_description" class="form-control" style="min-height:70px;" placeholder="Short description for search engines (155-160 characters recommended)"><?= $v('meta_description') ?></textarea>
          </div>
          <div class="form-group">
            <label>Meta Keywords</label>
            <input type="text" name="meta_keywords" class="form-control" value="<?= $v('meta_keywords') ?>" placeholder="comma, separated, keywords">
          </div>
        </div>
      </div>
    </div>

    <div>
      <div class="panel">
        <div class="panel-head"><h3>Publish</h3></div>
        <div class="panel-body">
          <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control">
              <?php foreach (['draft','published','scheduled','archived'] as $s): ?>
                <option value="<?= $s ?>" <?= ($article['status'] ?? 'draft') === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>URL Slug</label>
            <input type="text" id="slug_input" name="slug" class="form-control" value="<?= $v('slug') ?>" placeholder="auto-generated-from-title">
          </div>
          <div class="form-group">
            <label>Category *</label>
            <select name="category_id" class="form-control" required>
              <option value="">Select category</option>
              <?php foreach ($categories as $c): ?>
                <option value="<?= $c['id'] ?>" <?= (($article['category_id'] ?? '') == $c['id']) ? 'selected' : '' ?>><?= e($c['name_en']) ?> / <?= e($c['name_bn']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="switch-group">
            <label class="checkbox-row"><input type="checkbox" name="is_breaking" <?= !empty($article['is_breaking']) ? 'checked' : '' ?>> Breaking News</label>
            <label class="checkbox-row"><input type="checkbox" name="is_featured" <?= !empty($article['is_featured']) ? 'checked' : '' ?>> Featured</label>
            <label class="checkbox-row"><input type="checkbox" name="is_trending" <?= !empty($article['is_trending']) ? 'checked' : '' ?>> Trending</label>
          </div>

          <button type="submit" class="btn btn-primary" style="width:100%;margin-top:14px;"><?= $id ? 'Update Article' : 'Publish Article' ?></button>
        </div>
      </div>

      <div class="panel">
        <div class="panel-head"><h3>Featured Image</h3></div>
        <div class="panel-body">
          <input type="file" name="featured_image" class="image-input" data-preview="#imgPreview" accept="image/*">
          <img id="imgPreview" class="image-preview" src="<?= !empty($article['featured_image']) ? UPLOAD_URL . e($article['featured_image']) : '' ?>" style="<?= empty($article['featured_image']) ? 'display:none;' : '' ?>">
          <div class="form-group" style="margin-top:14px;">
            <label>Image Caption</label>
            <input type="text" name="image_caption" class="form-control" value="<?= $v('image_caption') ?>">
          </div>
        </div>
      </div>

      <div class="panel">
        <div class="panel-head"><h3>Tags</h3></div>
        <div class="panel-body">
          <?php foreach ($allTags as $tag): ?>
            <label class="checkbox-row">
              <input type="checkbox" name="tags[]" value="<?= $tag['id'] ?>" <?= in_array($tag['id'], $selectedTags) ? 'checked' : '' ?>>
              <?= e($tag['name_en']) ?> / <?= e($tag['name_bn']) ?>
            </label>
          <?php endforeach; ?>
          <?php if (empty($allTags)): ?>
            <p style="font-size:13px;color:var(--ink-soft);">No tags yet. <a href="<?= ADMIN_URL ?>/tags.php" style="color:var(--primary);">Create one</a>.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</form>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>

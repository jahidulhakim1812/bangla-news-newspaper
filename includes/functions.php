<?php
/**
 * BanglaNews - Shared Helper Functions
 */
require_once __DIR__ . '/config.php';

session_start();

// ---------- Language handling ----------
function currentLang() {
    if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'bn'])) {
        $_SESSION['lang'] = $_GET['lang'];
    }
    return $_SESSION['lang'] ?? 'bn';
}

function t($en, $bn) {
    return currentLang() === 'en' ? $en : $bn;
}

function field($row, $base) {
    // returns row[base_en] or row[base_bn] depending on current language
    $key = $base . '_' . currentLang();
    return $row[$key] ?? ($row[$base . '_bn'] ?? '');
}

// ---------- String helpers ----------
function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = trim($text, '-');
    $text = strtolower($text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    return $text ?: 'n-a';
}

function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function excerptText($text, $len = 150) {
    $text = strip_tags($text);
    if (mb_strlen($text) <= $len) return $text;
    return mb_substr($text, 0, $len) . '...';
}

function timeAgo($datetime) {
    $time = strtotime($datetime);
    $diff = time() - $time;
    if ($diff < 60) return t('Just now', 'এইমাত্র');
    if ($diff < 3600) {
        $m = floor($diff / 60);
        return t("$m min ago", "$m মিনিট আগে");
    }
    if ($diff < 86400) {
        $h = floor($diff / 3600);
        return t("$h hr ago", "$h ঘণ্টা আগে");
    }
    if ($diff < 2592000) {
        $d = floor($diff / 86400);
        return t("$d day(s) ago", "$d দিন আগে");
    }
    return date('d M, Y', $time);
}

function toBnDigits($str) {
    $en = ['0','1','2','3','4','5','6','7','8','9'];
    $bn = ['০','১','২','৩','৪','৫','৬','৭','৮','৯'];
    return str_replace($en, $bn, $str);
}

function formatViews($n) {
    $n = (int)$n;
    $out = $n >= 1000 ? round($n / 1000, 1) . 'K' : (string)$n;
    return currentLang() === 'bn' ? toBnDigits($out) : $out;
}

// ---------- Settings ----------
function getSetting($key, $default = '') {
    static $cache = null;
    if ($cache === null) {
        $db = getDB();
        $cache = [];
        foreach ($db->query("SELECT setting_key, setting_value FROM site_settings") as $row) {
            $cache[$row['setting_key']] = $row['setting_value'];
        }
    }
    return $cache[$key] ?? $default;
}

// ---------- Categories ----------
function getCategories() {
    static $cats = null;
    if ($cats === null) {
        $db = getDB();
        $cats = $db->query("SELECT * FROM categories WHERE status='active' ORDER BY display_order ASC")->fetchAll();
    }
    return $cats;
}

function getCategoryBySlug($slug) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM categories WHERE slug = ? LIMIT 1");
    $stmt->execute([$slug]);
    return $stmt->fetch();
}

// ---------- News queries ----------
function getBreakingNews($limit = 8) {
    $db = getDB();
    $stmt = $db->prepare("SELECT id, title_en, title_bn, slug FROM news WHERE is_breaking = 1 AND status = 'published' ORDER BY published_at DESC LIMIT ?");
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getFeaturedNews($limit = 5) {
    $db = getDB();
    $stmt = $db->prepare("SELECT n.*, c.name_en AS cat_en, c.name_bn AS cat_bn, c.slug AS cat_slug, c.color AS cat_color
                           FROM news n JOIN categories c ON n.category_id = c.id
                           WHERE n.is_featured = 1 AND n.status = 'published'
                           ORDER BY n.published_at DESC LIMIT ?");
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getTrendingNews($limit = 5) {
    $db = getDB();
    $stmt = $db->prepare("SELECT n.*, c.name_en AS cat_en, c.name_bn AS cat_bn, c.slug AS cat_slug
                           FROM news n JOIN categories c ON n.category_id = c.id
                           WHERE n.status = 'published'
                           ORDER BY n.is_trending DESC, n.views DESC LIMIT ?");
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getLatestNews($limit = 12, $offset = 0, $excludeIds = []) {
    $db = getDB();
    $exclude = '';
    if (!empty($excludeIds)) {
        $ids = implode(',', array_map('intval', $excludeIds));
        $exclude = "AND n.id NOT IN ($ids)";
    }
    $sql = "SELECT n.*, c.name_en AS cat_en, c.name_bn AS cat_bn, c.slug AS cat_slug, c.color AS cat_color
            FROM news n JOIN categories c ON n.category_id = c.id
            WHERE n.status = 'published' $exclude
            ORDER BY n.published_at DESC LIMIT ? OFFSET ?";
    $stmt = $db->prepare($sql);
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->bindValue(2, $offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getNewsByCategory($catId, $limit = 12, $offset = 0) {
    $db = getDB();
    $stmt = $db->prepare("SELECT n.*, c.name_en AS cat_en, c.name_bn AS cat_bn, c.slug AS cat_slug, c.color AS cat_color
                           FROM news n JOIN categories c ON n.category_id = c.id
                           WHERE n.status = 'published' AND n.category_id = ?
                           ORDER BY n.published_at DESC LIMIT ? OFFSET ?");
    $stmt->bindValue(1, $catId, PDO::PARAM_INT);
    $stmt->bindValue(2, $limit, PDO::PARAM_INT);
    $stmt->bindValue(3, $offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function countNewsByCategory($catId) {
    $db = getDB();
    $stmt = $db->prepare("SELECT COUNT(*) FROM news WHERE status='published' AND category_id = ?");
    $stmt->execute([$catId]);
    return (int)$stmt->fetchColumn();
}

function getNewsBySlug($slug) {
    $db = getDB();
    $stmt = $db->prepare("SELECT n.*, c.name_en AS cat_en, c.name_bn AS cat_bn, c.slug AS cat_slug, c.color AS cat_color,
                           a.full_name AS author_name, a.avatar AS author_avatar, a.bio AS author_bio
                           FROM news n
                           JOIN categories c ON n.category_id = c.id
                           JOIN admin_users a ON n.author_id = a.id
                           WHERE n.slug = ? AND n.status = 'published' LIMIT 1");
    $stmt->execute([$slug]);
    return $stmt->fetch();
}

function getRelatedNews($catId, $excludeId, $limit = 4) {
    $db = getDB();
    $stmt = $db->prepare("SELECT n.*, c.slug AS cat_slug FROM news n JOIN categories c ON n.category_id=c.id
                           WHERE n.category_id = ? AND n.id != ? AND n.status='published'
                           ORDER BY n.published_at DESC LIMIT ?");
    $stmt->bindValue(1, $catId, PDO::PARAM_INT);
    $stmt->bindValue(2, $excludeId, PDO::PARAM_INT);
    $stmt->bindValue(3, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function incrementViews($newsId) {
    $db = getDB();
    $stmt = $db->prepare("UPDATE news SET views = views + 1 WHERE id = ?");
    $stmt->execute([$newsId]);

    $stmt2 = $db->prepare("INSERT INTO news_views_log (news_id, view_date, view_count) VALUES (?, CURDATE(), 1)
                            ON DUPLICATE KEY UPDATE view_count = view_count + 1");
    $stmt2->execute([$newsId]);
}

function searchNews($query, $limit = 20) {
    $db = getDB();
    $col = currentLang() === 'en' ? 'ft_search_en' : 'ft_search_bn';
    $titleCol = currentLang() === 'en' ? 'title_en' : 'title_bn';
    $excerptCol = currentLang() === 'en' ? 'excerpt_en' : 'excerpt_bn';
    $contentCol = currentLang() === 'en' ? 'content_en' : 'content_bn';

    $sql = "SELECT n.*, c.name_en AS cat_en, c.name_bn AS cat_bn, c.slug AS cat_slug, c.color AS cat_color
            FROM news n JOIN categories c ON n.category_id = c.id
            WHERE n.status = 'published' AND
            MATCH($titleCol, $excerptCol, $contentCol) AGAINST (? IN NATURAL LANGUAGE MODE)
            LIMIT ?";
    try {
        $stmt = $db->prepare($sql);
        $stmt->bindValue(1, $query);
        $stmt->bindValue(2, $limit, PDO::PARAM_INT);
        $stmt->execute();
        $results = $stmt->fetchAll();
        if (!empty($results)) return $results;
    } catch (Exception $e) {}

    // fallback LIKE search
    $stmt = $db->prepare("SELECT n.*, c.name_en AS cat_en, c.name_bn AS cat_bn, c.slug AS cat_slug, c.color AS cat_color
                           FROM news n JOIN categories c ON n.category_id = c.id
                           WHERE n.status='published' AND ($titleCol LIKE ? OR $excerptCol LIKE ?)
                           ORDER BY n.published_at DESC LIMIT ?");
    $like = "%$query%";
    $stmt->bindValue(1, $like);
    $stmt->bindValue(2, $like);
    $stmt->bindValue(3, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

// ---------- Comments ----------
function getApprovedComments($newsId) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM comments WHERE news_id = ? AND status = 'approved' ORDER BY created_at DESC");
    $stmt->execute([$newsId]);
    return $stmt->fetchAll();
}

function submitComment($newsId, $name, $email, $comment) {
    $db = getDB();
    $stmt = $db->prepare("INSERT INTO comments (news_id, name, email, comment, ip_address, status) VALUES (?, ?, ?, ?, ?, 'pending')");
    return $stmt->execute([$newsId, $name, $email, $comment, $_SERVER['REMOTE_ADDR'] ?? '']);
}

function csrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

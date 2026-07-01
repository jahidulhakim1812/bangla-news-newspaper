<?php
require_once __DIR__ . '/includes/functions.php';

$email = trim($_POST['email'] ?? '');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $db = getDB();
    $stmt = $db->prepare("INSERT INTO newsletter_subscribers (email) VALUES (?) ON DUPLICATE KEY UPDATE status='subscribed'");
    $stmt->execute([$email]);
    $_SESSION['sub_success'] = true;
}
header('Location: ' . SITE_URL . '/index.php#subscribed');
exit;

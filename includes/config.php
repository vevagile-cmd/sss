<?php
/**
 * Uğur Kaya Portfolio - Configuration
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'ugurkaya_web');
define('DB_PASS', 'Batman7272');
define('DB_NAME', 'ugurkaya_web');

// Site Configuration
define('SITE_URL', 'https://ugurkaya.work/');
define('SITE_TITLE', 'Uğur Kaya | Yazılımcı');
define('SITE_DESCRIPTION', 'Dijital deneyimleri kodlayan bir yazılım geliştiricisi');
define('SITE_EMAIL', 'aslanukran@gmail.com');
define('SITE_PHONE', '+90 543 578 23 30');
define('SITE_LOCATION', 'Batman, Türkiye');

// Social Links
define('GITHUB_URL', 'https://github.com/whtacay-ux');
define('LINKEDIN_URL', 'https://linkedin.com/in/ugrkya3');
define('TWITTER_URL', 'https://twitter.com/ugrkya3');
define('INSTAGRAM_URL', 'https://instagram.com/ugrkya3');

// Admin Configuration
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'Batman.7272'); // Düz metin şifre

// Start Session
session_start();

// Database Connection
function getDB() {
    static $db = null;
    if ($db === null) {
        try {
            $db = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        } catch (PDOException $e) {
            die("Veritabanı bağlantı hatası: " . $e->getMessage());
        }
    }
    return $db;
}

// Helper Functions
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header("Location: " . $url);
    exit;
}

function isLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect(SITE_URL . '/admin/login.php');
    }
}

function formatDate($date, $format = 'd.m.Y') {
    return date($format, strtotime($date));
}

function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    return empty($text) ? 'n-a' : $text;
}
?>
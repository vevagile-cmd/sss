<?php
require_once __DIR__ . '/config.php';

// Get current page
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
if ($currentPage == 'index') $currentPage = 'home';

// Get settings from database
try {
    $db = getDB();
    $stmt = $db->query("SELECT setting_key, setting_value FROM settings");
    $settings = [];
    while ($row = $stmt->fetch()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
} catch (Exception $e) {
    $settings = [];
}
?>
<!DOCTYPE html>
<html lang="tr" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo sanitize($settings['site_description'] ?? SITE_DESCRIPTION); ?>">
    <meta name="keywords" content="Uğur Kaya, Yazılımcı, PHP, Laravel, Web Developer">
    <meta name="author" content="Uğur Kaya">
    
    <!-- Open Graph -->
    <meta property="og:title" content="<?php echo sanitize($settings['site_title'] ?? SITE_TITLE); ?>">
    <meta property="og:description" content="<?php echo sanitize($settings['site_description'] ?? SITE_DESCRIPTION); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo SITE_URL; ?>">
    
    <title><?php echo sanitize($settings['site_title'] ?? SITE_TITLE); ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90' fill='%23C7FC77'>{'</text></svg>">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
</head>
<body>
    <!-- Loading Screen -->
    <div id="loading-screen">
        <div class="loading-content">
            <div class="loading-code">{'</div>
            <div class="loading-bar">
                <div class="loading-progress"></div>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="container">
            <a href="<?php echo SITE_URL; ?>" class="logo">
                <span class="logo-bracket">{'</span>
                <span class="logo-text">Uğur Kaya</span>
                <span class="logo-bracket">'}</span>
            </a>
            
            <button class="nav-toggle" id="navToggle" aria-label="Menü">
                <span></span>
                <span></span>
                <span></span>
            </button>
            
            <ul class="nav-menu" id="navMenu">
                <li><a href="<?php echo SITE_URL; ?>" class="nav-link <?php echo $currentPage == 'home' ? 'active' : ''; ?>">Ana Sayfa</a></li>
                <li><a href="<?php echo SITE_URL; ?>/pages/about.php" class="nav-link <?php echo $currentPage == 'about' ? 'active' : ''; ?>">Hakkımda</a></li>
                <li><a href="<?php echo SITE_URL; ?>/pages/portfolio.php" class="nav-link <?php echo $currentPage == 'portfolio' ? 'active' : ''; ?>">Portföy</a></li>
                <li><a href="<?php echo SITE_URL; ?>/pages/blog.php" class="nav-link <?php echo $currentPage == 'blog' ? 'active' : ''; ?>">Blog</a></li>
                <li><a href="<?php echo SITE_URL; ?>/pages/tech-stack.php" class="nav-link <?php echo $currentPage == 'tech-stack' ? 'active' : ''; ?>">Teknolojiler</a></li>
                <li><a href="<?php echo SITE_URL; ?>/pages/contact.php" class="nav-link <?php echo $currentPage == 'contact' ? 'active' : ''; ?>">İletişim</a></li>
            </ul>
            
            <div class="nav-actions">
                <button class="theme-toggle" id="themeToggle" aria-label="Tema Değiştir">
                    <i class="fas fa-sun"></i>
                    <i class="fas fa-moon"></i>
                </button>
            </div>
        </div>
    </nav>
    
    <main class="main-content">

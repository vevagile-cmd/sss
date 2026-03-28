<?php
require_once __DIR__ . '/../includes/config.php';

// Pagination
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$perPage = 6;
$offset = ($page - 1) * $perPage;

// Get filter parameter
$category = $_GET['category'] ?? 'all';

// Get data from database
try {
    $db = getDB();
    
    // Get all categories
    $stmt = $db->query("SELECT DISTINCT category FROM blog_posts WHERE is_published = 1 ORDER BY category");
    $categories = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Build query
    $where = "is_published = 1";
    $params = [];
    
    if ($category !== 'all') {
        $where .= " AND category = ?";
        $params[] = $category;
    }
    
    // Get total count
    $stmt = $db->prepare("SELECT COUNT(*) FROM blog_posts WHERE $where");
    $stmt->execute($params);
    $totalPosts = $stmt->fetchColumn();
    $totalPages = ceil($totalPosts / $perPage);
    
    // Get posts
    $stmt = $db->prepare("SELECT * FROM blog_posts WHERE $where ORDER BY published_at DESC LIMIT ? OFFSET ?");
    $params[] = $perPage;
    $params[] = $offset;
    $stmt->execute($params);
    $posts = $stmt->fetchAll();
    
} catch (Exception $e) {
    $categories = [];
    $posts = [];
    $totalPages = 0;
}

include __DIR__ . '/../includes/header.php';
?>

<!-- Page Header -->
<section class="section" style="padding-top: var(--space-2xl); padding-bottom: var(--space-xl);">
    <div class="container">
        <div class="text-center">
            <span class="section-label">Blog</span>
            <h1 class="section-title" style="font-size: 3rem;">Yazılarım</h1>
            <p class="section-description">Yazılım ve teknoloji üzerine düşüncelerim</p>
        </div>
    </div>
</section>

<!-- Category Filter -->
<section class="section" style="padding-top: 0; padding-bottom: var(--space-xl);">
    <div class="container">
        <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: var(--space-sm);">
            <a href="?category=all" style="padding: var(--space-sm) var(--space-lg); border-radius: var(--radius-full); font-family: var(--font-mono); font-size: 0.85rem; border: 1px solid <?php echo $category === 'all' ? 'var(--accent)' : 'var(--border)'; ?>; background: <?php echo $category === 'all' ? 'var(--accent)' : 'transparent'; ?>; color: <?php echo $category === 'all' ? 'var(--bg-primary)' : 'var(--text-secondary)'; ?>; transition: all 0.3s;">
                Tümü
            </a>
            <?php foreach ($categories as $cat): ?>
            <a href="?category=<?php echo urlencode($cat); ?>" style="padding: var(--space-sm) var(--space-lg); border-radius: var(--radius-full); font-family: var(--font-mono); font-size: 0.85rem; border: 1px solid <?php echo $category === $cat ? 'var(--accent)' : 'var(--border)'; ?>; background: <?php echo $category === $cat ? 'var(--accent)' : 'transparent'; ?>; color: <?php echo $category === $cat ? 'var(--bg-primary)' : 'var(--text-secondary)'; ?>; transition: all 0.3s;">
                <?php echo sanitize($cat); ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Blog Posts -->
<section class="section" style="padding-top: 0;">
    <div class="container">
        <?php if (empty($posts)): ?>
        <div class="text-center" style="padding: var(--space-3xl) 0;">
            <div style="font-size: 4rem; color: var(--border); margin-bottom: var(--space-lg);">
                <i class="fas fa-pen-nib"></i>
            </div>
            <h3 style="margin-bottom: var(--space-md);">Henüz yazı eklenmemiş</h3>
            <p style="color: var(--text-secondary);">Bu kategoride henüz blog yazısı bulunmuyor.</p>
        </div>
        <?php else: ?>
        <div class="grid grid-3">
            <?php foreach ($posts as $post): ?>
            <article class="card">
                <div class="card-image">
                    <img src="<?php echo sanitize($post['featured_image'] ?? 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?w=800&h=400&fit=crop'); ?>" alt="<?php echo sanitize($post['title']); ?>" loading="lazy">
                </div>
                <div class="card-content">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-sm);">
                        <span class="card-category"><?php echo sanitize($post['category']); ?></span>
                        <span style="font-size: 0.75rem; color: var(--text-muted);">
                            <i class="fas fa-calendar-alt" style="margin-right: var(--space-xs);"></i>
                            <?php echo formatDate($post['published_at']); ?>
                        </span>
                    </div>
                    <h3 class="card-title"><?php echo sanitize($post['title']); ?></h3>
                    <p class="card-description"><?php echo sanitize($post['excerpt'] ?? substr($post['content'], 0, 150) . '...'); ?></p>
                    
                    <a href="<?php echo SITE_URL; ?>/pages/blog-post.php?slug=<?php echo $post['slug']; ?>" class="btn btn-outline" style="margin-top: var(--space-md); width: 100%;">
                        <i class="fas fa-book-open"></i>
                        Devamını Oku
                    </a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        
        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div style="display: flex; justify-content: center; gap: var(--space-sm); margin-top: var(--space-3xl);">
            <?php if ($page > 1): ?>
            <a href="?page=<?php echo $page - 1; ?>&category=<?php echo urlencode($category); ?>" class="btn btn-secondary">
                <i class="fas fa-chevron-left"></i>
                Önceki
            </a>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="?page=<?php echo $i; ?>&category=<?php echo urlencode($category); ?>" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: var(--radius-md); font-family: var(--font-mono); border: 1px solid <?php echo $i === $page ? 'var(--accent)' : 'var(--border)'; ?>; background: <?php echo $i === $page ? 'var(--accent)' : 'transparent'; ?>; color: <?php echo $i === $page ? 'var(--bg-primary)' : 'var(--text-secondary)'; ?>; transition: all 0.3s;">
                <?php echo $i; ?>
            </a>
            <?php endfor; ?>
            
            <?php if ($page < $totalPages): ?>
            <a href="?page=<?php echo $page + 1; ?>&category=<?php echo urlencode($category); ?>" class="btn btn-secondary">
                Sonraki
                <i class="fas fa-chevron-right"></i>
            </a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>

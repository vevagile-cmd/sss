<?php
require_once __DIR__ . '/../includes/config.php';

// Get filter parameter
$filter = $_GET['filter'] ?? 'all';

// Get data from database
try {
    $db = getDB();
    
    // Get all categories
    $stmt = $db->query("SELECT DISTINCT category FROM projects WHERE is_active = 1 ORDER BY category");
    $categories = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Get projects
    if ($filter !== 'all') {
        $stmt = $db->prepare("SELECT * FROM projects WHERE category = ? AND is_active = 1 ORDER BY sort_order, created_at DESC");
        $stmt->execute([$filter]);
    } else {
        $stmt = $db->query("SELECT * FROM projects WHERE is_active = 1 ORDER BY sort_order, created_at DESC");
    }
    $projects = $stmt->fetchAll();
    
} catch (Exception $e) {
    $categories = [];
    $projects = [];
}

include __DIR__ . '/../includes/header.php';
?>

<!-- Page Header -->
<section class="section" style="padding-top: var(--space-2xl); padding-bottom: var(--space-xl);">
    <div class="container">
        <div class="text-center">
            <span class="section-label">Portföy</span>
            <h1 class="section-title" style="font-size: 3rem;">Projelerim</h1>
            <p class="section-description">Gerçekleştirdiğim projelerden örnekler</p>
        </div>
    </div>
</section>

<!-- Filter -->
<section class="section" style="padding-top: 0; padding-bottom: var(--space-xl);">
    <div class="container">
        <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: var(--space-sm);">
            <a href="?filter=all" class="filter-btn <?php echo $filter === 'all' ? 'active' : ''; ?>" style="padding: var(--space-sm) var(--space-lg); border-radius: var(--radius-full); font-family: var(--font-mono); font-size: 0.85rem; border: 1px solid <?php echo $filter === 'all' ? 'var(--accent)' : 'var(--border)'; ?>; background: <?php echo $filter === 'all' ? 'var(--accent)' : 'transparent'; ?>; color: <?php echo $filter === 'all' ? 'var(--bg-primary)' : 'var(--text-secondary)'; ?>; transition: all 0.3s;">
                Tümü
            </a>
            <?php foreach ($categories as $category): ?>
            <a href="?filter=<?php echo urlencode($category); ?>" class="filter-btn <?php echo $filter === $category ? 'active' : ''; ?>" style="padding: var(--space-sm) var(--space-lg); border-radius: var(--radius-full); font-family: var(--font-mono); font-size: 0.85rem; border: 1px solid <?php echo $filter === $category ? 'var(--accent)' : 'var(--border)'; ?>; background: <?php echo $filter === $category ? 'var(--accent)' : 'transparent'; ?>; color: <?php echo $filter === $category ? 'var(--bg-primary)' : 'var(--text-secondary)'; ?>; transition: all 0.3s;">
                <?php echo sanitize($category); ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Projects Grid -->
<section class="section" style="padding-top: 0;">
    <div class="container">
        <?php if (empty($projects)): ?>
        <div class="text-center" style="padding: var(--space-3xl) 0;">
            <div style="font-size: 4rem; color: var(--border); margin-bottom: var(--space-lg);">
                <i class="fas fa-folder-open"></i>
            </div>
            <h3 style="margin-bottom: var(--space-md);">Henüz proje eklenmemiş</h3>
            <p style="color: var(--text-secondary);">Bu kategoride henüz proje bulunmuyor.</p>
        </div>
        <?php else: ?>
        <div class="grid grid-3">
            <?php foreach ($projects as $project): ?>
            <article class="card portfolio-item" data-category="<?php echo sanitize($project['category']); ?>">
                <div class="card-image">
                    <img src="<?php echo sanitize($project['image']); ?>" alt="<?php echo sanitize($project['title']); ?>" loading="lazy">
                    <div class="card-overlay" style="position: absolute; inset: 0; background: rgba(0,0,0,0.7); display: flex; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.3s;">
                        <a href="<?php echo SITE_URL; ?>/pages/project.php?slug=<?php echo $project['slug']; ?>" class="btn btn-primary" style="transform: translateY(20px); transition: transform 0.3s;">
                            <i class="fas fa-eye"></i>
                            Detayları Gör
                        </a>
                    </div>
                </div>
                <div class="card-content">
                    <span class="card-category"><?php echo sanitize($project['category']); ?></span>
                    <h3 class="card-title"><?php echo sanitize($project['title']); ?></h3>
                    <p class="card-description"><?php echo sanitize($project['description']); ?></p>
                    
                    <?php if ($project['technologies']): ?>
                    <div class="card-tags">
                        <?php foreach (array_slice(explode(',', $project['technologies']), 0, 4) as $tech): ?>
                        <span class="card-tag"><?php echo sanitize(trim($tech)); ?></span>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    
                    <div style="display: flex; gap: var(--space-sm); margin-top: var(--space-md);">
                        <?php if ($project['demo_url']): ?>
                        <a href="<?php echo sanitize($project['demo_url']); ?>" target="_blank" class="btn btn-primary" style="flex: 1; padding: var(--space-sm);">
                            <i class="fas fa-external-link-alt"></i>
                            Demo
                        </a>
                        <?php endif; ?>
                        <?php if ($project['github_url']): ?>
                        <a href="<?php echo sanitize($project['github_url']); ?>" target="_blank" class="btn btn-secondary" style="flex: 1; padding: var(--space-sm);">
                            <i class="fab fa-github"></i>
                            Kod
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<style>
.portfolio-item:hover .card-overlay {
    opacity: 1 !important;
}
.portfolio-item:hover .card-overlay .btn {
    transform: translateY(0) !important;
}
</style>

<?php include __DIR__ . '/../includes/footer.php'; ?>

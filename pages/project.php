<?php
require_once __DIR__ . '/../includes/config.php';

// Get project slug
$slug = $_GET['slug'] ?? '';

if (empty($slug)) {
    redirect(SITE_URL . '/pages/portfolio.php');
}

// Get project from database
try {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM projects WHERE slug = ? AND is_active = 1");
    $stmt->execute([$slug]);
    $project = $stmt->fetch();
    
    if (!$project) {
        redirect(SITE_URL . '/pages/portfolio.php');
    }
    
    // Get related projects
    $stmt = $db->prepare("SELECT * FROM projects WHERE category = ? AND id != ? AND is_active = 1 ORDER BY RAND() LIMIT 3");
    $stmt->execute([$project['category'], $project['id']]);
    $relatedProjects = $stmt->fetchAll();
    
} catch (Exception $e) {
    redirect(SITE_URL . '/pages/portfolio.php');
}

include __DIR__ . '/../includes/header.php';
?>

<!-- Project Header -->
<section class="section" style="padding-top: var(--space-2xl); padding-bottom: var(--space-xl);">
    <div class="container">
        <div style="margin-bottom: var(--space-lg);">
            <a href="<?php echo SITE_URL; ?>/pages/portfolio.php" style="color: var(--text-muted); display: inline-flex; align-items: center; gap: var(--space-sm); transition: color 0.3s;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--text-muted)'">
                <i class="fas fa-arrow-left"></i>
                Portföye Dön
            </a>
        </div>
        
        <span class="card-category" style="display: inline-block; margin-bottom: var(--space-md);"><?php echo sanitize($project['category']); ?></span>
        <h1 style="font-size: clamp(2rem, 5vw, 3rem); margin-bottom: var(--space-lg);"><?php echo sanitize($project['title']); ?></h1>
        
        <p style="color: var(--text-secondary); font-size: 1.1rem; max-width: 800px; line-height: 1.8;">
            <?php echo sanitize($project['description']); ?>
        </p>
    </div>
</section>

<!-- Project Image -->
<section class="section" style="padding-top: 0; padding-bottom: var(--space-xl);">
    <div class="container">
        <div class="card" style="overflow: hidden;">
            <img src="<?php echo sanitize($project['image']); ?>" alt="<?php echo sanitize($project['title']); ?>" style="width: 100%; aspect-ratio: 21/9; object-fit: cover;">
        </div>
    </div>
</section>

<!-- Project Content -->
<section class="section" style="padding-top: 0;">
    <div class="container">
        <div class="grid grid-2" style="gap: var(--space-3xl);">
            <!-- Left Column - Content -->
            <div>
                <h2 style="font-size: 1.5rem; margin-bottom: var(--space-lg);">Proje Hakkında</h2>
                <div style="color: var(--text-secondary); line-height: 1.9;">
                    <?php echo nl2br(sanitize($project['full_description'] ?? $project['description'])); ?>
                </div>
                
                <?php if ($project['video_url']): ?>
                <h2 style="font-size: 1.5rem; margin: var(--space-xl) 0 var(--space-lg);">Video Tanıtım</h2>
                <div class="card" style="overflow: hidden; aspect-ratio: 16/9;">
                    <iframe src="<?php echo sanitize($project['video_url']); ?>" style="width: 100%; height: 100%; border: none;" allowfullscreen></iframe>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Right Column - Details -->
            <div>
                <div class="card" style="padding: var(--space-xl); margin-bottom: var(--space-xl);">
                    <h3 style="font-size: 1.1rem; margin-bottom: var(--space-lg);">Proje Detayları</h3>
                    
                    <?php if ($project['technologies']): ?>
                    <div style="margin-bottom: var(--space-lg);">
                        <div style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: var(--space-sm);">Teknolojiler</div>
                        <div style="display: flex; flex-wrap: wrap; gap: var(--space-sm);">
                            <?php foreach (explode(',', $project['technologies']) as $tech): ?>
                            <span style="padding: var(--space-xs) var(--space-sm); background: rgba(199, 252, 119, 0.1); color: var(--accent); border-radius: var(--radius-sm); font-family: var(--font-mono); font-size: 0.8rem;"><?php echo sanitize(trim($tech)); ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <div style="margin-bottom: var(--space-lg);">
                        <div style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: var(--space-sm);">Kategori</div>
                        <div style="font-weight: 500;"><?php echo sanitize($project['category']); ?></div>
                    </div>
                    
                    <div style="margin-bottom: var(--space-lg);">
                        <div style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: var(--space-sm);">Tarih</div>
                        <div style="font-weight: 500;"><?php echo formatDate($project['created_at']); ?></div>
                    </div>
                    
                    <div style="display: flex; flex-direction: column; gap: var(--space-md);">
                        <?php if ($project['demo_url']): ?>
                        <a href="<?php echo sanitize($project['demo_url']); ?>" target="_blank" class="btn btn-primary">
                            <i class="fas fa-external-link-alt"></i>
                            Canlı Demo
                        </a>
                        <?php endif; ?>
                        
                        <?php if ($project['github_url']): ?>
                        <a href="<?php echo sanitize($project['github_url']); ?>" target="_blank" class="btn btn-secondary">
                            <i class="fab fa-github"></i>
                            Kaynak Kodu
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Share -->
                <div class="card" style="padding: var(--space-xl);">
                    <h3 style="font-size: 1.1rem; margin-bottom: var(--space-lg);">Paylaş</h3>
                    <div style="display: flex; gap: var(--space-md);">
                        <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(SITE_URL . '/pages/project.php?slug=' . $project['slug']); ?>&text=<?php echo urlencode($project['title']); ?>" target="_blank" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; background: var(--bg-tertiary); border: 1px solid var(--border); border-radius: var(--radius-md); color: var(--text-secondary); transition: all 0.3s;" onmouseover="this.style.borderColor='var(--accent)'; this.style.color='var(--accent)'" onmouseout="this.style.borderColor='var(--border)'; this.style.color='var(--text-secondary)'">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://www.linkedin.com/shareArticle?url=<?php echo urlencode(SITE_URL . '/pages/project.php?slug=' . $project['slug']); ?>" target="_blank" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; background: var(--bg-tertiary); border: 1px solid var(--border); border-radius: var(--radius-md); color: var(--text-secondary); transition: all 0.3s;" onmouseover="this.style.borderColor='var(--accent)'; this.style.color='var(--accent)'" onmouseout="this.style.borderColor='var(--border)'; this.style.color='var(--text-secondary)'">
                            <i class="fab fa-linkedin"></i>
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(SITE_URL . '/pages/project.php?slug=' . $project['slug']); ?>" target="_blank" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; background: var(--bg-tertiary); border: 1px solid var(--border); border-radius: var(--radius-md); color: var(--text-secondary); transition: all 0.3s;" onmouseover="this.style.borderColor='var(--accent)'; this.style.color='var(--accent)'" onmouseout="this.style.borderColor='var(--border)'; this.style.color='var(--text-secondary)'">
                            <i class="fab fa-facebook"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Projects -->
<?php if (!empty($relatedProjects)): ?>
<section class="section" style="background: var(--bg-secondary);">
    <div class="container">
        <h2 style="font-size: 1.75rem; margin-bottom: var(--space-xl);">Benzer Projeler</h2>
        
        <div class="grid grid-3">
            <?php foreach ($relatedProjects as $related): ?>
            <article class="card">
                <div class="card-image">
                    <img src="<?php echo sanitize($related['image']); ?>" alt="<?php echo sanitize($related['title']); ?>" loading="lazy">
                </div>
                <div class="card-content">
                    <span class="card-category"><?php echo sanitize($related['category']); ?></span>
                    <h3 class="card-title"><?php echo sanitize($related['title']); ?></h3>
                    <a href="<?php echo SITE_URL; ?>/pages/project.php?slug=<?php echo $related['slug']; ?>" class="btn btn-outline" style="margin-top: var(--space-md); width: 100%;">
                        <i class="fas fa-eye"></i>
                        İncele
                    </a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>

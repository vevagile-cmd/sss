<?php
require_once __DIR__ . '/../includes/config.php';

// Get post slug
$slug = $_GET['slug'] ?? '';

if (empty($slug)) {
    redirect(SITE_URL . '/pages/blog.php');
}

// Get post from database
try {
    $db = getDB();
    
    // Update view count
    $stmt = $db->prepare("UPDATE blog_posts SET view_count = view_count + 1 WHERE slug = ?");
    $stmt->execute([$slug]);
    
    // Get post
    $stmt = $db->prepare("SELECT * FROM blog_posts WHERE slug = ? AND is_published = 1");
    $stmt->execute([$slug]);
    $post = $stmt->fetch();
    
    if (!$post) {
        redirect(SITE_URL . '/pages/blog.php');
    }
    
    // Get related posts
    $stmt = $db->prepare("SELECT * FROM blog_posts WHERE category = ? AND id != ? AND is_published = 1 ORDER BY published_at DESC LIMIT 3");
    $stmt->execute([$post['category'], $post['id']]);
    $relatedPosts = $stmt->fetchAll();
    
} catch (Exception $e) {
    redirect(SITE_URL . '/pages/blog.php');
}

include __DIR__ . '/../includes/header.php';
?>

<!-- Post Header -->
<section class="section" style="padding-top: var(--space-2xl); padding-bottom: var(--space-xl);">
    <div class="container">
        <div style="margin-bottom: var(--space-lg);">
            <a href="<?php echo SITE_URL; ?>/pages/blog.php" style="color: var(--text-muted); display: inline-flex; align-items: center; gap: var(--space-sm); transition: color 0.3s;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--text-muted)'">
                <i class="fas fa-arrow-left"></i>
                Bloga Dön
            </a>
        </div>
        
        <div style="display: flex; gap: var(--space-md); margin-bottom: var(--space-md); flex-wrap: wrap;">
            <span class="card-category"><?php echo sanitize($post['category']); ?></span>
            <span style="color: var(--text-muted); font-size: 0.85rem;">
                <i class="fas fa-calendar-alt" style="margin-right: var(--space-xs);"></i>
                <?php echo formatDate($post['published_at']); ?>
            </span>
            <span style="color: var(--text-muted); font-size: 0.85rem;">
                <i class="fas fa-eye" style="margin-right: var(--space-xs);"></i>
                <?php echo number_format($post['view_count']); ?> görüntüleme
            </span>
        </div>
        
        <h1 style="font-size: clamp(2rem, 5vw, 3rem); margin-bottom: var(--space-lg); max-width: 900px;"><?php echo sanitize($post['title']); ?></h1>
        
        <?php if ($post['excerpt']): ?>
        <p style="color: var(--text-secondary); font-size: 1.1rem; max-width: 800px; line-height: 1.8;">
            <?php echo sanitize($post['excerpt']); ?>
        </p>
        <?php endif; ?>
    </div>
</section>

<!-- Featured Image -->
<section class="section" style="padding-top: 0; padding-bottom: var(--space-xl);">
    <div class="container">
        <div class="card" style="overflow: hidden;">
            <img src="<?php echo sanitize($post['featured_image'] ?? 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?w=1200&h=600&fit=crop'); ?>" alt="<?php echo sanitize($post['title']); ?>" style="width: 100%; aspect-ratio: 21/9; object-fit: cover;">
        </div>
    </div>
</section>

<!-- Post Content -->
<section class="section" style="padding-top: 0;">
    <div class="container">
        <div class="grid grid-2" style="gap: var(--space-3xl);">
            <!-- Left Column - Content -->
            <div style="grid-column: span 1;">
                <div class="blog-content" style="color: var(--text-secondary); line-height: 1.9; font-size: 1.05rem;">
                    <?php echo $post['content']; ?>
                </div>
                
                <?php if ($post['tags']): ?>
                <div style="margin-top: var(--space-xl); padding-top: var(--space-xl); border-top: 1px solid var(--border);">
                    <div style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: var(--space-sm);">Etiketler</div>
                    <div style="display: flex; flex-wrap: wrap; gap: var(--space-sm);">
                        <?php foreach (explode(',', $post['tags']) as $tag): ?>
                        <span style="padding: var(--space-xs) var(--space-sm); background: var(--bg-tertiary); border-radius: var(--radius-sm); font-size: 0.8rem; color: var(--text-muted);">#<?php echo sanitize(trim($tag)); ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Share -->
                <div style="margin-top: var(--space-xl);">
                    <div style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: var(--space-sm);">Paylaş</div>
                    <div style="display: flex; gap: var(--space-md);">
                        <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(SITE_URL . '/pages/blog-post.php?slug=' . $post['slug']); ?>&text=<?php echo urlencode($post['title']); ?>" target="_blank" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; background: var(--bg-tertiary); border: 1px solid var(--border); border-radius: var(--radius-md); color: var(--text-secondary); transition: all 0.3s;" onmouseover="this.style.borderColor='var(--accent)'; this.style.color='var(--accent)'" onmouseout="this.style.borderColor='var(--border)'; this.style.color='var(--text-secondary)'">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://www.linkedin.com/shareArticle?url=<?php echo urlencode(SITE_URL . '/pages/blog-post.php?slug=' . $post['slug']); ?>" target="_blank" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; background: var(--bg-tertiary); border: 1px solid var(--border); border-radius: var(--radius-md); color: var(--text-secondary); transition: all 0.3s;" onmouseover="this.style.borderColor='var(--accent)'; this.style.color='var(--accent)'" onmouseout="this.style.borderColor='var(--border)'; this.style.color='var(--text-secondary)'">
                            <i class="fab fa-linkedin"></i>
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(SITE_URL . '/pages/blog-post.php?slug=' . $post['slug']); ?>" target="_blank" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; background: var(--bg-tertiary); border: 1px solid var(--border); border-radius: var(--radius-md); color: var(--text-secondary); transition: all 0.3s;" onmouseover="this.style.borderColor='var(--accent)'; this.style.color='var(--accent)'" onmouseout="this.style.borderColor='var(--border)'; this.style.color='var(--text-secondary)'">
                            <i class="fab fa-facebook"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Right Column - Sidebar -->
            <div>
                <!-- Author -->
                <div class="card" style="padding: var(--space-xl); margin-bottom: var(--space-xl);">
                    <h3 style="font-size: 1rem; margin-bottom: var(--space-lg);">Yazar</h3>
                    <div style="display: flex; align-items: center; gap: var(--space-md);">
                        <div style="width: 60px; height: 60px; background: var(--accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--bg-primary); font-weight: 600; font-size: 1.25rem;">
                            U
                        </div>
                        <div>
                            <div style="font-weight: 600;">Uğur Kaya</div>
                            <div style="font-size: 0.85rem; color: var(--text-muted);">Full Stack Developer</div>
                        </div>
                    </div>
                    <p style="color: var(--text-secondary); font-size: 0.9rem; margin-top: var(--space-md); line-height: 1.7;">
                        Yazılım geliştirme tutkusuyla projeler üreten bir geliştirici.
                    </p>
                </div>
                
                <!-- Newsletter -->
                <div class="card" style="padding: var(--space-xl); background: linear-gradient(135deg, var(--bg-tertiary), var(--bg-card));">
                    <h3 style="font-size: 1rem; margin-bottom: var(--space-sm);">Bültene Abone Ol</h3>
                    <p style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: var(--space-lg);">Yeni yazılardan haberdar olmak için abone olun.</p>
                    <form action="<?php echo SITE_URL; ?>/pages/subscribe.php" method="POST">
                        <div style="display: flex; flex-direction: column; gap: var(--space-md);">
                            <input type="email" name="email" placeholder="E-posta adresiniz" required style="padding: var(--space-md); background: var(--bg-primary); border: 1px solid var(--border); border-radius: var(--radius-md); color: var(--text-primary);">
                            <button type="submit" class="btn btn-primary" style="width: 100%;">
                                <i class="fas fa-paper-plane"></i>
                                Abone Ol
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Posts -->
<?php if (!empty($relatedPosts)): ?>
<section class="section" style="background: var(--bg-secondary);">
    <div class="container">
        <h2 style="font-size: 1.75rem; margin-bottom: var(--space-xl);">Benzer Yazılar</h2>
        
        <div class="grid grid-3">
            <?php foreach ($relatedPosts as $related): ?>
            <article class="card">
                <div class="card-image">
                    <img src="<?php echo sanitize($related['featured_image'] ?? 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?w=800&h=400&fit=crop'); ?>" alt="<?php echo sanitize($related['title']); ?>" loading="lazy">
                </div>
                <div class="card-content">
                    <span class="card-category"><?php echo sanitize($related['category']); ?></span>
                    <h3 class="card-title"><?php echo sanitize($related['title']); ?></h3>
                    <a href="<?php echo SITE_URL; ?>/pages/blog-post.php?slug=<?php echo $related['slug']; ?>" class="btn btn-outline" style="margin-top: var(--space-md); width: 100%;">
                        <i class="fas fa-book-open"></i>
                        Oku
                    </a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<style>
.blog-content h2 {
    font-size: 1.5rem;
    color: var(--text-primary);
    margin: var(--space-xl) 0 var(--space-md);
}
.blog-content h3 {
    font-size: 1.25rem;
    color: var(--text-primary);
    margin: var(--space-lg) 0 var(--space-sm);
}
.blog-content p {
    margin-bottom: var(--space-md);
}
.blog-content code {
    background: var(--bg-tertiary);
    padding: var(--space-xs) var(--space-sm);
    border-radius: var(--radius-sm);
    font-family: var(--font-mono);
    font-size: 0.9em;
}
.blog-content pre {
    background: var(--bg-tertiary);
    padding: var(--space-lg);
    border-radius: var(--radius-md);
    overflow-x: auto;
    margin: var(--space-lg) 0;
}
.blog-content pre code {
    background: none;
    padding: 0;
}
.blog-content ul, .blog-content ol {
    margin: var(--space-md) 0;
    padding-left: var(--space-xl);
}
.blog-content li {
    margin-bottom: var(--space-sm);
}
.blog-content blockquote {
    border-left: 3px solid var(--accent);
    padding-left: var(--space-lg);
    margin: var(--space-lg) 0;
    font-style: italic;
}
</style>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<?php
require_once __DIR__ . '/../includes/config.php';

// Get skills from database
try {
    $db = getDB();
    $stmt = $db->query("SELECT * FROM skills WHERE is_active = 1 ORDER BY category, sort_order");
    $skills = $stmt->fetchAll();
    
    // Group skills by category
    $skillsByCategory = [];
    foreach ($skills as $skill) {
        $skillsByCategory[$skill['category']][] = $skill;
    }
    
} catch (Exception $e) {
    $skillsByCategory = [];
}

include __DIR__ . '/../includes/header.php';
?>

<!-- Page Header -->
<section class="section" style="padding-top: var(--space-2xl); padding-bottom: var(--space-xl);">
    <div class="container">
        <div class="text-center">
            <span class="section-label">Teknolojiler</span>
            <h1 class="section-title" style="font-size: 3rem;">Tech Stack</h1>
            <p class="section-description">Kullandığım teknolojiler ve araçlar</p>
        </div>
    </div>
</section>

<!-- Tech Stack Content -->
<section class="section" style="padding-top: 0;">
    <div class="container">
        <?php foreach ($skillsByCategory as $category => $categorySkills): ?>
        <div style="margin-bottom: var(--space-3xl);">
            <h2 style="font-size: 1.5rem; margin-bottom: var(--space-xl); display: flex; align-items: center; gap: var(--space-md);">
                <span style="width: 40px; height: 40px; background: rgba(199, 252, 119, 0.1); border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; color: var(--accent);">
                    <?php if ($category === 'Backend'): ?>
                    <i class="fas fa-server"></i>
                    <?php elseif ($category === 'Frontend'): ?>
                    <i class="fas fa-desktop"></i>
                    <?php elseif ($category === 'Tools'): ?>
                    <i class="fas fa-tools"></i>
                    <?php else: ?>
                    <i class="fas fa-code"></i>
                    <?php endif; ?>
                </span>
                <?php echo sanitize($category); ?>
            </h2>
            
            <div class="grid grid-2" style="gap: var(--space-lg);">
                <?php foreach ($categorySkills as $skill): ?>
                <div class="card" style="padding: var(--space-lg);">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-md);">
                        <div style="display: flex; align-items: center; gap: var(--space-md);">
                            <div style="width: 45px; height: 45px; background: var(--bg-tertiary); border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; font-family: var(--font-mono); font-weight: 600; color: var(--accent);">
                                <?php echo strtoupper(substr($skill['name'], 0, 2)); ?>
                            </div>
                            <div>
                                <div style="font-weight: 600;"><?php echo sanitize($skill['name']); ?></div>
                                <div style="font-size: 0.8rem; color: var(--text-muted);"><?php echo sanitize($category); ?></div>
                            </div>
                        </div>
                        <div style="font-family: var(--font-mono); font-size: 0.9rem; color: var(--accent);">
                            %<?php echo $skill['level']; ?>
                        </div>
                    </div>
                    <div class="skill-progress">
                        <div class="skill-progress-bar" data-width="<?php echo $skill['level']; ?>"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>
        
        <!-- Additional Info -->
        <div class="card" style="padding: var(--space-xl); margin-top: var(--space-2xl); background: linear-gradient(135deg, var(--bg-tertiary), var(--bg-card));">
            <h2 style="font-size: 1.5rem; margin-bottom: var(--space-lg);">
                <i class="fas fa-lightbulb" style="color: var(--accent); margin-right: var(--space-sm);"></i>
                Neden Bu Teknolojiler?
            </h2>
            <div style="color: var(--text-secondary); line-height: 1.9;">
                <p style="margin-bottom: var(--space-md);">
                    Her projede en uygun teknolojiyi seçmeye özen gösteriyorum. Backend tarafında PHP ve Laravel ekosisteminde uzmanlaşmış olup, modern JavaScript framework'leri ile de projeler geliştiriyorum.
                </p>
                <p style="margin-bottom: var(--space-md);">
                    Veritabanı tasarımında MySQL tercih ederken, daha karmaşık yapılar için MongoDB gibi NoSQL çözümlerini de değerlendiriyorum. Docker ve CI/CD araçları ile deployment süreçlerini otomatize ediyorum.
                </p>
                <p>
                    Sürekli öğrenmeye ve yeni teknolojileri takip etmeye inanıyorum. Her projede temiz kod, performans ve kullanıcı deneyimini ön planda tutuyorum.
                </p>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<?php
require_once __DIR__ . '/../includes/config.php';

// Get data from database
try {
    $db = getDB();
    
    // Get experience
    $stmt = $db->query("SELECT * FROM experiences WHERE is_active = 1 ORDER BY is_current DESC, end_date DESC, start_date DESC");
    $experiences = $stmt->fetchAll();
    
    // Get settings
    $stmt = $db->query("SELECT * FROM settings");
    $settings = [];
    while ($row = $stmt->fetch()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
    
} catch (Exception $e) {
    $experiences = [];
    $settings = [];
}

include __DIR__ . '/../includes/header.php';
?>

<!-- Page Header -->
<section class="section" style="padding-top: var(--space-2xl); padding-bottom: var(--space-xl);">
    <div class="container">
        <div class="text-center">
            <span class="section-label">Hakkımda</span>
            <h1 class="section-title" style="font-size: 3rem;">Beni Tanıyın</h1>
            <p class="section-description">Daha yakından tanımak için bilgilerim</p>
        </div>
    </div>
</section>

<!-- About Content -->
<section class="section" style="padding-top: 0;">
    <div class="container">
        <div class="grid grid-2" style="gap: var(--space-3xl); align-items: start;">
            <!-- Left Column -->
            <div>
                <div class="card" style="padding: var(--space-xl); margin-bottom: var(--space-xl);">
                    <div style="aspect-ratio: 1; background: linear-gradient(135deg, var(--bg-tertiary), var(--bg-card)); display: flex; align-items: center; justify-content: center; border-radius: var(--radius-lg); margin-bottom: var(--space-xl);">
                        <div style="font-size: 10rem; color: var(--accent); opacity: 0.3;">{/'}</div>
                    </div>
                    
                    <div style="text-align: center;">
                        <h2 style="font-size: 1.75rem; margin-bottom: var(--space-sm);">Uğur Kaya</h2>
                        <p style="color: var(--accent); font-family: var(--font-mono); margin-bottom: var(--space-lg);">Full Stack Developer</p>
                        
                        <div style="display: flex; justify-content: center; gap: var(--space-md);">
                            <a href="<?php echo GITHUB_URL; ?>" target="_blank" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; background: var(--bg-tertiary); border: 1px solid var(--border); border-radius: var(--radius-md); color: var(--text-secondary); transition: all 0.3s;" onmouseover="this.style.borderColor='var(--accent)'; this.style.color='var(--accent)'" onmouseout="this.style.borderColor='var(--border)'; this.style.color='var(--text-secondary)'">
                                <i class="fab fa-github"></i>
                            </a>
                            <a href="<?php echo LINKEDIN_URL; ?>" target="_blank" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; background: var(--bg-tertiary); border: 1px solid var(--border); border-radius: var(--radius-md); color: var(--text-secondary); transition: all 0.3s;" onmouseover="this.style.borderColor='var(--accent)'; this.style.color='var(--accent)'" onmouseout="this.style.borderColor='var(--border)'; this.style.color='var(--text-secondary)'">
                                <i class="fab fa-linkedin"></i>
                            </a>
                            <a href="<?php echo TWITTER_URL; ?>" target="_blank" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; background: var(--bg-tertiary); border: 1px solid var(--border); border-radius: var(--radius-md); color: var(--text-secondary); transition: all 0.3s;" onmouseover="this.style.borderColor='var(--accent)'; this.style.color='var(--accent)'" onmouseout="this.style.borderColor='var(--border)'; this.style.color='var(--text-secondary)'">
                                <i class="fab fa-twitter"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Stats -->
                <div class="grid grid-2" style="gap: var(--space-md);">
                    <div class="card" style="padding: var(--space-lg); text-align: center;">
                        <div style="font-size: 2.5rem; font-weight: 700; color: var(--accent); margin-bottom: var(--space-xs);" data-counter="5">0</div>
                        <div style="color: var(--text-secondary); font-size: 0.9rem;">Yıllık Deneyim</div>
                    </div>
                    <div class="card" style="padding: var(--space-lg); text-align: center;">
                        <div style="font-size: 2.5rem; font-weight: 700; color: var(--accent); margin-bottom: var(--space-xs);" data-counter="50">0</div>
                        <div style="color: var(--text-secondary); font-size: 0.9rem;">Tamamlanan Proje</div>
                    </div>
                    <div class="card" style="padding: var(--space-lg); text-align: center;">
                        <div style="font-size: 2.5rem; font-weight: 700; color: var(--accent); margin-bottom: var(--space-xs);" data-counter="30">0</div>
                        <div style="color: var(--text-secondary); font-size: 0.9rem;">Mutlu Müşteri</div>
                    </div>
                    <div class="card" style="padding: var(--space-lg); text-align: center;">
                        <div style="font-size: 2.5rem; font-weight: 700; color: var(--accent); margin-bottom: var(--space-xs);" data-counter="100">0</div>
                        <div style="color: var(--text-secondary); font-size: 0.9rem;">Kahve Fincanı</div>
                    </div>
                </div>
            </div>
            
            <!-- Right Column -->
            <div>
                <h2 style="font-size: 2rem; margin-bottom: var(--space-lg);">Hikayem</h2>
                
                <div style="color: var(--text-secondary); line-height: 1.9; margin-bottom: var(--space-xl);">
                    <?php echo nl2br(sanitize($settings['about_detailed'] ?? 'PHP ve Laravel ekosisteminde uzmanlaşmış bir yazılım geliştiricisiyim. Modern web teknolojileri ile projeler geliştiriyorum.')); ?>
                </div>
                
                <h3 style="font-size: 1.25rem; margin-bottom: var(--space-lg);">
                    <i class="fas fa-briefcase" style="color: var(--accent); margin-right: var(--space-sm);"></i>
                    Deneyim
                </h3>
                
                <div style="position: relative; padding-left: 30px;">
                    <div style="position: absolute; left: 8px; top: 0; bottom: 0; width: 2px; background: var(--border);"></div>
                    
                    <?php foreach ($experiences as $exp): ?>
                    <div style="position: relative; margin-bottom: var(--space-xl);">
                        <div style="position: absolute; left: -26px; top: 5px; width: 16px; height: 16px; background: var(--accent); border-radius: 50%; border: 3px solid var(--bg-primary);"></div>
                        
                        <div class="card" style="padding: var(--space-lg);">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: var(--space-sm); flex-wrap: wrap; gap: var(--space-sm);">
                                <h4 style="font-size: 1.1rem;"><?php echo sanitize($exp['title']); ?></h4>
                                <?php if ($exp['is_current']): ?>
                                <span style="padding: var(--space-xs) var(--space-sm); background: rgba(199, 252, 119, 0.1); color: var(--accent); border-radius: var(--radius-sm); font-size: 0.75rem; font-family: var(--font-mono);">Devam Ediyor</span>
                                <?php endif; ?>
                            </div>
                            
                            <div style="color: var(--accent); font-family: var(--font-mono); font-size: 0.9rem; margin-bottom: var(--space-sm);">
                                <?php echo sanitize($exp['company']); ?>
                            </div>
                            
                            <div style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: var(--space-md);">
                                <i class="fas fa-calendar-alt" style="margin-right: var(--space-xs);"></i>
                                <?php echo formatDate($exp['start_date'], 'm/Y'); ?> - 
                                <?php echo $exp['is_current'] ? 'Devam Ediyor' : formatDate($exp['end_date'], 'm/Y'); ?>
                                <?php if ($exp['location']): ?>
                                <span style="margin-left: var(--space-md);">
                                    <i class="fas fa-map-marker-alt" style="margin-right: var(--space-xs);"></i>
                                    <?php echo sanitize($exp['location']); ?>
                                </span>
                                <?php endif; ?>
                            </div>
                            
                            <p style="color: var(--text-secondary); font-size: 0.9rem; line-height: 1.7;">
                                <?php echo sanitize($exp['description']); ?>
                            </p>
                            
                            <?php if ($exp['technologies']): ?>
                            <div style="margin-top: var(--space-md); display: flex; flex-wrap: wrap; gap: var(--space-sm);">
                                <?php foreach (explode(',', $exp['technologies']) as $tech): ?>
                                <span style="padding: var(--space-xs) var(--space-sm); background: var(--bg-tertiary); border-radius: var(--radius-sm); font-size: 0.75rem; color: var(--text-muted);"><?php echo sanitize(trim($tech)); ?></span>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <h3 style="font-size: 1.25rem; margin: var(--space-xl) 0 var(--space-lg);">
                    <i class="fas fa-graduation-cap" style="color: var(--accent); margin-right: var(--space-sm);"></i>
                    Eğitim
                </h3>
                
                <div class="card" style="padding: var(--space-lg);">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: var(--space-sm); flex-wrap: wrap; gap: var(--space-sm);">
                        <h4 style="font-size: 1.1rem;">BT (IT) Yazılım Güvenliği</h4>
                        <span style="padding: var(--space-xs) var(--space-sm); background: var(--bg-tertiary); color: var(--text-muted); border-radius: var(--radius-sm); font-size: 0.75rem; font-family: var(--font-mono);">2019 - 2023</span>
                    </div>
                    <div style="color: var(--accent); font-family: var(--font-mono); font-size: 0.9rem; margin-bottom: var(--space-sm);">
                        Giresun Üniversite
                    </div>
                    <p style="color: var(--text-secondary); font-size: 0.9rem; line-height: 1.7;">
                        Yazılım mühendisliği, veritabanı yönetimi ve web teknolojileri alanlarında eğitim aldım.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>

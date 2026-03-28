<?php
require_once __DIR__ . '/includes/config.php';

// Get data from database
try {
    $db = getDB();
    
    // Get featured projects
    $stmt = $db->query("SELECT * FROM projects WHERE is_featured = 1 AND is_active = 1 ORDER BY sort_order LIMIT 6");
    $featuredProjects = $stmt->fetchAll();
    
    // Get skills
    $stmt = $db->query("SELECT * FROM skills WHERE is_active = 1 ORDER BY category, sort_order");
    $skills = $stmt->fetchAll();
    
    // Group skills by category
    $skillsByCategory = [];
    foreach ($skills as $skill) {
        $skillsByCategory[$skill['category']][] = $skill;
    }
    
    // Get testimonials
    $stmt = $db->query("SELECT * FROM testimonials WHERE is_active = 1 ORDER BY sort_order LIMIT 3");
    $testimonials = $stmt->fetchAll();
    
    // Get settings
    $stmt = $db->query("SELECT * FROM settings");
    $settings = [];
    while ($row = $stmt->fetch()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
    
} catch (Exception $e) {
    $featuredProjects = [];
    $skillsByCategory = [];
    $testimonials = [];
    $settings = [];
}

include __DIR__ . '/includes/header.php';
?>

<!-- Google Translate Element (Gizli) -->
<div id="google_translate_element" style="display: none;"></div>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-bg">
        <div class="hero-particles"></div>
    </div>
    <div class="hero-content" style="position: relative;">
        
        <!-- Dil Seçici - Available for work ÜSTÜNDE -->
        <div class="language-selector" style="position: absolute; top: -60px; left: 50%; transform: translateX(-50%); z-index: 100;">
            <div style="display: flex; gap: 12px; background: var(--bg-card); padding: 10px 16px; border-radius: 50px; border: 1px solid var(--border); box-shadow: 0 4px 20px rgba(0,0,0,0.3);">
                <button onclick="translatePage('tr')" id="lang-tr" style="display: flex; align-items: center; gap: 8px; padding: 8px 16px; border: none; background: var(--accent); color: var(--bg-primary); border-radius: 25px; font-family: var(--font-mono); font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.3s;">
                    <img src="https://flagcdn.com/w40/tr.png" alt="Türkçe" style="width: 20px; height: 15px; object-fit: cover; border-radius: 2px;">
                    <span>TR</span>
                </button>
                <button onclick="translatePage('en')" id="lang-en" style="display: flex; align-items: center; gap: 8px; padding: 8px 16px; border: 1px solid var(--border); background: transparent; color: var(--text-secondary); border-radius: 25px; font-family: var(--font-mono); font-size: 14px; cursor: pointer; transition: all 0.3s;">
                    <img src="https://flagcdn.com/w40/gb.png" alt="English" style="width: 20px; height: 15px; object-fit: cover; border-radius: 2px;">
                    <span>EN</span>
                </button>
            </div>
        </div>
        
        <div class="hero-badge" style="margin-top: 20px;">
            <span class="dot"></span>
            <span>Available for work</span>
        </div>
        
        <h1 class="hero-title">
            Merhaba, Ben <span class="highlight">Uğur</span>
        </h1>
        
        <p class="hero-subtitle">
            <?php echo sanitize($settings['site_description'] ?? 'Dijital deneyimleri kodlayan bir yazılım geliştiricisi'); ?>
        </p>
        
        <div class="hero-tech">
            <span class="tech-tag">PHP</span>
            <span class="tech-tag">Laravel</span>
            <span class="tech-tag">JavaScript</span>
            <span class="tech-tag">React</span>
            <span class="tech-tag">MySQL</span>
        </div>
        
        <div class="hero-cta">
            <a href="<?php echo SITE_URL; ?>/pages/portfolio.php" class="btn btn-primary">
                <i class="fas fa-briefcase"></i>
                Projelerimi Gör
            </a>
            <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="btn btn-secondary">
                <i class="fas fa-envelope"></i>
                İletişime Geç
            </a>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Hakkımda</span>
            <h2 class="section-title">Kimim Ben?</h2>
            <p class="section-description">
                <?php echo sanitize($settings['about_text'] ?? 'Yazılım geliştirme tutkusuyla...'); ?>
            </p>
        </div>
        
        <div class="grid grid-2" style="align-items: center;">
            <div class="about-image">
                <div class="card" style="position: relative;">
                    <div style="aspect-ratio: 1; background: linear-gradient(135deg, var(--bg-tertiary), var(--bg-card)); display: flex; align-items: center; justify-content: center; border-radius: var(--radius-lg);">
                        <div style="font-size: 8rem; color: var(--accent); opacity: 0.3;">&lt;/&gt;</div>
                    </div>
                    <div style="position: absolute; bottom: -20px; right: -20px; background: var(--accent); color: var(--bg-primary); padding: var(--space-md) var(--space-lg); border-radius: var(--radius-md); font-family: var(--font-mono); font-weight: 600;">
                        5+ Yıl Deneyim
                    </div>
                </div>
            </div>
            
            <div class="about-content">
                <h3 style="font-size: 1.5rem; margin-bottom: var(--space-md);">Yazılım Geliştirme Tutkusu</h3>
                <p style="color: var(--text-secondary); margin-bottom: var(--space-lg); line-height: 1.8;">
                    <?php echo sanitize($settings['about_detailed'] ?? 'PHP ve Laravel ekosisteminde uzmanlaşmış olup, modern JavaScript framework\'leri ile de projeler geliştiriyorum.'); ?>
                </p>
                
                <div style="display: flex; flex-wrap: wrap; gap: var(--space-md); margin-bottom: var(--space-xl);">
                    <div style="display: flex; align-items: center; gap: var(--space-sm);">
                        <i class="fas fa-check-circle" style="color: var(--accent);"></i>
                        <span>Web Uygulamaları</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: var(--space-sm);">
                        <i class="fas fa-check-circle" style="color: var(--accent);"></i>
                        <span>API Geliştirme</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: var(--space-sm);">
                        <i class="fas fa-check-circle" style="color: var(--accent);"></i>
                        <span>Veritabanı Tasarımı</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: var(--space-sm);">
                        <i class="fas fa-check-circle" style="color: var(--accent);"></i>
                        <span>Danışmanlık</span>
                    </div>
                </div>
                
                <a href="<?php echo SITE_URL; ?>/pages/about.php" class="btn btn-outline">
                    <i class="fas fa-user"></i>
                    Daha Fazla Bilgi
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Skills Section -->
<section class="section" style="background: var(--bg-secondary);">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Yetenekler</span>
            <h2 class="section-title">Teknoloji Yığınım</h2>
            <p class="section-description">Kullandığım teknolojiler ve uzmanlık seviyelerim</p>
        </div>
        
        <div class="grid grid-3">
            <?php foreach ($skillsByCategory as $category => $categorySkills): ?>
            <div class="card" style="padding: var(--space-xl);">
                <h3 style="font-family: var(--font-mono); font-size: 1rem; color: var(--accent); text-transform: uppercase; margin-bottom: var(--space-lg);">
                    <?php echo sanitize($category); ?>
                </h3>
                
                <?php foreach ($categorySkills as $skill): ?>
                <div class="skill-bar">
                    <div class="skill-header">
                        <span class="skill-name"><?php echo sanitize($skill['name']); ?></span>
                        <span class="skill-percent">%<?php echo $skill['level']; ?></span>
                    </div>
                    <div class="skill-progress">
                        <div class="skill-progress-bar" data-width="<?php echo $skill['level']; ?>"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Portfolio Section -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Portföy</span>
            <h2 class="section-title">Son Projelerim</h2>
            <p class="section-description">Gerçekleştirdiğim bazı projelerden örnekler</p>
        </div>
        
        <div class="grid grid-3">
            <?php foreach ($featuredProjects as $project): ?>
            <article class="card portfolio-item" data-category="<?php echo sanitize($project['category']); ?>">
                <div class="card-image">
                    <img src="<?php echo sanitize($project['image']); ?>" alt="<?php echo sanitize($project['title']); ?>" loading="lazy">
                    <div style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.8), transparent); opacity: 0; transition: opacity 0.3s;" class="card-overlay"></div>
                </div>
                <div class="card-content">
                    <span class="card-category"><?php echo sanitize($project['category']); ?></span>
                    <h3 class="card-title"><?php echo sanitize($project['title']); ?></h3>
                    <p class="card-description"><?php echo sanitize($project['description']); ?></p>
                    
                    <?php if ($project['technologies']): ?>
                    <div class="card-tags">
                        <?php foreach (array_slice(explode(',', $project['technologies']), 0, 3) as $tech): ?>
                        <span class="card-tag"><?php echo sanitize(trim($tech)); ?></span>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    
                    <a href="<?php echo SITE_URL; ?>/pages/project.php?slug=<?php echo $project['slug']; ?>" class="btn btn-outline" style="margin-top: var(--space-md); width: 100%;">
                        <i class="fas fa-eye"></i>
                        Detayları Gör
                    </a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        
        <div style="text-align: center; margin-top: var(--space-2xl);">
            <a href="<?php echo SITE_URL; ?>/pages/portfolio.php" class="btn btn-primary">
                <i class="fas fa-th-large"></i>
                Tüm Projeleri Gör
            </a>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<?php if (!empty($testimonials)): ?>
<section class="section" style="background: var(--bg-secondary);">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Referanslar</span>
            <h2 class="section-title">Müşterilerim Ne Diyor?</h2>
        </div>
        
        <div class="grid grid-3">
            <?php foreach ($testimonials as $testimonial): ?>
            <div class="card" style="padding: var(--space-xl);">
                <div style="color: var(--accent); font-size: 2rem; margin-bottom: var(--space-md);">
                    <i class="fas fa-quote-left"></i>
                </div>
                <p style="color: var(--text-secondary); margin-bottom: var(--space-lg); line-height: 1.8;">
                    "<?php echo sanitize($testimonial['content']); ?>"
                </p>
                <div style="display: flex; align-items: center; gap: var(--space-md);">
                    <div style="width: 50px; height: 50px; background: var(--accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--bg-primary); font-weight: 600;">
                        <?php echo strtoupper(substr($testimonial['name'], 0, 1)); ?>
                    </div>
                    <div>
                        <div style="font-weight: 600;"><?php echo sanitize($testimonial['name']); ?></div>
                        <div style="font-size: 0.85rem; color: var(--text-muted);">
                            <?php echo sanitize($testimonial['position']); ?>, <?php echo sanitize($testimonial['company']); ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA Section -->
<section class="section">
    <div class="container">
        <div class="card" style="padding: var(--space-3xl); text-align: center; background: linear-gradient(135deg, var(--bg-tertiary), var(--bg-card)); border: 1px solid var(--border);">
            <h2 style="font-size: 2.5rem; margin-bottom: var(--space-md);">Bir Proje Fikriniz mi Var?</h2>
            <p style="color: var(--text-secondary); font-size: 1.1rem; max-width: 600px; margin: 0 auto var(--space-xl);">
                Birlikte çalışalım! Fikirlerinizi hayata geçirmek için benimle iletişime geçin.
            </p>
            <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: var(--space-md);">
                <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="btn btn-primary">
                    <i class="fas fa-rocket"></i>
                    Proje Başlat
                </a>
                <a href="mailto:<?php echo $settings['email'] ?? SITE_EMAIL; ?>" class="btn btn-secondary">
                    <i class="fas fa-envelope"></i>
                    E-posta Gönder
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Google Translate Script ve Dil Değiştirme Fonksiyonu -->
<script type="text/javascript">
    // Google Translate Element Init
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'tr',
            includedLanguages: 'tr,en',
            layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
            autoDisplay: false
        }, 'google_translate_element');
    }
    
    // Buton stillerini güncelle
    function updateButtonStyles(lang) {
        var trBtn = document.getElementById('lang-tr');
        var enBtn = document.getElementById('lang-en');
        
        if (lang === 'tr') {
            trBtn.style.background = 'var(--accent)';
            trBtn.style.color = 'var(--bg-primary)';
            trBtn.style.border = 'none';
            enBtn.style.background = 'transparent';
            enBtn.style.color = 'var(--text-secondary)';
            enBtn.style.border = '1px solid var(--border)';
        } else {
            enBtn.style.background = 'var(--accent)';
            enBtn.style.color = 'var(--bg-primary)';
            enBtn.style.border = 'none';
            trBtn.style.background = 'transparent';
            trBtn.style.color = 'var(--text-secondary)';
            trBtn.style.border = '1px solid var(--border)';
        }
    }
    
    // Tüm googtrans çerezlerini temizle
    function clearGoogleTransCookies() {
        var domain = window.location.hostname;
        var path = '/';
        
        // Ana çerezleri temizle
        document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=' + path + ';';
        document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=' + path + '; domain=' + domain + ';';
        document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=' + path + '; domain=.' + domain + ';';
        
        // Farklı domain varyasyonları için
        if (domain.indexOf('www.') === 0) {
            document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=' + path + '; domain=' + domain.substring(4) + ';';
        }
        
        // Google Translate çerezlerini de temizle
        var cookies = document.cookie.split(';');
        for (var i = 0; i < cookies.length; i++) {
            var cookie = cookies[i].trim();
            if (cookie.indexOf('googtrans') === 0) {
                var eqPos = cookie.indexOf('=');
                var name = eqPos > -1 ? cookie.substr(0, eqPos) : cookie;
                document.cookie = name + '=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=' + path + ';';
            }
        }
    }
    
    // Dil değiştirme fonksiyonu
    function translatePage(lang) {
        if (lang === 'tr') {
            // Türkçe'ye dön - TÜM ÇEREZLERİ TEMİZLE ve sayfayı yenile
            clearGoogleTransCookies();
            localStorage.setItem('selectedLanguage', 'tr');
            location.reload();
        } else {
            // İngilizce'ye çevir
            var domain = window.location.hostname;
            var cookieValue = '/tr/en';
            
            // Çerezleri ayarla (hem ana domain hem de alt domain için)
            document.cookie = 'googtrans=' + cookieValue + '; path=/;';
            document.cookie = 'googtrans=' + cookieValue + '; path=/; domain=' + domain + ';';
            document.cookie = 'googtrans=' + cookieValue + '; path=/; domain=.' + domain + ';';
            
            localStorage.setItem('selectedLanguage', 'en');
            location.reload();
        }
    }
    
    // Sayfa yüklendiğinde kontrol et
    window.addEventListener('load', function() {
        // Mevcut çeviri durumunu kontrol et
        var cookies = document.cookie;
        var hasTransCookie = cookies.indexOf('googtrans=/tr/en') !== -1;
        
        if (hasTransCookie) {
            updateButtonStyles('en');
            localStorage.setItem('selectedLanguage', 'en');
        } else {
            updateButtonStyles('tr');
            localStorage.setItem('selectedLanguage', 'tr');
        }
    });
</script>
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<!-- Google Translate CSS Gizleme -->
<style>
    /* Google Translate toolbar ve diğer elementleri gizle */
    .goog-te-banner-frame {
        display: none !important;
    }
    .goog-te-balloon-frame {
        display: none !important;
    }
    #goog-gt-tt {
        display: none !important;
    }
    .goog-te-gadget {
        display: none !important;
    }
    .goog-te-combo {
        display: none !important;
    }
    body {
        top: 0 !important;
    }
    .skiptranslate {
        display: none !important;
    }
    iframe.skiptranslate {
        display: none !important;
    }
    
    /* Dil seçici animasyon */
    .language-selector button:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(199, 252, 119, 0.3);
    }
    
    /* Bayrak görselleri için düzeltme */
    .language-selector img {
        display: block;
        box-shadow: 0 1px 3px rgba(0,0,0,0.2);
    }
</style>

<?php include __DIR__ . '/includes/footer.php'; ?>
<?php
require_once __DIR__ . '/../includes/config.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    // Validation
    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Lütfen tüm zorunlu alanları doldurun.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Geçerli bir e-posta adresi girin.';
    } else {
        try {
            $db = getDB();
            $stmt = $db->prepare("INSERT INTO contact_messages (name, email, subject, message, ip_address) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                sanitize($name),
                sanitize($email),
                sanitize($subject),
                sanitize($message),
                $_SERVER['REMOTE_ADDR']
            ]);
            $success = 'Mesajınız başarıyla gönderildi. En kısa sürede size dönüş yapacağım.';
        } catch (Exception $e) {
            $error = 'Bir hata oluştu. Lütfen daha sonra tekrar deneyin.';
        }
    }
}

// Get settings
try {
    $db = getDB();
    $stmt = $db->query("SELECT * FROM settings");
    $settings = [];
    while ($row = $stmt->fetch()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
} catch (Exception $e) {
    $settings = [];
}

include __DIR__ . '/../includes/header.php';
?>

<!-- Page Header -->
<section class="section" style="padding-top: var(--space-2xl); padding-bottom: var(--space-xl);">
    <div class="container">
        <div class="text-center">
            <span class="section-label">İletişim</span>
            <h1 class="section-title" style="font-size: 3rem;">Benimle İletişime Geç</h1>
            <p class="section-description">Bir proje fikriniz mi var? Birlikte çalışalım!</p>
        </div>
    </div>
</section>

<!-- Contact Content -->
<section class="section" style="padding-top: 0;">
    <div class="container">
        <div class="grid grid-2" style="gap: var(--space-3xl);">
            <!-- Left Column - Contact Info -->
            <div>
                <h2 style="font-size: 1.5rem; margin-bottom: var(--space-lg);">İletişim Bilgileri</h2>
                
                <div style="margin-bottom: var(--space-xl);">
                    <p style="color: var(--text-secondary); line-height: 1.8; margin-bottom: var(--space-xl);">
                        Herhangi bir sorunuz, proje teklifiniz veya sadece merhaba demek için benimle iletişime geçebilirsiniz. En kısa sürede size dönüş yapacağım.
                    </p>
                    
                    <div style="display: flex; flex-direction: column; gap: var(--space-lg);">
                        <div style="display: flex; align-items: center; gap: var(--space-md);">
                            <div style="width: 50px; height: 50px; background: rgba(199, 252, 119, 0.1); border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; color: var(--accent);">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <div style="color: var(--text-muted); font-size: 0.85rem;">E-posta</div>
                                <a href="mailto:<?php echo $settings['email'] ?? SITE_EMAIL; ?>" style="font-weight: 500; transition: color 0.3s;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--text-primary)'">
                                    <?php echo sanitize($settings['email'] ?? SITE_EMAIL); ?>
                                </a>
                            </div>
                        </div>
                        
                        <div style="display: flex; align-items: center; gap: var(--space-md);">
                            <div style="width: 50px; height: 50px; background: rgba(199, 252, 119, 0.1); border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; color: var(--accent);">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <div style="color: var(--text-muted); font-size: 0.85rem;">Telefon</div>
                                <a href="tel:<?php echo preg_replace('/[^0-9+]/', '', $settings['phone'] ?? SITE_PHONE); ?>" style="font-weight: 500; transition: color 0.3s;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--text-primary)'">
                                    <?php echo sanitize($settings['phone'] ?? SITE_PHONE); ?>
                                </a>
                            </div>
                        </div>
                        
                        <div style="display: flex; align-items: center; gap: var(--space-md);">
                            <div style="width: 50px; height: 50px; background: rgba(199, 252, 119, 0.1); border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; color: var(--accent);">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <div style="color: var(--text-muted); font-size: 0.85rem;">Lokasyon</div>
                                <span style="font-weight: 500;"><?php echo sanitize($settings['location'] ?? SITE_LOCATION); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <h3 style="font-size: 1.1rem; margin-bottom: var(--space-lg);">Sosyal Medya</h3>
                <div style="display: flex; gap: var(--space-md);">
                    <a href="<?php echo GITHUB_URL; ?>" target="_blank" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; background: var(--bg-tertiary); border: 1px solid var(--border); border-radius: var(--radius-md); color: var(--text-secondary); transition: all 0.3s;" onmouseover="this.style.borderColor='var(--accent)'; this.style.color='var(--accent)'" onmouseout="this.style.borderColor='var(--border)'; this.style.color='var(--text-secondary)'">
                        <i class="fab fa-github"></i>
                    </a>
                    <a href="<?php echo LINKEDIN_URL; ?>" target="_blank" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; background: var(--bg-tertiary); border: 1px solid var(--border); border-radius: var(--radius-md); color: var(--text-secondary); transition: all 0.3s;" onmouseover="this.style.borderColor='var(--accent)'; this.style.color='var(--accent)'" onmouseout="this.style.borderColor='var(--border)'; this.style.color='var(--text-secondary)'">
                        <i class="fab fa-linkedin"></i>
                    </a>
                    <a href="<?php echo TWITTER_URL; ?>" target="_blank" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; background: var(--bg-tertiary); border: 1px solid var(--border); border-radius: var(--radius-md); color: var(--text-secondary); transition: all 0.3s;" onmouseover="this.style.borderColor='var(--accent)'; this.style.color='var(--accent)'" onmouseout="this.style.borderColor='var(--border)'; this.style.color='var(--text-secondary)'">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="<?php echo INSTAGRAM_URL; ?>" target="_blank" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; background: var(--bg-tertiary); border: 1px solid var(--border); border-radius: var(--radius-md); color: var(--text-secondary); transition: all 0.3s;" onmouseover="this.style.borderColor='var(--accent)'; this.style.color='var(--accent)'" onmouseout="this.style.borderColor='var(--border)'; this.style.color='var(--text-secondary)'">
                        <i class="fab fa-instagram"></i>
                    </a>
                </div>
                
                <!-- Working Hours -->
                <div class="card" style="padding: var(--space-xl); margin-top: var(--space-xl);">
                    <h3 style="font-size: 1.1rem; margin-bottom: var(--space-lg);">
                        <i class="fas fa-clock" style="color: var(--accent); margin-right: var(--space-sm);"></i>
                        Çalışma Saatleri
                    </h3>
                    <div style="display: flex; flex-direction: column; gap: var(--space-sm); color: var(--text-secondary);">
                        <div style="display: flex; justify-content: space-between;">
                            <span>Pazartesi - Cuma</span>
                            <span>09:00 - 18:00</span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span>Cumartesi</span>
                            <span>10:00 - 14:00</span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span>Pazar</span>
                            <span>Kapalı</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Column - Contact Form -->
            <div>
                <div class="card" style="padding: var(--space-xl);">
                    <h2 style="font-size: 1.5rem; margin-bottom: var(--space-lg);">Mesaj Gönder
                    </h2>
                    
                    <?php if ($success): ?>
                    <div class="alert alert-success" style="margin-bottom: var(--space-lg);">
                        <i class="fas fa-check-circle"></i>
                        <?php echo $success; ?>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($error): ?>
                    <div class="alert alert-error" style="margin-bottom: var(--space-lg);">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo $error; ?>
                    </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" data-validate>
                        <div class="form-group">
                            <label class="form-label" for="name">Adınız *</label>
                            <input type="text" id="name" name="name" class="form-input" placeholder="Adınızı girin" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="email">E-posta *</label>
                            <input type="email" id="email" name="email" class="form-input" placeholder="ornek@email.com" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="subject">Konu</label>
                            <input type="text" id="subject" name="subject" class="form-input" placeholder="Mesajınızın konusu">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="message">Mesajınız *</label>
                            <textarea id="message" name="message" class="form-textarea" placeholder="Mesajınızı buraya yazın..." required></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" style="width: 100%;">
                            <i class="fas fa-paper-plane"></i>
                            Mesaj Gönder
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>

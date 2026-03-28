<?php
require_once __DIR__ . '/../includes/config.php';
requireLogin();

$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $db = getDB();
        
        $settings = [
            'site_title',
            'site_description',
            'about_text',
            'about_detailed',
            'email',
            'phone',
            'location',
            'github',
            'linkedin',
            'twitter',
            'instagram',
        ];
        
        foreach ($settings as $key) {
            $value = $_POST[$key] ?? '';
            $stmt = $db->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->execute([$key, $value, $value]);
        }
        
        $success = 'Ayarlar başarıyla güncellendi.';
        
    } catch (Exception $e) {
        $error = 'Güncelleme işlemi başarısız oldu.';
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

$pageTitle = 'Ayarlar';
include __DIR__ . '/includes/header.php';
?>

<?php if ($success): ?>
<div class="alert alert-success">
    <i class="fas fa-check-circle"></i>
    <?php echo $success; ?>
</div>
<?php endif; ?>

<?php if ($error): ?>
<div class="alert alert-error">
    <i class="fas fa-exclamation-circle"></i>
    <?php echo $error; ?>
</div>
<?php endif; ?>

<form method="POST" action="">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 24px;">
        <!-- General Settings -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Genel Ayarlar</h3>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label" for="site_title">Site Başlığı</label>
                    <input type="text" id="site_title" name="site_title" class="form-input" value="<?php echo sanitize($settings['site_title'] ?? 'Uğur Kaya | Yazılımcı'); ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="site_description">Site Açıklaması</label>
                    <textarea id="site_description" name="site_description" class="form-textarea" rows="3"><?php echo sanitize($settings['site_description'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="about_text">Hakkımda Kısa</label>
                    <textarea id="about_text" name="about_text" class="form-textarea" rows="4"><?php echo sanitize($settings['about_text'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="about_detailed">Hakkımda Detaylı</label>
                    <textarea id="about_detailed" name="about_detailed" class="form-textarea" rows="6"><?php echo sanitize($settings['about_detailed'] ?? ''); ?></textarea>
                </div>
            </div>
        </div>
        
        <!-- Contact Settings -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">İletişim Bilgileri</h3>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label" for="email">E-posta</label>
                    <input type="email" id="email" name="email" class="form-input" value="<?php echo sanitize($settings['email'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="phone">Telefon</label>
                    <input type="text" id="phone" name="phone" class="form-input" value="<?php echo sanitize($settings['phone'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="location">Lokasyon</label>
                    <input type="text" id="location" name="location" class="form-input" value="<?php echo sanitize($settings['location'] ?? ''); ?>">
                </div>
            </div>
        </div>
        
        <!-- Social Media -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Sosyal Medya</h3>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label" for="github">GitHub</label>
                    <input type="url" id="github" name="github" class="form-input" value="<?php echo sanitize($settings['github'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="linkedin">LinkedIn</label>
                    <input type="url" id="linkedin" name="linkedin" class="form-input" value="<?php echo sanitize($settings['linkedin'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="twitter">Twitter</label>
                    <input type="url" id="twitter" name="twitter" class="form-input" value="<?php echo sanitize($settings['twitter'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="instagram">Instagram</label>
                    <input type="url" id="instagram" name="instagram" class="form-input" value="<?php echo sanitize($settings['instagram'] ?? ''); ?>">
                </div>
            </div>
        </div>
    </div>
    
    <div style="margin-top: 24px;">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i>
            Ayarları Kaydet
        </button>
    </div>
</form>

<?php include __DIR__ . '/includes/footer.php'; ?>

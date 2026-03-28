<?php
require_once __DIR__ . '/../includes/config.php';
requireLogin();

$id = $_GET['id'] ?? null;
$isEdit = !empty($id);

$success = '';
$error = '';

// Get experience data if editing
if ($isEdit) {
    try {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM experiences WHERE id = ?");
        $stmt->execute([$id]);
        $experience = $stmt->fetch();
        
        if (!$experience) {
            redirect(SITE_URL . '/admin/experiences.php');
        }
    } catch (Exception $e) {
        redirect(SITE_URL . '/admin/experiences.php');
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $company = trim($_POST['company'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $start_date = $_POST['start_date'] ?? null;
    $end_date = $_POST['end_date'] ?? null;
    $is_current = isset($_POST['is_current']) ? 1 : 0;
    $description = trim($_POST['description'] ?? '');
    $technologies = trim($_POST['technologies'] ?? '');
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    if (empty($title)) {
        $error = 'Pozisyon alanı zorunludur.';
    } else {
        try {
            $db = getDB();
            
            if ($isEdit) {
                $stmt = $db->prepare("UPDATE experiences SET title = ?, company = ?, location = ?, start_date = ?, end_date = ?, is_current = ?, description = ?, technologies = ?, is_active = ? WHERE id = ?");
                $stmt->execute([$title, $company, $location, $start_date, $end_date, $is_current, $description, $technologies, $is_active, $id]);
            } else {
                $stmt = $db->prepare("INSERT INTO experiences (title, company, location, start_date, end_date, is_current, description, technologies, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$title, $company, $location, $start_date, $end_date, $is_current, $description, $technologies, $is_active]);
                $id = $db->lastInsertId();
            }
            
            $success = 'Deneyim başarıyla kaydedildi.';
            
            // Refresh data
            $stmt = $db->prepare("SELECT * FROM experiences WHERE id = ?");
            $stmt->execute([$id]);
            $experience = $stmt->fetch();
            
        } catch (Exception $e) {
            $error = 'Kaydetme işlemi başarısız oldu.';
        }
    }
}

$pageTitle = $isEdit ? 'Deneyim Düzenle' : 'Yeni Deneyim';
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

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><?php echo $pageTitle; ?></h3>
    </div>
    <div class="card-body">
        <form method="POST" action="">
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
                <div class="form-group">
                    <label class="form-label" for="title">Pozisyon *</label>
                    <input type="text" id="title" name="title" class="form-input" value="<?php echo sanitize($experience['title'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="company">Şirket</label>
                    <input type="text" id="company" name="company" class="form-input" value="<?php echo sanitize($experience['company'] ?? ''); ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="location">Lokasyon</label>
                <input type="text" id="location" name="location" class="form-input" value="<?php echo sanitize($experience['location'] ?? ''); ?>" placeholder="İstanbul, Türkiye">
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
                <div class="form-group">
                    <label class="form-label" for="start_date">Başlangıç Tarihi</label>
                    <input type="date" id="start_date" name="start_date" class="form-input" value="<?php echo $experience['start_date'] ?? ''; ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="end_date">Bitiş Tarihi</label>
                    <input type="date" id="end_date" name="end_date" class="form-input" value="<?php echo $experience['end_date'] ?? ''; ?>" <?php echo ($experience['is_current'] ?? 0) ? 'disabled' : ''; ?>>
                </div>
            </div>
            
            <div class="form-group" style="display: flex; gap: 24px;">
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" name="is_current" id="is_current" <?php echo ($experience['is_current'] ?? 0) ? 'checked' : ''; ?> style="width: 18px; height: 18px; accent-color: var(--accent);">
                    <span>Devam Ediyor</span>
                </label>
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" name="is_active" <?php echo ($experience['is_active'] ?? 1) ? 'checked' : ''; ?> style="width: 18px; height: 18px; accent-color: var(--accent);">
                    <span>Aktif</span>
                </label>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="description">Açıklama</label>
                <textarea id="description" name="description" class="form-textarea" rows="4"><?php echo sanitize($experience['description'] ?? ''); ?></textarea>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="technologies">Teknolojiler (virgülle ayırın)</label>
                <input type="text" id="technologies" name="technologies" class="form-input" value="<?php echo sanitize($experience['technologies'] ?? ''); ?>" placeholder="PHP, Laravel, MySQL">
            </div>
            
            <div style="display: flex; gap: 12px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Kaydet
                </button>
                <a href="<?php echo SITE_URL; ?>/admin/experiences.php" class="btn btn-secondary">
                    <i class="fas fa-times"></i>
                    İptal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('is_current').addEventListener('change', function() {
    document.getElementById('end_date').disabled = this.checked;
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>

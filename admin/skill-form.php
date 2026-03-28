<?php
require_once __DIR__ . '/../includes/config.php';
requireLogin();

$id = $_GET['id'] ?? null;
$isEdit = !empty($id);

$success = '';
$error = '';

// Get skill data if editing
if ($isEdit) {
    try {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM skills WHERE id = ?");
        $stmt->execute([$id]);
        $skill = $stmt->fetch();
        
        if (!$skill) {
            redirect(SITE_URL . '/admin/skills.php');
        }
    } catch (Exception $e) {
        redirect(SITE_URL . '/admin/skills.php');
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? 'Backend');
    $level = intval($_POST['level'] ?? 0);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    if (empty($name)) {
        $error = 'Yetenek adı zorunludur.';
    } else {
        try {
            $db = getDB();
            
            if ($isEdit) {
                $stmt = $db->prepare("UPDATE skills SET name = ?, category = ?, level = ?, is_active = ? WHERE id = ?");
                $stmt->execute([$name, $category, $level, $is_active, $id]);
            } else {
                $stmt = $db->prepare("INSERT INTO skills (name, category, level, is_active) VALUES (?, ?, ?, ?)");
                $stmt->execute([$name, $category, $level, $is_active]);
                $id = $db->lastInsertId();
            }
            
            $success = 'Yetenek başarıyla kaydedildi.';
            
            // Refresh data
            $stmt = $db->prepare("SELECT * FROM skills WHERE id = ?");
            $stmt->execute([$id]);
            $skill = $stmt->fetch();
            
        } catch (Exception $e) {
            $error = 'Kaydetme işlemi başarısız oldu.';
        }
    }
}

$pageTitle = $isEdit ? 'Yetenek Düzenle' : 'Yeni Yetenek';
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
                    <label class="form-label" for="name">Yetenek Adı *</label>
                    <input type="text" id="name" name="name" class="form-input" value="<?php echo sanitize($skill['name'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="category">Kategori</label>
                    <select id="category" name="category" class="form-select">
                        <option value="Backend" <?php echo ($skill['category'] ?? '') == 'Backend' ? 'selected' : ''; ?>>Backend</option>
                        <option value="Frontend" <?php echo ($skill['category'] ?? '') == 'Frontend' ? 'selected' : ''; ?>>Frontend</option>
                        <option value="Tools" <?php echo ($skill['category'] ?? '') == 'Tools' ? 'selected' : ''; ?>>Tools</option>
                        <option value="Database" <?php echo ($skill['category'] ?? '') == 'Database' ? 'selected' : ''; ?>>Database</option>
                        <option value="DevOps" <?php echo ($skill['category'] ?? '') == 'DevOps' ? 'selected' : ''; ?>>DevOps</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="level">Seviye (%)</label>
                <input type="range" id="level" name="level" min="0" max="100" value="<?php echo $skill['level'] ?? 50; ?>" style="width: 100%; margin-bottom: 8px;">
                <div style="text-align: center; font-family: var(--font-mono); color: var(--accent);">
                    <span id="levelValue"><?php echo $skill['level'] ?? 50; ?></span>%
                </div>
            </div>
            
            <div class="form-group" style="display: flex; gap: 24px;">
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" name="is_active" <?php echo ($skill['is_active'] ?? 1) ? 'checked' : ''; ?> style="width: 18px; height: 18px; accent-color: var(--accent);">
                    <span>Aktif</span>
                </label>
            </div>
            
            <div style="display: flex; gap: 12px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Kaydet
                </button>
                <a href="<?php echo SITE_URL; ?>/admin/skills.php" class="btn btn-secondary">
                    <i class="fas fa-times"></i>
                    İptal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('level').addEventListener('input', function() {
    document.getElementById('levelValue').textContent = this.value;
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>

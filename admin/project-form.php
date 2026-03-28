<?php
require_once __DIR__ . '/../includes/config.php';
requireLogin();

$id = $_GET['id'] ?? null;
$isEdit = !empty($id);

$success = '';
$error = '';

// Get project data if editing
if ($isEdit) {
    try {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM projects WHERE id = ?");
        $stmt->execute([$id]);
        $project = $stmt->fetch();
        
        if (!$project) {
            redirect(SITE_URL . '/admin/projects.php');
        }
    } catch (Exception $e) {
        redirect(SITE_URL . '/admin/projects.php');
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $full_description = trim($_POST['full_description'] ?? '');
    $category = trim($_POST['category'] ?? 'Web');
    $image = trim($_POST['image'] ?? '');
    $technologies = trim($_POST['technologies'] ?? '');
    $demo_url = trim($_POST['demo_url'] ?? '');
    $github_url = trim($_POST['github_url'] ?? '');
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    // Auto-generate slug if empty
    if (empty($slug)) {
        $slug = slugify($title);
    }
    
    if (empty($title)) {
        $error = 'Başlık alanı zorunludur.';
    } else {
        try {
            $db = getDB();
            
            if ($isEdit) {
                $stmt = $db->prepare("UPDATE projects SET title = ?, slug = ?, description = ?, full_description = ?, category = ?, image = ?, technologies = ?, demo_url = ?, github_url = ?, is_featured = ?, is_active = ? WHERE id = ?");
                $stmt->execute([$title, $slug, $description, $full_description, $category, $image, $technologies, $demo_url, $github_url, $is_featured, $is_active, $id]);
            } else {
                $stmt = $db->prepare("INSERT INTO projects (title, slug, description, full_description, category, image, technologies, demo_url, github_url, is_featured, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$title, $slug, $description, $full_description, $category, $image, $technologies, $demo_url, $github_url, $is_featured, $is_active]);
                $id = $db->lastInsertId();
            }
            
            $success = 'Proje başarıyla kaydedildi.';
            
            // Refresh data
            $stmt = $db->prepare("SELECT * FROM projects WHERE id = ?");
            $stmt->execute([$id]);
            $project = $stmt->fetch();
            
        } catch (Exception $e) {
            $error = 'Kaydetme işlemi başarısız oldu: ' . $e->getMessage();
        }
    }
}

$pageTitle = $isEdit ? 'Proje Düzenle' : 'Yeni Proje';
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
                    <label class="form-label" for="title">Başlık *</label>
                    <input type="text" id="title" name="title" class="form-input" value="<?php echo sanitize($project['title'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="slug">Slug (URL)</label>
                    <input type="text" id="slug" name="slug" class="form-input" value="<?php echo sanitize($project['slug'] ?? ''); ?>" placeholder="oto-olusturulur">
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
                <div class="form-group">
                    <label class="form-label" for="category">Kategori</label>
                    <select id="category" name="category" class="form-select">
                        <option value="Web" <?php echo ($project['category'] ?? '') == 'Web' ? 'selected' : ''; ?>>Web</option>
                        <option value="Mobil" <?php echo ($project['category'] ?? '') == 'Mobil' ? 'selected' : ''; ?>>Mobil</option>
                        <option value="Backend" <?php echo ($project['category'] ?? '') == 'Backend' ? 'selected' : ''; ?>>Backend</option>
                        <option value="Desktop" <?php echo ($project['category'] ?? '') == 'Desktop' ? 'selected' : ''; ?>>Desktop</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="image">Görsel URL</label>
                    <input type="url" id="image" name="image" class="form-input" value="<?php echo sanitize($project['image'] ?? ''); ?>" placeholder="https://...">
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="description">Kısa Açıklama</label>
                <input type="text" id="description" name="description" class="form-input" value="<?php echo sanitize($project['description'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label class="form-label" for="full_description">Detaylı Açıklama</label>
                <textarea id="full_description" name="full_description" class="form-textarea" rows="6"><?php echo sanitize($project['full_description'] ?? ''); ?></textarea>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="technologies">Teknolojiler (virgülle ayırın)</label>
                <input type="text" id="technologies" name="technologies" class="form-input" value="<?php echo sanitize($project['technologies'] ?? ''); ?>" placeholder="PHP, Laravel, MySQL">
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
                <div class="form-group">
                    <label class="form-label" for="demo_url">Demo URL</label>
                    <input type="url" id="demo_url" name="demo_url" class="form-input" value="<?php echo sanitize($project['demo_url'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="github_url">GitHub URL</label>
                    <input type="url" id="github_url" name="github_url" class="form-input" value="<?php echo sanitize($project['github_url'] ?? ''); ?>">
                </div>
            </div>
            
            <div class="form-group" style="display: flex; gap: 24px;">
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" name="is_featured" <?php echo ($project['is_featured'] ?? 0) ? 'checked' : ''; ?> style="width: 18px; height: 18px; accent-color: var(--accent);">
                    <span>Öne Çıkan</span>
                </label>
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" name="is_active" <?php echo ($project['is_active'] ?? 1) ? 'checked' : ''; ?> style="width: 18px; height: 18px; accent-color: var(--accent);">
                    <span>Aktif</span>
                </label>
            </div>
            
            <div style="display: flex; gap: 12px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Kaydet
                </button>
                <a href="<?php echo SITE_URL; ?>/admin/projects.php" class="btn btn-secondary">
                    <i class="fas fa-times"></i>
                    İptal
                </a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

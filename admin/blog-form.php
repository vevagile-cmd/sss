<?php
require_once __DIR__ . '/../includes/config.php';
requireLogin();

$id = $_GET['id'] ?? null;
$isEdit = !empty($id);

$success = '';
$error = '';

// Get post data if editing
if ($isEdit) {
    try {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM blog_posts WHERE id = ?");
        $stmt->execute([$id]);
        $post = $stmt->fetch();
        
        if (!$post) {
            redirect(SITE_URL . '/admin/blog.php');
        }
    } catch (Exception $e) {
        redirect(SITE_URL . '/admin/blog.php');
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $excerpt = trim($_POST['excerpt'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $category = trim($_POST['category'] ?? 'Genel');
    $featured_image = trim($_POST['featured_image'] ?? '');
    $tags = trim($_POST['tags'] ?? '');
    $is_published = isset($_POST['is_published']) ? 1 : 0;
    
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
                $stmt = $db->prepare("UPDATE blog_posts SET title = ?, slug = ?, excerpt = ?, content = ?, category = ?, featured_image = ?, tags = ?, is_published = ?, published_at = CASE WHEN is_published = 0 AND ? = 1 THEN NOW() ELSE published_at END WHERE id = ?");
                $stmt->execute([$title, $slug, $excerpt, $content, $category, $featured_image, $tags, $is_published, $is_published, $id]);
            } else {
                $published_at = $is_published ? date('Y-m-d H:i:s') : null;
                $stmt = $db->prepare("INSERT INTO blog_posts (title, slug, excerpt, content, category, featured_image, tags, is_published, published_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$title, $slug, $excerpt, $content, $category, $featured_image, $tags, $is_published, $published_at]);
                $id = $db->lastInsertId();
            }
            
            $success = 'Blog yazısı başarıyla kaydedildi.';
            
            // Refresh data
            $stmt = $db->prepare("SELECT * FROM blog_posts WHERE id = ?");
            $stmt->execute([$id]);
            $post = $stmt->fetch();
            
        } catch (Exception $e) {
            $error = 'Kaydetme işlemi başarısız oldu: ' . $e->getMessage();
        }
    }
}

$pageTitle = $isEdit ? 'Yazı Düzenle' : 'Yeni Yazı';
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
                    <input type="text" id="title" name="title" class="form-input" value="<?php echo sanitize($post['title'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="slug">Slug (URL)</label>
                    <input type="text" id="slug" name="slug" class="form-input" value="<?php echo sanitize($post['slug'] ?? ''); ?>" placeholder="oto-olusturulur">
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
                <div class="form-group">
                    <label class="form-label" for="category">Kategori</label>
                    <input type="text" id="category" name="category" class="form-input" value="<?php echo sanitize($post['category'] ?? 'Genel'); ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="featured_image">Görsel URL</label>
                    <input type="url" id="featured_image" name="featured_image" class="form-input" value="<?php echo sanitize($post['featured_image'] ?? ''); ?>" placeholder="https://...">
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="excerpt">Özet</label>
                <textarea id="excerpt" name="excerpt" class="form-textarea" rows="3"><?php echo sanitize($post['excerpt'] ?? ''); ?></textarea>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="content">İçerik (HTML destekler)</label>
                <textarea id="content" name="content" class="form-textarea" rows="12"><?php echo htmlspecialchars($post['content'] ?? ''); ?></textarea>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="tags">Etiketler (virgülle ayırın)</label>
                <input type="text" id="tags" name="tags" class="form-input" value="<?php echo sanitize($post['tags'] ?? ''); ?>" placeholder="php, laravel, web">
            </div>
            
            <div class="form-group" style="display: flex; gap: 24px;">
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" name="is_published" <?php echo ($post['is_published'] ?? 0) ? 'checked' : ''; ?> style="width: 18px; height: 18px; accent-color: var(--accent);">
                    <span>Yayınla</span>
                </label>
            </div>
            
            <div style="display: flex; gap: 12px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Kaydet
                </button>
                <a href="<?php echo SITE_URL; ?>/admin/blog.php" class="btn btn-secondary">
                    <i class="fas fa-times"></i>
                    İptal
                </a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

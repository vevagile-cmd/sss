<?php
require_once __DIR__ . '/../includes/config.php';
requireLogin();

// Handle delete
if (isset($_GET['delete'])) {
    try {
        $db = getDB();
        $stmt = $db->prepare("DELETE FROM blog_posts WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        redirect(SITE_URL . '/admin/blog.php?success=1');
    } catch (Exception $e) {}
}

// Get blog posts
try {
    $db = getDB();
    $stmt = $db->query("SELECT * FROM blog_posts ORDER BY created_at DESC");
    $posts = $stmt->fetchAll();
} catch (Exception $e) {
    $posts = [];
}

$pageTitle = 'Blog Yazıları';
include __DIR__ . '/includes/header.php';
?>

<?php if (isset($_GET['success'])): ?>
<div class="alert alert-success">
    <i class="fas fa-check-circle"></i>
    İşlem başarıyla tamamlandı.
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Tüm Yazılar</h3>
        <a href="<?php echo SITE_URL; ?>/admin/blog-form.php" class="btn btn-primary">
            <i class="fas fa-plus"></i>
            Yeni Yazı
        </a>
    </div>
    <div class="card-body">
        <?php if (empty($posts)): ?>
        <div class="empty-state">
            <i class="fas fa-pen-nib"></i>
            <p>Henüz blog yazısı eklenmemiş</p>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Görsel</th>
                        <th>Başlık</th>
                        <th>Kategori</th>
                        <th>Durum</th>
                        <th>Tarih</th>
                        <th style="width: 120px;">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($posts as $post): ?>
                    <tr>
                        <td><?php echo $post['id']; ?></td>
                        <td>
                            <?php if ($post['featured_image']): ?>
                            <img src="<?php echo sanitize($post['featured_image']); ?>" alt="" style="width: 60px; height: 45px; object-fit: cover; border-radius: 6px;">
                            <?php else: ?>
                            <div style="width: 60px; height: 45px; background: var(--bg-tertiary); border-radius: 6px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-image" style="color: var(--text-muted);"></i>
                            </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div style="font-weight: 500;"><?php echo sanitize($post['title']); ?></div>
                            <div style="font-size: 12px; color: var(--text-muted);"><?php echo sanitize($post['slug']); ?></div>
                        </td>
                        <td><span class="badge badge-info"><?php echo sanitize($post['category']); ?></span></td>
                        <td>
                            <?php if ($post['is_published']): ?>
                            <span class="badge badge-success">Yayında</span>
                            <?php else: ?>
                            <span class="badge badge-secondary">Taslak</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php echo $post['published_at'] ? formatDate($post['published_at']) : '-'; ?>
                        </td>
                        <td>
                            <div style="display: flex; gap: 8px;">
                                <a href="<?php echo SITE_URL; ?>/admin/blog-form.php?id=<?php echo $post['id']; ?>" class="btn btn-sm btn-secondary" title="Düzenle">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?php echo SITE_URL; ?>/admin/blog.php?delete=<?php echo $post['id']; ?>" class="btn btn-sm btn-danger btn-delete" title="Sil">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

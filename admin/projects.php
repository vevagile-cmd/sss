<?php
require_once __DIR__ . '/../includes/config.php';
requireLogin();

// Handle delete
if (isset($_GET['delete'])) {
    try {
        $db = getDB();
        $stmt = $db->prepare("DELETE FROM projects WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        redirect(SITE_URL . '/admin/projects.php?success=1');
    } catch (Exception $e) {
        $error = 'Silme işlemi başarısız oldu.';
    }
}

// Get projects
try {
    $db = getDB();
    $stmt = $db->query("SELECT * FROM projects ORDER BY created_at DESC");
    $projects = $stmt->fetchAll();
} catch (Exception $e) {
    $projects = [];
}

$pageTitle = 'Projeler';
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
        <h3 class="card-title">Tüm Projeler</h3>
        <a href="<?php echo SITE_URL; ?>/admin/project-form.php" class="btn btn-primary">
            <i class="fas fa-plus"></i>
            Yeni Proje
        </a>
    </div>
    <div class="card-body">
        <?php if (empty($projects)): ?>
        <div class="empty-state">
            <i class="fas fa-folder-open"></i>
            <p>Henüz proje eklenmemiş</p>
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
                        <th>Teknolojiler</th>
                        <th>Durum</th>
                        <th style="width: 120px;">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($projects as $project): ?>
                    <tr>
                        <td><?php echo $project['id']; ?></td>
                        <td>
                            <?php if ($project['image']): ?>
                            <img src="<?php echo sanitize($project['image']); ?>" alt="" style="width: 60px; height: 45px; object-fit: cover; border-radius: 6px;">
                            <?php else: ?>
                            <div style="width: 60px; height: 45px; background: var(--bg-tertiary); border-radius: 6px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-image" style="color: var(--text-muted);"></i>
                            </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div style="font-weight: 500;"><?php echo sanitize($project['title']); ?></div>
                            <div style="font-size: 12px; color: var(--text-muted);"><?php echo sanitize($project['slug']); ?></div>
                        </td>
                        <td><span class="badge badge-info"><?php echo sanitize($project['category']); ?></span></td>
                        <td>
                            <?php if ($project['technologies']): ?>
                            <div style="display: flex; flex-wrap: wrap; gap: 4px;">
                                <?php foreach (array_slice(explode(',', $project['technologies']), 0, 3) as $tech): ?>
                                <span style="padding: 2px 8px; background: rgba(199, 252, 119, 0.1); color: var(--accent); border-radius: 4px; font-size: 11px; font-family: var(--font-mono);"><?php echo sanitize(trim($tech)); ?></span>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($project['is_active']): ?>
                            <span class="badge badge-success">Aktif</span>
                            <?php else: ?>
                            <span class="badge badge-secondary">Pasif</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div style="display: flex; gap: 8px;">
                                <a href="<?php echo SITE_URL; ?>/admin/project-form.php?id=<?php echo $project['id']; ?>" class="btn btn-sm btn-secondary" title="Düzenle">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?php echo SITE_URL; ?>/admin/projects.php?delete=<?php echo $project['id']; ?>" class="btn btn-sm btn-danger btn-delete" title="Sil">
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

<?php
require_once __DIR__ . '/../includes/config.php';
requireLogin();

// Handle delete
if (isset($_GET['delete'])) {
    try {
        $db = getDB();
        $stmt = $db->prepare("DELETE FROM experiences WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        redirect(SITE_URL . '/admin/experiences.php?success=1');
    } catch (Exception $e) {}
}

// Get experiences
try {
    $db = getDB();
    $stmt = $db->query("SELECT * FROM experiences ORDER BY start_date DESC");
    $experiences = $stmt->fetchAll();
} catch (Exception $e) {
    $experiences = [];
}

$pageTitle = 'Deneyimler';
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
        <h3 class="card-title">Tüm Deneyimler</h3>
        <a href="<?php echo SITE_URL; ?>/admin/experience-form.php" class="btn btn-primary">
            <i class="fas fa-plus"></i>
            Yeni Deneyim
        </a>
    </div>
    <div class="card-body">
        <?php if (empty($experiences)): ?>
        <div class="empty-state">
            <i class="fas fa-briefcase"></i>
            <p>Henüz deneyim eklenmemiş</p>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Pozisyon</th>
                        <th>Şirket</th>
                        <th>Tarih</th>
                        <th>Durum</th>
                        <th style="width: 120px;">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($experiences as $exp): ?>
                    <tr>
                        <td><?php echo $exp['id']; ?></td>
                        <td>
                            <div style="font-weight: 500;"><?php echo sanitize($exp['title']); ?></div>
                        </td>
                        <td><?php echo sanitize($exp['company']); ?></td>
                        <td>
                            <?php echo formatDate($exp['start_date'], 'm/Y'); ?> - 
                            <?php echo $exp['is_current'] ? 'Devam' : formatDate($exp['end_date'], 'm/Y'); ?>
                        </td>
                        <td>
                            <?php if ($exp['is_active']): ?>
                            <span class="badge badge-success">Aktif</span>
                            <?php else: ?>
                            <span class="badge badge-secondary">Pasif</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div style="display: flex; gap: 8px;">
                                <a href="<?php echo SITE_URL; ?>/admin/experience-form.php?id=<?php echo $exp['id']; ?>" class="btn btn-sm btn-secondary" title="Düzenle">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?php echo SITE_URL; ?>/admin/experiences.php?delete=<?php echo $exp['id']; ?>" class="btn btn-sm btn-danger btn-delete" title="Sil">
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

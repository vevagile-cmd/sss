<?php
require_once __DIR__ . '/../includes/config.php';
requireLogin();

// Handle delete
if (isset($_GET['delete'])) {
    try {
        $db = getDB();
        $stmt = $db->prepare("DELETE FROM skills WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        redirect(SITE_URL . '/admin/skills.php?success=1');
    } catch (Exception $e) {}
}

// Get skills
try {
    $db = getDB();
    $stmt = $db->query("SELECT * FROM skills ORDER BY category, sort_order");
    $skills = $stmt->fetchAll();
} catch (Exception $e) {
    $skills = [];
}

$pageTitle = 'Yetenekler';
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
        <h3 class="card-title">Tüm Yetenekler</h3>
        <a href="<?php echo SITE_URL; ?>/admin/skill-form.php" class="btn btn-primary">
            <i class="fas fa-plus"></i>
            Yeni Yetenek
        </a>
    </div>
    <div class="card-body">
        <?php if (empty($skills)): ?>
        <div class="empty-state">
            <i class="fas fa-code"></i>
            <p>Henüz yetenek eklenmemiş</p>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Yetenek</th>
                        <th>Kategori</th>
                        <th>Seviye</th>
                        <th style="width: 120px;">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($skills as $skill): ?>
                    <tr>
                        <td><?php echo $skill['id']; ?></td>
                        <td>
                            <div style="font-weight: 500;"><?php echo sanitize($skill['name']); ?></div>
                        </td>
                        <td><span class="badge badge-info"><?php echo sanitize($skill['category']); ?></span></td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <div style="flex: 1; max-width: 150px; height: 6px; background: var(--bg-tertiary); border-radius: 3px; overflow: hidden;">
                                    <div style="height: 100%; width: <?php echo $skill['level']; ?>%; background: var(--accent); border-radius: 3px;"></div>
                                </div>
                                <span style="font-family: var(--font-mono); font-size: 12px; color: var(--accent);">%<?php echo $skill['level']; ?></span>
                            </div>
                        </td>
                        <td>
                            <div style="display: flex; gap: 8px;">
                                <a href="<?php echo SITE_URL; ?>/admin/skill-form.php?id=<?php echo $skill['id']; ?>" class="btn btn-sm btn-secondary" title="Düzenle">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?php echo SITE_URL; ?>/admin/skills.php?delete=<?php echo $skill['id']; ?>" class="btn btn-sm btn-danger btn-delete" title="Sil">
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

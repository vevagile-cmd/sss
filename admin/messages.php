<?php
require_once __DIR__ . '/../includes/config.php';
requireLogin();

// Handle mark as read
if (isset($_GET['read'])) {
    try {
        $db = getDB();
        $stmt = $db->prepare("UPDATE contact_messages SET is_read = 1 WHERE id = ?");
        $stmt->execute([$_GET['read']]);
        redirect(SITE_URL . '/admin/messages.php');
    } catch (Exception $e) {}
}

// Handle delete
if (isset($_GET['delete'])) {
    try {
        $db = getDB();
        $stmt = $db->prepare("DELETE FROM contact_messages WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        redirect(SITE_URL . '/admin/messages.php');
    } catch (Exception $e) {}
}

// Get messages
try {
    $db = getDB();
    $stmt = $db->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
    $messages = $stmt->fetchAll();
} catch (Exception $e) {
    $messages = [];
}

$pageTitle = 'Mesajlar';
include __DIR__ . '/includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Gelen Mesajlar</h3>
    </div>
    <div class="card-body">
        <?php if (empty($messages)): ?>
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <p>Henüz mesaj yok</p>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 50px;">Durum</th>
                        <th>Gönderen</th>
                        <th>Konu</th>
                        <th>Mesaj</th>
                        <th>Tarih</th>
                        <th style="width: 120px;">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $message): ?>
                    <tr style="<?php echo !$message['is_read'] ? 'background: rgba(199, 252, 119, 0.02);' : ''; ?>">
                        <td>
                            <?php if (!$message['is_read']): ?>
                            <span class="badge badge-warning">Yeni</span>
                            <?php else: ?>
                            <span class="badge badge-success">Okundu</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div style="font-weight: 500;"><?php echo sanitize($message['name']); ?></div>
                            <div style="font-size: 12px; color: var(--text-muted);">
                                <a href="mailto:<?php echo sanitize($message['email']); ?>" style="color: var(--accent);"><?php echo sanitize($message['email']); ?></a>
                            </div>
                        </td>
                        <td><?php echo sanitize($message['subject']); ?></td>
                        <td>
                            <div style="max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                <?php echo sanitize($message['message']); ?>
                            </div>
                        </td>
                        <td><?php echo formatDate($message['created_at'], 'd.m.Y H:i'); ?></td>
                        <td>
                            <div style="display: flex; gap: 8px;">
                                <?php if (!$message['is_read']): ?>
                                <a href="<?php echo SITE_URL; ?>/admin/messages.php?read=<?php echo $message['id']; ?>" class="btn btn-sm btn-secondary" title="Okundu olarak işaretle">
                                    <i class="fas fa-check"></i>
                                </a>
                                <?php endif; ?>
                                <a href="mailto:<?php echo sanitize($message['email']); ?>?subject=Re: <?php echo urlencode($message['subject']); ?>" class="btn btn-sm btn-secondary" title="Yanıtla">
                                    <i class="fas fa-reply"></i>
                                </a>
                                <a href="<?php echo SITE_URL; ?>/admin/messages.php?delete=<?php echo $message['id']; ?>" class="btn btn-sm btn-danger btn-delete" title="Sil">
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

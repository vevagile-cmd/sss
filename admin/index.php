<?php
require_once __DIR__ . '/../includes/config.php';
requireLogin();

// Get statistics
try {
    $db = getDB();
    
    $stats = [
        'projects' => $db->query("SELECT COUNT(*) FROM projects WHERE is_active = 1")->fetchColumn(),
        'blog_posts' => $db->query("SELECT COUNT(*) FROM blog_posts WHERE is_published = 1")->fetchColumn(),
        'messages' => $db->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0")->fetchColumn(),
        'skills' => $db->query("SELECT COUNT(*) FROM skills WHERE is_active = 1")->fetchColumn(),
    ];
    
    // Get recent messages
    $stmt = $db->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5");
    $recentMessages = $stmt->fetchAll();
    
    // Get recent projects
    $stmt = $db->query("SELECT * FROM projects ORDER BY created_at DESC LIMIT 5");
    $recentProjects = $stmt->fetchAll();
    
} catch (Exception $e) {
    $stats = ['projects' => 0, 'blog_posts' => 0, 'messages' => 0, 'skills' => 0];
    $recentMessages = [];
    $recentProjects = [];
}

$pageTitle = 'Dashboard';
include __DIR__ . '/includes/header.php';
?>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon" style="background: rgba(199, 252, 119, 0.1); color: var(--accent);">
                <i class="fas fa-folder"></i>
            </div>
            <span class="stat-badge" style="background: rgba(199, 252, 119, 0.1); color: var(--accent);">Aktif</span>
        </div>
        <div class="stat-value"><?php echo $stats['projects']; ?></div>
        <div class="stat-label">Proje</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon" style="background: rgba(59, 130, 246, 0.1); color: #3b82f6;">
                <i class="fas fa-blog"></i>
            </div>
            <span class="stat-badge" style="background: rgba(59, 130, 246, 0.1); color: #3b82f6;">Yayında</span>
        </div>
        <div class="stat-value"><?php echo $stats['blog_posts']; ?></div>
        <div class="stat-label">Blog Yazısı</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon" style="background: rgba(234, 179, 8, 0.1); color: #eab308;">
                <i class="fas fa-envelope"></i>
            </div>
            <?php if ($stats['messages'] > 0): ?>
            <span class="stat-badge" style="background: rgba(234, 179, 8, 0.1); color: #eab308;"><?php echo $stats['messages']; ?> Yeni</span>
            <?php endif; ?>
        </div>
        <div class="stat-value"><?php echo $stats['messages']; ?></div>
        <div class="stat-label">Yeni Mesaj</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon" style="background: rgba(34, 197, 94, 0.1); color: #22c55e;">
                <i class="fas fa-code"></i>
            </div>
            <span class="stat-badge" style="background: rgba(34, 197, 94, 0.1); color: #22c55e;">Aktif</span>
        </div>
        <div class="stat-value"><?php echo $stats['skills']; ?></div>
        <div class="stat-label">Yetenek</div>
    </div>
</div>

<!-- Recent Content -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 24px; margin-bottom: 24px;">
    <!-- Recent Messages -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Son Mesajlar</h3>
            <a href="<?php echo SITE_URL; ?>/admin/messages.php" class="btn btn-sm btn-secondary">Tümünü Gör</a>
        </div>
        <div class="card-body">
            <?php if (empty($recentMessages)): ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>Henüz mesaj yok</p>
            </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Gönderen</th>
                            <th>Konu</th>
                            <th>Durum</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentMessages as $message): ?>
                        <tr>
                            <td>
                                <div style="font-weight: 500;"><?php echo sanitize($message['name']); ?></div>
                                <div style="font-size: 12px; color: var(--text-muted);"><?php echo sanitize($message['email']); ?></div>
                            </td>
                            <td><?php echo sanitize($message['subject']); ?></td>
                            <td>
                                <?php if ($message['is_read']): ?>
                                <span class="badge badge-success">Okundu</span>
                                <?php else: ?>
                                <span class="badge badge-warning">Yeni</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Recent Projects -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Son Projeler</h3>
            <a href="<?php echo SITE_URL; ?>/admin/projects.php" class="btn btn-sm btn-secondary">Tümünü Gör</a>
        </div>
        <div class="card-body">
            <?php if (empty($recentProjects)): ?>
            <div class="empty-state">
                <i class="fas fa-folder-open"></i>
                <p>Henüz proje yok</p>
            </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Proje</th>
                            <th>Kategori</th>
                            <th>Durum</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentProjects as $project): ?>
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <?php if ($project['image']): ?>
                                    <img src="<?php echo sanitize($project['image']); ?>" alt="" style="width: 40px; height: 40px; object-fit: cover; border-radius: 6px;">
                                    <?php endif; ?>
                                    <div>
                                        <div style="font-weight: 500;"><?php echo sanitize($project['title']); ?></div>
                                        <div style="font-size: 12px; color: var(--text-muted);"><?php echo formatDate($project['created_at']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge badge-info"><?php echo sanitize($project['category']); ?></span></td>
                            <td>
                                <?php if ($project['is_active']): ?>
                                <span class="badge badge-success">Aktif</span>
                                <?php else: ?>
                                <span class="badge badge-secondary">Pasif</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Hızlı İşlemler</h3>
    </div>
    <div class="card-body">
        <div style="display: flex; flex-wrap: wrap; gap: 12px;">
            <a href="<?php echo SITE_URL; ?>/admin/project-form.php" class="btn btn-primary">
                <i class="fas fa-plus"></i>
                Yeni Proje
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/blog-form.php" class="btn btn-primary">
                <i class="fas fa-plus"></i>
                Yeni Blog Yazısı
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/skill-form.php" class="btn btn-secondary">
                <i class="fas fa-plus"></i>
                Yeni Yetenek
            </a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

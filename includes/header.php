<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Notification.php';

if (!isLoggedIn()) redirect('/auth/login.php');

$db = (new Database())->getConnection();
$notifModel = new Notification($db);
$unreadNotifs = $notifModel->getUnreadCount($_SESSION['user_id']);
$notifications = $notifModel->getByUserId($_SESSION['user_id'], 5);

$role = getCurrentUserRole();
$dashboardUrl = BASE_URL . '/' . $role . '/dashboard.php';
?>
<header class="app-header">
    <div class="header-left">
        <button class="sidebar-toggle" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        <a href="<?= $dashboardUrl ?>" class="header-brand">
            <div class="brand-icon-sm"><i class="fas fa-map-marked-alt"></i></div>
            <span>GeoSurvey</span>
        </a>
    </div>

    <div class="header-search">
        <div class="search-wrapper">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Search engineers, services..." id="globalSearch">
        </div>
    </div>

    <div class="header-right">
        <!-- Notifications -->
        <div class="header-notif" id="notifDropdown">
            <button class="icon-btn" onclick="toggleNotifications()">
                <i class="fas fa-bell"></i>
                <?php if ($unreadNotifs > 0): ?>
                <span class="badge"><?= $unreadNotifs ?></span>
                <?php endif; ?>
            </button>
            <div class="notif-panel" id="notifPanel">
                <div class="notif-header">
                    <h4>Notifications</h4>
                    <a href="#" onclick="markAllRead()">Mark all read</a>
                </div>
                <div class="notif-list">
                    <?php if (empty($notifications)): ?>
                    <div class="notif-empty">
                        <i class="fas fa-bell-slash"></i>
                        <p>No notifications</p>
                    </div>
                    <?php else: ?>
                    <?php foreach ($notifications as $notif): ?>
                    <div class="notif-item <?= $notif['is_read'] ? '' : 'unread' ?>">
                        <div class="notif-icon <?= $notif['type'] ?>">
                            <i class="fas <?= $notif['type'] === 'appointment' ? 'fa-calendar' : ($notif['type'] === 'payment' ? 'fa-credit-card' : 'fa-bell') ?>"></i>
                        </div>
                        <div class="notif-content">
                            <p class="notif-title"><?= htmlspecialchars($notif['title']) ?></p>
                            <p class="notif-msg"><?= htmlspecialchars(substr($notif['message'], 0, 60)) ?>...</p>
                            <span class="notif-time"><?= date('M d, h:i A', strtotime($notif['created_at'])) ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <div class="notif-footer">
                    <a href="<?= BASE_URL ?>/<?= $role ?>/notifications.php">View all notifications</a>
                </div>
            </div>
        </div>

        <!-- User Menu -->
        <div class="header-user" id="userDropdown">
            <button class="user-btn" onclick="toggleUserMenu()">
                <img src="<?= UPLOADS_URL ?>/profiles/<?= $_SESSION['profile_photo'] ?? 'default_avatar.png' ?>" 
                     alt="Profile" class="user-avatar"
                     onerror="this.src='<?= ASSETS_URL ?>/images/default_avatar.png'">
                <div class="user-info">
                    <span class="user-name"><?= htmlspecialchars($_SESSION['name']) ?></span>
                    <span class="user-role"><?= ucfirst($role) ?></span>
                </div>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="user-menu" id="userMenu">
                <a href="<?= BASE_URL ?>/<?= $role ?>/profile.php">
                    <i class="fas fa-user"></i> My Profile
                </a>
                <a href="<?= BASE_URL ?>/<?= $role ?>/settings.php">
                    <i class="fas fa-cog"></i> Settings
                </a>
                <div class="menu-divider"></div>
                <a href="<?= BASE_URL ?>/auth/logout.php" class="logout-link">
                    <i class="fas fa-sign-out-alt"></i> Sign Out
                </a>
            </div>
        </div>
    </div>
</header>

<script>
function toggleNotifications() {
    const panel = document.getElementById('notifPanel');
    panel.classList.toggle('show');
    document.getElementById('userMenu').classList.remove('show');
}

function toggleUserMenu() {
    const menu = document.getElementById('userMenu');
    menu.classList.toggle('show');
    document.getElementById('notifPanel').classList.remove('show');
}

function markAllRead() {
    fetch('<?= BASE_URL ?>/api/notifications.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({action: 'mark_all_read'})
    }).then(() => {
        document.querySelectorAll('.notif-item.unread').forEach(el => el.classList.remove('unread'));
        document.querySelector('.header-notif .badge')?.remove();
    });
}

document.addEventListener('click', function(e) {
    if (!e.target.closest('#notifDropdown')) {
        document.getElementById('notifPanel').classList.remove('show');
    }
    if (!e.target.closest('#userDropdown')) {
        document.getElementById('userMenu').classList.remove('show');
    }
});
</script>

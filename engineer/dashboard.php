<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../models/Appointment.php';
require_once '../models/Engineer.php';

if (!isLoggedIn() || !hasRole('engineer')) redirect('/auth/login.php');

$db = (new Database())->getConnection();
$engineerModel = new Engineer($db);
$appointmentModel = new Appointment($db);

$engineer = $engineerModel->getByUserId($_SESSION['user_id']);
if (!$engineer) redirect('/auth/login.php');

$appointments = $appointmentModel->getByEngineerId($engineer['id']);
$stats = [
    'total' => count($appointments),
    'pending' => count(array_filter($appointments, fn($a) => $a['status'] === 'pending')),
    'confirmed' => count(array_filter($appointments, fn($a) => $a['status'] === 'confirmed')),
    'completed' => count(array_filter($appointments, fn($a) => $a['status'] === 'completed')),
];
$upcoming = array_filter($appointments, fn($a) => in_array($a['status'], ['pending', 'confirmed', 'in_progress']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Engineer Dashboard - GeoSurvey Portal</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="app-body">

<?php include '../includes/header.php'; ?>

<div class="app-layout">
    <?php include '../includes/sidebar_engineer.php'; ?>

    <main class="main-content">
        <div class="welcome-banner engineer-banner">
            <div class="welcome-text">
                <h1>Welcome, <?= htmlspecialchars(explode(' ', $_SESSION['name'])[0]) ?>! 🔧</h1>
                <p>You have <strong><?= $stats['pending'] ?></strong> pending appointments today.</p>
            </div>
            <div class="welcome-actions">
                <a href="schedule.php" class="btn-primary">
                    <i class="fas fa-clock"></i> Set Availability
                </a>
                <a href="appointments.php" class="btn-outline">
                    <i class="fas fa-calendar-alt"></i> View Appointments
                </a>
            </div>
        </div>

        <!-- Engineer Profile Card -->
        <div class="engineer-profile-banner">
            <div class="eng-profile-left">
                <img src="<?= UPLOADS_URL ?>/profiles/<?= $engineer['profile_photo'] ?? 'default_avatar.png' ?>" 
                     alt="" onerror="this.src='<?= ASSETS_URL ?>/images/default_avatar.png'">
                <div>
                    <h3><?= htmlspecialchars($engineer['name']) ?></h3>
                    <p><?= htmlspecialchars($engineer['specialization']) ?></p>
                    <div class="eng-rating-display">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                        <i class="fas fa-star <?= $i <= round($engineer['rating']) ? 'filled' : '' ?>"></i>
                        <?php endfor; ?>
                        <span><?= number_format($engineer['rating'], 1) ?> (<?= $engineer['total_reviews'] ?> reviews)</span>
                    </div>
                </div>
            </div>
            <div class="eng-profile-right">
                <div class="availability-toggle">
                    <span>Availability Status:</span>
                    <select id="availabilitySelect" onchange="updateAvailability(this.value)">
                        <option value="available" <?= $engineer['availability_status'] === 'available' ? 'selected' : '' ?>>Available</option>
                        <option value="busy" <?= $engineer['availability_status'] === 'busy' ? 'selected' : '' ?>>Busy</option>
                        <option value="offline" <?= $engineer['availability_status'] === 'offline' ? 'selected' : '' ?>>Offline</option>
                    </select>
                </div>
                <a href="profile.php" class="btn-outline-sm">Edit Profile</a>
            </div>
        </div>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card" style="--accent: #667eea;">
                <div class="stat-icon"><i class="fas fa-calendar-alt"></i></div>
                <div class="stat-info">
                    <span class="stat-value"><?= $stats['total'] ?></span>
                    <span class="stat-label">Total Assignments</span>
                </div>
            </div>
            <div class="stat-card" style="--accent: #f093fb;">
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
                <div class="stat-info">
                    <span class="stat-value"><?= $stats['pending'] ?></span>
                    <span class="stat-label">Pending</span>
                </div>
            </div>
            <div class="stat-card" style="--accent: #4facfe;">
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                <div class="stat-info">
                    <span class="stat-value"><?= $stats['confirmed'] ?></span>
                    <span class="stat-label">Confirmed</span>
                </div>
            </div>
            <div class="stat-card" style="--accent: #43e97b;">
                <div class="stat-icon"><i class="fas fa-trophy"></i></div>
                <div class="stat-info">
                    <span class="stat-value"><?= $stats['completed'] ?></span>
                    <span class="stat-label">Completed</span>
                </div>
            </div>
        </div>

        <!-- Upcoming Appointments -->
        <div class="dashboard-card">
            <div class="card-header">
                <h3><i class="fas fa-calendar-alt"></i> Upcoming Appointments</h3>
                <a href="appointments.php" class="card-link">View All</a>
            </div>
            <div class="card-body">
                <?php if (empty($upcoming)): ?>
                <div class="empty-state">
                    <i class="fas fa-calendar-check"></i>
                    <h4>No upcoming appointments</h4>
                    <p>Your schedule is clear</p>
                </div>
                <?php else: ?>
                <div class="appointments-list">
                    <?php foreach (array_slice($upcoming, 0, 5) as $apt): ?>
                    <div class="appointment-item">
                        <div class="apt-engineer">
                            <img src="<?= UPLOADS_URL ?>/profiles/<?= $apt['client_photo'] ?? 'default_avatar.png' ?>" 
                                 alt="" onerror="this.src='<?= ASSETS_URL ?>/images/default_avatar.png'">
                            <div>
                                <strong><?= htmlspecialchars($apt['client_name']) ?></strong>
                                <span><?= htmlspecialchars($apt['client_phone'] ?? '') ?></span>
                            </div>
                        </div>
                        <div class="apt-service">
                            <i class="fas fa-map"></i>
                            <?= htmlspecialchars($apt['service_type']) ?>
                        </div>
                        <div class="apt-date">
                            <i class="fas fa-calendar"></i>
                            <?= date('M d, Y', strtotime($apt['appointment_date'])) ?>
                            <span><?= date('h:i A', strtotime($apt['appointment_time'])) ?></span>
                        </div>
                        <span class="status-badge <?= $apt['status'] ?>"><?= ucfirst(str_replace('_', ' ', $apt['status'])) ?></span>
                        <a href="appointments.php?id=<?= $apt['id'] ?>" class="apt-action">
                            <i class="fas fa-eye"></i>
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<?php include '../includes/chatbot.php'; ?>
<script src="../assets/js/chatbot.js"></script>
<script>
const BASE_URL = '<?= BASE_URL ?>';
const ENGINEER_ID = <?= $engineer['id'] ?>;

function updateAvailability(status) {
    fetch(BASE_URL + '/api/engineer.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({action: 'update_availability', status: status})
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const badge = document.querySelector('.availability-dot');
            if (badge) {
                badge.className = 'availability-dot ' + status;
            }
        }
    });
}
</script>
</body>
</html>

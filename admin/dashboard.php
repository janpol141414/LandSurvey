<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../models/Appointment.php';
require_once '../models/Payment.php';
require_once '../models/User.php';
require_once '../models/Engineer.php';

if (!isLoggedIn() || !hasRole('admin')) redirect('/auth/login.php');

$db = (new Database())->getConnection();
$appointmentModel = new Appointment($db);
$paymentModel = new Payment($db);
$userModel = new User($db);
$engineerModel = new Engineer($db);

$appointmentStats = $appointmentModel->getStats();
$paymentStats = $paymentModel->getStats();

$recentAppointments = $appointmentModel->getAll();
$recentAppointments = array_slice($recentAppointments, 0, 10);

$pendingPayments = $paymentModel->getAll(['status' => 'pending']);

$totalUsers = count($userModel->getAll());
$totalEngineers = count($engineerModel->getAll());
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - GeoSurvey Portal</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="app-body">

<?php include '../includes/header.php'; ?>

<div class="app-layout">
    <?php include '../includes/sidebar_admin.php'; ?>

    <main class="main-content">
        <div class="welcome-banner admin-banner">
            <div class="welcome-text">
                <h1>Admin Dashboard 🛠️</h1>
                <p>System overview and management</p>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid-admin">
            <div class="stat-card" style="--accent: #667eea;">
                <div class="stat-icon"><i class="fas fa-calendar-alt"></i></div>
                <div class="stat-info">
                    <span class="stat-value"><?= $appointmentStats['total'] ?></span>
                    <span class="stat-label">Total Appointments</span>
                </div>
                <div class="stat-breakdown">
                    <span>Pending: <?= $appointmentStats['pending'] ?></span>
                    <span>Completed: <?= $appointmentStats['completed'] ?></span>
                </div>
            </div>

            <div class="stat-card" style="--accent: #f093fb;">
                <div class="stat-icon"><i class="fas fa-credit-card"></i></div>
                <div class="stat-info">
                    <span class="stat-value">₱<?= number_format($paymentStats['total_revenue'] ?? 0, 0) ?></span>
                    <span class="stat-label">Total Revenue</span>
                </div>
                <div class="stat-breakdown">
                    <span>Verified: <?= $paymentStats['verified'] ?></span>
                    <span>Pending: <?= $paymentStats['pending'] ?></span>
                </div>
            </div>

            <div class="stat-card" style="--accent: #4facfe;">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-info">
                    <span class="stat-value"><?= $totalUsers ?></span>
                    <span class="stat-label">Total Users</span>
                </div>
            </div>

            <div class="stat-card" style="--accent: #43e97b;">
                <div class="stat-icon"><i class="fas fa-hard-hat"></i></div>
                <div class="stat-info">
                    <span class="stat-value"><?= $totalEngineers ?></span>
                    <span class="stat-label">Engineers</span>
                </div>
            </div>
        </div>

        <div class="dashboard-grid">
            <!-- Recent Appointments -->
            <div class="dashboard-card wide">
                <div class="card-header">
                    <h3><i class="fas fa-calendar-alt"></i> Recent Appointments</h3>
                    <a href="appointments.php" class="card-link">View All</a>
                </div>
                <div class="card-body">
                    <?php if (empty($recentAppointments)): ?>
                    <div class="empty-state small">
                        <i class="fas fa-calendar-times"></i>
                        <p>No appointments yet</p>
                    </div>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Client</th>
                                    <th>Engineer</th>
                                    <th>Service</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_slice($recentAppointments, 0, 8) as $apt): ?>
                                <tr>
                                    <td>
                                        <div class="table-user">
                                            <img src="<?= UPLOADS_URL ?>/profiles/<?= $apt['client_photo'] ?? 'default_avatar.png' ?>" 
                                                 alt="" onerror="this.src='<?= ASSETS_URL ?>/images/default_avatar.png'">
                                            <span><?= htmlspecialchars($apt['client_name']) ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="table-user">
                                            <img src="<?= UPLOADS_URL ?>/profiles/<?= $apt['engineer_photo'] ?? 'default_avatar.png' ?>" 
                                                 alt="" onerror="this.src='<?= ASSETS_URL ?>/images/default_avatar.png'">
                                            <span><?= htmlspecialchars($apt['engineer_name']) ?></span>
                                        </div>
                                    </td>
                                    <td><?= htmlspecialchars($apt['service_type']) ?></td>
                                    <td><?= date('M d, Y', strtotime($apt['appointment_date'])) ?></td>
                                    <td><span class="status-badge <?= $apt['status'] ?>"><?= ucfirst(str_replace('_', ' ', $apt['status'])) ?></span></td>
                                    <td><a href="appointments.php?id=<?= $apt['id'] ?>" class="btn-table-action"><i class="fas fa-eye"></i></a></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Pending Payments -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h3><i class="fas fa-credit-card"></i> Pending Payments</h3>
                    <a href="payments.php" class="card-link">View All</a>
                </div>
                <div class="card-body">
                    <?php if (empty($pendingPayments)): ?>
                    <div class="empty-state small">
                        <i class="fas fa-check-circle"></i>
                        <p>No pending payments</p>
                    </div>
                    <?php else: ?>
                    <?php foreach (array_slice($pendingPayments, 0, 5) as $pay): ?>
                    <div class="payment-mini-item">
                        <div class="pay-info">
                            <strong><?= htmlspecialchars($pay['client_name']) ?></strong>
                            <span><?= htmlspecialchars($pay['service_type']) ?></span>
                        </div>
                        <div class="pay-right">
                            <span class="pay-amount">₱<?= number_format($pay['amount'], 2) ?></span>
                            <a href="payments.php?id=<?= $pay['id'] ?>" class="btn-verify-sm">Verify</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
</div>

<script src="../assets/js/dashboard.js"></script>
</body>
</html>

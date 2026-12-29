<?php
// dashboard.php - User Dashboard Page
session_start();

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    $_SESSION['user_logged_in'] = true;
    $_SESSION['user_name'] = 'John Doe';
    $_SESSION['user_email'] = 'peter.john@email.com';
    $_SESSION['user_phone'] = '01234567890';
}

$currentUser = $_SESSION['user_name'];

// Handle AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    header('Content-Type: application/json');
    $input = json_decode(file_get_contents('php://input'), true);
    
    if ($input && isset($input['action']) && $input['action'] === 'logout') {
        session_destroy();
        session_start();
        $_SESSION['user_logged_in'] = true;
        $_SESSION['user_name'] = 'John Doe';
        $_SESSION['user_email'] = 'peter.john@email.com';
        $_SESSION['user_phone'] = '01234567890';
        echo json_encode(['success' => true]);
        exit;
    }
}

include 'header.php';
?>

<style>
    .dashboard-page { padding: 2rem 5%; }
    .dashboard-hero {
        background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
        color: white; padding: 2rem; border-radius: 1rem; margin-bottom: 2rem;
    }
    .dashboard-hero h2 { font-size: 2rem; margin-bottom: 0.5rem; }
    
    .stats-grid {
        display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem; margin-bottom: 2rem;
    }
    .stat-card {
        background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
        padding: 1.5rem; border-radius: 1rem; text-align: center; color: white;
    }
    .stat-card i { font-size: 2rem; margin-bottom: 0.5rem; }
    .stat-card h3 { font-size: 1.8rem; }
    
    .profile-card {
        background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
        padding: 1.5rem; border-radius: 1rem; margin-bottom: 2rem; color: white;
    }
    .bookings-table {
        width: 100%; background: white; border-radius: 1rem;
        overflow-x: auto; color: var(--text-dark);
    }
    .bookings-table h3 {
        padding: 1rem; background: var(--primary); color: white; margin: 0;
        border-radius: 1rem 1rem 0 0;
    }
    .bookings-table table { width: 100%; border-collapse: collapse; }
    .bookings-table th, .bookings-table td { padding: 1rem; text-align: left; border-bottom: 1px solid #eee; }
    .bookings-table th { background: var(--primary); color: white; }
    .status-badge {
        background: #4CAF50; color: white; padding: 0.2rem 0.8rem;
        border-radius: 20px; font-size: 0.8rem; display: inline-block;
    }
    .status-scheduled { background: var(--accent); color: var(--primary-dark); }
</style>

<section class="dashboard-page">
    <div class="dashboard-hero">
        <h2><i class="fas fa-tachometer-alt"></i> Welcome, <?php echo htmlspecialchars($currentUser); ?>!</h2>
        <p>At your Plumber Home, we are here to help you with all your plumbing needs.</p>
    </div>
    
    <div class="stats-grid">
        <div class="stat-card"><i class="fas fa-wrench"></i><h3>Plumbed</h3><p>Service Status</p></div>
        <div class="stat-card"><i class="fas fa-broom"></i><h3>Cleaned</h3><p>Service Status</p></div>
        <div class="stat-card"><i class="fas fa-calendar-check"></i><h3>Scheduled</h3><p>Service Status</p></div>
        <div class="stat-card"><i class="fas fa-check-circle"></i><h3>Completed</h3><p>Status</p></div>
    </div>
    
    <div class="profile-card">
        <h3><i class="fas fa-user"></i> Profile</h3>
        <p><strong><?php echo htmlspecialchars($currentUser); ?></strong></p>
        <p><?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
        <p><?php echo htmlspecialchars($_SESSION['user_phone']); ?></p>
    </div>
    
    <div class="bookings-table">
        <h3><i class="fas fa-calendar-alt"></i> My Bookings</h3>
        <table>
            <thead>
                <tr><th>Service</th><th>Date</th><th>Time</th><th>Status</th></tr>
            </thead>
            <tbody>
                <?php
                $defaultBookings = [
                    ['service' => 'Plumbing', 'date' => '25 May, 2024', 'time' => '10:00 AM', 'status' => 'Completed'],
                    ['service' => 'Cleaning', 'date' => '27 May, 2024', 'time' => '12:00 PM', 'status' => 'Completed']
                ];
                
                if (isset($_SESSION['bookings']) && count($_SESSION['bookings']) > 0) {
                    foreach (array_reverse($_SESSION['bookings']) as $booking) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($booking['service_type']) . "</td>";
                        echo "<td>" . htmlspecialchars($booking['booking_date']) . "</td>";
                        echo "<td>" . htmlspecialchars($booking['time_slot']) . "</td>";
                        echo "<td><span class='status-badge status-scheduled'>Scheduled</span></td>";
                        echo "</tr>";
                    }
                }
                
                foreach ($defaultBookings as $booking) {
                    echo "<tr>";
                    echo "<td>{$booking['service']}</td>";
                    echo "<td>{$booking['date']}</td>";
                    echo "<td>{$booking['time']}</td>";
                    echo "<td><span class='status-badge'>{$booking['status']}</span></td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</section>

<?php include 'footer.php'; ?>
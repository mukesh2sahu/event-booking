<?php
$pageTitle = "Admin Dashboard";
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    header("Location: " . BASE_URL . "/login.php");
    exit();
}

// Fetch summary stats
$total_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'")->fetch_assoc()['count'];
$total_events = $conn->query("SELECT COUNT(*) as count FROM events")->fetch_assoc()['count'];
$total_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings")->fetch_assoc()['count'];
$total_revenue = $conn->query("SELECT SUM(total_amount) as total FROM bookings WHERE payment_status = 'completed'")->fetch_assoc()['total'] ?? 0;

require_once '../includes/header.php';
?>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem;">
        <h1 style="font-size: 2.5rem; letter-spacing: -2px;">Admin Overview</h1>
        <div style="display: flex; gap: 1rem;">
            <a href="manage-events.php" class="btn btn-primary">Manage Events</a>
            <a href="manage-bookings.php" class="btn btn-ghost">All Bookings</a>
        </div>
    </div>

    <div class="grid" style="grid-template-columns: repeat(4, 1fr);">
        <div class="glass-card" style="padding: 1.5rem;">
            <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.5rem; text-transform: uppercase; font-weight: 700;">Total Users</p>
            <h3 style="font-size: 2rem;"><?php echo $total_users; ?></h3>
        </div>
        <div class="glass-card" style="padding: 1.5rem;">
            <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.5rem; text-transform: uppercase; font-weight: 700;">Active Events</p>
            <h3 style="font-size: 2rem;"><?php echo $total_events; ?></h3>
        </div>
        <div class="glass-card" style="padding: 1.5rem;">
            <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.5rem; text-transform: uppercase; font-weight: 700;">Bookings</p>
            <h3 style="font-size: 2rem;"><?php echo $total_bookings; ?></h3>
        </div>
        <div class="glass-card" style="padding: 1.5rem; border-color: var(--success);">
            <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.5rem; text-transform: uppercase; font-weight: 700;">Revenue</p>
            <h3 style="font-size: 2rem; color: var(--success);"><?php echo formatCurrency($total_revenue); ?></h3>
        </div>
    </div>

    <!-- Recent Bookings Table -->
    <div class="glass-card" style="margin-top: 3rem;">
        <h3 style="margin-bottom: 1.5rem;">Recent Bookings</h3>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>User</th>
                        <th>Event</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $bookings = $conn->query("
                        SELECT b.*, u.full_name, e.title as event_title 
                        FROM bookings b 
                        JOIN users u ON b.user_id = u.id 
                        JOIN events e ON b.event_id = e.id 
                        ORDER BY b.booking_date DESC LIMIT 5
                    ");
                    while($b = $bookings->fetch_assoc()):
                    ?>
                    <tr>
                        <td>#<?php echo $b['id']; ?></td>
                        <td><?php echo $b['full_name']; ?></td>
                        <td><?php echo $b['event_title']; ?></td>
                        <td><?php echo formatCurrency($b['total_amount']); ?></td>
                        <td><?php echo date('M d, Y', strtotime($b['booking_date'])); ?></td>
                        <td><span style="color: <?php echo $b['payment_status'] === 'completed' ? 'var(--success)' : 'var(--danger)'; ?>"><?php echo strtoupper($b['payment_status']); ?></span></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

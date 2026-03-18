<?php
$pageTitle = "Manage All Bookings";
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    header("Location: " . BASE_URL . "/login.php");
    exit();
}

$message = '';

// Handle Status Change (Simple simulation)
if (isset($_GET['cancel'])) {
    $id = (int)$_GET['cancel'];
    // In a real app, refund logic would go here
    $stmt = $conn->prepare("UPDATE bookings SET payment_status = 'cancelled' WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = "Booking cancelled successfully!";
    }
}

require_once '../includes/header.php';
?>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 3rem;">
        <h1 style="font-size: 2.5rem; letter-spacing: -2px;">All Bookings</h1>
        <a href="dashboard.php" class="btn btn-ghost"><i data-lucide="arrow-left"></i> Back to Dashboard</a>
    </div>

    <?php if($message): ?>
        <div class="status-message" style="background: rgba(16, 185, 129, 0.1); border: 1px solid var(--success); padding: 1rem; border-radius: 0.75rem; color: var(--success); margin-bottom: 1.5rem;">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <div class="glass-card">
        <h3 style="margin-bottom: 1.5rem;">Recent Activity</h3>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>User</th>
                        <th>Event</th>
                        <th>Ticket Code</th>
                        <th>Date</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $bookings = $conn->query("
                        SELECT b.*, u.full_name, e.title as event_title 
                        FROM bookings b 
                        JOIN users u ON b.user_id = u.id 
                        JOIN events e ON b.event_id = e.id 
                        ORDER BY b.booking_date DESC
                    ");
                    while($b = $bookings->fetch_assoc()):
                    ?>
                    <tr>
                        <td style="font-weight: 600;">#<?php echo $b['id']; ?></td>
                        <td><?php echo $b['full_name']; ?></td>
                        <td style="color: var(--text-muted);"><?php echo $b['event_title']; ?></td>
                        <td style="font-family: monospace; color: var(--primary);"><?php echo $b['ticket_code']; ?></td>
                        <td><?php echo date('M d, Y', strtotime($b['booking_date'])); ?></td>
                        <td><?php echo formatCurrency($b['total_amount']); ?></td>
                        <td>
                            <span style="color: <?php echo $b['payment_status'] === 'completed' ? 'var(--success)' : ($b['payment_status'] === 'cancelled' ? 'var(--danger)' : 'var(--accent)'); ?>;">
                                <?php echo strtoupper($b['payment_status']); ?>
                            </span>
                        </td>
                        <td>
                            <?php if($b['payment_status'] !== 'cancelled'): ?>
                                <a href="?cancel=<?php echo $b['id']; ?>" class="btn btn-ghost" style="padding: 0.5rem; border: none; font-size: 0.75rem; color: var(--danger);" onclick="return confirm('Cancel this booking?')">Cancel</a>
                            <?php else: ?>
                                <span style="font-size: 0.75rem; color: var(--text-muted);">No actions</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

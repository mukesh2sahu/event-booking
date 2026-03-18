<?php
$pageTitle = "My Tickets";
require_once 'includes/header.php';

if (!isLoggedIn()) redirect('login.php');

$user_id = $_SESSION['user_id'];
$bookings = $conn->query("
    SELECT b.*, e.title as event_title, e.event_date, e.location 
    FROM bookings b 
    JOIN events e ON b.event_id = e.id 
    WHERE b.user_id = $user_id 
    ORDER BY b.booking_date DESC
");
?>

<div class="container">
    <h1 style="font-size: 2.5rem; letter-spacing: -2px; margin-bottom: 3rem;">Your Event Admission Tickets</h1>

    <div class="grid">
        <?php if($bookings->num_rows > 0): ?>
            <?php while($b = $bookings->fetch_assoc()): ?>
                <div class="glass-card">
                    <p style="text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.1rem; color: var(--accent); font-weight: 700; margin-bottom: 0.25rem;">#<?php echo $b['ticket_code']; ?></p>
                    <h3 style="margin-bottom: 1rem;"><?php echo $b['event_title']; ?></h3>
                    
                    <div style="color: var(--text-muted); font-size: 0.875rem; display: flex; flex-direction: column; gap: 0.5rem; margin-bottom: 1.5rem;">
                        <span style="display: flex; align-items: center; gap: 0.5rem;"><i data-lucide="map-pin" style="width: 14px;"></i> <?php echo $b['location']; ?></span>
                        <span style="display: flex; align-items: center; gap: 0.5rem;"><i data-lucide="calendar" style="width: 14px;"></i> <?php echo date('M d, Y', strtotime($b['event_date'])); ?></span>
                    </div>

                    <a href="ticket.php?id=<?php echo $b['id']; ?>" class="btn btn-ghost" style="width: 100%; justify-content: center;">
                        View Ticket <i data-lucide="external-link"></i>
                    </a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="text-align: center; grid-column: 1 / -1; padding: 4rem;">
                <h3 style="color: var(--text-muted);">You haven't booked any tickets yet.</h3>
                <a href="index.php" class="btn btn-primary" style="margin-top: 1.5rem;">Explore Events</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

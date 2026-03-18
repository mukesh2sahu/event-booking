<?php
$pageTitle = "Explore Events";
require_once 'includes/header.php';

// Fetch Events
$events = $conn->query("SELECT * FROM events ORDER BY event_date ASC");
?>

<div class="container">
    <header style="margin-bottom: 4rem; text-align: center;">
        <h1 style="font-size: 3.5rem; letter-spacing: -2px; margin-bottom: 1rem; color: var(--text-white);">EventFlow</h1>
        <p style="color: var(--text-muted); font-size: 1.25rem;">Discover, Book, and Experience Premium Events</p>
    </header>

    <div class="grid">
        <?php if($events->num_rows > 0): ?>
            <?php while($ev = $events->fetch_assoc()): ?>
                <div class="glass-card event-card">
                    <img src="<?php echo $ev['image_url'] ? $ev['image_url'] : 'https://images.unsplash.com/photo-1540575861501-7ad0582373f3?q=80&w=600&auto=format&fit=crop'; ?>" alt="<?php echo $ev['title']; ?>">
                    <div class="event-tag"><?php echo formatCurrency($ev['price']); ?></div>
                    <h3 class="event-title"><?php echo $ev['title']; ?></h3>
                    <div class="event-meta">
                        <div><i data-lucide="map-pin" style="width: 14px;"></i> <?php echo $ev['location']; ?></div>
                        <div><i data-lucide="calendar" style="width: 14px;"></i> <?php echo date('M d, Y • H:i', strtotime($ev['event_date'])); ?></div>
                        <div style="color: <?php echo $ev['available_seats'] > 0 ? 'var(--accent)' : 'var(--danger)'; ?>;">
                            <i data-lucide="ticket" style="width: 14px;"></i> 
                            <?php echo $ev['available_seats'] > 0 ? $ev['available_seats'] . ' seats left' : 'Sold Out'; ?>
                        </div>
                    </div>
                    <a href="event-details.php?id=<?php echo $ev['id']; ?>" class="btn btn-primary" style="width: 100%; justify-content: center; margin-top: 1rem;">View Details</a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="text-align: center; grid-column: 1 / -1; padding: 4rem;">
                <h3 style="color: var(--text-muted);">No events found. Stay tuned!</h3>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

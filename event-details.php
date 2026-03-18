<?php
$pageTitle = "Event Details";
require_once 'includes/header.php';

if (!isset($_GET['id'])) redirect('index.php');

$id = (int)$_GET['id'];
$stmt = $conn->prepare("SELECT * FROM events WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$ev = $stmt->get_result()->fetch_assoc();

if (!$ev) redirect('index.php');

$is_admin = isAdmin();
$is_logged = isLoggedIn();
?>

<div class="container">
    <div style="display: flex; gap: 4rem; margin-top: 3rem; align-items: start; flex-wrap: wrap;">
        <!-- Image Area -->
        <div style="flex: 1.5; min-width: 300px;">
            <img src="<?php echo $ev['image_url'] ? $ev['image_url'] : 'https://images.unsplash.com/photo-1540575861501-7ad0582373f3?q=80&w=1200&auto=format&fit=crop'; ?>" alt="<?php echo $ev['title']; ?>" style="width: 100%; border-radius: 2rem; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);">
        </div>

        <!-- Info Area -->
        <div style="flex: 1; min-width: 300px;">
            <p style="text-transform: uppercase; letter-spacing: 0.1em; color: var(--accent); font-weight: 700; margin-bottom: 0.5rem;"><?php echo date('M d, Y', strtotime($ev['event_date'])); ?></p>
            <h1 style="font-size: 3rem; letter-spacing: -2px; line-height: 1.1; margin-bottom: 1.5rem;"><?php echo $ev['title']; ?></h1>
            
            <div style="display: flex; gap: 2rem; margin-bottom: 2rem;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">Price</p>
                    <p style="font-size: 1.5rem; font-weight: 600; color: var(--success);"><?php echo formatCurrency($ev['price']); ?></p>
                </div>
                <div>
                    <p style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">Available Seats</p>
                    <p style="font-size: 1.5rem; font-weight: 600; color: var(--accent);"><?php echo $ev['available_seats']; ?> / <?php echo $ev['total_seats']; ?></p>
                </div>
            </div>

            <div class="glass-card" style="margin-bottom: 2rem;">
                <p style="font-size: 1.1rem; color: var(--text-muted); line-height: 1.8;">
                    <?php echo nl2br($ev['description']); ?>
                </p>
                <div style="margin-top: 1.5rem; border-top: 1px solid var(--glass-border); padding-top: 1.5rem; display: flex; flex-direction: column; gap: 0.75rem;">
                    <div style="display: flex; align-items: center; gap: 0.75rem; color: var(--text-white); font-weight: 500;">
                        <i data-lucide="map-pin" style="color: var(--accent);"></i> <?php echo $ev['location']; ?>
                    </div>
                    <div style="display: flex; align-items: center; gap: 0.75rem; color: var(--text-white); font-weight: 500;">
                        <i data-lucide="clock" style="color: var(--accent);"></i> Starts at <?php echo date('H:i', strtotime($ev['event_date'])); ?>
                    </div>
                </div>
            </div>

            <?php if($ev['available_seats'] > 0): ?>
                <?php if($is_logged): ?>
                    <form action="checkout.php" method="POST">
                        <input type="hidden" name="event_id" value="<?php echo $ev['id']; ?>">
                        <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; height: 4rem; font-size: 1.25rem;">
                            Book My Ticket <i data-lucide="ticket"></i>
                        </button>
                    </form>
                <?php else: ?>
                    <a href="login.php" class="btn btn-primary" style="width: 100%; justify-content: center; height: 4rem; font-size: 1.25rem;">
                        Login to Book <i data-lucide="log-in"></i>
                    </a>
                <?php endif; ?>
            <?php else: ?>
                <button disabled class="btn btn-ghost" style="width: 100%; justify-content: center; height: 4rem; font-size: 1.25rem; opacity: 0.5; cursor: not-allowed;">
                    Event Sold Out <i data-lucide="frown"></i>
                </button>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

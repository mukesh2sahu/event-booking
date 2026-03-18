<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) redirect('login.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['event_id'])) {
    $event_id = (int)$_POST['event_id'];
    $_SESSION['checkout_event_id'] = $event_id;
} elseif (!isset($_SESSION['checkout_event_id'])) {
    redirect('index.php');
}

$event_id = $_SESSION['checkout_event_id'];
$stmt = $conn->prepare("SELECT * FROM events WHERE id = ?");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$ev = $stmt->get_result()->fetch_assoc();

if (!$ev || $ev['available_seats'] <= 0) redirect('index.php');

// Handle Final Payment Click
$booking_success = false;
$ticket_id = null;

if (isset($_POST['process_payment'])) {
    $user_id = $_SESSION['user_id'];
    $ticket_code = generateTicketCode();
    $total_amount = $ev['price'];

    // Start Transaction
    $conn->begin_transaction();
    try {
        // Insert Booking
        $stmt = $conn->prepare("INSERT INTO bookings (user_id, event_id, total_amount, payment_status, ticket_code) VALUES (?, ?, ?, 'completed', ?)");
        $stmt->bind_param("iids", $user_id, $event_id, $total_amount, $ticket_code);
        $stmt->execute();
        $ticket_id = $conn->insert_id;

        // Update Seats
        updateAvailableSeats($event_id, -1);

        $conn->commit();
        $booking_success = true;
        unset($_SESSION['checkout_event_id']);
        redirect('ticket.php?id=' . $ticket_id);
    } catch (Exception $e) {
        $conn->rollback();
        die("Booking Error: " . $e->getMessage());
    }
}

$pageTitle = "Complete Booking";
require_once 'includes/header.php';
?>

<div class="container" style="max-width: 800px;">
    <div style="display: flex; gap: 3rem; margin-top: 3rem; flex-wrap: wrap;">
        <!-- Order Summary -->
        <div style="flex: 1; min-width: 300px;">
            <h2 style="margin-bottom: 2rem;">Order Summary</h2>
            <div class="glass-card" style="display: flex; gap: 1.5rem; align-items: center; margin-bottom: 2rem;">
                <img src="<?php echo $ev['image_url'] ? $ev['image_url'] : 'https://images.unsplash.com/photo-1540575861501-7ad0582373f3?q=80&w=150&auto=format&fit=crop'; ?>" style="width: 80px; height: 80px; border-radius: 0.75rem; object-fit: cover;">
                <div>
                    <h4 style="margin-bottom: 0.25rem;"><?php echo $ev['title']; ?></h4>
                    <p style="color: var(--text-muted); font-size: 0.875rem;"><i data-lucide="calendar" style="width: 12px;"></i> <?php echo date('M d, Y', strtotime($ev['event_date'])); ?></p>
                </div>
            </div>

            <div style="border-top: 1px solid var(--glass-border); padding-top: 1.5rem; display: flex; flex-direction: column; gap: 1rem;">
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--text-muted);">Ticket Price</span>
                    <span><?php echo formatCurrency($ev['price']); ?></span>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--text-muted);">Booking Fee</span>
                    <span>$0.00</span>
                </div>
                <div style="display: flex; justify-content: space-between; font-weight: 700; font-size: 1.25rem; border-top: 1px solid var(--glass-border); margin-top: 0.5rem; padding-top: 0.5rem;">
                    <span>Total</span>
                    <span style="color: var(--success);"><?php echo formatCurrency($ev['price']); ?></span>
                </div>
            </div>
        </div>

        <!-- Payment Info -->
        <div style="flex: 1.2; min-width: 300px;">
            <div class="glass-card">
                <h3 style="margin-bottom: 1.5rem;">Secure Checkout</h3>
                <form method="POST">
                    <input type="hidden" name="process_payment" value="1">
                    
                    <div class="form-group">
                        <label class="form-label">Full Name on Card</label>
                        <input type="text" class="form-control" value="<?php echo $_SESSION['user_name']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Card Number</label>
                        <input type="text" class="form-control" placeholder="•••• •••• •••• 4242" required maxlength="16">
                    </div>

                    <div style="grid-template-columns: 1fr 1fr; gap: 1rem; display: grid;">
                       <div class="form-group">
                            <label class="form-label">Expiry</label>
                            <input type="text" class="form-control" placeholder="MM/YY" required maxlength="5">
                        </div>
                        <div class="form-group">
                            <label class="form-label">CVC</label>
                            <input type="password" class="form-control" placeholder="•••" required maxlength="3">
                        </div>
                    </div>

                    <p style="font-size: 0.75rem; color: var(--text-muted); text-align: center; margin-bottom: 1.5rem;">
                        This is a simulated payment system. Feel free to use test details.
                    </p>

                    <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; height: 3.5rem;">
                        Pay <?php echo formatCurrency($ev['price']); ?> & Confirm Ticket
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

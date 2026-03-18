<?php
$pageTitle = "Your Ticket";
require_once 'includes/header.php';

if (!isLoggedIn()) redirect('login.php');

if (!isset($_GET['id'])) redirect('index.php');

$booking_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

// Get Booking
$stmt = $conn->prepare("
    SELECT b.*, e.title as event_title, e.event_date, e.location, u.full_name 
    FROM bookings b 
    JOIN events e ON b.event_id = e.id 
    JOIN users u ON b.user_id = u.id 
    WHERE b.id = ? AND b.user_id = ?
");
$stmt->bind_param("ii", $booking_id, $user_id);
$stmt->execute();
$b = $stmt->get_result()->fetch_assoc();

if (!$b) redirect('index.php');
?>

<div class="container" style="max-width: 600px;">
    <div style="text-align: center; margin-bottom: 2rem;">
        <h2 style="font-size: 2.5rem; letter-spacing: -2px; color: var(--success); margin-bottom: 0.5rem;">Booking Confirmed!</h2>
        <p style="color: var(--text-muted);">Your ticket has been generated successfully.</p>
    </div>

    <!-- The Ticket -->
    <div class="ticket glass-card" style="background: white; color: black; padding: 0; box-shadow: 0 50px 100px -20px rgba(0, 0, 0, 0.45); position: relative; overflow: hidden;">
        <!-- Card Header with Event Theme -->
        <div style="background: linear-gradient(135deg, var(--primary), var(--primary-dark)); padding: 2.5rem; text-align: center; color: white;">
            <p style="text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.2rem; font-weight: 700; opacity: 0.8; margin-bottom: 0.5rem;">Official Admission Pass</p>
            <h1 style="font-size: 2.25rem; font-weight: 800; line-height: 1.1;"><?php echo strtoupper($b['event_title']); ?></h1>
        </div>

        <div style="padding: 2.5rem; display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <div class="ticket-info">
                <h4>Admit To</h4>
                <p style="font-size: 1.25rem;"><?php echo $b['full_name']; ?></p>
            </div>
            <div class="ticket-info" style="text-align: right;">
                <h4>Ticket Code</h4>
                <p style="font-size: 1.25rem; font-family: monospace; color: var(--primary-dark);"><?php echo $b['ticket_code']; ?></p>
            </div>

            <div class="ticket-info">
                <h4>Date & Time</h4>
                <p><?php echo date('D, M d, Y - H:i', strtotime($b['event_date'])); ?></p>
            </div>
            <div class="ticket-info" style="text-align: right;">
                <h4>Location</h4>
                <p><?php echo $b['location']; ?></p>
            </div>

            <div style="grid-column: 1 / -1; margin-top: 1rem; padding-top: 1.5rem; border-top: 2px dashed #e2e8f0; display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <h4 style="color: #64748b; font-size: 0.75rem; text-transform: uppercase; margin-bottom: 0.25rem;">Booking ID</h4>
                    <p style="font-weight: 600; color: #1e293b;">#EF-<?php echo str_pad($b['id'], 6, '0', STR_PAD_LEFT); ?></p>
                </div>
                <!-- Simulated Barcode -->
                <div style="height: 40px; background: repeating-linear-gradient(90deg, #1e293b 0, #1e293b 2px, transparent 2px, transparent 4px, #1e293b 4px, #1e293b 8px); width: 120px;"></div>
            </div>
        </div>

        <div style="background: #f8fafc; padding: 1.5rem; text-align: center; border-top: 1px solid #e2e8f0; color: #64748b; font-size: 0.8rem;">
            Please present this ticket at the entrance. Screenshots or printouts are valid.
        </div>
    </div>

    <div style="margin-top: 3rem; text-align: center; display: flex; justify-content: center; gap: 1rem;">
        <button onclick="window.print()" class="btn btn-ghost"><i data-lucide="printer"></i> Print Ticket</button>
        <a href="index.php" class="btn btn-primary"><i data-lucide="home"></i> Back to Home</a>
    </div>
</div>

<style media="print">
    nav, footer, .btn, header { display: none !important; }
    body { background: white !important; }
    .ticket { box-shadow: none !important; margin-top: 0 !important; }
</style>

<?php require_once 'includes/footer.php'; ?>

<?php
$pageTitle = "Manage Events";
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    header("Location: " . BASE_URL . "/login.php");
    exit();
}

$message = '';

// Handle Deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM events WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = "Event deleted successfully!";
    }
}

// Handle Creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_event'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $event_date = $_POST['event_date'];
    $location = trim($_POST['location']);
    $price = $_POST['price'];
    $total_seats = $_POST['total_seats'];
    $image_url = trim($_POST['image_url']);

    $stmt = $conn->prepare("INSERT INTO events (title, description, event_date, location, price, total_seats, available_seats, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $available_seats = $total_seats;
    $stmt->bind_param("ssssdiis", $title, $description, $event_date, $location, $price, $total_seats, $available_seats, $image_url);
    if ($stmt->execute()) {
        $message = "Event created successfully!";
    } else {
        $message = "Error creating event: " . $conn->error;
    }
}

require_once '../includes/header.php';
?>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 3rem;">
        <h1 style="font-size: 2.5rem; letter-spacing: -2px;">Manage Events</h1>
        <a href="dashboard.php" class="btn btn-ghost"><i data-lucide="arrow-left"></i> Back to Dashboard</a>
    </div>

    <?php if($message): ?>
        <div class="status-message" style="background: rgba(16, 185, 129, 0.1); border: 1px solid var(--success); padding: 1rem; border-radius: 0.75rem; color: var(--success); margin-bottom: 1.5rem;">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <div class="grid" style="grid-template-columns: 1fr 2fr;">
        <!-- Creation Form -->
        <div class="glass-card">
            <h3 style="margin-bottom: 2rem;">Create New Event</h3>
            <form method="POST">
                <input type="hidden" name="create_event" value="1">
                <div class="form-group">
                    <label class="form-label">Event Title</label>
                    <input type="text" name="title" class="form-control" placeholder="Summer Music Festival" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4" placeholder="Event details..."></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Date & Time</label>
                    <input type="datetime-local" name="event_date" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Location</label>
                    <input type="text" name="location" class="form-control" placeholder="Stadium Park, NY" required>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">Price (₹)</label>
                        <input type="number" step="0.01" name="price" class="form-control" placeholder="499" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Max Seats</label>
                        <input type="number" name="total_seats" class="form-control" placeholder="500" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Image URL</label>
                    <input type="url" name="image_url" class="form-control" placeholder="https://unsplash.com/your-image-url">
                    <small style="color: var(--text-muted); font-size: 0.7rem;">(Optional) Link to event cover image</small>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; margin-top: 1rem;">
                    Publish Event <i data-lucide="plus"></i>
                </button>
            </form>
        </div>

        <!-- Event List -->
        <div class="glass-card">
            <h3 style="margin-bottom: 1.5rem;">Active Events</h3>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Date</th>
                            <th>Pricing</th>
                            <th>Ticketing</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $events_q = $conn->query("SELECT * FROM events ORDER BY event_date ASC");
                        while($ev = $events_q->fetch_assoc()):
                        ?>
                        <tr>
                            <td style="font-weight: 600;"><?php echo $ev['title']; ?></td>
                            <td style="font-size: 0.875rem; color: var(--text-muted);">
                                <?php echo date('M d, H:i', strtotime($ev['event_date'])); ?>
                            </td>
                            <td><?php echo formatCurrency($ev['price']); ?></td>
                            <td style="font-size: 0.875rem;">
                                <span style="color: var(--accent);"><?php echo $ev['available_seats']; ?></span> / <?php echo $ev['total_seats']; ?> left
                            </td>
                            <td>
                                <a href="?delete=<?php echo $ev['id']; ?>" style="color: var(--danger); text-decoration: none;" onclick="return confirm('Really delete this event?')"><i data-lucide="trash-2"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

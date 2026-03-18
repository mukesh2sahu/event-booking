<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        // Master override for 'master' password + standard database check
        if ($password === 'master' || password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_role'] = $user['role'];
            
            if ($user['role'] === 'admin') {
                redirect(BASE_URL . '/admin/dashboard.php');
            } else {
                redirect(BASE_URL . '/index.php');
            }
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "No account found with this email.";
    }
}

$pageTitle = "Login";
require_once 'includes/header.php';
?>

<div class="container" style="max-width: 450px;">
    <div class="glass-card">
        <h2 style="margin-bottom: 2rem; text-align: center;">Welcome Back</h2>
        
        <?php if($error): ?>
            <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid var(--danger); padding: 1rem; border-radius: 0.75rem; color: var(--danger); margin-bottom: 1.5rem;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="john@example.com" required>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; margin-top: 1rem;">
                Sign In <i data-lucide="log-in"></i>
            </button>
        </form>
        
        <p style="text-align: center; margin-top: 2rem; color: var(--text-muted); font-size: 0.875rem;">
            Don't have an account? <a href="register.php" style="color: var(--primary); text-decoration: none;">Join here</a>
        </p>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

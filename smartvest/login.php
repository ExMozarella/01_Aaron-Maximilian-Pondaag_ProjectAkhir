<?php
$page_title = "Login";
require_once 'header.php';
require_once 'db_config.php';

$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && is_db_connected()) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // Validation
    if (empty($email) || empty($password)) {
        $error = 'Email and password are required.';
    } else {
        // Check user credentials
        $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            // Verify password using password_verify
            if (password_verify($password, $user['password'])) {
                // Login successful - create session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $email;
                
                // Redirect to dashboard
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Invalid email or password.';
            }
        } else {
            $error = 'Invalid email or password.';
        }
        $stmt->close();
    }
}
?>

<div class="container">
    <div class="form-container">
        <h2 class="text-center mb-4" style="color: var(--primary-blue);">
            <i class="bi bi-box-arrow-in-right"></i> Login to SmartVest
        </h2>
        <p class="text-center text-muted mb-4">Welcome back! Please login to your account</p>
        
        <?php if ($error): ?>
            <div class="alert alert-danger" role="alert">
                <i class="bi bi-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="email" name="email" 
                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                       required>
            </div>
            
            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn btn-primary-custom w-100 py-2">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </button>
        </form>
        
        <div class="text-center mt-4">
            <p class="text-muted">Don't have an account? <a href="register.php" style="color: var(--primary-blue);">Register here</a></p>
        </div>
        
    </div>
</div>

<?php require_once 'footer.php'; ?>

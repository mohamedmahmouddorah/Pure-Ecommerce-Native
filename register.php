<?php
require_once 'config.php';
require_once 'functions.php';

$msg = "";
$msg_type = "";

$user = $email = $national_id = $phone = $role = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = sanitize($_POST['username']); 
    $email = sanitize($_POST['email']);
    $pass = $_POST['password']; 
    $conf = $_POST['confirm_password'];
    $national_id = sanitize($_POST['national_id']);
    $phone = sanitize($_POST['phone']);
    $role = sanitize($_POST['role']);

    // Validation
    if (strlen($pass) < 6) {
        $msg = "Error: Password must be at least 6 characters!";
        $msg_type = "error";
    } elseif ($pass !== $conf) {
        $msg = "Error: Passwords do not match!";
        $msg_type = "error";
    } elseif (strlen($national_id) != 14) {
        $msg = "Error: National ID must be exactly 14 digits!";
        $msg_type = "error";
    } else {
        try {
            // Check if email already exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
            $stmt->execute([$email]);
            
            if ($stmt->fetch()) {
                $msg = "Error: Email is already registered!";
                $msg_type = "error";
            } else {
                // Check if national_id exists for THIS role
                $stmt = $pdo->prepare("SELECT id FROM users WHERE national_id = ? AND role = ? LIMIT 1");
                $stmt->execute([$national_id, $role]);
                
                if ($stmt->fetch()) {
                    $msg = "Error: This National ID is already registered as a " . $role . "!";
                    $msg_type = "error";
                } else {
                    // Insert new user
                    $hashed = password_hash($pass, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, national_id, phone, role, is_active) VALUES (?, ?, ?, ?, ?, ?, 1)");
                    
                    if ($stmt->execute([$user, $email, $hashed, $national_id, $phone, $role])) { 
                        header("Location: login.php?registered=success"); 
                        exit();
                    } else {
                        $msg = "Error creating account. Please try again.";
                        $msg_type = "error";
                    }
                }
            }
        } catch (PDOException $e) {
            $msg = "Database error: " . $e->getMessage();
            $msg_type = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <!-- Bootstrap 5 CSS (LTR) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body style="min-height: 100vh;">

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand" href="index.php"><i class="bi bi-house-door-fill"></i> </a>
        <div class="navbar-nav ms-auto">
            <a href="index.php" class="nav-link">Home</a>
            <a href="login.php" class="btn btn-info btn-sm ms-2">Login</a>
        </div>
    </div>
</nav>

<div class="container" style="margin-top: 100px; padding-bottom: 50px;">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="glass-card p-4">
                <h2 class="text-center mb-4">Create New Account</h2>
                
                <?php if($msg): ?>
                    <div class="alert alert-<?php echo ($msg_type == 'error' ? 'danger' : 'success'); ?> text-center" role="alert" style="display: block;">
                        <i class="bi bi-<?php echo ($msg_type == 'error' ? 'exclamation-triangle-fill' : 'check-circle-fill'); ?> me-2"></i> <?php echo $msg; ?>
                    </div>
                <?php endif; ?>

                <div id="js-alert" class="alert alert-danger text-center" style="display: none;"></div>

                <form id="regForm" method="POST">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Full Name</label>
                            <div class="custom-input-wrapper">
                                <i class="bi bi-person custom-input-icon"></i>
                                <input type="text" class="form-control" name="username" id="u_name" value="<?php echo sanitize($user); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email Address</label>
                            <div class="custom-input-wrapper">
                                <i class="bi bi-envelope custom-input-icon"></i>
                                <input type="email" class="form-control" name="email" id="u_email" value="<?php echo sanitize($email); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone Number</label>
                            <div class="custom-input-wrapper">
                                <i class="bi bi-telephone custom-input-icon"></i>
                                <input type="text" class="form-control" name="phone" id="u_phone" value="<?php echo sanitize($phone); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">National ID (14 digits)</label>
                            <div class="custom-input-wrapper">
                                <i class="bi bi-card-text custom-input-icon"></i>
                                <input type="text" class="form-control" name="national_id" id="u_national" minlength="14" maxlength="14" value="<?php echo sanitize($national_id); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Sign up as:</label>
                            <div class="custom-input-wrapper">
                                <i class="bi bi-people custom-input-icon"></i>
                                <select class="form-select" name="role" required style="padding-left: 45px;">
                                    <option value="buyer" <?php echo ($role == 'buyer' ? 'selected' : ''); ?>>Buyer (Purchase products)</option>
                                    <option value="seller" <?php echo ($role == 'seller' ? 'selected' : ''); ?>>Seller (Sell products)</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password</label>
                            <div class="custom-input-wrapper">
                                <i class="bi bi-lock custom-input-icon"></i>
                                <input type="password" class="form-control" name="password" id="u_pass" placeholder="6+ characters" required style="padding-right: 45px;">
                                <i class="bi bi-eye password-toggle" onclick="togglePassword('u_pass', this)"></i>
                            </div>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label">Confirm Password</label>
                            <div class="custom-input-wrapper">
                                <i class="bi bi-lock-fill custom-input-icon"></i>
                                <input type="password" class="form-control" name="confirm_password" id="u_conf" required style="padding-right: 45px;">
                                <i class="bi bi-eye password-toggle" onclick="togglePassword('u_conf', this)"></i>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">Create Account</button>
                    <div class="text-center mt-4">
                        <a href="login.php" class="text-white-50 text-decoration-none">Already have an account? <span class="text-white fw-bold">Login</span></a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function togglePassword(inputId, icon) {
        const input = document.getElementById(inputId);
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = "password";
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }

    document.getElementById('regForm').onsubmit = function(e) {
        const pass = document.getElementById('u_pass').value;
        const conf = document.getElementById('u_conf').value;
        const nat = document.getElementById('u_national').value;
        const alertBox = document.getElementById('js-alert');
        
        let error = "";

        if (pass.length < 6) {
            error = "⚠️ Password must be at least 6 characters!";
        } else if (pass !== conf) {
            error = "⚠️ Passwords do not match!";
        } else if (nat.length !== 14) {
            error = "⚠️ National ID must be exactly 14 digits!";
        }

        if (error) {
            e.preventDefault(); 
            alertBox.innerText = error;
            alertBox.style.display = "block";
            return false;
        }
    };
</script>
</body>
</html>

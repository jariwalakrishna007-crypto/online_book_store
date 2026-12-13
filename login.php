<?php
session_start();
include("includes/config.php");

$error_message = "";

if (isset($_SESSION['username'])) {
    header("Location: admin/dashboard.php");
    exit();
}

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = mysqli_real_escape_string($conn, trim($_POST['password']));

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['username'] = $user['username'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'] ?? 'admin';

        header("Location: admin/dashboard.php");
        exit();
    } else {
        $error_message = "Invalid username or password. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Online Book Store</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #312e81 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            position: relative;
            overflow-x: hidden;
        }

        /* Decorative background glow circles */
        .bg-glow-1 {
            position: absolute;
            width: 450px;
            height: 450px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.25) 0%, rgba(99, 102, 241, 0) 70%);
            top: -100px;
            right: -100px;
            pointer-events: none;
        }

        .bg-glow-2 {
            position: absolute;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(14, 165, 233, 0.2) 0%, rgba(14, 165, 233, 0) 70%);
            bottom: -120px;
            left: -120px;
            pointer-events: none;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 24px;
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 440px;
            overflow: hidden;
            position: relative;
            z-index: 10;
        }

        .login-header {
            padding: 2.5rem 2rem 1.5rem 2rem;
            text-align: center;
        }

        .login-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            background: var(--primary-gradient);
            color: white;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 1rem;
            box-shadow: var(--shadow-glow);
        }

        .login-body {
            padding: 0 2rem 2.5rem 2rem;
        }

        .input-group-custom {
            position: relative;
            margin-bottom: 1.25rem;
        }

        .input-group-custom .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 1.15rem;
            z-index: 5;
        }

        .input-group-custom input {
            padding-left: 44px;
            padding-right: 44px;
            height: 48px;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            font-size: 0.95rem;
            transition: var(--transition);
        }

        .input-group-custom input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.15);
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            z-index: 5;
            padding: 0;
            font-size: 1.15rem;
        }

        .demo-credentials-pill {
            background: #f1f5f9;
            border: 1px dashed #cbd5e1;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 0.8rem;
            color: #475569;
            margin-top: 1.25rem;
            cursor: pointer;
            transition: var(--transition);
        }

        .demo-credentials-pill:hover {
            background: #e2e8f0;
        }
    </style>
</head>
<body>

    <div class="bg-glow-1"></div>
    <div class="bg-glow-2"></div>

    <div class="login-card fade-in-up">
        <div class="login-header">
            <div class="login-icon">
                <i class="bi bi-book-half"></i>
            </div>
            <h3 class="fw-bold text-dark mb-1">Welcome Back</h3>
            <p class="text-muted small mb-0">Sign in to access your BookStore Admin Panel</p>
        </div>

        <div class="login-body">
            <?php if (!empty($error_message)): ?>
                <div class="alert alert-danger d-flex align-items-center gap-2 p-2 rounded-3 small mb-3">
                    <i class="bi bi-exclamation-circle-fill fs-5"></i>
                    <div><?php echo $error_message; ?></div>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="input-group-custom">
                    <i class="bi bi-person-fill input-icon"></i>
                    <input type="text" 
                           name="username" 
                           id="loginUsername" 
                           class="form-control" 
                           placeholder="Enter username" 
                           required 
                           autocomplete="username">
                </div>

                <div class="input-group-custom">
                    <i class="bi bi-lock-fill input-icon"></i>
                    <input type="password" 
                           name="password" 
                           id="loginPassword" 
                           class="form-control" 
                           placeholder="Enter password" 
                           required 
                           autocomplete="current-password">
                    <button type="button" class="toggle-password" id="togglePasswordBtn" aria-label="Toggle password visibility">
                        <i class="bi bi-eye" id="togglePasswordIcon"></i>
                    </button>
                </div>

                <button type="submit" name="login" class="btn btn-primary-gradient w-100 py-2 fs-6 rounded-3">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Sign In to Dashboard
                </button>

                <!-- Quick Demo Fill Pill -->
                <div class="demo-credentials-pill text-center" id="demoCreds" title="Click to auto-fill demo credentials">
                    <i class="bi bi-info-circle me-1"></i> Default Login: <strong>admin</strong> / <strong>admin123</strong>
                </div>

                <div class="text-center mt-4">
                    <a href="index.php" class="text-decoration-none text-muted small">
                        <i class="bi bi-arrow-left me-1"></i> Back to Public Storefront
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
    document.addEventListener("DOMContentLoaded", function () {
        // Toggle password reveal
        const toggleBtn = document.getElementById("togglePasswordBtn");
        const passwordInput = document.getElementById("loginPassword");
        const toggleIcon = document.getElementById("togglePasswordIcon");

        if (toggleBtn && passwordInput && toggleIcon) {
            toggleBtn.addEventListener("click", function () {
                const isPassword = passwordInput.type === "password";
                passwordInput.type = isPassword ? "text" : "password";
                toggleIcon.classList.toggle("bi-eye", !isPassword);
                toggleIcon.classList.toggle("bi-eye-slash", isPassword);
            });
        }

        // Demo credentials auto-fill on click
        const demoPill = document.getElementById("demoCreds");
        if (demoPill) {
            demoPill.addEventListener("click", function () {
                document.getElementById("loginUsername").value = "admin";
                document.getElementById("loginPassword").value = "admin123";
            });
        }
    });
    </script>
</body>
</html>
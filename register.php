<?php
// register.php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    if (isAdmin()) {
        redirect('admin/index.php');
    } else {
        redirect('index.php');
    }
}

$error = '';
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Email is already registered.';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            try {
                $stmt->execute([$name, $email, $hashed_password]);
                setFlashMessage('success', 'Registration successful! Please login.');
                redirect('login.php');
            } catch (PDOException $e) {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}

// Get the login poster image
$poster_image = 'assets/images/login-poster.jpg';
if (!file_exists($poster_image)) {
    $poster_image = 'https://images.unsplash.com/photo-1547996160-81dfa63595aa?q=80&w=1974&auto=format&fit=crop';
} else {
    $poster_image .= '?v=' . filemtime($poster_image);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Us | AUREX</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --login-primary: #000000;
            --login-muted: #717171;
            --login-border: #e2e2e2;
        }
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #ffffff;
            margin: 0;
            overflow-x: hidden;
        }
        .login-wrapper {
            min-height: 100vh;
            display: flex;
        }
        .login-left {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            position: relative;
        }
        .login-right {
            flex: 1;
            padding: 2.5rem;
            display: none;
        }
        @media (min-width: 992px) {
            .login-right { display: block; }
            .login-left { padding: 40px; }
        }
        .login-form-container {
            width: 100%;
            max-width: 380px;
        }
        .login-poster {
            width: 100%;
            height: 100%;
            background-image: url('<?php echo $poster_image; ?>');
            background-size: cover;
            background-position: center;
            border-radius: 40px;
            position: relative;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        .slider-dots {
            position: absolute;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
        }
        .dot {
            width: 8px;
            height: 8px;
            background: rgba(255,255,255,0.4);
            border-radius: 50%;
        }
        .dot.active {
            width: 30px;
            height: 8px;
            background: #ffffff;
            border-radius: 10px;
        }
        .welcome-title {
            font-weight: 700;
            font-size: 2.5rem;
            color: #000;
            margin-bottom: 8px;
            letter-spacing: -1px;
        }
        .welcome-subtitle {
            color: var(--login-muted);
            margin-bottom: 35px;
            font-size: 0.95rem;
        }
        .form-control-custom {
            height: 55px;
            border-radius: 15px !important;
            border: 1px solid var(--login-border) !important;
            padding: 0 20px;
            background-color: #fff !important;
            color: #000 !important;
            transition: 0.3s;
            font-size: 0.95rem;
            margin-bottom: 15px;
        }
        .form-control-custom:focus {
            border-color: #000 !important;
            box-shadow: none !important;
        }
        .input-group-custom {
            position: relative;
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        .input-group-custom .form-control-custom {
            flex: 1;
            padding-right: 50px;
            margin-bottom: 0px;
        }
        .password-toggle {
            position: absolute;
            right: 20px;
            background: none;
            border: none;
            color: var(--login-muted);
            cursor: pointer;
            z-index: 10;
        }
        .btn-login-custom {
            height: 55px;
            background-color: #000 !important;
            color: #fff !important;
            border-radius: 15px !important;
            font-weight: 600;
            letter-spacing: 0.5px;
            margin-top: 15px;
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: 0.3s;
        }
        .btn-login-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }
        .register-text {
            text-align: center;
            margin-top: 30px;
            color: var(--login-muted);
            font-size: 0.9rem;
        }
        .register-text a {
            color: #000;
            font-weight: 700;
            text-decoration: none;
        }
        .home-link {
            position: absolute;
            top: 25px;
            left: 25px;
            color: #000;
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.8rem;
            letter-spacing: 1px;
            z-index: 100;
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="login-left">
        <a href="index.php" class="home-link">
            <i class="bi bi-arrow-left"></i>
            BACK TO HOME
        </a>
        <div class="login-form-container">
            <h1 class="welcome-title">Join Us!</h1>
            <p class="welcome-subtitle">Create your account to start shopping.</p>
            
            <?php 
            displayFlashMessage();
            if ($error): ?>
                <div class="alert alert-danger border-0 rounded-3 mb-4" style="font-size: 0.9rem; background: #fff5f5; color: #e53e3e;">
                    <?php echo escape($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <input type="text" class="form-control form-control-custom" name="name" placeholder="Full Name" value="<?php echo escape($name); ?>" required>
                <input type="email" class="form-control form-control-custom" name="email" placeholder="Email Address" value="<?php echo escape($email); ?>" required>
                
                <div class="input-group-custom">
                    <input type="password" id="password" class="form-control form-control-custom" name="password" placeholder="Password" required>
                    <button type="button" class="password-toggle" onclick="togglePassword('password', 'regIcon1')">
                        <i class="bi bi-eye" id="regIcon1"></i>
                    </button>
                </div>

                <div class="input-group-custom">
                    <input type="password" id="confirm_password" class="form-control form-control-custom" name="confirm_password" placeholder="Confirm Password" required>
                    <button type="button" class="password-toggle" onclick="togglePassword('confirm_password', 'regIcon2')">
                        <i class="bi bi-eye" id="regIcon2"></i>
                    </button>
                </div>
                
                <div class="d-grid shadow-sm">
                    <button type="submit" class="btn btn-login-custom w-100">Register</button>
                </div>
            </form>

            <p class="register-text">
                Already have an account? <a href="login.php">Login Now</a>
            </p>
        </div>
    </div>
    <div class="login-right">
        <div class="login-poster">
            <div class="slider-dots">
                <div class="dot active"></div>
                <div class="dot"></div>
                <div class="dot"></div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

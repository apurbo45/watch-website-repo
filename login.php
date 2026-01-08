<?php
// login.php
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
$identity = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identity = trim($_POST['identity'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($identity) || empty($password)) {
        $error = 'All fields are required.';
    } else {
        // Support both Email and Username (name)
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR name = ?");
        $stmt->execute([$identity, $identity]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            
            if ($user['role'] === 'admin') {
                redirect('admin/index.php');
            } else {
                redirect('index.php');
            }
        } else {
            $error = 'Invalid credentials.';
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

// Special header logic for login page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | AUREX</title>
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
        }
        .form-control-custom:focus {
            border-color: #000 !important;
            box-shadow: none !important;
        }
        .forgot-pass {
            display: block;
            text-align: right;
            color: #000;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            margin: 15px 5px 25px 0;
        }
        .input-group-custom {
            position: relative;
            display: flex;
            align-items: center;
        }
        .input-group-custom .form-control-custom {
            flex: 1;
            padding-right: 50px;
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
            margin-bottom: 30px;
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: 0.3s;
        }
        .btn-login-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }
        .or-separator {
            display: flex;
            align-items: center;
            text-align: center;
            color: var(--login-muted);
            margin-bottom: 30px;
            font-size: 0.9rem;
        }
        .or-separator::before,
        .or-separator::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid var(--login-border);
        }
        .or-separator:not(:empty)::before { margin-right: 15px; }
        .or-separator:not(:empty)::after { margin-left: 15px; }

        .btn-social {
            height: 55px;
            border-radius: 15px !important;
            border: 1px solid var(--login-border) !important;
            background: #fff !important;
            color: #000 !important;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 15px;
            font-weight: 500;
            text-decoration: none;
            transition: 0.3s;
            font-size: 0.9rem;
        }
        .btn-social:hover {
            background: #f8f8f8 !important;
            transform: translateY(-1px);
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
            <h1 class="welcome-title">Welcome Back!</h1>
            <p class="welcome-subtitle">Sign in with your Username and Password.</p>
            
            <?php 
            displayFlashMessage(); 
            if ($error): ?>
                <div class="alert alert-danger border-0 rounded-3 mb-4" style="font-size: 0.9rem; background: #fff5f5; color: #e53e3e;">
                    <?php echo escape($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <input type="text" class="form-control form-control-custom" name="identity" placeholder="Username" value="<?php echo escape($identity); ?>" required>
                </div>
                <div class="mb-2">
                    <div class="input-group-custom">
                        <input type="password" id="password" class="form-control form-control-custom" name="password" placeholder="Password" required>
                        <button type="button" class="password-toggle" onclick="togglePassword('password', 'toggleIcon')">
                            <i class="bi bi-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>
                <a href="#" class="forgot-pass">Forgot Password?</a>
                
                <div class="d-grid shadow-sm">
                    <button type="submit" class="btn btn-login-custom w-100">Log In</button>
                </div>
            </form>

            <div class="or-separator">or login with</div>

            <a href="#" class="btn btn-social shadow-sm">
                <img src="https://fonts.gstatic.com/s/i/productlogos/googleg/v6/24px.svg" width="20" alt="Google">
                Login with Google
            </a>
            <a href="#" class="btn btn-social shadow-sm">
                <img src="https://upload.wikimedia.org/wikipedia/commons/0/05/Facebook_Logo_(2019).png" width="20" alt="Facebook">
                Login with Facebook
            </a>

            <p class="register-text">
                Did not have any account? <a href="register.php">Register Now</a>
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

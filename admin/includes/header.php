<?php
// admin/includes/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AUREX | Admin Dashboard</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-bg: #000;
            --secondary-bg: #111;
            --accent-color: #B87333;
            --text-light: #F1EFEA;
            --text-muted: #8E8E8E;
            --border-color: #222;
        }
        body { 
            font-family: 'Outfit', sans-serif;
            background-color: var(--primary-bg);
            color: var(--text-light);
            margin: 0;
            overflow-x: hidden;
        }
        .admin-navbar {
            height: 70px;
            background: var(--secondary-bg);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            padding: 0 2rem;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .wrapper { 
            display: flex; 
            min-height: calc(100vh - 70px);
        }
        #sidebar { 
            width: 260px;
            min-width: 260px;
            background: var(--secondary-bg); 
            border-right: 1px solid var(--border-color);
        }
        #sidebar .nav-link { 
            color: var(--text-muted); 
            padding: 1.2rem 2rem; 
            font-size: 0.8rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            font-weight: 500;
            transition: 0.3s;
            display: flex;
            align-items: center;
        }
        #sidebar .nav-link:hover, #sidebar .nav-link.active { 
            color: var(--text-light); 
            background: rgba(184, 115, 51, 0.1);
            border-right: 3px solid var(--accent-color);
        }
        #sidebar .nav-link i { margin-right: 12px; font-size: 1.1rem; }
        
        #content { 
            flex-grow: 1;
            padding: 3rem;
            background: var(--primary-bg);
            min-width: 0;
        }
        .card { 
            background: #0a0a0a; 
            border: 1px solid var(--border-color); 
            border-radius: 8px;
            margin-bottom: 2rem;
        }
        .card-header { 
            background: rgba(255,255,255,0.02) !important; 
            border-bottom: 1px solid var(--border-color); 
            padding: 1.2rem 1.5rem; 
        }
        .card-header h5 { 
            color: var(--text-light); 
            text-transform: uppercase; 
            letter-spacing: 2px; 
            font-size: 0.9rem; 
            margin: 0;
        }
        .form-control {
            background: #000 !important;
            border: 1px solid #333 !important;
            color: #fff !important;
            border-radius: 4px !important;
            padding: 0.8rem 1rem;
        }
        .form-control:focus {
            border-color: var(--accent-color) !important;
            box-shadow: 0 0 0 1px var(--accent-color) !important;
        }
        .form-control::file-selector-button {
            background: var(--accent-color);
            color: #000;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 2px;
            margin-right: 1rem;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.7rem;
        }
        .btn-primary {
            background: var(--accent-color);
            border: none;
            color: #000;
            font-weight: 600;
            padding: 1rem 2.5rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 0.85rem;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="admin-navbar">
        <a class="navbar-brand text-light fw-bold text-uppercase" href="index.php" style="letter-spacing: 4px; text-decoration: none;">AUREX Admin</a>
        <div class="ms-auto">
            <a href="../index.php" class="btn btn-outline-light btn-sm me-2">Home</a>
            <a href="../logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
        </div>
    </div>
    <div class="wrapper">
        <nav id="sidebar">
            <ul class="nav flex-column py-4">
                <li class="nav-item"><a href="index.php" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                <li class="nav-item"><a href="products.php" class="nav-link"><i class="bi bi-watch"></i> Products</a></li>
                <li class="nav-item"><a href="orders.php" class="nav-link"><i class="bi bi-cart"></i> Orders</a></li>
                <li class="nav-item"><a href="users.php" class="nav-link"><i class="bi bi-people"></i> Users</a></li>
                <li class="nav-item"><a href="settings.php" class="nav-link"><i class="bi bi-gear"></i> Settings</a></li>
            </ul>
        </nav>
        <main id="content">
            <?php if (function_exists('displayFlashMessage')) displayFlashMessage(); ?>

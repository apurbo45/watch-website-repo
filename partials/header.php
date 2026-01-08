<?php
// partials/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AUREX | Premium Watches</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        /* Header Specific Overrides for Split Layout */
        .navbar-nav {
            flex-direction: row;
        }

        .nav-link {
            padding-left: 1rem !important;
            padding-right: 1rem !important;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
        }

        .navbar-brand {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            font-weight: 700;
            font-size: 1.8rem;
            letter-spacing: 2px;
        }

        .search-container {
            position: relative;
            display: flex;
            align-items: center;
        }

        .search-input {
            width: 0;
            opacity: 0;
            transition: all 0.4s ease;
            background: transparent;
            border: none;
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
            color: #fff;
            padding: 2px 0;
            font-size: 0.85rem;
            letter-spacing: 1px;
            margin-right: 10px;
        }

        .search-container:hover .search-input,
        .search-input:focus {
            width: 150px;
            opacity: 1;
            outline: none;
            border-bottom-color: #fff;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark position-absolute w-100 py-3" style="z-index: 1000;">
        <div class="container-fluid px-3 px-lg-5">

            <!-- Mobile Toggler -->
            <button class="navbar-toggler border-0 shadow-none ps-0" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Center Brand (Mobile & Desktop) -->
            <a class="navbar-brand text-center mx-auto" href="index.php"
                style="font-weight: 700; font-size: 1.5rem; letter-spacing: 2px; position: relative;">
                AUREX
            </a>

            <!-- Right Icons (Mobile: Reduced set) -->
            <div class="d-flex align-items-center ms-auto d-lg-none">
                <a href="cart.php" class="nav-link position-relative">
                    <i class="bi bi-bag fs-5"></i>
                    <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                        <span
                            class="position-absolute top-0 start-100 translate-middle p-1 bg-accent border border-light rounded-circle"
                            style="background-color: var(--accent-color);">
                            <span class="visually-hidden">New alerts</span>
                        </span>
                    <?php endif; ?>
                </a>
            </div>

            <!-- Collapsible Content -->
            <div class="collapse navbar-collapse mt-3 mt-lg-0" id="navbarContent"
                style="background: rgba(0,0,0,0.95); padding: 20px; border-radius: 10px; border: 1px solid #333;">
                <div class="d-lg-flex w-100 align-items-center">
                    <!-- Left Links (Desktop) / Top Links (Mobile) -->
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link text-white" href="index.php">HOME</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="shop.php">WATCHES</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="shop.php">COLLECTION</a></li>
                    </ul>

                    <!-- Logo Spacer for Desktop -->
                    <div class="d-none d-lg-block" style="width: 200px;"></div>

                    <!-- Right Links (Desktop) / Bottom Links (Mobile) -->
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link text-white" href="#">ACCESSORIES</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="about.php">STORY</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="contact.php">SERVICE</a></li>
                    </ul>
                </div>

                <!-- Mobile User Actions in Menu -->
                <div class="d-lg-none mt-3 border-top border-secondary pt-3">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <p class="text-white-50 small mb-2">Hello,
                            <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?></p>
                        <a href="my-orders.php" class="d-block text-white text-decoration-none mb-2">My Orders</a>
                        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                            <a href="admin/index.php" class="d-block text-white text-decoration-none mb-2">Admin Panel</a>
                        <?php endif; ?>
                        <a href="logout.php" class="d-block text-danger text-decoration-none">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline-light w-100">Login / Register</a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Desktop Right Icons -->
            <div class="d-none d-lg-flex align-items-center ms-auto">
                <form action="shop.php" method="GET" class="search-container">
                    <input type="text" name="search" class="search-input" placeholder="SEARCH...">
                    <button type="submit" class="btn btn-link nav-link p-0 border-0"><i
                            class="bi bi-search fs-5"></i></button>
                </form>
                <a href="#" class="nav-link ms-4"><i class="bi bi-heart fs-5"></i></a>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="dropdown ms-4">
                        <a href="#" class="nav-link" data-bs-toggle="dropdown"><i class="bi bi-person fs-5"></i></a>
                        <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end">
                            <li>
                                <h6 class="dropdown-header">Hello,
                                    <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?></h6>
                            </li>
                            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                                <li><a class="dropdown-item" href="admin/index.php">Admin Panel</a></li>
                            <?php endif; ?>
                            <li><a class="dropdown-item" href="my-orders.php">My Orders</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="nav-link ms-4"><i class="bi bi-person fs-5"></i></a>
                <?php endif; ?>

                <a href="#" class="nav-link ms-4"><i class="bi bi-geo-alt fs-5"></i></a>

                <a href="cart.php" class="nav-link ms-4 position-relative">
                    <i class="bi bi-bag fs-5"></i>
                    <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                        <span
                            class="position-absolute top-0 start-100 translate-middle p-1 bg-accent border border-light rounded-circle"
                            style="background-color: var(--accent-color);">
                            <span class="visually-hidden">New alerts</span>
                        </span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </nav>

    <style>
        @media (min-width: 992px) {
            .collapse.navbar-collapse {
                background: transparent !important;
                padding: 0 !important;
                border: none !important;
                display: block !important;
                /* Ensure it is visible on desktop */
                visibility: visible !important;
            }

            .navbar-brand {
                position: absolute;
                left: 50%;
                transform: translateX(-50%);
                font-size: 1.8rem !important;
            }
        }

        @media (max-width: 991px) {
            .navbar-collapse {
                margin-top: 1rem;
            }
        }
    </style>

    <div style="margin-top: 0;"> <!-- No spacer, Hero will overlap -->
        <?php if (function_exists('displayFlashMessage'))
            displayFlashMessage(); ?>
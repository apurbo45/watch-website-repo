<?php
// admin/index.php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once 'includes/header.php';

// Fetch Stats
$total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_users = $pdo->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();
$revenue = $pdo->query("SELECT SUM(total_price) FROM orders WHERE status != 'cancelled'")->fetchColumn() ?: 0;
$recent_orders = $pdo->query("SELECT * FROM orders ORDER BY order_date DESC LIMIT 5")->fetchAll();
?>

<h2 class="mb-4">Dashboard</h2>

<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm" style="border-left: 4px solid var(--accent-color) !important;">
            <div class="card-body p-4 text-center">
                <h6 class="text-muted text-uppercase small fw-bold mb-3" style="letter-spacing: 1px;">Total Orders</h6>
                <div class="d-flex align-items-center justify-content-center">
                    <i class="bi bi-cart fs-3 me-3" style="color: var(--accent-color);"></i>
                    <h2 class="display-6 fw-bold mb-0"><?php echo $total_orders; ?></h2>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm" style="border-left: 4px solid var(--accent-color) !important;">
            <div class="card-body p-4 text-center">
                <h6 class="text-muted text-uppercase small fw-bold mb-3" style="letter-spacing: 1px;">Revenue</h6>
                <div class="d-flex align-items-center justify-content-center">
                    <i class="bi bi-currency-dollar fs-3 me-3" style="color: var(--accent-color);"></i>
                    <h2 class="display-6 fw-bold mb-0"><?php echo number_format($revenue, 2); ?></h2>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm" style="border-left: 4px solid var(--accent-color) !important;">
            <div class="card-body p-4 text-center">
                <h6 class="text-muted text-uppercase small fw-bold mb-3" style="letter-spacing: 1px;">Products</h6>
                <div class="d-flex align-items-center justify-content-center">
                    <i class="bi bi-watch fs-3 me-3" style="color: var(--accent-color);"></i>
                    <h2 class="display-6 fw-bold mb-0"><?php echo $total_products; ?></h2>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm" style="border-left: 4px solid var(--accent-color) !important;">
            <div class="card-body p-4 text-center">
                <h6 class="text-muted text-uppercase small fw-bold mb-3" style="letter-spacing: 1px;">Users</h6>
                <div class="d-flex align-items-center justify-content-center">
                    <i class="bi bi-people fs-3 me-3" style="color: var(--accent-color);"></i>
                    <h2 class="display-6 fw-bold mb-0"><?php echo $total_users; ?></h2>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header">
        <h5 class="mb-0">Recent Orders</h5>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User ID</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recent_orders as $order): ?>
                <tr>
                    <td>#<?php echo $order['id']; ?></td>
                    <td><?php echo $order['user_id']; ?></td>
                    <td>$<?php echo number_format($order['total_price'], 2); ?></td>
                    <td>
                        <span class="badge bg-<?php 
                            echo $order['status'] === 'delivered' ? 'success' : 
                                ($order['status'] === 'cancelled' ? 'danger' : 'warning'); 
                        ?>">
                            <?php echo ucfirst($order['status']); ?>
                        </span>
                    </td>
                    <td><?php echo date('M j, Y', strtotime($order['order_date'])); ?></td>
                    <td><a href="orders.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-light rounded-pill px-3" style="font-size: 0.75rem;">Manage</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<?php
// admin/orders.php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once 'includes/header.php';

// Handle Status Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$status, $order_id]);
    setFlashMessage('success', "Order #$order_id status updated to " . ucfirst($status));
    echo "<script>window.location.href='orders.php';</script>";
    exit();
}

// Fetch Orders
$stmt = $pdo->query("
    SELECT o.*, u.name as user_name, u.email as user_email 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.order_date DESC
");
$orders = $stmt->fetchAll();
?>

<h2 class="mb-4 fw-bold text-uppercase" style="letter-spacing: 2px;">Order Management</h2>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>#<?php echo $order['id']; ?></td>
                        <td>
                            <div><?php echo escape($order['user_name']); ?></div>
                            <small class="text-muted"><?php echo escape($order['user_email']); ?></small>
                        </td>
                        <td><?php echo date('M j, Y H:i', strtotime($order['order_date'])); ?></td>
                        <td>$<?php echo number_format($order['total_price'], 2); ?></td>
                        <td>
                            <form method="POST" class="d-flex align-items-center">
                                <input type="hidden" name="update_status" value="1">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <select name="status" class="form-select form-select-sm me-2 fw-medium <?php 
                                    echo $order['status'] === 'delivered' ? 'text-success' : 
                                        ($order['status'] === 'cancelled' ? 'text-danger' : 'text-warning'); 
                                ?>" style="width: 130px; font-size: 0.75rem; letter-spacing: 0.5px;" onchange="this.form.submit()">
                                    <option value="pending" <?php if($order['status']=='pending') echo 'selected'; ?>>PENDING</option>
                                    <option value="shipped" <?php if($order['status']=='shipped') echo 'selected'; ?>>SHIPPED</option>
                                    <option value="delivered" <?php if($order['status']=='delivered') echo 'selected'; ?>>DELIVERED</option>
                                    <option value="cancelled" <?php if($order['status']=='cancelled') echo 'selected'; ?>>CANCELLED</option>
                                </select>
                            </form>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline-info" type="button" data-bs-toggle="collapse" data-bs-target="#orderItems<?php echo $order['id']; ?>">
                                Items
                            </button>
                        </td>
                    </tr>
                    <tr class="collapse" id="orderItems<?php echo $order['id']; ?>">
                        <td colspan="6" style="background: rgba(255,255,255,0.02); border-bottom: 2px solid var(--border-color);">
                            <?php
                                $stmt_items = $pdo->prepare("
                                    SELECT oi.*, p.name 
                                    FROM order_items oi 
                                    JOIN products p ON oi.product_id = p.id 
                                    WHERE oi.order_id = ?
                                ");
                                $stmt_items->execute([$order['id']]);
                                $items = $stmt_items->fetchAll();
                            ?>
                            <div class="p-3">
                                <h6>Order Items:</h6>
                                <ul class="list-group list-group-flush">
                                    <?php foreach ($items as $item): ?>
                                    <li class="list-group-item bg-transparent">
                                        <?php echo escape($item['name']); ?> 
                                        <span class="badge bg-secondary rounded-pill ms-2">x<?php echo $item['quantity']; ?></span>
                                        <span class="float-end">$<?php echo number_format($item['price'], 2); ?></span>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

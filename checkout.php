<?php
// checkout.php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    setFlashMessage('warning', 'Please login to checkout.');
    redirect('login.php');
}

$cart_items = $_SESSION['cart'] ?? [];
if (empty($cart_items)) {
    redirect('cart.php');
}

$user_id = getUserId();
$ids = implode(',', array_keys($cart_items));
$products = $pdo->query("SELECT * FROM products WHERE id IN ($ids)")->fetchAll();
$total = 0;

foreach ($products as $p) {
    $total += $p['price'] * $cart_items[$p['id']];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Process Order
    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_price, status) VALUES (?, ?, 'pending')");
        $stmt->execute([$user_id, $total]);
        $order_id = $pdo->lastInsertId();

        $stmt_item = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        
        foreach ($products as $product) {
            $qty = $cart_items[$product['id']];
            $stmt_item->execute([$order_id, $product['id'], $qty, $product['price']]);
        }

        $pdo->commit();
        
        // Clear Cart
        unset($_SESSION['cart']);
        setFlashMessage('success', 'Order placed successfully! Order ID: #' . $order_id);
        redirect('my-orders.php');

    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Order failed: " . $e->getMessage();
    }
}

require_once 'partials/header.php';
?>

<div class="container py-5">
    <div class="row">
        <div class="col-md-8">
            <h4 class="mb-4">Shipping Information</h4>
            <div class="card p-4 bg-dark border-secondary">
                <form method="POST">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label">First Name</label>
                            <input type="text" class="form-control" name="first_name" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Last Name</label>
                            <input type="text" class="form-control" name="last_name" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control" name="address" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">Country</label>
                            <select class="form-select bg-dark text-light border-secondary" required>
                                <option value="">Choose...</option>
                                <option>United States</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">State</label>
                            <select class="form-select bg-dark text-light border-secondary" required>
                                <option value="">Choose...</option>
                                <option>California</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Zip</label>
                            <input type="text" class="form-control" required>
                        </div>
                    </div>

                    <hr class="my-4 border-secondary">

                    <h4 class="mb-3">Payment</h4>
                    <div class="my-3">
                        <div class="form-check">
                            <input id="credit" name="paymentMethod" type="radio" class="form-check-input" checked required>
                            <label class="form-check-label" for="credit">Credit card</label>
                        </div>
                        <div class="form-check">
                            <input id="debit" name="paymentMethod" type="radio" class="form-check-input" required>
                            <label class="form-check-label" for="debit">Debit card</label>
                        </div>
                    </div>

                    <div class="row gy-3">
                        <div class="col-md-6">
                            <label class="form-label">Name on card</label>
                            <input type="text" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Credit card number</label>
                            <input type="text" class="form-control" required>
                        </div>
                    </div>

                    <button class="btn btn-primary w-100 btn-lg mt-4" type="submit">Place Order</button>
                </form>
            </div>
        </div>
        
        <div class="col-md-4 mt-4 mt-md-0">
            <h4 class="d-flex justify-content-between align-items-center mb-4">
                <span class="text-muted">Your Cart</span>
                <span class="badge bg-primary rounded-pill"><?php echo count($cart_items); ?></span>
            </h4>
            <ul class="list-group mb-3 bg-dark border-secondary">
                <?php foreach ($products as $product): ?>
                <li class="list-group-item d-flex justify-content-between lh-sm bg-dark text-light border-secondary">
                    <div>
                        <h6 class="my-0"><?php echo escape($product['name']); ?></h6>
                        <small class="text-muted">Qty: <?php echo $cart_items[$product['id']]; ?></small>
                    </div>
                    <span class="text-muted">$<?php echo number_format($product['price'] * $cart_items[$product['id']], 2); ?></span>
                </li>
                <?php endforeach; ?>
                <li class="list-group-item d-flex justify-content-between bg-dark text-light border-secondary">
                    <span>Total (USD)</span>
                    <strong class="text-warning">$<?php echo number_format($total, 2); ?></strong>
                </li>
            </ul>
        </div>
    </div>
</div>

<?php require_once 'partials/footer.php'; ?>

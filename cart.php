<?php
// cart.php
require_once 'config/db.php';
require_once 'includes/functions.php';
require_once 'partials/header.php';

$cart_items = $_SESSION['cart'] ?? [];
$products = [];
$total = 0;

if (!empty($cart_items)) {
    // Fetch products in cart
    $ids = implode(',', array_keys($cart_items));
    $stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
    $products = $stmt->fetchAll();
}
?>

<div class="container py-5">
    <h2 class="mb-4">Shopping Cart</h2>
    
    <?php if (empty($products)): ?>
        <div class="alert alert-info text-center py-5">
            <h4>Your cart is empty</h4>
            <p class="mb-4">Looks like you haven't added any timepieces yet.</p>
            <a href="shop.php" class="btn btn-primary">Start Shopping</a>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-dark table-hover mb-0 align-middle">
                                <thead class="table-secondary text-dark">
                                    <tr>
                                        <th scope="col" class="ps-4">Product</th>
                                        <th scope="col">Price</th>
                                        <th scope="col" class="text-center">Quantity</th>
                                        <th scope="col">Total</th>
                                        <th scope="col"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($products as $product): 
                                        $qty = $cart_items[$product['id']];
                                        $subtotal = $product['price'] * $qty;
                                        $total += $subtotal;
                                    ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <img src="<?php echo escape($product['image']); ?>" alt="" style="width: 50px; height: 50px; object-fit: cover;" class="me-3 rounded">
                                                <div>
                                                    <h6 class="mb-0"><?php echo escape($product['name']); ?></h6>
                                                    <small class="text-muted"><?php echo escape($product['brand']); ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>$<?php echo number_format($product['price'], 2); ?></td>
                                        <td class="text-center" style="width: 150px;">
                                            <form action="includes/cart_actions.php" method="POST" class="d-flex justify-content-center">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                                <input type="number" name="quantity" value="<?php echo $qty; ?>" min="1" class="form-control form-control-sm text-center bg-dark text-light border-secondary" style="width: 60px;" onchange="this.form.submit()">
                                            </form>
                                        </td>
                                        <td>$<?php echo number_format($subtotal, 2); ?></td>
                                        <td class="text-end pe-4">
                                            <form action="includes/cart_actions.php" method="POST" class="d-inline">
                                                <input type="hidden" name="action" value="remove">
                                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="shop.php" class="text-muted text-decoration-none"><i class="bi bi-arrow-left me-2"></i> Continue Shopping</a>
                </div>
            </div>
            
            <div class="col-lg-4 mt-4 mt-lg-0">
                <div class="card bg-dark border-secondary p-4">
                    <h4 class="mb-4">Order Summary</h4>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-bold">$<?php echo number_format($total, 2); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Shipping</span>
                        <span class="text-success">Free</span>
                    </div>
                    <hr class="border-secondary">
                    <div class="d-flex justify-content-between mb-4 fs-5">
                        <span>Total</span>
                        <span class="text-warning fw-bold">$<?php echo number_format($total, 2); ?></span>
                    </div>
                    <a href="checkout.php" class="btn btn-primary w-100 py-3">Proceed to Checkout</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'partials/footer.php'; ?>

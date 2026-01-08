<?php
// product.php
require_once 'config/db.php';
require_once 'includes/functions.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    redirect('shop.php');
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    redirect('shop.php');
}

require_once 'partials/header.php';
?>

<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php" class="text-muted">Home</a></li>
            <li class="breadcrumb-item"><a href="shop.php" class="text-muted">Shop</a></li>
            <li class="breadcrumb-item active text-light" aria-current="page"><?php echo escape($product['name']); ?></li>
        </ol>
    </nav>
    
    <div class="row mt-4">
        <div class="col-md-6 mb-4">
             <img src="<?php echo escape($product['image'] ?? 'assets/images/placeholder.jpg'); ?>" class="img-fluid border border-secondary" alt="<?php echo escape($product['name']); ?>">
        </div>
        <div class="col-md-6">
            <span class="badge bg-warning text-dark mb-2"><?php echo escape($product['brand']); ?></span>
            <h1 class="display-5 fw-bold mb-3"><?php echo escape($product['name']); ?></h1>
            <h3 class="price fs-2 mb-4">$<?php echo number_format($product['price'], 2); ?></h3>
            
            <p class="text-muted mb-5 leading-relaxed">
                <?php echo nl2br(escape($product['description'])); ?>
            </p>
            
            <form action="includes/cart_actions.php" method="POST">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <div class="row g-3 align-items-center mb-4">
                    <div class="col-auto">
                        <label for="quantity" class="col-form-label">Quantity</label>
                    </div>
                    <div class="col-auto">
                        <input type="number" id="quantity" name="quantity" class="form-control text-center" value="1" min="1" max="5" style="width: 80px;">
                    </div>
                    <div class="col">
                        <button type="submit" class="btn btn-primary w-100 py-2">Add to Cart</button>
                    </div>
                </div>
            </form>
            
            <hr class="border-secondary my-4">
            
            <div class="small text-muted">
                <p><i class="bi bi-check-circle-fill text-success me-2"></i> In Stock & Ready to Ship</p>
                <p><i class="bi bi-shield-lock-fill text-muted me-2"></i> Secure Transaction</p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'partials/footer.php'; ?>

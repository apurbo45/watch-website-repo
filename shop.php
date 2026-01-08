<?php
// shop.php
require_once 'config/db.php';
require_once 'includes/functions.php';
require_once 'partials/header.php';

// Filter inputs
$brand = $_GET['brand'] ?? '';
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';

// Build Query
$sql = "SELECT * FROM products WHERE 1=1";
$params = [];

if ($brand) {
    $sql .= " AND brand = ?";
    $params[] = $brand;
}

if ($search) {
    $sql .= " AND (name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($category) {
    $sql .= " AND category = ?";
    $params[] = $category;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get Brands for Sidebar
$stmt_brands = $pdo->query("SELECT DISTINCT brand FROM products ORDER BY brand");
$brands = $stmt_brands->fetchAll(PDO::FETCH_COLUMN);
?>

<div style="background-color: #000; color: #fff; font-family: 'Outfit', sans-serif; min-height: 100vh;">
    <div class="container py-5">
        <div class="row pt-5">
            <!-- Sidebar -->
            <div class="col-lg-3">
                <!-- Mobile Toggle -->
                <button class="btn btn-outline-light w-100 d-lg-none mb-4 rounded-0" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="false" aria-controls="filterCollapse">
                    FILTERS <i class="bi bi-funnel ms-2"></i>
                </button>
                
                <div class="collapse d-lg-block" id="filterCollapse">
                    <div class="sidebar-filters pe-lg-4">
                        <!-- Brand Filter -->
                    <div class="filter-group mb-5">
                        <h6 class="text-uppercase fw-bold mb-4 small" style="letter-spacing: 2px; border-bottom: 1px solid #333; padding-bottom: 10px;">Filter By Brand</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <a href="shop.php" class="<?php echo $brand === '' ? 'text-white fw-bold' : 'text-secondary'; ?> text-decoration-none small text-uppercase" style="letter-spacing: 1px;">All Brands</a>
                            </li>
                            <?php foreach ($brands as $b): ?>
                            <li class="mb-2">
                                <a href="shop.php?brand=<?php echo urlencode($b); ?>" 
                                   class="<?php echo $brand === $b ? 'text-white fw-bold' : 'text-secondary'; ?> text-decoration-none small text-uppercase" style="letter-spacing: 1px;">
                                    <?php echo escape($b); ?>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    
                    <!-- Category Filter -->
                    <div class="filter-group mb-5">
                        <h6 class="text-uppercase fw-bold mb-4 small" style="letter-spacing: 2px; border-bottom: 1px solid #333; padding-bottom: 10px;">Filter By Category</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <a href="shop.php" class="<?php echo $category === '' ? 'text-white fw-bold' : 'text-secondary'; ?> text-decoration-none small text-uppercase" style="letter-spacing: 1px;">All Categories</a>
                            </li>
                            <li class="mb-2">
                                <a href="shop.php?category=best_selling" 
                                   class="<?php echo $category === 'best_selling' ? 'text-white fw-bold' : 'text-secondary'; ?> text-decoration-none small text-uppercase" style="letter-spacing: 1px;">
                                    Best Selling
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="shop.php?category=best_series" 
                                   class="<?php echo $category === 'best_series' ? 'text-white fw-bold' : 'text-secondary'; ?> text-decoration-none small text-uppercase" style="letter-spacing: 1px;">
                                    Best Series
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="shop.php?category=trending" 
                                   class="<?php echo $category === 'trending' ? 'text-white fw-bold' : 'text-secondary'; ?> text-decoration-none small text-uppercase" style="letter-spacing: 1px;">
                                    Trending
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Search -->
                    <div class="filter-group mb-5">
                        <form action="shop.php" method="GET">
                            <div class="input-group border-bottom border-secondary">
                                <input type="text" class="form-control bg-transparent border-0 text-white rounded-0 px-0 small" placeholder="SEARCH..." name="search" value="<?php echo escape($search); ?>" style="box-shadow: none;">
                                <button class="btn btn-link text-secondary p-0" type="submit"><i class="bi bi-search"></i></button>
                            </div>
                        </form>
                    </div>
                </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="col-lg-9">
                <?php 
                $page_title = 'Collection';
                if ($category) {
                    $category_names = [
                        'best_selling' => 'Best Selling',
                        'best_series' => 'Best Series',
                        'trending' => 'Trending'
                    ];
                    $page_title = $category_names[$category] ?? 'Collection';
                } elseif ($brand) {
                    $page_title = escape($brand) . ' Collection';
                } elseif ($search) {
                    $page_title = 'Search Results';
                }
                ?>
                <h2 class="display-6 fw-bold mb-5 text-uppercase" style="letter-spacing: 3px;"><?php echo $page_title; ?></h2>
                
                <div class="row g-4">
                    <?php foreach ($products as $product): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 bg-transparent border-0 product-card-premium">
                            <div class="position-relative overflow-hidden mb-3" style="aspect-ratio: 3/4;">
                                <img src="<?php echo escape($product['image'] ?? 'assets/images/placeholder.jpg'); ?>" class="w-100 h-100 object-fit-cover" alt="<?php echo escape($product['name']); ?>">
                                <div class="product-overlay"></div>
                            </div>
                            <div class="card-body p-0">
                                <div class="mb-2">
                                    <span class="text-secondary text-uppercase fw-bold" style="font-size: 0.7rem; letter-spacing: 1.5px;"><?php echo escape($product['brand']); ?></span>
                                </div>
                                <h5 class="card-title text-white fw-light mb-2" style="font-size: 1.1rem; letter-spacing: 1px;"><?php echo escape($product['name']); ?></h5>
                                <p class="text-secondary small mb-3" style="line-height: 1.6; opacity: 0.8; height: 3.2em; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                                    <?php echo escape($product['description']); ?>
                                </p>
                                <div class="d-flex justify-content-between align-items-center pt-2">
                                    <span class="price-premium fw-light text-white">$<?php echo number_format($product['price'], 2); ?></span>
                                    <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-light rounded-pill px-4 btn-sm fw-bold" style="font-size: 0.75rem; letter-spacing: 1px;">VIEW</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>

                    <?php if (empty($products)): ?>
                        <div class="col-12 py-5 text-center">
                            <div class="p-5 border border-secondary text-secondary">No timepieces found matching your criteria.</div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.product-card-premium {
    transition: transform 0.4s ease;
}
.product-card-premium:hover {
    transform: translateY(-10px);
}
.product-card-premium img {
    transition: transform 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}
.product-card-premium:hover img {
    transform: scale(1.1);
}
.product-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(to bottom, transparent 60%, rgba(0,0,0,0.4));
    pointer-events: none;
}
.price-premium {
    font-size: 1.2rem;
    letter-spacing: 1px;
}
</style>

<?php require_once 'partials/footer.php'; ?>

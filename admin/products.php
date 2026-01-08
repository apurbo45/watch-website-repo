<?php
// admin/products.php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once 'includes/header.php';

// Handle Add Product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $brand = $_POST['brand'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $category = !empty($_POST['category']) ? $_POST['category'] : null;
    
    // Image Upload
    $target_dir = "../assets/images/products/";
    if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
    
    $image_name = time() . '_' . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $image_name;
    $db_image_path = "assets/images/products/" . $image_name;
    
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $stmt = $pdo->prepare("INSERT INTO products (name, brand, price, image, description, category) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $brand, $price, $db_image_path, $description, $category]);
        setFlashMessage('success', 'Product added successfully.');
    } else {
        setFlashMessage('danger', 'Failed to upload image.');
    }
    // Refresh to prevent resubmission
    echo "<script>window.location.href='products.php';</script>";
    exit();
}

// Handle Edit Product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_product'])) {
    $id = $_POST['product_id'];
    $name = $_POST['name'];
    $brand = $_POST['brand'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $category = !empty($_POST['category']) ? $_POST['category'] : null;
    
    $stmt = $pdo->prepare("UPDATE products SET name = ?, brand = ?, price = ?, description = ?, category = ? WHERE id = ?");
    $stmt->execute([$name, $brand, $price, $description, $category, $id]);
    setFlashMessage('success', 'Product updated successfully.');
    echo "<script>window.location.href='products.php';</script>";
    exit();
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$id]);
    setFlashMessage('warning', 'Product deleted.');
    echo "<script>window.location.href='products.php';</script>";
    exit();
}

$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-uppercase mb-0" style="letter-spacing: 2px;">Product Collection</h2>
    <button class="btn btn-primary px-4 py-2" data-bs-toggle="modal" data-bs-target="#addProductModal">
        <i class="bi bi-plus-lg me-2"></i> ADD PRODUCT
    </button>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Brand</th>
                    <th>Price</th>
                    <th>Category</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                <tr>
                    <td><?php echo $p['id']; ?></td>
                    <td><img src="../<?php echo escape($p['image']); ?>" width="50" class="rounded"></td>
                    <td><?php echo escape($p['name']); ?></td>
                    <td><?php echo escape($p['brand']); ?></td>
                    <td>$<?php echo number_format($p['price'], 2); ?></td>
                    <td>
                        <?php if ($p['category']): ?>
                            <?php 
                            $badge_class = '';
                            $label = '';
                            switch($p['category']) {
                                case 'best_selling':
                                    $badge_class = 'bg-success';
                                    $label = 'Best Selling';
                                    break;
                                case 'best_series':
                                    $badge_class = 'bg-primary';
                                    $label = 'Best Series';
                                    break;
                                case 'trending':
                                    $badge_class = 'bg-warning text-dark';
                                    $label = 'Trending';
                                    break;
                            }
                            ?>
                            <span class="badge rounded-pill fw-medium <?php echo $badge_class; ?>" style="font-size: 0.7rem; letter-spacing: 0.5px;"><?php echo $label; ?></span>
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-outline-light rounded-circle me-1" onclick="editProduct(<?php echo htmlspecialchars(json_encode($p)); ?>)"><i class="bi bi-pencil"></i></button>
                        <a href="products.php?delete=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-danger rounded-circle" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="add_product" value="1">
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Brand</label>
                        <input type="text" class="form-control" name="brand" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" class="form-control" name="price" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Product Image</label>
                        <input type="file" class="form-control" name="image" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select class="form-select" name="category">
                            <option value="">None</option>
                            <option value="best_selling">Best Selling</option>
                            <option value="best_series">Best Series</option>
                            <option value="trending">Trending</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Product</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Edit Product Modal -->
<div class="modal fade" id="editProductModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="edit_product" value="1">
                    <input type="hidden" name="product_id" id="edit_product_id">
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" class="form-control" name="name" id="edit_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Brand</label>
                        <input type="text" class="form-control" name="brand" id="edit_brand" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" class="form-control" name="price" id="edit_price" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" id="edit_description" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select class="form-select" name="category" id="edit_category">
                            <option value="">None</option>
                            <option value="best_selling">Best Selling</option>
                            <option value="best_series">Best Series</option>
                            <option value="trending">Trending</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update Product</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function editProduct(product) {
    document.getElementById('edit_product_id').value = product.id;
    document.getElementById('edit_name').value = product.name;
    document.getElementById('edit_brand').value = product.brand;
    document.getElementById('edit_price').value = product.price;
    document.getElementById('edit_description').value = product.description;
    document.getElementById('edit_category').value = product.category || '';
    
    var editModal = new bootstrap.Modal(document.getElementById('editProductModal'));
    editModal.show();
}
</script>

<?php require_once 'includes/footer.php'; ?>

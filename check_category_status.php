<?php
// check_category_status.php
// Diagnostic page to check category system status

require_once 'config/db.php';

echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Category System Status Check</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
</head>
<body class='bg-dark text-light'>
    <div class='container py-5'>
        <h1 class='mb-4'>🔍 Category System Status Check</h1>";

// Check 1: Does category column exist?
echo "<div class='card bg-secondary text-light mb-3'>
        <div class='card-header'><h5>1. Database Column Check</h5></div>
        <div class='card-body'>";

try {
    $test = $pdo->query("SHOW COLUMNS FROM products LIKE 'category'")->fetch();
    
    if ($test) {
        echo "<div class='alert alert-success'>
                ✅ <strong>Category column EXISTS</strong><br>
                Type: " . htmlspecialchars($test['Type']) . "<br>
                Default: " . htmlspecialchars($test['Default'] ?? 'NULL') . "
              </div>";
    } else {
        echo "<div class='alert alert-danger'>
                ❌ <strong>Category column DOES NOT EXIST</strong><br>
                <p>You need to run the migration script:</p>
                <a href='migrate_add_category.php' class='btn btn-warning'>Run Migration Now</a>
              </div>";
    }
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Error: " . htmlspecialchars($e->getMessage()) . "</div>";
}

echo "</div></div>";

// Check 2: How many products have categories?
echo "<div class='card bg-secondary text-light mb-3'>
        <div class='card-header'><h5>2. Categorized Products Check</h5></div>
        <div class='card-body'>";

try {
    $total = $pdo->query("SELECT COUNT(*) as count FROM products")->fetch()['count'];
    $categorized = $pdo->query("SELECT COUNT(*) as count FROM products WHERE category IS NOT NULL")->fetch()['count'];
    $uncategorized = $total - $categorized;
    
    echo "<p><strong>Total Products:</strong> $total</p>";
    echo "<p><strong>Categorized:</strong> $categorized</p>";
    echo "<p><strong>Uncategorized:</strong> $uncategorized</p>";
    
    if ($categorized == 0) {
        echo "<div class='alert alert-warning'>
                ⚠️ <strong>No products have been categorized yet!</strong><br>
                <p>Go to the admin panel and add categories to your products:</p>
                <a href='admin/products.php' class='btn btn-primary'>Go to Products Page</a>
              </div>";
    } else {
        echo "<div class='alert alert-success'>✅ You have categorized products!</div>";
    }
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Error: " . htmlspecialchars($e->getMessage()) . "</div>";
}

echo "</div></div>";

// Check 3: Products by category
echo "<div class='card bg-secondary text-light mb-3'>
        <div class='card-header'><h5>3. Products by Category</h5></div>
        <div class='card-body'>";

try {
    $best_selling_count = $pdo->query("SELECT COUNT(*) as count FROM products WHERE category = 'best_selling'")->fetch()['count'];
    $best_series_count = $pdo->query("SELECT COUNT(*) as count FROM products WHERE category = 'best_series'")->fetch()['count'];
    $trending_count = $pdo->query("SELECT COUNT(*) as count FROM products WHERE category = 'trending'")->fetch()['count'];
    
    echo "<table class='table table-dark'>
            <tr><td>Best Selling</td><td><strong>$best_selling_count</strong> products</td></tr>
            <tr><td>Best Series</td><td><strong>$best_series_count</strong> products</td></tr>
            <tr><td>Trending</td><td><strong>$trending_count</strong> products</td></tr>
          </table>";
    
    if ($best_selling_count == 0 && $best_series_count == 0 && $trending_count == 0) {
        echo "<div class='alert alert-info'>
                ℹ️ No products in any category. The homepage section will not display until you categorize some products.
              </div>";
    }
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Error: " . htmlspecialchars($e->getMessage()) . "</div>";
}

echo "</div></div>";

// Check 4: Sample categorized products
echo "<div class='card bg-secondary text-light mb-3'>
        <div class='card-header'><h5>4. Sample Categorized Products</h5></div>
        <div class='card-body'>";

try {
    $products = $pdo->query("SELECT id, name, category FROM products WHERE category IS NOT NULL LIMIT 10")->fetchAll();
    
    if (empty($products)) {
        echo "<p class='text-muted'>No categorized products to display.</p>";
    } else {
        echo "<table class='table table-dark table-sm'>
                <thead><tr><th>ID</th><th>Product Name</th><th>Category</th></tr></thead>
                <tbody>";
        foreach ($products as $p) {
            $badge = '';
            switch($p['category']) {
                case 'best_selling': $badge = '<span class=\"badge bg-success\">Best Selling</span>'; break;
                case 'best_series': $badge = '<span class=\"badge bg-primary\">Best Series</span>'; break;
                case 'trending': $badge = '<span class=\"badge bg-warning text-dark\">Trending</span>'; break;
            }
            echo "<tr><td>{$p['id']}</td><td>" . htmlspecialchars($p['name']) . "</td><td>$badge</td></tr>";
        }
        echo "</tbody></table>";
    }
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Error: " . htmlspecialchars($e->getMessage()) . "</div>";
}

echo "</div></div>";

// Summary
echo "<div class='alert alert-info'>
        <h5>📋 Summary</h5>
        <p>If the category column exists AND you have categorized products, the homepage section should display.</p>
        <p>If not, follow the steps above to fix the issues.</p>
      </div>";

echo "  <div class='mt-4'>
            <a href='index.php' class='btn btn-primary'>← Back to Homepage</a>
            <a href='admin/products.php' class='btn btn-success'>Go to Products</a>
            <a href='migrate_add_category.php' class='btn btn-warning'>Run Migration</a>
        </div>
    </div>
</body>
</html>";
?>

<?php
// migrate_add_category.php
// One-time migration script to add category column to products table

require_once 'config/db.php';

echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Database Migration</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
</head>
<body class='bg-dark text-light'>
    <div class='container py-5'>
        <h1 class='mb-4'>Database Migration: Add Product Category</h1>";

try {
    // Check if column already exists
    $stmt = $pdo->query("SHOW COLUMNS FROM products LIKE 'category'");
    $columnExists = $stmt->fetch();
    
    if ($columnExists) {
        echo "<div class='alert alert-warning'>
                <h4>⚠️ Column Already Exists</h4>
                <p>The 'category' column already exists in the products table. No migration needed.</p>
              </div>";
    } else {
        // Add category column
        $sql = "ALTER TABLE products 
                ADD COLUMN category ENUM('best_selling', 'best_series', 'trending') DEFAULT NULL 
                AFTER description";
        
        $pdo->exec($sql);
        
        echo "<div class='alert alert-success'>
                <h4>✅ Migration Successful!</h4>
                <p>The 'category' column has been successfully added to the products table.</p>
                <p><strong>Column Details:</strong></p>
                <ul>
                    <li>Type: ENUM('best_selling', 'best_series', 'trending')</li>
                    <li>Default: NULL</li>
                    <li>Position: After 'description' column</li>
                </ul>
              </div>";
    }
    
    // Show current table structure
    echo "<h3 class='mt-4'>Current Products Table Structure:</h3>";
    echo "<div class='table-responsive'>";
    echo "<table class='table table-dark table-striped'>";
    echo "<thead><tr><th>Field</th><th>Type</th><th>Null</th><th>Default</th></tr></thead>";
    echo "<tbody>";
    
    $columns = $pdo->query("SHOW COLUMNS FROM products")->fetchAll();
    foreach ($columns as $column) {
        echo "<tr>";
        echo "<td><strong>" . htmlspecialchars($column['Field']) . "</strong></td>";
        echo "<td>" . htmlspecialchars($column['Type']) . "</td>";
        echo "<td>" . htmlspecialchars($column['Null']) . "</td>";
        echo "<td>" . htmlspecialchars($column['Default'] ?? 'NULL') . "</td>";
        echo "</tr>";
    }
    
    echo "</tbody></table></div>";
    
    echo "<div class='alert alert-info mt-4'>
            <h5>Next Steps:</h5>
            <ol>
                <li>Go to <a href='admin/products.php' class='alert-link'>Admin Products Page</a> to start categorizing products</li>
                <li>This migration script can now be deleted (optional)</li>
            </ol>
          </div>";
    
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>
            <h4>❌ Migration Failed</h4>
            <p><strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>
          </div>";
}

echo "  <div class='mt-4'>
            <a href='index.php' class='btn btn-primary'>← Back to Home</a>
            <a href='admin/index.php' class='btn btn-success'>Go to Admin Panel</a>
        </div>
    </div>
</body>
</html>";
?>

<?php
// update_admin.php
require_once 'config/db.php';

try {
    $password_hash = password_hash('password123', PASSWORD_BCRYPT);
    $stmt = $pdo->prepare("UPDATE users SET name = 'admin', password = ? WHERE email = 'admin@example.com' AND role = 'admin'");
    $stmt->execute([$password_hash]);

    echo "<h1>Admin Credentials Updated!</h1>";
    echo "<p>You can now login with:</p>";
    echo "<ul>
            <li><strong>Username:</strong> admin</li>
            <li><strong>Password:</strong> password123</li>
          </ul>";
    echo "<a href='login.php'>Go to Login Page</a>";
} catch (PDOException $e) {
    echo "Error updating admin: " . $e->getMessage();
}
?>
<?php
// force_reset_admin.php
require_once 'config/db.php';

echo "<!DOCTYPE html><html><head><title>Admin Reset</title><link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'></head><body class='p-5'>";

try {
    // 1. Check if table 'users' exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
    if (!$stmt->fetch()) {
        echo "<div class='alert alert-danger'>Error: The 'users' table does not exist. Please import 'database.sql' first.</div>";
    } else {
        $password = 'password123';
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $email = 'admin@example.com';
        $name = 'admin';

        // 2. Check if admin exists by email
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            // Update existing
            $update = $pdo->prepare("UPDATE users SET name = ?, password = ?, role = 'admin' WHERE email = ?");
            $update->execute([$name, $hash, $email]);
            echo "<div class='alert alert-success'>Successfully UPDATED the admin account!</div>";
        } else {
            // Insert new
            $insert = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'admin')");
            $insert->execute([$name, $email, $hash]);
            echo "<div class='alert alert-success'>Successfully CREATED a new admin account!</div>";
        }

        echo "<h3>Final Admin Credentials:</h3>";
        echo "<ul>
                <li><strong>Username:</strong> admin</li>
                <li><strong>Email:</strong> admin@example.com</li>
                <li><strong>Password:</strong> password123</li>
              </ul>";
        echo "<p>Try logging in now at <a href='login.php'>login.php</a> using <strong>admin</strong> as the username.</p>";
    }
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Error: " . htmlspecialchars($e->getMessage()) . "</div>";
}

echo "<a href='check_users.php' class='btn btn-info'>Check All Users</a> ";
echo "<a href='index.php' class='btn btn-secondary'>Back to Home</a>";
echo "</body></html>";
?>
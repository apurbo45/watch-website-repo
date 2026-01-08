<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Users Check</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 40px; background: #f8f9fa; }
        .admin-row { background-color: #fff3cd; }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="mb-4">Database Users Check</h1>
        
        <?php
        require_once 'config/db.php';
        
        try {
            $stmt = $pdo->query('SELECT id, name, email, role, created_at FROM users ORDER BY id ASC');
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Count admin users
            $adminStmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE role = 'admin'");
            $adminCount = $adminStmt->fetch()['count'];
            
            if (empty($users)) {
                echo '<div class="alert alert-warning">No users found in the database.</div>';
            } else {
                echo '<div class="alert alert-info">';
                echo '<strong>Total Users:</strong> ' . count($users) . '<br>';
                echo '<strong>Admin Users:</strong> ' . $adminCount;
                echo '</div>';
                
                echo '<div class="card shadow-sm">';
                echo '<div class="card-body">';
                echo '<table class="table table-striped table-hover">';
                echo '<thead class="table-dark">';
                echo '<tr>';
                echo '<th>ID</th>';
                echo '<th>Name</th>';
                echo '<th>Email</th>';
                echo '<th>Role</th>';
                echo '<th>Created At</th>';
                echo '</tr>';
                echo '</thead>';
                echo '<tbody>';
                
                foreach ($users as $user) {
                    $rowClass = $user['role'] === 'admin' ? 'admin-row' : '';
                    echo '<tr class="' . $rowClass . '">';
                    echo '<td>' . htmlspecialchars($user['id']) . '</td>';
                    echo '<td>' . htmlspecialchars($user['name']) . '</td>';
                    echo '<td>' . htmlspecialchars($user['email']) . '</td>';
                    echo '<td>';
                    if ($user['role'] === 'admin') {
                        echo '<span class="badge bg-danger">Admin</span>';
                    } else {
                        echo '<span class="badge bg-primary">User</span>';
                    }
                    echo '</td>';
                    echo '<td>' . htmlspecialchars($user['created_at']) . '</td>';
                    echo '</tr>';
                }
                
                echo '</tbody>';
                echo '</table>';
                echo '</div>';
                echo '</div>';
                
                // Show admin credentials if any exist
                if ($adminCount > 0) {
                    echo '<div class="alert alert-success mt-4">';
                    echo '<h5>✓ Admin Account(s) Found</h5>';
                    echo '<p>You can log in with any of the highlighted admin accounts above.</p>';
                    echo '<p><strong>Login URL:</strong> <a href="login.php">http://localhost/watch-website/login.php</a></p>';
                    echo '</div>';
                } else {
                    echo '<div class="alert alert-warning mt-4">';
                    echo '<h5>⚠ No Admin Accounts Found</h5>';
                    echo '<p>You need to create an admin account or update an existing user to have admin privileges.</p>';
                    echo '</div>';
                }
            }
            
        } catch (PDOException $e) {
            echo '<div class="alert alert-danger">Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
        }
        ?>
        
        <div class="mt-4">
            <a href="index.php" class="btn btn-secondary">← Back to Home</a>
            <a href="login.php" class="btn btn-primary">Go to Login</a>
        </div>
    </div>
</body>
</html>

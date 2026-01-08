<?php
// admin/users.php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once 'includes/header.php';

$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
?>

<h2 class="mb-4 fw-bold text-uppercase" style="letter-spacing: 2px;">User Management</h2>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Joined At</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo $user['id']; ?></td>
                    <td><?php echo escape($user['name']); ?></td>
                    <td><?php echo escape($user['email']); ?></td>
                    <td>
                        <span class="badge rounded-pill <?php echo $user['role'] === 'admin' ? 'bg-danger' : 'bg-primary'; ?>" style="font-size: 0.7rem; letter-spacing: 1px;">
                            <?php echo strtoupper($user['role']); ?>
                        </span>
                    </td>
                    <td><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<?php
require_once 'auth_check.php';

// Handle user actions
if (isset($_GET['toggle_status'])) {
    $id = (int)$_GET['toggle_status'];
    $user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT status FROM users WHERE id = $id"));
    $new_status = $user['status'] == 'active' ? 'inactive' : 'active';
    
    mysqli_query($conn, "UPDATE users SET status = '$new_status' WHERE id = $id");
    $_SESSION['message'] = 'User status updated!';
    $_SESSION['message_type'] = 'success';
    redirect('users.php');
}

if (isset($_GET['make_admin'])) {
    $id = (int)$_GET['make_admin'];
    mysqli_query($conn, "UPDATE users SET is_admin = 1 WHERE id = $id");
    $_SESSION['message'] = 'User promoted to admin!';
    $_SESSION['message_type'] = 'success';
    redirect('users.php');
}

if (isset($_GET['remove_admin'])) {
    $id = (int)$_GET['remove_admin'];
    mysqli_query($conn, "UPDATE users SET is_admin = 0 WHERE id = $id");
    $_SESSION['message'] = 'Admin privileges removed!';
    $_SESSION['message_type'] = 'success';
    redirect('users.php');
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM users WHERE id = $id");
    $_SESSION['message'] = 'User deleted!';
    $_SESSION['message_type'] = 'success';
    redirect('users.php');
}

$users = mysqli_query($conn, "SELECT * FROM users ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            position: fixed;
            width: 250px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
            transition: 0.3s;
        }
        .sidebar a:hover {
            background: rgba(255,255,255,0.1);
            border-radius: 5px;
        }
        .sidebar a.active {
            background: rgba(255,255,255,0.2);
            border-radius: 5px;
        }
        .main-content {
            margin-left: 250px;
            padding: 20px;
            background-color: #f8f9fa;
            min-height: 100vh;
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <div class="main-content">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Manage Users</h2>
            <div class="text-muted">
                Total Users: <?php echo mysqli_num_rows($users); ?>
            </div>
        </div>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message_type'] == 'error' ? 'danger' : 'success'; ?>">
                <?php echo $_SESSION['message']; unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
            </div>
        <?php endif; ?>

        <!-- Users Table -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Users List</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="usersTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Registered</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($user = mysqli_fetch_assoc($users)): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo $user['username']; ?></td>
                                <td><?php echo $user['full_name']; ?></td>
                                <td><?php echo $user['email']; ?></td>
                                <td><?php echo $user['phone']; ?></td>
                                <td>
                                    <?php if ($user['is_admin']): ?>
                                        <span class="badge bg-danger">Admin</span>
                                    <?php else: ?>
                                        <span class="badge bg-info">Student</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo $user['status'] == 'active' ? 'success' : 'warning'; ?>">
                                        <?php echo ucfirst($user['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d M Y', strtotime($user['created_at'])); ?></td>
                                <td>
                                    <div class="btn-group">
                                        <!-- <?php if ($user['is_admin']): ?>
                                            <a href="?remove_admin=<?php echo $user['id']; ?>" 
                                               class="btn btn-sm btn-outline-warning" 
                                               onclick="return confirm('Remove admin privileges?')">
                                                <i class="bi bi-person-down"></i>
                                            </a>
                                        <?php else: ?>
                                            <a href="?make_admin=<?php echo $user['id']; ?>" 
                                               class="btn btn-sm btn-outline-success"
                                               onclick="return confirm('Make this user an admin?')">
                                                <i class="bi bi-person-up"></i>
                                            </a>
                                        <?php endif; ?> -->
                                        
                                        <a href="?toggle_status=<?php echo $user['id']; ?>" 
                                           class="btn btn-sm btn-<?php echo $user['status'] == 'active' ? 'warning' : 'success'; ?>">
                                            <i class="bi bi-power"></i>
                                        </a>
                                        
                                        <a href="?delete=<?php echo $user['id']; ?>" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Delete this user? This cannot be undone!')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#usersTable').DataTable();
        });
    </script>
</body>
</html>
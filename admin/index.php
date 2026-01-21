<?php
require_once 'auth_check.php';

// Get statistics
$stats = [
    'total_applications' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM applications"))['count'],
    'pending_applications' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM applications WHERE application_status = 'pending'"))['count'],
    'total_users' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users"))['count'],
    'total_courses' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM courses"))['count'],
    'total_payments' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM payments WHERE status = 'success'"))['count'],
    'total_events' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM events"))['count'],
];

// Get recent applications
$recent_apps = mysqli_query($conn, "
    SELECT a.*, c.title as course_name, u.email as user_email 
    FROM applications a 
    JOIN courses c ON a.course_id = c.id 
    JOIN users u ON a.user_id = u.id 
    ORDER BY a.submitted_at DESC 
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Krish College</title>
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
        .stat-card {
            border-radius: 10px;
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <!-- Header -->
        <div style="
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:20px 24px;
    margin-bottom:24px;
    border-radius:12px;
    background:#ffffff;
    border-left:6px solid #4f46e5;
    box-shadow:0 6px 20px rgba(0,0,0,0.08);
">
    <h2 style="
        margin:0;
        font-weight:700;
        color:#111827;
    ">
        Dashboard
    </h2>

    <div style="
        color:#6b7280;
        font-size:14px;
    ">
        Welcome, <strong style="color:#111827;">
            <?php echo $_SESSION['username']; ?>
        </strong>
    </div>
</div>


        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card stat-card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Total Applications</h6>
                                <h2><?php echo $stats['total_applications']; ?></h2>
                            </div>
                            <i class="bi bi-file-text display-6 opacity-50"></i>
                        </div>
                        <a href="applications.php" class="text-white text-decoration-none">
                            View All <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card stat-card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Pending Applications</h6>
                                <h2><?php echo $stats['pending_applications']; ?></h2>
                            </div>
                            <i class="bi bi-clock-history display-6 opacity-50"></i>
                        </div>
                        <a href="applications.php?status=pending" class="text-white text-decoration-none">
                            Review <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card stat-card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Total Users</h6>
                                <h2><?php echo $stats['total_users']; ?></h2>
                            </div>
                            <i class="bi bi-people display-6 opacity-50"></i>
                        </div>
                        <a href="users.php" class="text-white text-decoration-none">
                            Manage <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card stat-card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Total Courses</h6>
                                <h2><?php echo $stats['total_courses']; ?></h2>
                            </div>
                            <i class="bi bi-book display-6 opacity-50"></i>
                        </div>
                        <a href="courses.php" class="text-white text-decoration-none">
                            View <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Applications -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Recent Applications</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Application No.</th>
                                <th>Name</th>
                                <th>Course</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($app = mysqli_fetch_assoc($recent_apps)): ?>
                            <tr>
                                <td><?php echo $app['application_no']; ?></td>
                                <td><?php echo $app['full_name']; ?></td>
                                <td><?php echo $app['course_name']; ?></td>
                                <td>
                                    <span class="badge bg-<?php 
                                        switch($app['application_status']) {
                                            case 'pending': echo 'warning'; break;
                                            case 'accepted': echo 'success'; break;
                                            case 'rejected': echo 'danger'; break;
                                            default: echo 'secondary';
                                        }
                                    ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $app['application_status'])); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d M Y', strtotime($app['submitted_at'])); ?></td>
                                <td>
                                    <a href="view_application.php?id=<?php echo $app['id']; ?>" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i>
                                    </a>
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
            $('table').DataTable();
        });
    </script>
</body>
</html>
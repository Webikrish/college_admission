<?php
// admin.php - Basic admin interface

require_once 'config.php';

// Simple authentication (in production, use proper authentication)
$admin_user = 'admin';
$admin_pass = 'password123'; // Change this in production

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $username = sanitize_input($_POST['username']);
    $password = sanitize_input($_POST['password']);
    
    if ($username == $admin_user && $password == $admin_pass) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: admin.php');
        exit;
    } else {
        $error = "Invalid credentials!";
    }
}

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Login - Krish College</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                height: 100vh;
                display: flex;
                align-items: center;
            }
            .login-card {
                background: white;
                border-radius: 15px;
                box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="login-card p-5">
                        <h2 class="text-center mb-4">Admin Login</h2>
                        <?php if(isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label>Username</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Krish College</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand">Krish College Admin</span>
            <a href="admin.php?logout=true" class="btn btn-outline-light">Logout</a>
        </div>
    </nav>
    
    <div class="container mt-4">
        <h1>Dashboard Overview</h1>
        
        <div class="row mt-4">
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-primary">
                    <div class="card-body">
                        <?php
                        $total_apps = mysqli_query($conn, "SELECT COUNT(*) as total FROM applications");
                        $total = mysqli_fetch_assoc($total_apps);
                        ?>
                        <h5>Total Applications</h5>
                        <h2><?php echo $total['total']; ?></h2>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-success">
                    <div class="card-body">
                        <?php
                        $new_inquiries = mysqli_query($conn, "SELECT COUNT(*) as total FROM inquiries WHERE status='new'");
                        $new = mysqli_fetch_assoc($new_inquiries);
                        ?>
                        <h5>New Inquiries</h5>
                        <h2><?php echo $new['total']; ?></h2>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-warning">
                    <div class="card-body">
                        <?php
                        $total_courses = mysqli_query($conn, "SELECT COUNT(*) as total FROM courses");
                        $courses = mysqli_fetch_assoc($total_courses);
                        ?>
                        <h5>Active Courses</h5>
                        <h2><?php echo $courses['total']; ?></h2>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-info">
                    <div class="card-body">
                        <?php
                        $total_testimonials = mysqli_query($conn, "SELECT COUNT(*) as total FROM testimonials");
                        $testimonials = mysqli_fetch_assoc($total_testimonials);
                        ?>
                        <h5>Testimonials</h5>
                        <h2><?php echo $testimonials['total']; ?></h2>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-5">
            <h3>Recent Applications</h3>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $recent_apps = mysqli_query($conn, 
                        "SELECT a.*, c.title as course_name 
                         FROM applications a 
                         LEFT JOIN courses c ON a.course_id = c.id 
                         ORDER BY a.created_at DESC LIMIT 10");
                    
                    while($app = mysqli_fetch_assoc($recent_apps)): 
                    ?>
                    <tr>
                        <td><?php echo $app['full_name']; ?></td>
                        <td><?php echo $app['email']; ?></td>
                        <td><?php echo $app['course_name'] ?? 'N/A'; ?></td>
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
                        <td><?php echo date('M d, Y', strtotime($app['created_at'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
<?php
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}
?>
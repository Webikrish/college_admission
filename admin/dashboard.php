<?php
session_start();

// Security check
if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    header('Location: ../login.php');
    exit();
}

require_once '../config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Krish College</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }
        .dashboard-header {
            background: linear-gradient(135deg, #2c3e50, #3498db);
            color: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 30px;
        }
        .card-box {
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            transition: transform 0.3s;
        }
        .card-box:hover {
            transform: translateY(-5px);
        }
        .icon-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }
    </style>
</head>
<body>

<div class="container py-4">

    <!-- Header -->
    <div class="dashboard-header d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-1">
                <i class="fas fa-user-shield me-2"></i>Admin Dashboard
            </h2>
            <p class="mb-0">Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></p>
        </div>
        <a href="../logout.php" class="btn btn-light">
            <i class="fas fa-sign-out-alt me-1"></i>Logout
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4">
        <div class="col-md-3">
            <div class="card card-box text-white bg-primary">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6>Total Students</h6>
                        <h3>1200</h3>
                    </div>
                    <div class="icon-circle">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-box text-white bg-success">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6>Applications</h6>
                        <h3>340</h3>
                    </div>
                    <div class="icon-circle">
                        <i class="fas fa-file-alt"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-box text-white bg-warning">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6>Courses</h6>
                        <h3>18</h3>
                    </div>
                    <div class="icon-circle">
                        <i class="fas fa-book"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-box text-white bg-danger">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6>Gallery Images</h6>
                        <h3>250</h3>
                    </div>
                    <div class="icon-circle">
                        <i class="fas fa-images"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-5">
        <div class="col-12">
            <h4 class="mb-3">Quick Actions</h4>
        </div>

        <div class="col-md-3 mb-3">
            <a href="students.php" class="btn btn-outline-primary w-100 py-3">
                <i class="fas fa-users me-2"></i>Manage Students
            </a>
        </div>

        <div class="col-md-3 mb-3">
            <a href="applications.php" class="btn btn-outline-success w-100 py-3">
                <i class="fas fa-file-signature me-2"></i>Applications
            </a>
        </div>

        <div class="col-md-3 mb-3">
            <a href="courses.php" class="btn btn-outline-warning w-100 py-3">
                <i class="fas fa-book-open me-2"></i>Courses
            </a>
        </div>

        <div class="col-md-3 mb-3">
            <a href="gallery.php" class="btn btn-outline-danger w-100 py-3">
                <i class="fas fa-images me-2"></i>Gallery
            </a>
        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

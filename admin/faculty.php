<?php
session_start();
require_once '../config/db_connection.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    
    $action = $_POST['action'];
    $response = ['success' => false, 'message' => ''];
    
    try {
        switch ($action) {
            case 'add_faculty':
                $name = mysqli_real_escape_string($conn, $_POST['name']);
                $designation = mysqli_real_escape_string($conn, $_POST['designation']);
                $department = mysqli_real_escape_string($conn, $_POST['department']);
                $qualifications = mysqli_real_escape_string($conn, $_POST['qualifications']);
                $experience = mysqli_real_escape_string($conn, $_POST['experience']);
                $specialization = mysqli_real_escape_string($conn, $_POST['specialization']);
                $email = mysqli_real_escape_string($conn, $_POST['email']);
                $phone = mysqli_real_escape_string($conn, $_POST['phone']);
                $bio = mysqli_real_escape_string($conn, $_POST['bio']);
                $is_active = isset($_POST['is_active']) ? 1 : 0;
                
                // Handle image upload
                $image_url = null;
                if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                    $upload_dir = '../uploads/faculty/';
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0777, true);
                    }
                    
                    $file_name = time() . '_' . basename($_FILES['image']['name']);
                    $target_file = $upload_dir . $file_name;
                    
                    // Check if image file is actual image
                    $check = getimagesize($_FILES['image']['tmp_name']);
                    if ($check !== false) {
                        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                            $image_url = 'uploads/faculty/' . $file_name;
                        }
                    }
                }
                
                $sql = "INSERT INTO faculty (name, designation, department, qualifications, experience, specialization, email, phone, image_url, bio, is_active) 
                        VALUES ('$name', '$designation', '$department', '$qualifications', '$experience', '$specialization', '$email', '$phone', '$image_url', '$bio', $is_active)";
                
                if (mysqli_query($conn, $sql)) {
                    $response['success'] = true;
                    $response['message'] = 'Faculty added successfully!';
                    $response['id'] = mysqli_insert_id($conn);
                } else {
                    throw new Exception('Error adding faculty: ' . mysqli_error($conn));
                }
                break;
                
            case 'edit_faculty':
                $id = intval($_POST['id']);
                $faculty_id = $id;

// Remove old course mappings
mysqli_query($conn, "DELETE FROM course_faculty WHERE faculty_id = $faculty_id");

// Re-assign based on department
$department = mysqli_real_escape_string($conn, $_POST['department']);

$course_sql = "SELECT id FROM courses WHERE department = '$department'";
$course_result = mysqli_query($conn, $course_sql);

while ($course = mysqli_fetch_assoc($course_result)) {
    $course_id = $course['id'];

    mysqli_query(
        $conn,
        "INSERT INTO course_faculty (course_id, faculty_id)
         VALUES ($course_id, $faculty_id)"
    );
}

                $name = mysqli_real_escape_string($conn, $_POST['name']);
                $designation = mysqli_real_escape_string($conn, $_POST['designation']);
                $department = mysqli_real_escape_string($conn, $_POST['department']);
                $qualifications = mysqli_real_escape_string($conn, $_POST['qualifications']);
                $experience = mysqli_real_escape_string($conn, $_POST['experience']);
                $specialization = mysqli_real_escape_string($conn, $_POST['specialization']);
                $email = mysqli_real_escape_string($conn, $_POST['email']);
                $phone = mysqli_real_escape_string($conn, $_POST['phone']);
                $bio = mysqli_real_escape_string($conn, $_POST['bio']);
                $is_active = isset($_POST['is_active']) ? 1 : 0;
                
                // Handle image upload
                $image_update = '';
                if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                    $upload_dir = '../uploads/faculty/';
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0777, true);
                    }
                    
                    $file_name = time() . '_' . basename($_FILES['image']['name']);
                    $target_file = $upload_dir . $file_name;
                    
                    $check = getimagesize($_FILES['image']['tmp_name']);
                    if ($check !== false) {
                        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                            $image_url = 'uploads/faculty/' . $file_name;
                            $image_update = ", image_url = '$image_url'";
                        }
                    }
                }
                
                $sql = "UPDATE faculty SET 
                        name = '$name',
                        designation = '$designation',
                        department = '$department',
                        qualifications = '$qualifications',
                        experience = '$experience',
                        specialization = '$specialization',
                        email = '$email',
                        phone = '$phone',
                        bio = '$bio',
                        is_active = $is_active
                        $image_update
                        WHERE id = $id";
                
                if (mysqli_query($conn, $sql)) {
                    $response['success'] = true;
                    $response['message'] = 'Faculty updated successfully!';
                } else {
                    throw new Exception('Error updating faculty: ' . mysqli_error($conn));
                }
                break;
                
            case 'delete_faculty':
                $id = intval($_POST['id']);
                
                // Check if faculty is assigned to any courses
                $check_sql = "SELECT COUNT(*) as count FROM course_faculty WHERE faculty_id = $id";
                $result = mysqli_query($conn, $check_sql);
                $row = mysqli_fetch_assoc($result);
                
                if ($row['count'] > 0) {
                    $response['message'] = 'Cannot delete faculty member. They are assigned to courses. Please remove them from courses first.';
                } else {
                    $sql = "DELETE FROM course_faculty WHERE faculty_id = $faculty_id
";
                    if (mysqli_query($conn, $sql)) {
                        $response['success'] = true;
                        $response['message'] = 'Faculty deleted successfully!';
                    } else {
                        throw new Exception('Error deleting faculty: ' . mysqli_error($conn));
                    }
                }
                break;
                
            case 'get_faculty':
                $id = intval($_POST['id']);
                $sql = "SELECT * FROM faculty WHERE id = $id";
                $result = mysqli_query($conn, $sql);
                
                if ($row = mysqli_fetch_assoc($result)) {
                    $response['success'] = true;
                    $response['data'] = $row;
                } else {
                    throw new Exception('Faculty not found');
                }
                break;
                
            case 'toggle_status':
                $id = intval($_POST['id']);
                $sql = "UPDATE faculty SET is_active = NOT is_active WHERE id = $id";
                if (mysqli_query($conn, $sql)) {
                    $response['success'] = true;
                    $response['message'] = 'Status updated successfully!';
                } else {
                    throw new Exception('Error updating status: ' . mysqli_error($conn));
                }
                break;
        }
    } catch (Exception $e) {
        $response['message'] = $e->getMessage();
    }
    
    echo json_encode($response);
    exit();
}

// Auto-assign faculty to courses of the department
$department = mysqli_real_escape_string($conn, $_POST['department']);

$course_sql = "SELECT id FROM courses WHERE department = '$department'";
$course_result = mysqli_query($conn, $course_sql);

while ($course = mysqli_fetch_assoc($course_result)) {
    $course_id = $course['id'];

    mysqli_query(
        $conn,
        "INSERT INTO course_faculty (course_id, faculty_id)
         VALUES ($course_id, $faculty_id)"
    );
}


// Get all faculty members
$sql = "SELECT * FROM faculty ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
$faculty_list = [];
if ($result) {
    $faculty_list = mysqli_fetch_all($result, MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Management - Admin Panel</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
        }
        
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar-brand {
            font-weight: bold;
            color: var(--light-color) !important;
        }
        
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            margin-bottom: 20px;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card-header {
            background-color: var(--primary-color);
            color: white;
            border-radius: 10px 10px 0 0 !important;
            padding: 1rem 1.5rem;
        }
        
        .btn-primary {
            background-color: var(--secondary-color);
            border: none;
            padding: 8px 20px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        
        .btn-primary:hover {
            background-color: #2980b9;
        }
        
        .btn-danger {
            background-color: var(--accent-color);
            border: none;
        }
        
        .btn-success {
            background-color: #27ae60;
            border: none;
        }
        
        .status-active {
            color: #27ae60;
            font-weight: bold;
        }
        
        .status-inactive {
            color: #e74c3c;
            font-weight: bold;
        }
        
        .table th {
            background-color: var(--primary-color);
            color: white;
            border: none;
        }
        
        .table td {
            vertical-align: middle;
        }
        
        .modal-header {
            background-color: var(--primary-color);
            color: white;
        }
        
        .faculty-img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--secondary-color);
        }
        
        .action-buttons .btn {
            margin: 0 3px;
            padding: 5px 10px;
        }
        
        .pulse-animation {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        .badge {
            padding: 5px 10px;
            font-size: 0.85em;
        }
        
        .search-box {
            max-width: 300px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: var(--primary-color);">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-university me-2"></i>Krish College Admin
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle active" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-tie me-1"></i>Faculty
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="faculty.php">Manage Faculty</a></li>
                            <li><a class="dropdown-item" href="courses.php">Manage Courses</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-12">
                <!-- Page Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="h3 fw-bold text-dark"><i class="fas fa-user-tie me-2"></i>Faculty Management</h2>
                        <p class="text-muted">Manage faculty members, their details, and assignments</p>
                    </div>
                    <button class="btn btn-primary pulse-animation" data-bs-toggle="modal" data-bs-target="#addFacultyModal">
                        <i class="fas fa-plus me-2"></i>Add New Faculty
                    </button>
                </div>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card text-white bg-primary">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="card-title">Total Faculty</h6>
                                        <h2 class="mb-0"><?php echo count($faculty_list); ?></h2>
                                    </div>
                                    <i class="fas fa-users fa-3x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-success">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="card-title">Active Faculty</h6>
                                        <h2 class="mb-0">
                                            <?php 
                                            $active_count = 0;
                                            foreach($faculty_list as $faculty) {
                                                if($faculty['is_active']) $active_count++;
                                            }
                                            echo $active_count;
                                            ?>
                                        </h2>
                                    </div>
                                    <i class="fas fa-user-check fa-3x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-info">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="card-title">Departments</h6>
                                        <h2 class="mb-0">
                                            <?php 
                                            $depts = [];
                                            foreach($faculty_list as $faculty) {
                                                if(!in_array($faculty['department'], $depts)) {
                                                    $depts[] = $faculty['department'];
                                                }
                                            }
                                            echo count($depts);
                                            ?>
                                        </h2>
                                    </div>
                                    <i class="fas fa-building fa-3x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-warning">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="card-title">With Courses</h6>
                                        <h2 class="mb-0">
                                            <?php 
                                            $sql = "SELECT COUNT(DISTINCT faculty_id) as count FROM course_faculty";
                                            $result = mysqli_query($conn, $sql);
                                            $row = mysqli_fetch_assoc($result);
                                            echo $row['count'];
                                            ?>
                                        </h2>
                                    </div>
                                    <i class="fas fa-book fa-3x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Faculty Table -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Faculty List</h5>
                        <div class="input-group search-box">
                            <input type="text" id="searchInput" class="form-control" placeholder="Search faculty...">
                            <button class="btn btn-outline-light" type="button">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="facultyTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Profile</th>
                                        <th>Name</th>
                                        <th>Designation</th>
                                        <th>Department</th>
                                        <th>Email</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($faculty_list)): ?>
                                        <tr>
                                            <td colspan="8" class="text-center py-4">
                                                <i class="fas fa-user-slash fa-3x text-muted mb-3"></i>
                                                <p class="text-muted">No faculty members found</p>
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($faculty_list as $index => $faculty): ?>
                                            <tr id="faculty-row-<?php echo $faculty['id']; ?>">
                                                <td><?php echo $index + 1; ?></td>
                                                <td>
                                                    <?php if (!empty($faculty['image_url'])): ?>
                                                        <img src="../<?php echo htmlspecialchars($faculty['image_url']); ?>" 
                                                             alt="<?php echo htmlspecialchars($faculty['name']); ?>" 
                                                             class="faculty-img">
                                                    <?php else: ?>
                                                        <div class="faculty-img d-flex align-items-center justify-content-center bg-secondary text-white">
                                                            <i class="fas fa-user fa-2x"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($faculty['name']); ?></strong>
                                                    <br>
                                                    <small class="text-muted">Exp: <?php echo htmlspecialchars($faculty['experience']); ?></small>
                                                </td>
                                                <td>
                                                    <span class="badge bg-info"><?php echo htmlspecialchars($faculty['designation']); ?></span>
                                                </td>
                                                <td><?php echo htmlspecialchars($faculty['department']); ?></td>
                                                <td>
                                                    <a href="mailto:<?php echo htmlspecialchars($faculty['email']); ?>" class="text-decoration-none">
                                                        <?php echo htmlspecialchars($faculty['email']); ?>
                                                    </a>
                                                </td>
                                                <td>
                                                    <span class="status-<?php echo $faculty['is_active'] ? 'active' : 'inactive'; ?>">
                                                        <?php echo $faculty['is_active'] ? 'Active' : 'Inactive'; ?>
                                                    </span>
                                                </td>
                                                <td class="action-buttons">
                                                    <button class="btn btn-sm btn-info view-btn" data-id="<?php echo $faculty['id']; ?>">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-warning edit-btn" data-id="<?php echo $faculty['id']; ?>">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-danger delete-btn" data-id="<?php echo $faculty['id']; ?>" data-name="<?php echo htmlspecialchars($faculty['name']); ?>">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                    <button class="btn btn-sm <?php echo $faculty['is_active'] ? 'btn-secondary' : 'btn-success'; ?> toggle-btn" data-id="<?php echo $faculty['id']; ?>">
                                                        <i class="fas fa-power-off"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Faculty Modal -->
    <div class="modal fade" id="addFacultyModal" tabindex="-1" aria-labelledby="addFacultyModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addFacultyModalLabel">
                        <i class="fas fa-user-plus me-2"></i>Add New Faculty
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addFacultyForm" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="addName" class="form-label">Full Name *</label>
                                <input type="text" class="form-control" id="addName" name="name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="addDesignation" class="form-label">Designation *</label>
                                <input type="text" class="form-control" id="addDesignation" name="designation" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="addDepartment" class="form-label">Department *</label>
                                <select class="form-control" id="addDepartment" name="department" required>
                                    <option value="">Select Department</option>
                                    <option value="Computer Science">Computer Science</option>
                                    <option value="Mechanical Engineering">Mechanical Engineering</option>
                                    <option value="Management">Management</option>
                                    <option value="Computer Applications">Computer Applications</option>
                                    <option value="Civil Engineering">Civil Engineering</option>
                                    <option value="Electrical Engineering">Electrical Engineering</option>
                                    <option value="Electronics">Electronics</option>
                                    <option value="Mathematics">Mathematics</option>
                                    <option value="Physics">Physics</option>
                                    <option value="Chemistry">Chemistry</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="addEmail" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="addEmail" name="email" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="addPhone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="addPhone" name="phone">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="addExperience" class="form-label">Experience</label>
                                <input type="text" class="form-control" id="addExperience" name="experience" placeholder="e.g., 5 Years">
                            </div>
                            <div class="col-12 mb-3">
                                <label for="addQualifications" class="form-label">Qualifications</label>
                                <textarea class="form-control" id="addQualifications" name="qualifications" rows="2"></textarea>
                            </div>
                            <div class="col-12 mb-3">
                                <label for="addSpecialization" class="form-label">Specialization</label>
                                <textarea class="form-control" id="addSpecialization" name="specialization" rows="2"></textarea>
                            </div>
                            <div class="col-12 mb-3">
                                <label for="addBio" class="form-label">Bio/Description</label>
                                <textarea class="form-control" id="addBio" name="bio" rows="3"></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="addImage" class="form-label">Profile Image</label>
                                <input type="file" class="form-control" id="addImage" name="image" accept="image/*">
                                <small class="text-muted">Max size: 2MB. Supported formats: JPG, PNG, GIF</small>
                            </div>
                            <div class="col-md-6 mb-3 d-flex align-items-center">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="addIsActive" name="is_active" checked>
                                    <label class="form-check-label" for="addIsActive">Active Status</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Save Faculty
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Faculty Modal -->
    <div class="modal fade" id="editFacultyModal" tabindex="-1" aria-labelledby="editFacultyModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editFacultyModalLabel">
                        <i class="fas fa-edit me-2"></i>Edit Faculty
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editFacultyForm" enctype="multipart/form-data">
                    <input type="hidden" id="editId" name="id">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editName" class="form-label">Full Name *</label>
                                <input type="text" class="form-control" id="editName" name="name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editDesignation" class="form-label">Designation *</label>
                                <input type="text" class="form-control" id="editDesignation" name="designation" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editDepartment" class="form-label">Department *</label>
                                <select class="form-control" id="editDepartment" name="department" required>
                                    <option value="">Select Department</option>
                                    <option value="Computer Science">Computer Science</option>
                                    <option value="Mechanical Engineering">Mechanical Engineering</option>
                                    <option value="Management">Management</option>
                                    <option value="Computer Applications">Computer Applications</option>
                                    <option value="Civil Engineering">Civil Engineering</option>
                                    <option value="Electrical Engineering">Electrical Engineering</option>
                                    <option value="Electronics">Electronics</option>
                                    <option value="Mathematics">Mathematics</option>
                                    <option value="Physics">Physics</option>
                                    <option value="Chemistry">Chemistry</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editEmail" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="editEmail" name="email" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editPhone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="editPhone" name="phone">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editExperience" class="form-label">Experience</label>
                                <input type="text" class="form-control" id="editExperience" name="experience" placeholder="e.g., 5 Years">
                            </div>
                            <div class="col-12 mb-3">
                                <label for="editQualifications" class="form-label">Qualifications</label>
                                <textarea class="form-control" id="editQualifications" name="qualifications" rows="2"></textarea>
                            </div>
                            <div class="col-12 mb-3">
                                <label for="editSpecialization" class="form-label">Specialization</label>
                                <textarea class="form-control" id="editSpecialization" name="specialization" rows="2"></textarea>
                            </div>
                            <div class="col-12 mb-3">
                                <label for="editBio" class="form-label">Bio/Description</label>
                                <textarea class="form-control" id="editBio" name="bio" rows="3"></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editImage" class="form-label">Profile Image</label>
                                <input type="file" class="form-control" id="editImage" name="image" accept="image/*">
                                <small class="text-muted">Leave empty to keep current image</small>
                                <div id="currentImage" class="mt-2"></div>
                            </div>
                            <div class="col-md-6 mb-3 d-flex align-items-center">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="editIsActive" name="is_active">
                                    <label class="form-check-label" for="editIsActive">Active Status</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update Faculty
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View Faculty Modal -->
    <div class="modal fade" id="viewFacultyModal" tabindex="-1" aria-labelledby="viewFacultyModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewFacultyModalLabel">
                        <i class="fas fa-user-tie me-2"></i>Faculty Details
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 text-center mb-4">
                            <div id="viewImage" class="faculty-img-view mx-auto mb-3" style="width: 150px; height: 150px;"></div>
                            <h4 id="viewName" class="mb-1"></h4>
                            <span id="viewDesignation" class="badge bg-primary fs-6"></span>
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label class="form-label text-muted">Department</label>
                                    <p id="viewDepartment" class="fw-bold"></p>
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="form-label text-muted">Experience</label>
                                    <p id="viewExperience" class="fw-bold"></p>
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="form-label text-muted">Email</label>
                                    <p id="viewEmail" class="fw-bold"></p>
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="form-label text-muted">Phone</label>
                                    <p id="viewPhone" class="fw-bold"></p>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label text-muted">Qualifications</label>
                                    <p id="viewQualifications" class="fw-bold"></p>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label text-muted">Specialization</label>
                                    <p id="viewSpecialization" class="fw-bold"></p>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label text-muted">Bio</label>
                                    <p id="viewBio" class="fw-bold"></p>
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="form-label text-muted">Status</label>
                                    <p id="viewStatus" class="fw-bold"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteFacultyModal" tabindex="-1" aria-labelledby="deleteFacultyModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteFacultyModalLabel">
                        <i class="fas fa-exclamation-triangle me-2"></i>Confirm Deletion
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete faculty member: <strong id="deleteFacultyName"></strong>?</p>
                    <p class="text-danger"><i class="fas fa-exclamation-circle me-2"></i>This action cannot be undone!</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDelete">Delete Faculty</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            // Initialize DataTable
            $('#facultyTable').DataTable({
                "pageLength": 10,
                "responsive": true
            });
            
            // Search functionality
            $('#searchInput').on('keyup', function() {
                $('#facultyTable').DataTable().search($(this).val()).draw();
            });
            
            // Add Faculty Form Submission
            $('#addFacultyForm').on('submit', function(e) {
                e.preventDefault();
                
                var formData = new FormData(this);
                formData.append('action', 'add_faculty');
                
                $.ajax({
                    url: 'faculty.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        var res = JSON.parse(response);
                        if (res.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: res.message,
                                showConfirmButton: false,
                                timer: 1500
                            });
                            
                            $('#addFacultyModal').modal('hide');
                            $('#addFacultyForm')[0].reset();
                            setTimeout(function() {
                                location.reload();
                            }, 1500);
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: res.message
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'An error occurred. Please try again.'
                        });
                    }
                });
            });
            
            // Edit Faculty - Load Data
            $('.edit-btn').on('click', function() {
                var facultyId = $(this).data('id');
                
                $.ajax({
                    url: 'faculty.php',
                    type: 'POST',
                    data: {
                        action: 'get_faculty',
                        id: facultyId
                    },
                    success: function(response) {
                        var res = JSON.parse(response);
                        if (res.success) {
                            var faculty = res.data;
                            
                            $('#editId').val(faculty.id);
                            $('#editName').val(faculty.name);
                            $('#editDesignation').val(faculty.designation);
                            $('#editDepartment').val(faculty.department);
                            $('#editEmail').val(faculty.email);
                            $('#editPhone').val(faculty.phone);
                            $('#editExperience').val(faculty.experience);
                            $('#editQualifications').val(faculty.qualifications);
                            $('#editSpecialization').val(faculty.specialization);
                            $('#editBio').val(faculty.bio);
                            $('#editIsActive').prop('checked', faculty.is_active == 1);
                            
                            // Display current image
                            var imageHtml = '';
                            if (faculty.image_url) {
                                imageHtml = `<img src="../${faculty.image_url}" alt="Current Image" class="img-thumbnail" style="max-height: 100px;">`;
                            } else {
                                imageHtml = '<div class="text-muted">No image uploaded</div>';
                            }
                            $('#currentImage').html(imageHtml);
                            
                            $('#editFacultyModal').modal('show');
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: res.message
                            });
                        }
                    }
                });
            });
            
            // Edit Faculty Form Submission
            $('#editFacultyForm').on('submit', function(e) {
                e.preventDefault();
                
                var formData = new FormData(this);
                formData.append('action', 'edit_faculty');
                
                $.ajax({
                    url: 'faculty.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        var res = JSON.parse(response);
                        if (res.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: res.message,
                                showConfirmButton: false,
                                timer: 1500
                            });
                            
                            $('#editFacultyModal').modal('hide');
                            setTimeout(function() {
                                location.reload();
                            }, 1500);
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: res.message
                            });
                        }
                    }
                });
            });
            
            // View Faculty Details
            $('.view-btn').on('click', function() {
                var facultyId = $(this).data('id');
                
                $.ajax({
                    url: 'faculty.php',
                    type: 'POST',
                    data: {
                        action: 'get_faculty',
                        id: facultyId
                    },
                    success: function(response) {
                        var res = JSON.parse(response);
                        if (res.success) {
                            var faculty = res.data;
                            
                            $('#viewName').text(faculty.name);
                            $('#viewDesignation').text(faculty.designation);
                            $('#viewDepartment').text(faculty.department);
                            $('#viewExperience').text(faculty.experience);
                            $('#viewEmail').text(faculty.email);
                            $('#viewPhone').text(faculty.phone || 'N/A');
                            $('#viewQualifications').text(faculty.qualifications || 'N/A');
                            $('#viewSpecialization').text(faculty.specialization || 'N/A');
                            $('#viewBio').text(faculty.bio || 'N/A');
                            $('#viewStatus').html(faculty.is_active ? 
                                '<span class="badge bg-success">Active</span>' : 
                                '<span class="badge bg-danger">Inactive</span>');
                            
                            // Display image
                            var imageHtml = '';
                            if (faculty.image_url) {
                                imageHtml = `<img src="../${faculty.image_url}" alt="${faculty.name}" class="img-fluid rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">`;
                            } else {
                                imageHtml = '<div class="d-flex align-items-center justify-content-center bg-secondary rounded-circle text-white" style="width: 150px; height: 150px;">' +
                                           '<i class="fas fa-user fa-4x"></i>' +
                                           '</div>';
                            }
                            $('#viewImage').html(imageHtml);
                            
                            $('#viewFacultyModal').modal('show');
                        }
                    }
                });
            });
            
            // Delete Faculty Confirmation
            var deleteFacultyId = null;
            $('.delete-btn').on('click', function() {
                deleteFacultyId = $(this).data('id');
                var facultyName = $(this).data('name');
                $('#deleteFacultyName').text(facultyName);
                $('#deleteFacultyModal').modal('show');
            });
            
            // Confirm Delete
            $('#confirmDelete').on('click', function() {
                $.ajax({
                    url: 'faculty.php',
                    type: 'POST',
                    data: {
                        action: 'delete_faculty',
                        id: deleteFacultyId
                    },
                    success: function(response) {
                        var res = JSON.parse(response);
                        if (res.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: res.message,
                                showConfirmButton: false,
                                timer: 1500
                            });
                            
                            $('#deleteFacultyModal').modal('hide');
                            $('#faculty-row-' + deleteFacultyId).fadeOut(500, function() {
                                $(this).remove();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: res.message
                            });
                        }
                    }
                });
            });
            
            // Toggle Faculty Status
            $('.toggle-btn').on('click', function() {
                var facultyId = $(this).data('id');
                var button = $(this);
                
                $.ajax({
                    url: 'faculty.php',
                    type: 'POST',
                    data: {
                        action: 'toggle_status',
                        id: facultyId
                    },
                    success: function(response) {
                        var res = JSON.parse(response);
                        if (res.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: res.message,
                                showConfirmButton: false,
                                timer: 1000
                            });
                            
                            setTimeout(function() {
                                location.reload();
                            }, 1000);
                        }
                    }
                });
            });
            
            // Add event listeners for dynamically added rows (if using DataTables)
            $('#facultyTable').on('click', '.edit-btn, .view-btn, .delete-btn, .toggle-btn', function() {
                // The handlers above will work for dynamically added rows
            });
        });
    </script>
</body>
</html>
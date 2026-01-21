<?php
require_once 'auth_check.php';

// Handle form submissions
if (isset($_POST['add_course'])) {
    $course_code = sanitize_input($_POST['course_code']);
    $title = sanitize_input($_POST['title']);
    $description = sanitize_input($_POST['description']);
    $category = sanitize_input($_POST['category']);
    $duration = sanitize_input($_POST['duration']);
    $fee = sanitize_input($_POST['fee']);
    $seats = sanitize_input($_POST['seats']);
    
    $query = "INSERT INTO courses (course_code, title, short_description, description, category, duration, fee, seats, seats_available) 
              VALUES ('$course_code', '$title', '$description', '$description', '$category', '$duration', $fee, $seats, $seats)";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['message'] = 'Course added successfully!';
        $_SESSION['message_type'] = 'success';
        redirect('courses.php');
    } else {
        $_SESSION['message'] = 'Error adding course!';
        $_SESSION['message_type'] = 'error';
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM courses WHERE id = $id");
    $_SESSION['message'] = 'Course deleted successfully!';
    $_SESSION['message_type'] = 'success';
    redirect('courses.php');
}

$courses = mysqli_query($conn, "SELECT * FROM courses ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Courses - Admin Panel</title>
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
            <h2>Manage Courses</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCourseModal">
                <i class="bi bi-plus-circle"></i> Add New Course
            </button>
        </div>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message_type'] == 'error' ? 'danger' : 'success'; ?>">
                <?php echo $_SESSION['message']; unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
            </div>
        <?php endif; ?>

        <!-- Courses Table -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Courses List</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="coursesTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Code</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Duration</th>
                                <th>Fee</th>
                                <th>Seats</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($course = mysqli_fetch_assoc($courses)): ?>
                            <tr>
                                <td><?php echo $course['id']; ?></td>
                                <td><?php echo $course['course_code']; ?></td>
                                <td><?php echo $course['title']; ?></td>
                                <td><?php echo $course['category']; ?></td>
                                <td><?php echo $course['duration']; ?></td>
                                <td>₹<?php echo number_format($course['fee'], 2); ?></td>
                                <td>
                                    <span class="badge bg-info"><?php echo $course['seats_available']; ?> available</span>
                                    <span class="badge bg-secondary">/ <?php echo $course['seats']; ?> total</span>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo $course['is_active'] ? 'success' : 'danger'; ?>">
                                        <?php echo $course['is_active'] ? 'Active' : 'Inactive'; ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" 
                                            data-bs-target="#viewModal<?php echo $course['id']; ?>">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <a href="edit_course.php?id=<?php echo $course['id']; ?>" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="?delete=<?php echo $course['id']; ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Are you sure you want to delete this course?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>

                            <!-- View Modal -->
                            <div class="modal fade" id="viewModal<?php echo $course['id']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Course Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <h4><?php echo $course['title']; ?></h4>
                                                    <p class="text-muted"><?php echo $course['course_code']; ?></p>
                                                    <hr>
                                                    <p><strong>Description:</strong></p>
                                                    <p><?php echo $course['description']; ?></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="card">
                                                        <div class="card-body">
                                                            <p><strong>Category:</strong> <?php echo $course['category']; ?></p>
                                                            <p><strong>Duration:</strong> <?php echo $course['duration']; ?></p>
                                                            <p><strong>Fee:</strong> ₹<?php echo number_format($course['fee'], 2); ?></p>
                                                            <p><strong>Total Seats:</strong> <?php echo $course['seats']; ?></p>
                                                            <p><strong>Available Seats:</strong> <?php echo $course['seats_available']; ?></p>
                                                            <p><strong>Enrolled:</strong> <?php echo $course['enrolled']; ?></p>
                                                            <p><strong>Status:</strong> 
                                                                <span class="badge bg-<?php echo $course['is_active'] ? 'success' : 'danger'; ?>">
                                                                    <?php echo $course['is_active'] ? 'Active' : 'Inactive'; ?>
                                                                </span>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Course Modal -->
    <div class="modal fade" id="addCourseModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Course</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Course Code *</label>
                                <input type="text" name="course_code" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Course Title *</label>
                                <input type="text" name="title" class="form-control" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Description *</label>
                                <textarea name="description" class="form-control" rows="3" required></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Category *</label>
                                <select name="category" class="form-select" required>
                                    <option value="">Select Category</option>
                                    <option value="Computer Science">Computer Science</option>
                                    <option value="Computer Applications">Computer Applications</option>
                                    <option value="Information Technology">Information Technology</option>
                                    <option value="Management">Management</option>
                                    <option value="Engineering">Engineering</option>
                                    <option value="Arts">Arts</option>
                                    <option value="Science">Science</option>
                                    <option value="Commerce">Commerce</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Duration *</label>
                                <input type="text" name="duration" class="form-control" required 
                                       placeholder="e.g., 3 Years, 2 Years, etc.">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fee (₹) *</label>
                                <input type="number" name="fee" class="form-control" step="0.01" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Total Seats *</label>
                                <input type="number" name="seats" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_course" class="btn btn-primary">Add Course</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#coursesTable').DataTable();
        });
    </script>
</body>
</html>
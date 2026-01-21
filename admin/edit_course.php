<?php
// admin/edit_course.php
require_once 'auth_check.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    redirect('courses.php');
}

// Fetch course details
$course_query = "SELECT * FROM courses WHERE id = $id";
$course_result = mysqli_query($conn, $course_query);
$course = mysqli_fetch_assoc($course_result);

if (!$course) {
    $_SESSION['message'] = 'Course not found!';
    $_SESSION['message_type'] = 'error';
    redirect('courses.php');
}

// Handle form submission
if (isset($_POST['update_course'])) {
    $course_code = sanitize_input($_POST['course_code']);
    $title = sanitize_input($_POST['title']);
    $description = sanitize_input($_POST['description']);
    $category = sanitize_input($_POST['category']);
    $duration = sanitize_input($_POST['duration']);
    $fee = sanitize_input($_POST['fee']);
    $seats = sanitize_input($_POST['seats']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    $query = "UPDATE courses SET 
              course_code = '$course_code',
              title = '$title',
              short_description = '$description',
              description = '$description',
              category = '$category',
              duration = '$duration',
              fee = $fee,
              seats = $seats,
              seats_available = $seats,
              is_active = $is_active
              WHERE id = $id";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['message'] = 'Course updated successfully!';
        $_SESSION['message_type'] = 'success';
        redirect('courses.php');
    } else {
        $_SESSION['message'] = 'Error updating course!';
        $_SESSION['message_type'] = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <div class="main-content">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Edit Course</h2>
            <a href="courses.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Courses
            </a>
        </div>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message_type'] == 'error' ? 'danger' : 'success'; ?>">
                <?php echo $_SESSION['message']; unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
            </div>
        <?php endif; ?>

        <!-- Edit Form -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Course Details</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Course Code *</label>
                            <input type="text" name="course_code" class="form-control" 
                                   value="<?php echo $course['course_code']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Course Title *</label>
                            <input type="text" name="title" class="form-control" 
                                   value="<?php echo $course['title']; ?>" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Description *</label>
                            <textarea name="description" class="form-control" rows="3" required><?php echo $course['description']; ?></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category *</label>
                            <select name="category" class="form-select" required>
                                <option value="Computer Science" <?php echo $course['category'] == 'Computer Science' ? 'selected' : ''; ?>>Computer Science</option>
                                <option value="Computer Applications" <?php echo $course['category'] == 'Computer Applications' ? 'selected' : ''; ?>>Computer Applications</option>
                                <option value="Information Technology" <?php echo $course['category'] == 'Information Technology' ? 'selected' : ''; ?>>Information Technology</option>
                                <option value="Management" <?php echo $course['category'] == 'Management' ? 'selected' : ''; ?>>Management</option>
                                <option value="Engineering" <?php echo $course['category'] == 'Engineering' ? 'selected' : ''; ?>>Engineering</option>
                                <option value="Arts" <?php echo $course['category'] == 'Arts' ? 'selected' : ''; ?>>Arts</option>
                                <option value="Science" <?php echo $course['category'] == 'Science' ? 'selected' : ''; ?>>Science</option>
                                <option value="Commerce" <?php echo $course['category'] == 'Commerce' ? 'selected' : ''; ?>>Commerce</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Duration *</label>
                            <input type="text" name="duration" class="form-control" 
                                   value="<?php echo $course['duration']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fee (₹) *</label>
                            <input type="number" name="fee" class="form-control" step="0.01" 
                                   value="<?php echo $course['fee']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Total Seats *</label>
                            <input type="number" name="seats" class="form-control" 
                                   value="<?php echo $course['seats']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Currently Enrolled</label>
                            <input type="number" class="form-control" 
                                   value="<?php echo $course['enrolled']; ?>" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Seats Available</label>
                            <input type="number" class="form-control" 
                                   value="<?php echo $course['seats_available']; ?>" readonly>
                        </div>
                        <div class="col-md-12 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" 
                                       id="is_active" value="1" <?php echo $course['is_active'] ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="is_active">
                                    Active Course
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-end">
                        <button type="submit" name="update_course" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Update Course
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
// admin/testimonials.php
require_once 'auth_check.php';

// Handle form submissions
if (isset($_POST['add_testimonial'])) {
    $student_name = sanitize_input($_POST['student_name']);
    $course = sanitize_input($_POST['course']);
    $batch_year = sanitize_input($_POST['batch_year']);
    $testimonial = sanitize_input($_POST['testimonial']);
    $rating = sanitize_input($_POST['rating']);
    $current_position = sanitize_input($_POST['current_position']);
    $company = sanitize_input($_POST['company']);
    $student_image = sanitize_input($_POST['student_image']);
    $is_approved = isset($_POST['is_approved']) ? 1 : 0;
    
    $query = "INSERT INTO testimonials (student_name, course, batch_year, testimonial, rating, current_position, company, student_image, is_approved) 
              VALUES ('$student_name', '$course', '$batch_year', '$testimonial', $rating, '$current_position', '$company', '$student_image', $is_approved)";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['message'] = 'Testimonial added successfully!';
        $_SESSION['message_type'] = 'success';
        redirect('testimonials.php');
    } else {
        $_SESSION['message'] = 'Error adding testimonial!';
        $_SESSION['message_type'] = 'error';
    }
}

// Handle actions
if (isset($_GET['toggle_approval'])) {
    $id = (int)$_GET['toggle_approval'];
    $testimonial = mysqli_fetch_assoc(mysqli_query($conn, "SELECT is_approved FROM testimonials WHERE id = $id"));
    $new_status = $testimonial['is_approved'] ? 0 : 1;
    
    mysqli_query($conn, "UPDATE testimonials SET is_approved = $new_status WHERE id = $id");
    $_SESSION['message'] = 'Testimonial status updated!';
    $_SESSION['message_type'] = 'success';
    redirect('testimonials.php');
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM testimonials WHERE id = $id");
    $_SESSION['message'] = 'Testimonial deleted!';
    $_SESSION['message_type'] = 'success';
    redirect('testimonials.php');
}

$testimonials = mysqli_query($conn, "SELECT * FROM testimonials ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head >
    <style>
.main-content {
    margin-left: 260px;   /* same as sidebar width */
    padding: 20px;
    min-height: 100vh;
    background: #f8f9fa;
}
</style>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Testimonials - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <div class="main-content">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Manage Testimonials</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTestimonialModal">
                <i class="bi bi-plus-circle"></i> Add New Testimonial
            </button>
        </div>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message_type'] == 'error' ? 'danger' : 'success'; ?>">
                <?php echo $_SESSION['message']; unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
            </div>
        <?php endif; ?>

        <!-- Testimonials Table -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Testimonials List</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="testimonialsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Student Name</th>
                                <th>Course</th>
                                <th>Batch Year</th>
                                <th>Rating</th>
                                <th>Current Position</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($testimonial = mysqli_fetch_assoc($testimonials)): ?>
                            <tr>
                                <td><?php echo $testimonial['id']; ?></td>
                                <td>
                                    <?php if ($testimonial['student_image']): ?>
                                    <img src="<?php echo $testimonial['student_image']; ?>" 
                                         class="rounded-circle me-2" width="30" height="30">
                                    <?php endif; ?>
                                    <?php echo $testimonial['student_name']; ?>
                                </td>
                                <td><?php echo $testimonial['course']; ?></td>
                                <td><?php echo $testimonial['batch_year']; ?></td>
                                <td>
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <i class="bi bi-star<?php echo $i <= $testimonial['rating'] ? '-fill' : ''; ?> text-warning"></i>
                                    <?php endfor; ?>
                                    (<?php echo $testimonial['rating']; ?>/5)
                                </td>
                                <td>
                                    <?php echo $testimonial['current_position']; ?>
                                    <?php if ($testimonial['company']): ?>
                                    <br><small class="text-muted"><?php echo $testimonial['company']; ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo $testimonial['is_approved'] ? 'success' : 'warning'; ?>">
                                        <?php echo $testimonial['is_approved'] ? 'Approved' : 'Pending'; ?>
                                    </span>
                                </td>
                                <td><?php echo date('d M Y', strtotime($testimonial['created_at'])); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" 
                                            data-bs-target="#viewModal<?php echo $testimonial['id']; ?>">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <a href="?toggle_approval=<?php echo $testimonial['id']; ?>" 
                                       class="btn btn-sm btn-<?php echo $testimonial['is_approved'] ? 'warning' : 'success'; ?>">
                                        <i class="bi bi-<?php echo $testimonial['is_approved'] ? 'x' : 'check'; ?>-circle"></i>
                                    </a>
                                    <a href="?delete=<?php echo $testimonial['id']; ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Are you sure you want to delete this testimonial?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>

                            <!-- View Modal -->
                            <div class="modal fade" id="viewModal<?php echo $testimonial['id']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Testimonial Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-3 text-center">
                                                    <?php if ($testimonial['student_image']): ?>
                                                    <img src="<?php echo $testimonial['student_image']; ?>" 
                                                         class="img-fluid rounded-circle mb-3" width="150" height="150">
                                                    <?php endif; ?>
                                                    <h5><?php echo $testimonial['student_name']; ?></h5>
                                                    <p class="text-muted"><?php echo $testimonial['current_position']; ?></p>
                                                    <p class="text-muted"><?php echo $testimonial['company']; ?></p>
                                                </div>
                                                <div class="col-md-9">
                                                    <h6>Testimonial:</h6>
                                                    <blockquote class="blockquote">
                                                        <p class="mb-0">"<?php echo $testimonial['testimonial']; ?>"</p>
                                                    </blockquote>
                                                    <hr>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <p><strong>Course:</strong> <?php echo $testimonial['course']; ?></p>
                                                            <p><strong>Batch Year:</strong> <?php echo $testimonial['batch_year']; ?></p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <p><strong>Rating:</strong> 
                                                                <?php for($i = 1; $i <= 5; $i++): ?>
                                                                    <i class="bi bi-star<?php echo $i <= $testimonial['rating'] ? '-fill' : ''; ?> text-warning"></i>
                                                                <?php endfor; ?>
                                                                (<?php echo $testimonial['rating']; ?>/5)
                                                            </p>
                                                            <p><strong>Status:</strong> 
                                                                <span class="badge bg-<?php echo $testimonial['is_approved'] ? 'success' : 'warning'; ?>">
                                                                    <?php echo $testimonial['is_approved'] ? 'Approved' : 'Pending'; ?>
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

    <!-- Add Testimonial Modal -->
    <div class="modal fade" id="addTestimonialModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Testimonial</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Student Name *</label>
                                <input type="text" name="student_name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Course *</label>
                                <input type="text" name="course" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Batch Year *</label>
                                <input type="text" name="batch_year" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Rating *</label>
                                <select name="rating" class="form-select" required>
                                    <option value="5">5 Stars</option>
                                    <option value="4">4 Stars</option>
                                    <option value="3">3 Stars</option>
                                    <option value="2">2 Stars</option>
                                    <option value="1">1 Star</option>
                                </select>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Testimonial *</label>
                                <textarea name="testimonial" class="form-control" rows="4" required></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Current Position</label>
                                <input type="text" name="current_position" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Company</label>
                                <input type="text" name="company" class="form-control">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Student Image URL</label>
                                <input type="text" name="student_image" class="form-control" 
                                       placeholder="https://example.com/image.jpg">
                            </div>
                            <div class="col-md-12 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_approved" 
                                           id="is_approved" value="1" checked>
                                    <label class="form-check-label" for="is_approved">
                                        Approve this testimonial
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_testimonial" class="btn btn-primary">Add Testimonial</button>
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
            $('#testimonialsTable').DataTable();
        });
    </script>
</body>
</html>
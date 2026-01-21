<?php
// admin/faculty.php
require_once 'auth_check.php';

// Handle form submissions
if (isset($_POST['add_faculty'])) {
    $name = sanitize_input($_POST['name']);
    $designation = sanitize_input($_POST['designation']);
    $department = sanitize_input($_POST['department']);
    $qualifications = sanitize_input($_POST['qualifications']);
    $experience = sanitize_input($_POST['experience']);
    $specialization = sanitize_input($_POST['specialization']);
    $email = sanitize_input($_POST['email']);
    $phone = sanitize_input($_POST['phone']);
    $image_url = sanitize_input($_POST['image_url']);
    $bio = sanitize_input($_POST['bio']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    $query = "INSERT INTO faculty (name, designation, department, qualifications, experience, specialization, email, phone, image_url, bio, is_active) 
              VALUES ('$name', '$designation', '$department', '$qualifications', '$experience', '$specialization', '$email', '$phone', '$image_url', '$bio', $is_active)";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['message'] = 'Faculty added successfully!';
        $_SESSION['message_type'] = 'success';
        redirect('faculty.php');
    } else {
        $_SESSION['message'] = 'Error adding faculty!';
        $_SESSION['message_type'] = 'error';
    }
}

// Handle actions
if (isset($_GET['toggle_status'])) {
    $id = (int)$_GET['toggle_status'];
    $faculty = mysqli_fetch_assoc(mysqli_query($conn, "SELECT is_active FROM faculty WHERE id = $id"));
    $new_status = $faculty['is_active'] ? 0 : 1;
    
    mysqli_query($conn, "UPDATE faculty SET is_active = $new_status WHERE id = $id");
    $_SESSION['message'] = 'Faculty status updated!';
    $_SESSION['message_type'] = 'success';
    redirect('faculty.php');
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM faculty WHERE id = $id");
    $_SESSION['message'] = 'Faculty deleted!';
    $_SESSION['message_type'] = 'success';
    redirect('faculty.php');
}

$faculty = mysqli_query($conn, "SELECT * FROM faculty ORDER BY name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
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
    <title>Manage Faculty - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">

</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <div class="main-content">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Manage Faculty</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addFacultyModal">
                <i class="bi bi-plus-circle"></i> Add New Faculty
            </button>
        </div>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message_type'] == 'error' ? 'danger' : 'success'; ?>">
                <?php echo $_SESSION['message']; unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
            </div>
        <?php endif; ?>

        <!-- Faculty Table -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Faculty List</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="facultyTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Designation</th>
                                <th>Department</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Experience</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($member = mysqli_fetch_assoc($faculty)): ?>
                            <tr>
                                <td><?php echo $member['id']; ?></td>
                                <td>
                                    <?php if ($member['image_url']): ?>
                                    <img src="<?php echo $member['image_url']; ?>" 
                                         class="rounded-circle me-2" width="30" height="30">
                                    <?php endif; ?>
                                    <?php echo $member['name']; ?>
                                </td>
                                <td><?php echo $member['designation']; ?></td>
                                <td><?php echo $member['department']; ?></td>
                                <td><?php echo $member['email']; ?></td>
                                <td><?php echo $member['phone']; ?></td>
                                <td><?php echo $member['experience']; ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $member['is_active'] ? 'success' : 'danger'; ?>">
                                        <?php echo $member['is_active'] ? 'Active' : 'Inactive'; ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" 
                                            data-bs-target="#viewModal<?php echo $member['id']; ?>">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <a href="edit_faculty.php?id=<?php echo $member['id']; ?>" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="?toggle_status=<?php echo $member['id']; ?>" 
                                       class="btn btn-sm btn-<?php echo $member['is_active'] ? 'warning' : 'success'; ?>">
                                        <i class="bi bi-power"></i>
                                    </a>
                                    <a href="?delete=<?php echo $member['id']; ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Are you sure you want to delete this faculty member?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>

                            <!-- View Modal -->
                            <div class="modal fade" id="viewModal<?php echo $member['id']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Faculty Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-3 text-center">
                                                    <?php if ($member['image_url']): ?>
                                                    <img src="<?php echo $member['image_url']; ?>" 
                                                         class="img-fluid rounded-circle mb-3" width="150" height="150">
                                                    <?php endif; ?>
                                                    <h5><?php echo $member['name']; ?></h5>
                                                    <p class="text-muted"><?php echo $member['designation']; ?></p>
                                                </div>
                                                <div class="col-md-9">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <p><strong>Department:</strong> <?php echo $member['department']; ?></p>
                                                            <p><strong>Email:</strong> <?php echo $member['email']; ?></p>
                                                            <p><strong>Phone:</strong> <?php echo $member['phone']; ?></p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <p><strong>Experience:</strong> <?php echo $member['experience']; ?></p>
                                                            <p><strong>Status:</strong> 
                                                                <span class="badge bg-<?php echo $member['is_active'] ? 'success' : 'danger'; ?>">
                                                                    <?php echo $member['is_active'] ? 'Active' : 'Inactive'; ?>
                                                                </span>
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <hr>
                                                    <p><strong>Qualifications:</strong></p>
                                                    <p><?php echo $member['qualifications']; ?></p>
                                                    <p><strong>Specialization:</strong></p>
                                                    <p><?php echo $member['specialization']; ?></p>
                                                    <?php if ($member['bio']): ?>
                                                    <p><strong>Bio:</strong></p>
                                                    <p><?php echo $member['bio']; ?></p>
                                                    <?php endif; ?>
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

    <!-- Add Faculty Modal -->
    <div class="modal fade" id="addFacultyModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Faculty Member</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Name *</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Designation *</label>
                                <input type="text" name="designation" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Department *</label>
                                <input type="text" name="department" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" name="phone" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Experience</label>
                                <input type="text" name="experience" class="form-control" 
                                       placeholder="e.g., 10 Years">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Qualifications</label>
                                <textarea name="qualifications" class="form-control" rows="2"></textarea>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Specialization</label>
                                <textarea name="specialization" class="form-control" rows="2"></textarea>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Bio</label>
                                <textarea name="bio" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Image URL</label>
                                <input type="text" name="image_url" class="form-control" 
                                       placeholder="https://example.com/image.jpg">
                            </div>
                            <div class="col-md-12 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_active" 
                                           id="is_active" value="1" checked>
                                    <label class="form-check-label" for="is_active">
                                        Active Faculty Member
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_faculty" class="btn btn-primary">Add Faculty</button>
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
            $('#facultyTable').DataTable();
        });
    </script>
</body>
</html>
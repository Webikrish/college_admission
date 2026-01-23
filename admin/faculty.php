<?php
require_once '../config.php';
require_once 'auth_check.php';

// Handle actions
$action = isset($_GET['action']) ? $_GET['action'] : '';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_faculty'])) {
        // Add new faculty
        $name = sanitize_input($_POST['name']);
        $designation = sanitize_input($_POST['designation']);
        $department = sanitize_input($_POST['department']);
        $qualifications = sanitize_input($_POST['qualifications']);
        $experience = sanitize_input($_POST['experience']);
        $specialization = sanitize_input($_POST['specialization']);
        $email = sanitize_input($_POST['email']);
        $phone = sanitize_input($_POST['phone']);
        $bio = sanitize_input($_POST['bio']);
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        // Handle image upload
        $image_url = '';
        if (isset($_FILES['faculty_image']) && $_FILES['faculty_image']['error'] == 0) {
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $file_name = $_FILES['faculty_image']['name'];
            $file_tmp = $_FILES['faculty_image']['tmp_name'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            if (in_array($file_ext, $allowed_types)) {
                $new_name = 'faculty_' . time() . '_' . uniqid() . '.' . $file_ext;
                $upload_path = '../uploads/faculty/' . $new_name;
                
                if (move_uploaded_file($file_tmp, $upload_path)) {
                    $image_url = 'uploads/faculty/' . $new_name;
                }
            }
        }
        
        $query = "INSERT INTO faculty (name, designation, department, qualifications, experience, specialization, email, phone, image_url, bio, is_active) 
                  VALUES ('$name', '$designation', '$department', '$qualifications', '$experience', '$specialization', '$email', '$phone', '$image_url', '$bio', $is_active)";
        
        if (mysqli_query($conn, $query)) {
            $_SESSION['message'] = ['type' => 'success', 'text' => 'Faculty member added successfully!'];
            header('Location: faculty.php');
            exit();
        }
    }
    
    if (isset($_POST['update_faculty'])) {
        // Update faculty
        $faculty_id = intval($_POST['faculty_id']);
        $name = sanitize_input($_POST['name']);
        $designation = sanitize_input($_POST['designation']);
        $department = sanitize_input($_POST['department']);
        $qualifications = sanitize_input($_POST['qualifications']);
        $experience = sanitize_input($_POST['experience']);
        $specialization = sanitize_input($_POST['specialization']);
        $email = sanitize_input($_POST['email']);
        $phone = sanitize_input($_POST['phone']);
        $bio = sanitize_input($_POST['bio']);
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        // Handle image upload
        $image_update = "";
        if (isset($_FILES['faculty_image']) && $_FILES['faculty_image']['error'] == 0) {
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $file_name = $_FILES['faculty_image']['name'];
            $file_tmp = $_FILES['faculty_image']['tmp_name'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            if (in_array($file_ext, $allowed_types)) {
                $new_name = 'faculty_' . time() . '_' . uniqid() . '.' . $file_ext;
                $upload_path = '../uploads/faculty/' . $new_name;
                
                if (move_uploaded_file($file_tmp, $upload_path)) {
                    $image_url = 'uploads/faculty/' . $new_name;
                    $image_update = ", image_url = '$image_url'";
                }
            }
        }
        
        $query = "UPDATE faculty SET 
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
                  WHERE id = $faculty_id";
        
        if (mysqli_query($conn, $query)) {
            $_SESSION['message'] = ['type' => 'success', 'text' => 'Faculty member updated successfully!'];
            header('Location: faculty.php');
            exit();
        }
    }
}

// Handle delete
if ($action == 'delete' && $id > 0) {
    // Check if faculty is assigned to courses
    $check_query = "SELECT COUNT(*) as count FROM course_faculty WHERE faculty_id = $id";
    $check_result = mysqli_query($conn, $check_query);
    $check_data = mysqli_fetch_assoc($check_result);
    
    if ($check_data['count'] == 0) {
        $delete_query = "DELETE FROM faculty WHERE id = $id";
        if (mysqli_query($conn, $delete_query)) {
            $_SESSION['message'] = ['type' => 'success', 'text' => 'Faculty member deleted successfully!'];
        }
    } else {
        $_SESSION['message'] = ['type' => 'error', 'text' => 'Cannot delete faculty assigned to courses!'];
    }
    header('Location: faculty.php');
    exit();
}

// Get all faculty
$query = "SELECT * FROM faculty ORDER BY name";
$result = mysqli_query($conn, $query);

// Get faculty by ID for edit
$edit_faculty = null;
if ($action == 'edit' && $id > 0) {
    $edit_query = "SELECT * FROM faculty WHERE id = $id";
    $edit_result = mysqli_query($conn, $edit_query);
    $edit_faculty = mysqli_fetch_assoc($edit_result);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Management - Krish College</title>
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
        .faculty-card {
            transition: transform 0.3s;
            height: 100%;
        }
        .faculty-card:hover {
            transform: translateY(-5px);
        }
        .faculty-image {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
            margin: 0 auto 15px;
            display: block;
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <!-- Header -->
        <div style="display:flex; justify-content:space-between; align-items:center; padding:20px 24px; margin-bottom:24px; border-radius:12px; background:#ffffff; border-left:6px solid #4f46e5; box-shadow:0 6px 20px rgba(0,0,0,0.08);">
            <h2 style="margin:0; font-weight:700; color:#111827;">Faculty Management</h2>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addFacultyModal">
                <i class="bi bi-plus-circle me-2"></i> Add New Faculty
            </button>
        </div>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message']['type']; ?> alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['message']['text']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <!-- Faculty Grid -->
        <div class="row">
            <?php while($faculty = mysqli_fetch_assoc($result)): ?>
            <div class="col-md-4 mb-4">
                <div class="card faculty-card">
                    <div class="card-body text-center">
                        <?php if ($faculty['image_url']): ?>
                            <img src="<?php echo SITE_URL . $faculty['image_url']; ?>" class="faculty-image" alt="<?php echo $faculty['name']; ?>">
                        <?php else: ?>
                            <div class="faculty-image bg-light d-flex align-items-center justify-content-center">
                                <i class="bi bi-person text-muted" style="font-size: 3rem;"></i>
                            </div>
                        <?php endif; ?>
                        
                        <h5 class="card-title"><?php echo $faculty['name']; ?></h5>
                        <h6 class="card-subtitle mb-2 text-muted"><?php echo $faculty['designation']; ?></h6>
                        <p class="card-text">
                            <small class="text-muted"><?php echo $faculty['department']; ?></small><br>
                            <small><?php echo $faculty['experience']; ?> Experience</small>
                        </p>
                        
                        <div class="mb-3">
                            <?php if ($faculty['email']): ?>
                                <div><i class="bi bi-envelope me-2"></i> <?php echo $faculty['email']; ?></div>
                            <?php endif; ?>
                            <?php if ($faculty['phone']): ?>
                                <div><i class="bi bi-telephone me-2"></i> <?php echo $faculty['phone']; ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge <?php echo $faculty['is_active'] ? 'bg-success' : 'bg-danger'; ?>">
                                <?php echo $faculty['is_active'] ? 'Active' : 'Inactive'; ?>
                            </span>
                            <div class="btn-group">
                                <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewFacultyModal<?php echo $faculty['id']; ?>">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editFacultyModal<?php echo $faculty['id']; ?>">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <a href="?action=delete&id=<?php echo $faculty['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this faculty member?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- View Faculty Modal -->
                <div class="modal fade" id="viewFacultyModal<?php echo $faculty['id']; ?>" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title"><?php echo $faculty['name']; ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <?php if ($faculty['image_url']): ?>
                                    <div class="col-md-4 text-center">
                                        <img src="<?php echo SITE_URL . $faculty['image_url']; ?>" class="img-fluid rounded" alt="<?php echo $faculty['name']; ?>" style="max-height: 200px;">
                                    </div>
                                    <?php endif; ?>
                                    <div class="<?php echo $faculty['image_url'] ? 'col-md-8' : 'col-12'; ?>">
                                        <h6>Faculty Details</h6>
                                        <p><strong>Designation:</strong> <?php echo $faculty['designation']; ?></p>
                                        <p><strong>Department:</strong> <?php echo $faculty['department']; ?></p>
                                        <p><strong>Experience:</strong> <?php echo $faculty['experience']; ?></p>
                                        <p><strong>Email:</strong> <?php echo $faculty['email']; ?></p>
                                        <p><strong>Phone:</strong> <?php echo $faculty['phone']; ?></p>
                                        <p><strong>Status:</strong> 
                                            <span class="badge <?php echo $faculty['is_active'] ? 'bg-success' : 'bg-danger'; ?>">
                                                <?php echo $faculty['is_active'] ? 'Active' : 'Inactive'; ?>
                                            </span>
                                        </p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <h6>Qualifications</h6>
                                        <p><?php echo nl2br($faculty['qualifications']); ?></p>
                                    </div>
                                    <div class="col-md-6">
                                        <h6>Specialization</h6>
                                        <p><?php echo nl2br($faculty['specialization']); ?></p>
                                    </div>
                                </div>
                                <?php if ($faculty['bio']): ?>
                                <div class="mt-3">
                                    <h6>Bio</h6>
                                    <p><?php echo nl2br($faculty['bio']); ?></p>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Edit Faculty Modal -->
                <div class="modal fade" id="editFacultyModal<?php echo $faculty['id']; ?>" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <form method="POST" enctype="multipart/form-data">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Faculty Member</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="faculty_id" value="<?php echo $faculty['id']; ?>">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Full Name *</label>
                                            <input type="text" name="name" class="form-control" value="<?php echo $faculty['name']; ?>" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Designation *</label>
                                            <input type="text" name="designation" class="form-control" value="<?php echo $faculty['designation']; ?>" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Department *</label>
                                            <input type="text" name="department" class="form-control" value="<?php echo $faculty['department']; ?>" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Email *</label>
                                            <input type="email" name="email" class="form-control" value="<?php echo $faculty['email']; ?>" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Phone</label>
                                            <input type="text" name="phone" class="form-control" value="<?php echo $faculty['phone']; ?>">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Experience</label>
                                            <input type="text" name="experience" class="form-control" value="<?php echo $faculty['experience']; ?>">
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Qualifications</label>
                                            <textarea name="qualifications" class="form-control" rows="2"><?php echo $faculty['qualifications']; ?></textarea>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Specialization</label>
                                            <textarea name="specialization" class="form-control" rows="2"><?php echo $faculty['specialization']; ?></textarea>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Faculty Image</label>
                                            <input type="file" name="faculty_image" class="form-control" accept="image/*">
                                            <?php if ($faculty['image_url']): ?>
                                                <small class="text-muted">Current: <?php echo basename($faculty['image_url']); ?></small>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Bio</label>
                                            <textarea name="bio" class="form-control" rows="4"><?php echo $faculty['bio']; ?></textarea>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="activeFaculty<?php echo $faculty['id']; ?>" <?php echo $faculty['is_active'] ? 'checked' : ''; ?>>
                                                <label class="form-check-label" for="activeFaculty<?php echo $faculty['id']; ?>">
                                                    Active Faculty
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" name="update_faculty" class="btn btn-primary">Update Faculty</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- Add Faculty Modal -->
    <div class="modal fade" id="addFacultyModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Faculty Member</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name *</label>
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
                                <input type="text" name="experience" class="form-control">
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
                                <label class="form-label">Faculty Image</label>
                                <input type="file" name="faculty_image" class="form-control" accept="image/*">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Bio</label>
                                <textarea name="bio" class="form-control" rows="4"></textarea>
                            </div>
                            <div class="col-md-12 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="activeNewFaculty" checked>
                                    <label class="form-check-label" for="activeNewFaculty">
                                        Active Faculty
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
</body>
</html>
<?php mysqli_close($conn); ?>
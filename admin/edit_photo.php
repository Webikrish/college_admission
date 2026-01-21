<?php
// admin/edit_photo.php
require_once 'auth_check.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    redirect('gallery.php');
}

// Fetch photo details
$photo_query = "SELECT * FROM gallery WHERE id = $id";
$photo_result = mysqli_query($conn, $photo_query);
$photo = mysqli_fetch_assoc($photo_result);

if (!$photo) {
    $_SESSION['message'] = 'Photo not found!';
    $_SESSION['message_type'] = 'error';
    redirect('gallery.php');
}

// Handle form submission
if (isset($_POST['update_photo'])) {
    $title = sanitize_input($_POST['title']);
    $description = sanitize_input($_POST['description']);
    $image_url = sanitize_input($_POST['image_url']);
    $category = sanitize_input($_POST['category']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    $query = "UPDATE gallery SET 
              title = '$title',
              description = '$description',
              image_url = '$image_url',
              category = '$category',
              is_active = $is_active
              WHERE id = $id";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['message'] = 'Photo updated successfully!';
        $_SESSION['message_type'] = 'success';
        redirect('gallery.php');
    } else {
        $_SESSION['message'] = 'Error updating photo!';
        $_SESSION['message_type'] = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Photo - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <div class="main-content">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Edit Photo</h2>
            <a href="gallery.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Gallery
            </a>
        </div>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message_type'] == 'error' ? 'danger' : 'success'; ?>">
                <?php echo $_SESSION['message']; unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
            </div>
        <?php endif; ?>

        <!-- Edit Form -->
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Current Photo</h5>
                    </div>
                    <div class="card-body text-center">
                        <img src="<?php echo $photo['image_url']; ?>" 
                             class="img-fluid rounded mb-3" 
                             alt="<?php echo $photo['title']; ?>"
                             style="max-height: 250px;">
                        <p><strong>Uploaded:</strong> <?php echo date('d M Y', strtotime($photo['uploaded_at'])); ?></p>
                        <p><strong>Status:</strong> 
                            <span class="badge bg-<?php echo $photo['is_active'] ? 'success' : 'danger'; ?>">
                                <?php echo $photo['is_active'] ? 'Active' : 'Inactive'; ?>
                            </span>
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Edit Photo Details</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" name="title" class="form-control" 
                                       value="<?php echo $photo['title']; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="4"><?php echo $photo['description']; ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Image URL *</label>
                                <input type="url" name="image_url" class="form-control" required
                                       value="<?php echo $photo['image_url']; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Category *</label>
                                <select name="category" class="form-select" required>
                                    <option value="campus" <?php echo $photo['category'] == 'campus' ? 'selected' : ''; ?>>Campus</option>
                                    <option value="events" <?php echo $photo['category'] == 'events' ? 'selected' : ''; ?>>Events</option>
                                    <option value="infrastructure" <?php echo $photo['category'] == 'infrastructure' ? 'selected' : ''; ?>>Infrastructure</option>
                                    <option value="student_life" <?php echo $photo['category'] == 'student_life' ? 'selected' : ''; ?>>Student Life</option>
                                    <option value="other" <?php echo $photo['category'] == 'other' ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_active" 
                                           id="is_active" value="1" <?php echo $photo['is_active'] ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="is_active">
                                        Active (Visible on website)
                                    </label>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <a href="gallery.php" class="btn btn-secondary">
                                    <i class="bi bi-x-circle"></i> Cancel
                                </a>
                                <button type="submit" name="update_photo" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> Update Photo
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
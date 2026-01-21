<?php
// admin/gallery.php
require_once 'auth_check.php';

// Handle form submissions for photos
if (isset($_POST['add_photo'])) {
    $title = sanitize_input($_POST['title']);
    $description = sanitize_input($_POST['description']);
    $image_url = sanitize_input($_POST['image_url']);
    $category = sanitize_input($_POST['category']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    $query = "INSERT INTO gallery (title, description, image_url, category, is_active) 
              VALUES ('$title', '$description', '$image_url', '$category', $is_active)";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['message'] = 'Photo added successfully!';
        $_SESSION['message_type'] = 'success';
        redirect('gallery.php');
    } else {
        $_SESSION['message'] = 'Error adding photo!';
        $_SESSION['message_type'] = 'error';
    }
}

// Handle delete photo
if (isset($_GET['delete_photo'])) {
    $id = (int)$_GET['delete_photo'];
    mysqli_query($conn, "DELETE FROM gallery WHERE id = $id");
    $_SESSION['message'] = 'Photo deleted successfully!';
    $_SESSION['message_type'] = 'success';
    redirect('gallery.php');
}

// Handle toggle photo status
if (isset($_GET['toggle_photo'])) {
    $id = (int)$_GET['toggle_photo'];
    $photo = mysqli_fetch_assoc(mysqli_query($conn, "SELECT is_active FROM gallery WHERE id = $id"));
    $new_status = $photo['is_active'] ? 0 : 1;
    
    mysqli_query($conn, "UPDATE gallery SET is_active = $new_status WHERE id = $id");
    $_SESSION['message'] = 'Photo status updated!';
    $_SESSION['message_type'] = 'success';
    redirect('gallery.php');
}

// Fetch photos
$photos = mysqli_query($conn, "SELECT * FROM gallery ORDER BY uploaded_at DESC");

// Fetch videos
$videos = mysqli_query($conn, "SELECT * FROM gallery_videos ORDER BY uploaded_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Gallery - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        .main-content {
            margin-left: 250px;
            padding: 20px;
            background-color: #f8f9fa;
            min-height: 100vh;
        }
        .gallery-img {
            width: 100px;
            height: 70px;
            object-fit: cover;
            border-radius: 5px;
        }
        .nav-tabs .nav-link {
            border: none;
            color: #6c757d;
            font-weight: 500;
        }
        .nav-tabs .nav-link.active {
            color: #0d6efd;
            border-bottom: 3px solid #0d6efd;
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <div class="main-content">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Manage Gallery</h2>
            <div class="btn-group">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPhotoModal">
                    <i class="bi bi-plus-circle"></i> Add Photo
                </button>
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addVideoModal">
                    <i class="bi bi-plus-circle"></i> Add Video
                </button>
            </div>
        </div>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message_type'] == 'error' ? 'danger' : 'success'; ?>">
                <?php echo $_SESSION['message']; unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
            </div>
        <?php endif; ?>

        <!-- Tabs for Photos and Videos -->
        <ul class="nav nav-tabs mb-4" id="galleryTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="photos-tab" data-bs-toggle="tab" data-bs-target="#photos" type="button">
                    <i class="bi bi-images"></i> Photos (<?php echo mysqli_num_rows($photos); ?>)
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="videos-tab" data-bs-toggle="tab" data-bs-target="#videos" type="button">
                    <i class="bi bi-play-circle"></i> Videos (<?php echo mysqli_num_rows($videos); ?>)
                </button>
            </li>
        </ul>

        <div class="tab-content" id="galleryTabContent">
            <!-- Photos Tab -->
            <div class="tab-pane fade show active" id="photos" role="tabpanel">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Photo Gallery</h5>
                    </div>
                    <div class="card-body">
                        <?php if (mysqli_num_rows($photos) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover" id="photosTable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Image</th>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Description</th>
                                        <th>Status</th>
                                        <th>Uploaded</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($photo = mysqli_fetch_assoc($photos)): ?>
                                    <tr>
                                        <td><?php echo $photo['id']; ?></td>
                                        <td>
                                            <img src="<?php echo $photo['image_url']; ?>" 
                                                 class="gallery-img" 
                                                 alt="<?php echo $photo['title']; ?>"
                                                 data-bs-toggle="modal" 
                                                 data-bs-target="#imageModal<?php echo $photo['id']; ?>"
                                                 style="cursor: pointer;">
                                        </td>
                                        <td><?php echo $photo['title'] ?: 'No Title'; ?></td>
                                        <td>
                                            <span class="badge bg-info"><?php echo ucfirst($photo['category']); ?></span>
                                        </td>
                                        <td>
                                            <?php if ($photo['description']): ?>
                                            <span class="text-truncate" style="max-width: 200px; display: inline-block;">
                                                <?php echo substr($photo['description'], 0, 50) . (strlen($photo['description']) > 50 ? '...' : ''); ?>
                                            </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?php echo $photo['is_active'] ? 'success' : 'danger'; ?>">
                                                <?php echo $photo['is_active'] ? 'Active' : 'Inactive'; ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d M Y', strtotime($photo['uploaded_at'])); ?></td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-info" data-bs-toggle="modal" 
                                                        data-bs-target="#viewPhotoModal<?php echo $photo['id']; ?>">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                                <a href="?toggle_photo=<?php echo $photo['id']; ?>" 
                                                   class="btn btn-<?php echo $photo['is_active'] ? 'warning' : 'success'; ?>">
                                                    <i class="bi bi-power"></i>
                                                </a>
                                                <a href="?delete_photo=<?php echo $photo['id']; ?>" 
                                                   class="btn btn-danger" 
                                                   onclick="return confirm('Are you sure you want to delete this photo?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Image Preview Modal -->
                                    <div class="modal fade" id="imageModal<?php echo $photo['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Image Preview</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body text-center">
                                                    <img src="<?php echo $photo['image_url']; ?>" 
                                                         class="img-fluid rounded" 
                                                         alt="<?php echo $photo['title']; ?>">
                                                    <?php if ($photo['title']): ?>
                                                    <h6 class="mt-3"><?php echo $photo['title']; ?></h6>
                                                    <?php endif; ?>
                                                    <?php if ($photo['description']): ?>
                                                    <p class="text-muted"><?php echo $photo['description']; ?></p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- View Photo Details Modal -->
                                    <div class="modal fade" id="viewPhotoModal<?php echo $photo['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Photo Details</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="text-center mb-3">
                                                        <img src="<?php echo $photo['image_url']; ?>" 
                                                             class="img-fluid rounded" 
                                                             alt="<?php echo $photo['title']; ?>"
                                                             style="max-height: 200px;">
                                                    </div>
                                                    <p><strong>Title:</strong> <?php echo $photo['title'] ?: 'No Title'; ?></p>
                                                    <p><strong>Category:</strong> <?php echo ucfirst($photo['category']); ?></p>
                                                    <p><strong>Status:</strong> 
                                                        <span class="badge bg-<?php echo $photo['is_active'] ? 'success' : 'danger'; ?>">
                                                            <?php echo $photo['is_active'] ? 'Active' : 'Inactive'; ?>
                                                        </span>
                                                    </p>
                                                    <p><strong>Uploaded:</strong> <?php echo date('d M Y, h:i A', strtotime($photo['uploaded_at'])); ?></p>
                                                    <?php if ($photo['description']): ?>
                                                    <p><strong>Description:</strong></p>
                                                    <p><?php echo $photo['description']; ?></p>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    <a href="edit_photo.php?id=<?php echo $photo['id']; ?>" class="btn btn-primary">
                                                        <i class="bi bi-pencil"></i> Edit
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <div class="text-center py-5">
                            <i class="bi bi-images display-1 text-muted"></i>
                            <h4 class="mt-3">No Photos Found</h4>
                            <p class="text-muted">Add your first photo to the gallery.</p>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPhotoModal">
                                <i class="bi bi-plus-circle"></i> Add Photo
                            </button>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Videos Tab -->
            <div class="tab-pane fade" id="videos" role="tabpanel">
                <?php include 'videos.php'; ?>
            </div>
        </div>
    </div>

    <!-- Add Photo Modal -->
    <div class="modal fade" id="addPhotoModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Photo</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" 
                                   placeholder="Optional title for the photo">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3" 
                                      placeholder="Optional description"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Image URL *</label>
                            <input type="url" name="image_url" class="form-control" required
                                   placeholder="https://example.com/image.jpg">
                            <small class="form-text text-muted">
                                Enter the full URL of the image. You can use services like Imgur, Cloudinary, or upload to your server.
                            </small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Category *</label>
                            <select name="category" class="form-select" required>
                                <option value="campus">Campus</option>
                                <option value="events">Events</option>
                                <option value="infrastructure">Infrastructure</option>
                                <option value="student_life">Student Life</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" 
                                       id="is_active" value="1" checked>
                                <label class="form-check-label" for="is_active">
                                    Active (Visible on website)
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_photo" class="btn btn-primary">Add Photo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Add Video Modal -->
    <div class="modal fade" id="addVideoModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="gallery.php?action=add_video">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Video</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Video Title *</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Video URL *</label>
                            <input type="url" name="video_url" class="form-control" required
                                   placeholder="YouTube/Vimeo URL or direct video link">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Video Source *</label>
                            <select name="video_source" class="form-select" required>
                                <option value="youtube">YouTube</option>
                                <option value="vimeo">Vimeo</option>
                                <option value="direct">Direct Link</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Thumbnail URL</label>
                            <input type="url" name="thumbnail_url" class="form-control" 
                                   placeholder="Optional thumbnail image URL">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <input type="text" name="category" class="form-control" 
                                   placeholder="e.g., Campus, Events, Tutorials">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Duration</label>
                            <input type="text" name="duration" class="form-control" 
                                   placeholder="e.g., 05:30 (MM:SS)">
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" 
                                       id="video_active" value="1" checked>
                                <label class="form-check-label" for="video_active">
                                    Active (Visible on website)
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_video" class="btn btn-success">Add Video</button>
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
            $('#photosTable').DataTable();
            
            // Handle video form submission
            $('form[action*="add_video"]').on('submit', function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                
                $.ajax({
                    url: 'add_video.php',
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        var result = JSON.parse(response);
                        if (result.success) {
                            $('#addVideoModal').modal('hide');
                            location.reload();
                        } else {
                            alert('Error: ' + result.message);
                        }
                    },
                    error: function() {
                        alert('An error occurred. Please try again.');
                    }
                });
            });
        });
    </script>
</body>
</html>
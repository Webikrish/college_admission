<?php
// admin/videos.php
// Handle video actions
if (isset($_POST['add_video'])) {
    $title = sanitize_input($_POST['title']);
    $description = sanitize_input($_POST['description']);
    $video_url = sanitize_input($_POST['video_url']);
    $thumbnail_url = sanitize_input($_POST['thumbnail_url']);
    $category = sanitize_input($_POST['category']);
    $duration = sanitize_input($_POST['duration']);
    $video_source = sanitize_input($_POST['video_source']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $created_by = $_SESSION['user_id'];
    
    $query = "INSERT INTO gallery_videos (title, description, video_url, thumbnail_url, category, duration, video_source, is_active, created_by) 
              VALUES ('$title', '$description', '$video_url', '$thumbnail_url', '$category', '$duration', '$video_source', $is_active, $created_by)";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['message'] = 'Video added successfully!';
        $_SESSION['message_type'] = 'success';
        redirect('gallery.php');
    } else {
        $_SESSION['message'] = 'Error adding video!';
        $_SESSION['message_type'] = 'error';
    }
}

// Handle delete video
if (isset($_GET['delete_video'])) {
    $id = (int)$_GET['delete_video'];
    mysqli_query($conn, "DELETE FROM gallery_videos WHERE id = $id");
    $_SESSION['message'] = 'Video deleted successfully!';
    $_SESSION['message_type'] = 'success';
    redirect('gallery.php');
}

// Handle toggle video status
if (isset($_GET['toggle_video'])) {
    $id = (int)$_GET['toggle_video'];
    $video = mysqli_fetch_assoc(mysqli_query($conn, "SELECT is_active FROM gallery_videos WHERE id = $id"));
    $new_status = $video['is_active'] ? 0 : 1;
    
    mysqli_query($conn, "UPDATE gallery_videos SET is_active = $new_status WHERE id = $id");
    $_SESSION['message'] = 'Video status updated!';
    $_SESSION['message_type'] = 'success';
    redirect('gallery.php');
}

// Fetch videos
$videos = mysqli_query($conn, "SELECT * FROM gallery_videos ORDER BY uploaded_at DESC");
?>
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Video Gallery</h5>
    </div>
    <div class="card-body">
        <?php if (mysqli_num_rows($videos) > 0): ?>
        <div class="table-responsive">
            <table class="table table-hover" id="videosTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Thumbnail</th>
                        <th>Title</th>
                        <th>Source</th>
                        <th>Category</th>
                        <th>Duration</th>
                        <th>Views</th>
                        <th>Status</th>
                        <th>Uploaded</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($video = mysqli_fetch_assoc($videos)): ?>
                    <tr>
                        <td><?php echo $video['id']; ?></td>
                        <td>
                            <?php if ($video['thumbnail_url']): ?>
                            <img src="<?php echo $video['thumbnail_url']; ?>" 
                                 class="gallery-img" 
                                 alt="<?php echo $video['title']; ?>"
                                 style="cursor: pointer;"
                                 onclick="playVideo('<?php echo $video['video_url']; ?>', '<?php echo $video['video_source']; ?>')">
                            <?php else: ?>
                            <div class="gallery-img bg-secondary d-flex align-items-center justify-content-center text-white">
                                <i class="bi bi-play-circle fs-4"></i>
                            </div>
                            <?php endif; ?>
                        </td>
                        <td><?php echo $video['title']; ?></td>
                        <td>
                            <span class="badge bg-<?php 
                                switch($video['video_source']) {
                                    case 'youtube': echo 'danger'; break;
                                    case 'vimeo': echo 'success'; break;
                                    default: echo 'primary';
                                }
                            ?>">
                                <?php echo ucfirst($video['video_source']); ?>
                            </span>
                        </td>
                        <td><?php echo $video['category']; ?></td>
                        <td><?php echo $video['duration']; ?></td>
                        <td><?php echo $video['views_count']; ?></td>
                        <td>
                            <span class="badge bg-<?php echo $video['is_active'] ? 'success' : 'danger'; ?>">
                                <?php echo $video['is_active'] ? 'Active' : 'Inactive'; ?>
                            </span>
                        </td>
                        <td><?php echo date('d M Y', strtotime($video['uploaded_at'])); ?></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-info" 
                                        onclick="playVideo('<?php echo $video['video_url']; ?>', '<?php echo $video['video_source']; ?>')">
                                    <i class="bi bi-play"></i>
                                </button>
                                <button class="btn btn-warning" data-bs-toggle="modal" 
                                        data-bs-target="#editVideoModal<?php echo $video['id']; ?>">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <a href="?toggle_video=<?php echo $video['id']; ?>" 
                                   class="btn btn-<?php echo $video['is_active'] ? 'warning' : 'success'; ?>">
                                    <i class="bi bi-power"></i>
                                </a>
                                <a href="?delete_video=<?php echo $video['id']; ?>" 
                                   class="btn btn-danger" 
                                   onclick="return confirm('Are you sure you want to delete this video?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>

                    <!-- Edit Video Modal -->
                    <div class="modal fade" id="editVideoModal<?php echo $video['id']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="POST" action="update_video.php">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Video</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="video_id" value="<?php echo $video['id']; ?>">
                                        
                                        <div class="mb-3">
                                            <label class="form-label">Video Title *</label>
                                            <input type="text" name="title" class="form-control" 
                                                   value="<?php echo $video['title']; ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Description</label>
                                            <textarea name="description" class="form-control" rows="3"><?php echo $video['description']; ?></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Category</label>
                                            <input type="text" name="category" class="form-control" 
                                                   value="<?php echo $video['category']; ?>">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Duration</label>
                                            <input type="text" name="duration" class="form-control" 
                                                   value="<?php echo $video['duration']; ?>">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Thumbnail URL</label>
                                            <input type="url" name="thumbnail_url" class="form-control" 
                                                   value="<?php echo $video['thumbnail_url']; ?>">
                                        </div>
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="is_active" 
                                                       id="edit_active<?php echo $video['id']; ?>" 
                                                       value="1" <?php echo $video['is_active'] ? 'checked' : ''; ?>>
                                                <label class="form-check-label" for="edit_active<?php echo $video['id']; ?>">
                                                    Active (Visible on website)
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" name="update_video" class="btn btn-primary">Update Video</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <i class="bi bi-play-circle display-1 text-muted"></i>
            <h4 class="mt-3">No Videos Found</h4>
            <p class="text-muted">Add your first video to the gallery.</p>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addVideoModal">
                <i class="bi bi-plus-circle"></i> Add Video
            </button>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Video Player Modal -->
<div class="modal fade" id="videoPlayerModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="videoModalTitle">Video Player</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="videoPlayerContainer"></div>
            </div>
        </div>
    </div>
</div>

<script>
    function playVideo(videoUrl, videoSource) {
        const container = document.getElementById('videoPlayerContainer');
        const modal = new bootstrap.Modal(document.getElementById('videoPlayerModal'));
        
        let embedUrl = '';
        
        if (videoSource === 'youtube') {
            // Extract YouTube video ID
            const videoId = extractYouTubeId(videoUrl);
            embedUrl = `https://www.youtube.com/embed/${videoId}`;
        } else if (videoSource === 'vimeo') {
            // Extract Vimeo video ID
            const videoId = extractVimeoId(videoUrl);
            embedUrl = `https://player.vimeo.com/video/${videoId}`;
        } else {
            // Direct video link
            embedUrl = videoUrl;
        }
        
        if (videoSource === 'youtube' || videoSource === 'vimeo') {
            container.innerHTML = `
                <div class="ratio ratio-16x9">
                    <iframe src="${embedUrl}" 
                            frameborder="0" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen>
                    </iframe>
                </div>
            `;
        } else {
            container.innerHTML = `
                <div class="ratio ratio-16x9">
                    <video controls class="w-100">
                        <source src="${embedUrl}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
            `;
        }
        
        modal.show();
    }
    
    function extractYouTubeId(url) {
        const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|\&v=)([^#\&\?]*).*/;
        const match = url.match(regExp);
        return (match && match[2].length === 11) ? match[2] : null;
    }
    
    function extractVimeoId(url) {
        const regExp = /(?:vimeo\.com\/|player\.vimeo\.com\/video\/)([0-9]+)/;
        const match = url.match(regExp);
        return match ? match[1] : null;
    }
    
    $(document).ready(function() {
        $('#videosTable').DataTable();
    });
</script>
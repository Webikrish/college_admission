<?php
// admin/update_video.php
require_once 'auth_check.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_video'])) {
    $video_id = (int)$_POST['video_id'];
    $title = sanitize_input($_POST['title']);
    $description = sanitize_input($_POST['description']);
    $thumbnail_url = sanitize_input($_POST['thumbnail_url']);
    $category = sanitize_input($_POST['category']);
    $duration = sanitize_input($_POST['duration']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    $query = "UPDATE gallery_videos SET 
              title = '$title',
              description = '$description',
              thumbnail_url = '$thumbnail_url',
              category = '$category',
              duration = '$duration',
              is_active = $is_active
              WHERE id = $video_id";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['message'] = 'Video updated successfully!';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = 'Error updating video!';
        $_SESSION['message_type'] = 'error';
    }
    
    redirect('gallery.php');
} else {
    redirect('gallery.php');
}
?>
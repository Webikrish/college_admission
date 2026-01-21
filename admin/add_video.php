<?php
// admin/add_video.php
require_once 'auth_check.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_video'])) {
    $title = sanitize_input($_POST['title']);
    $description = sanitize_input($_POST['description']);
    $video_url = sanitize_input($_POST['video_url']);
    $thumbnail_url = sanitize_input($_POST['thumbnail_url']);
    $category = sanitize_input($_POST['category']);
    $duration = sanitize_input($_POST['duration']);
    $video_source = sanitize_input($_POST['video_source']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $created_by = $_SESSION['user_id'];
    
    // Auto-generate thumbnail for YouTube videos if not provided
    if (empty($thumbnail_url) && $video_source === 'youtube') {
        $video_id = extractYouTubeId($video_url);
        if ($video_id) {
            $thumbnail_url = "https://img.youtube.com/vi/{$video_id}/hqdefault.jpg";
        }
    }
    
    $query = "INSERT INTO gallery_videos (title, description, video_url, thumbnail_url, category, duration, video_source, is_active, created_by) 
              VALUES ('$title', '$description', '$video_url', '$thumbnail_url', '$category', '$duration', '$video_source', $is_active, $created_by)";
    
    if (mysqli_query($conn, $query)) {
        echo json_encode([
            'success' => true,
            'message' => 'Video added successfully!'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Error adding video: ' . mysqli_error($conn)
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request!'
    ]);
}

function extractYouTubeId($url) {
    $regExp = '/^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|\&v=)([^#\&\?]*).*/';
    preg_match($regExp, $url, $match);
    return (isset($match[2]) && strlen($match[2]) === 11) ? $match[2] : null;
}
?>
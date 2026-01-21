<?php
// admin/upload_photo.php
require_once 'auth_check.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['photo'])) {
    $upload_dir = '../../uploads/gallery/';
    
    // Create directory if it doesn't exist
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    $file_name = time() . '_' . basename($_FILES['photo']['name']);
    $target_file = $upload_dir . $file_name;
    
    // Check if file is an image
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
    if (!in_array($imageFileType, $allowed_types)) {
        echo json_encode(['success' => false, 'message' => 'Only JPG, JPEG, PNG, GIF & WebP files are allowed.']);
        exit;
    }
    
    // Check file size (max 5MB)
    if ($_FILES['photo']['size'] > 5000000) {
        echo json_encode(['success' => false, 'message' => 'File size must be less than 5MB.']);
        exit;
    }
    
    // Upload file
    if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_file)) {
        $file_url = SITE_URL . 'uploads/gallery/' . $file_name;
        
        // Insert into database
        $title = sanitize_input($_POST['title']);
        $description = sanitize_input($_POST['description']);
        $category = sanitize_input($_POST['category']);
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        $query = "INSERT INTO gallery (title, description, image_url, category, is_active) 
                  VALUES ('$title', '$description', '$file_url', '$category', $is_active)";
        
        if (mysqli_query($conn, $query)) {
            echo json_encode([
                'success' => true,
                'message' => 'Photo uploaded successfully!',
                'file_url' => $file_url
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Sorry, there was an error uploading your file.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'No file uploaded.']);
}
?>
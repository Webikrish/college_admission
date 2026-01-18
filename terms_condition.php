<?php
$page_title = "Terms & Conditions";
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Krish College | <?php echo $page_title; ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {
    font-family: 'Roboto', sans-serif;
    background: #f8f9fa;
    color: #333;
}
.container {
    max-width: 900px;
    margin-top: 50px;
}
h1 {
    font-family: 'Poppins', sans-serif;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 30px;
    text-align: center;
}
p {
    line-height: 1.7;
    margin-bottom: 15px;
}
.section-header {
    font-weight: 600;
    color: #3498db;
    margin-top: 25px;
    margin-bottom: 15px;
}
.btn-back {
    display: inline-block;
    margin-top: 30px;
    padding: 10px 25px;
    background: #3498db;
    color: white;
    border-radius: 50px;
    text-decoration: none;
    transition: 0.3s;
}
.btn-back:hover {
    background: #2c80b3;
}
</style>
</head>
<body>


<div class="container">
    <h1>Terms & Conditions</h1>
    <p>Welcome to Krish College. By accessing or using our website, you agree to comply with and be bound by the following terms and conditions. Please read them carefully.</p>
    
    <h4 class="section-header">1. Use of Website</h4>
    <p>All content provided on this website is for informational purposes only. You may not copy, reproduce, or distribute content without permission.</p>
    
    <h4 class="section-header">2. User Responsibility</h4>
    <p>Users are responsible for maintaining the confidentiality of their account information and for all activities under their account.</p>
    
    <h4 class="section-header">3. Intellectual Property</h4>
    <p>All logos, images, content, and other materials are owned by Krish College and protected under copyright laws.</p>
    
    <h4 class="section-header">4. Limitation of Liability</h4>
    <p>Krish College is not liable for any damages or losses resulting from the use of this website or information provided herein.</p>
    
    <a href="index.php" class="btn-back"><i class="fas fa-arrow-left me-2"></i>Back to Home</a>
</div>


</body>
</html>

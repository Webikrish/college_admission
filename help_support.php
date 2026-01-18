<?php
$page_title = "Help & Support";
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
body { font-family: 'Roboto', sans-serif; background: #f8f9fa; color: #333; }
.container { max-width: 900px; margin-top: 50px; }
h1 { font-family: 'Poppins', sans-serif; font-weight: 700; color: #2c3e50; text-align: center; margin-bottom: 30px; }
p { line-height: 1.7; margin-bottom: 15px; }
.section-header { font-weight: 600; color: #27ae60; margin-top: 25px; margin-bottom: 15px; }
.contact-card { background: white; padding: 20px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-bottom: 20px; transition: transform 0.3s; }
.contact-card:hover { transform: translateY(-5px); }
.btn-back { display: inline-block; margin-top: 30px; padding: 10px 25px; background: #27ae60; color: white; border-radius: 50px; text-decoration: none; transition: 0.3s; }
.btn-back:hover { background: #1e8449; }
</style>
</head>
<body>


<div class="container">
    <h1>Help & Support</h1>
    <p>If you have any questions or need assistance, our support team is here to help you.</p>

    <div class="contact-card">
        <h4><i class="fas fa-envelope me-2"></i>Email Support</h4>
        <p>support@krishcollege.edu</p>
    </div>

    <div class="contact-card">
        <h4><i class="fas fa-phone me-2"></i>Phone Support</h4>
        <p>+91 63830 03253 (Mon-Fri, 9AM-6PM)</p>
    </div>

    <div class="contact-card">
        <h4><i class="fas fa-comments me-2"></i>Live Chat</h4>
        <p>Available on our website for instant assistance during working hours.</p>
    </div>

    <a href="index.php" class="btn-back"><i class="fas fa-arrow-left me-2"></i>Back to Home</a>
</div>

</body>
</html>

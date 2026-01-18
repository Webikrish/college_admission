<?php
// index.php
require_once 'config.php';

// Fetch active courses (limit 4 for homepage)
$courses_query = "SELECT * FROM courses WHERE is_active = 1 ORDER BY created_at DESC LIMIT 4";
$courses_result = mysqli_query($conn, $courses_query);

// Fetch features
$features_query = "SELECT * FROM features WHERE is_active = 1 ORDER BY display_order ASC LIMIT 6";
$features_result = mysqli_query($conn, $features_query);

// Fetch testimonials
$testimonials_query = "SELECT * FROM testimonials WHERE is_approved = 1 ORDER BY created_at DESC LIMIT 6";
$testimonials_result = mysqli_query($conn, $testimonials_query);

// Fetch events (upcoming)
$events_query = "SELECT * FROM events WHERE is_active = 1 AND event_date >= CURDATE() ORDER BY event_date ASC LIMIT 3";
$events_result = mysqli_query($conn, $events_query);

// Fetch gallery images
$gallery_query = "SELECT * FROM gallery WHERE is_active = 1 ORDER BY uploaded_at DESC LIMIT 6";
$gallery_result = mysqli_query($conn, $gallery_query);

// Statistics (these could be from database, but we'll use static for now)
$stats = [
    'students' => 5000,
    'courses' => 50,
    'faculty' => 250,
    'placements' => 95,
    'alumni' => 15000,
    'awards' => 100
];

// Handle newsletter subscription
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['newsletter_submit'])) {
    $newsletter_email = sanitize_input($_POST['newsletter_email']);
    
    if (!empty($newsletter_email) && filter_var($newsletter_email, FILTER_VALIDATE_EMAIL)) {
        // You can create a newsletter_subscribers table and insert here
        $newsletter_success = "Thank you for subscribing to our newsletter!";
    } else {
        $newsletter_error = "Please enter a valid email address.";
    }
}

// Handle quick contact form
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['quick_contact'])) {
    $name = sanitize_input($_POST['contact_name']);
    $email = sanitize_input($_POST['contact_email']);
    $message = sanitize_input($_POST['contact_message']);
    
    if (!empty($name) && !empty($email) && !empty($message)) {
        $insert_query = "INSERT INTO inquiries (name, email, message, status) 
                         VALUES ('$name', '$email', '$message', 'new')";
        
        if (mysqli_query($conn, $insert_query)) {
            $contact_success = "Thank you for your message. We'll get back to you soon!";
        } else {
            $contact_error = "Error sending message. Please try again.";
        }
    } else {
        $contact_error = "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Krish College - Premier Education Institution</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Open+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Owl Carousel -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    
    <!-- Animate CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
            --success-color: #27ae60;
            --warning-color: #f39c12;
        }
        
        body {
            font-family: 'Open Sans', sans-serif;
            color: #333;
            overflow-x: hidden;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
        }
        
        /* Top Bar */
        .top-bar {
            background: var(--primary-color);
            color: white;
            padding: 8px 0;
            font-size: 0.9rem;
        }
        
        .top-bar a {
            color: white;
            text-decoration: none;
            margin: 0 10px;
            transition: color 0.3s;
        }
        
        .top-bar a:hover {
            color: var(--secondary-color);
        }
        
        /* Navbar */
        .navbar {
            background: white !important;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            padding: 15px 0;
            transition: all 0.3s;
        }
        
        .navbar-brand {
            font-weight: 800;
            color: var(--primary-color) !important;
            font-size: 1.8rem;
        }
        
        .nav-link {
            color: var(--dark-color) !important;
            font-weight: 500;
            margin: 0 5px;
            transition: all 0.3s;
            position: relative;
        }
        
        .nav-link:hover, .nav-link.active {
            color: var(--secondary-color) !important;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: var(--secondary-color);
            transition: width 0.3s;
        }
        
        .nav-link:hover::after, .nav-link.active::after {
            width: 80%;
        }
        
        .btn-apply {
            background: linear-gradient(135deg, var(--accent-color), #c0392b);
            border: none;
            padding: 10px 30px;
            font-weight: 600;
            color: white;
            border-radius: 30px;
            transition: all 0.3s;
        }
        
        .btn-apply:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
        }
        
        /* Hero Section */
        .hero-section {
            background: linear-gradient(rgba(44, 62, 80, 0.85), rgba(44, 62, 80, 0.9)), 
                        url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
            padding: 180px 0 120px;
            position: relative;
            overflow: hidden;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            line-height: 1.2;
        }
        
        .hero-subtitle {
            font-size: 1.3rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }
        
        .hero-stats {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 30px;
            margin-top: 50px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .stat-item {
            text-align: center;
            padding: 10px;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--secondary-color);
            display: block;
        }
        
        .stat-label {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        /* Section Titles */
        .section-title {
            color: var(--primary-color);
            font-size: 2.5rem;
            margin-bottom: 15px;
            position: relative;
            display: inline-block;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 4px;
            background: var(--secondary-color);
            border-radius: 2px;
        }
        
        .section-subtitle {
            color: #666;
            font-size: 1.1rem;
            margin-bottom: 50px;
        }
        
        /* Cards */
        .course-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.4s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            height: 100%;
            background: white;
        }
        
        .course-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        .course-image {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        
        .course-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--secondary-color);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .feature-card {
            padding: 30px;
            border-radius: 15px;
            background: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.3s;
            height: 100%;
            text-align: center;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        
        .feature-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--secondary-color), #2980b9);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 1.8rem;
        }
        
        /* Testimonials */
        .testimonial-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            margin: 15px;
            transition: all 0.3s;
        }
        
        .testimonial-card:hover {
            transform: translateY(-5px);
        }
        
        .testimonial-img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--secondary-color);
            margin-bottom: 20px;
        }
        
        .testimonial-rating {
            color: #f39c12;
            margin-bottom: 15px;
        }
        
        /* Events */
        .event-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.3s;
            height: 100%;
        }
        
        .event-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }
        
        .event-date {
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--secondary-color);
            color: white;
            padding: 10px 15px;
            border-radius: 10px;
            text-align: center;
            font-weight: 600;
        }
        
        .event-day {
            font-size: 1.5rem;
            display: block;
            line-height: 1;
        }
        
        .event-month {
            font-size: 0.9rem;
            display: block;
        }
        
        /* Gallery */
        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .gallery-item img {
            transition: transform 0.5s;
            width: 100%;
            height: 250px;
            object-fit: cover;
        }
        
        .gallery-item:hover img {
            transform: scale(1.1);
        }
        
        .gallery-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(44, 62, 80, 0.8);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s;
        }
        
        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }
        
        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 100px 0;
            position: relative;
            overflow: hidden;
        }
        
        .cta-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: rgba(255, 255, 255, 0.05);
            transform: rotate(45deg);
        }
        
        /* Footer */
        .footer {
            background: var(--primary-color);
            color: white;
            padding: 70px 0 20px;
        }
        
        .footer-logo {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 20px;
            color: white;
        }
        
        .footer-links a {
            color: #bbb;
            text-decoration: none;
            transition: color 0.3s;
            display: block;
            margin-bottom: 10px;
        }
        
        .footer-links a:hover {
            color: white;
            padding-left: 5px;
        }
        
        .social-icons a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            color: white;
            margin-right: 10px;
            transition: all 0.3s;
        }
        
        .social-icons a:hover {
            background: var(--secondary-color);
            transform: translateY(-3px);
        }
        
        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, var(--secondary-color), #2980b9);
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 30px;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
        }
        
        .btn-outline-light {
            border: 2px solid white;
            padding: 10px 30px;
            font-weight: 600;
            border-radius: 30px;
            transition: all 0.3s;
        }
        
        .btn-outline-light:hover {
            background: white;
            color: var(--primary-color);
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .navbar-brand {
                font-size: 1.5rem;
            }
        }
        
        /* Animations */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        
        .floating {
            animation: float 3s ease-in-out infinite;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--secondary-color);
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-color);
        }
    </style>
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar d-none d-md-block">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-phone-alt me-2"></i> +1 (555) 123-4567
                    <i class="fas fa-envelope ms-4 me-2"></i> admissions@krishcollege.edu
                </div>
                <div>
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <?php include 'includes/navbar.php'; ?>

    <!-- Hero Section -->
    <section class="hero-section" style="
    position: relative;
    background: url('https://images.unsplash.com/photo-1596495577886-d920f1fb8c1d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
    height: 90vh;
    display: flex;
    align-items: center;
    color: #fff;
    text-shadow: 2px 2px 8px rgba(0,0,0,0.5);
    overflow: hidden;
">
    <!-- Overlay -->
    <div style="
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 123, 255, 0.6);
        mix-blend-mode: multiply;
    "></div>

    <div class="container" style="position: relative; z-index: 2;">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="hero-title" style="
                    font-size: 3rem;
                    font-weight: 700;
                    line-height: 1.2;
                    margin-bottom: 20px;
                    text-shadow: 2px 2px 10px rgba(0,0,0,0.6);
                ">
                    Shape Your Future with <span style="color: #ffc107;">Krish College</span>
                </h1>
                <p class="hero-subtitle" style="
                    font-size: 1.2rem;
                    color: #f8f9fa;
                    margin-bottom: 30px;
                    max-width: 500px;
                    text-shadow: 1px 1px 6px rgba(0,0,0,0.5);
                ">
                    Ranked among the top 10 colleges in the country for academic excellence and placement records. Join 5000+ successful alumni shaping the future.
                </p>
                <div class="hero-buttons" style="display: flex; gap: 15px; flex-wrap: wrap;">
                    <a href="courses.php" class="btn btn-lg" style="
                        background: #ffc107;
                        color: #000;
                        font-weight: 700;
                        padding: 12px 35px;
                        border-radius: 50px;
                        box-shadow: 0 8px 20px rgba(0,0,0,0.3);
                        transition: all 0.3s;
                        text-decoration: none;
                    " onmouseover="this.style.transform='translateY(-5px)';this.style.boxShadow='0 12px 30px rgba(0,0,0,0.4)';" 
                       onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 8px 20px rgba(0,0,0,0.3)';">
                        <i class="fas fa-book me-2"></i>Explore Courses
                    </a>
                    <a href="#apply" class="btn btn-lg" style="
                        background: transparent;
                        border: 2px solid #fff;
                        color: #fff;
                        font-weight: 700;
                        padding: 12px 35px;
                        border-radius: 50px;
                        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
                        transition: all 0.3s;
                        text-decoration: none;
                    " onmouseover="this.style.background='rgba(255,255,255,0.2)';this.style.transform='translateY(-5px)';" 
                       onmouseout="this.style.background='transparent';this.style.transform='translateY(0)';">
                        <i class="fas fa-edit me-2"></i>Apply Now
                    </a>
                </div>
            </div>

            <!-- Optional Image on Right -->
            <div class="col-lg-5 d-none d-lg-block">
                <img src="https://static.vecteezy.com/system/resources/thumbnails/002/676/763/small/king-s-college-chapel-in-cambridge-uk-free-photo.jpg" 
                     alt="Students Learning" style="
                        width: 100%;
                        border-radius: 20px;
                        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
                        animation: float 6s ease-in-out infinite;
                     ">
            </div>
        </div>
    </div>

    <!-- Floating Animation -->
    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }
    </style>
</section>


    <!-- About Section -->
    <section class="py-5" id="about" style="background: linear-gradient(120deg, #f8f9fa, #e9ecef);">
    <div class="container">
        <div class="row align-items-center">
            <!-- Left Text Section -->
            <div class="col-lg-6 mb-5 mb-lg-0">
                <h2 class="section-title" style="font-size: 2.8rem; font-weight: 700; color: #007bff; margin-bottom: 20px;">About Krish College</h2>
                <p class="lead" style="font-size: 1.2rem; color: #495057; margin-bottom: 15px;">A premier institution dedicated to academic excellence since 1985</p>
                <p style="color: #6c757d; line-height: 1.8;">Krish College is a leading educational institution committed to providing quality education and fostering innovation. With state-of-the-art infrastructure and experienced faculty, we prepare students for successful careers in a rapidly evolving world.</p>
                
                <!-- Highlights -->
                <div class="row mt-4">
                    <div class="col-md-6 mb-3">
                        <div class="d-flex align-items-center" style="background: #fff; padding: 15px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.08); transition: transform 0.3s;">
                            <div class="bg-primary rounded-circle p-3 me-3 text-white" style="font-size: 1.2rem;">
                                <i class="fas fa-award"></i>
                            </div>
                            <div>
                                <h5 class="mb-0" style="font-weight: 600; color: #333;">NAAC A+ Accredited</h5>
                                <small class="text-muted">Highest Accreditation</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="d-flex align-items-center" style="background: #fff; padding: 15px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.08); transition: transform 0.3s;">
                            <div class="bg-success rounded-circle p-3 me-3 text-white" style="font-size: 1.2rem;">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <div>
                                <h5 class="mb-0" style="font-weight: 600; color: #333;">Placement Records</h5>
                                <small class="text-muted">95% Placement Rate</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Button -->
                <a href="about.php" class="btn btn-primary mt-4" style="font-weight: 600; padding: 12px 25px; box-shadow: 0 6px 15px rgba(0,123,255,0.3); transition: all 0.3s;">
                <i class="fas fa-info-circle me-2"></i>Learn More
                </a>
            </div>

            <!-- Right Image Section -->
            <div class="col-lg-6">
                <div class="position-relative" style="max-width: 100%; display: inline-block;">
                    <img src="https://www.ignouassignmentguru.com/wp-content/uploads/2021/12/Important-Things-To-Know-About-College-Life.jpg" 
                         alt="Campus" class="img-fluid rounded shadow-lg" style="border-radius: 20px; box-shadow: 0 12px 30px rgba(0,0,0,0.15); transition: transform 0.3s;">
                    
                    <div class="position-absolute bottom-0 start-0 bg-gradient" 
                         style="background: linear-gradient(135deg, #007bff, #00c6ff); color: #fff; padding: 25px 20px; border-radius: 15px; box-shadow: 0 8px 20px rgba(0,0,0,0.2); max-width: 320px; margin: -40px 0 0 20px; text-align: center;">
                        <h4 class="mb-2" style="font-size: 2rem; font-weight: 700;">35+ Years</h4>
                        <p class="mb-0" style="font-size: 1rem;">Of Educational Excellence</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Hover Effects -->
    <style>
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,123,255,0.4);
        }
        .d-flex:hover {
            transform: translateY(-5px);
        }
        img.img-fluid:hover {
            transform: scale(1.03);
        }
    </style>
</section>


    <!-- Courses Section -->
   <section class="py-5" id="courses" style="background: linear-gradient(120deg, #f8f9fa, #e9ecef);">
    <div class="container">
        <!-- Section Header -->
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="section-title" style="font-size: 2.8rem; font-weight: 700; color: #007bff;">Popular Courses</h2>
                <p class="section-subtitle" style="font-size: 1.1rem; color: #6c757d;">Explore our most sought-after programs</p>
            </div>
        </div>
        
        <!-- Courses Grid -->
        <div class="row g-4">
            <?php if(mysqli_num_rows($courses_result) > 0): ?>
                <?php while($course = mysqli_fetch_assoc($courses_result)): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="course-card" style="
                        background: #fff; 
                        border-radius: 15px; 
                        overflow: hidden; 
                        box-shadow: 0 10px 25px rgba(0,0,0,0.1); 
                        transition: transform 0.3s, box-shadow 0.3s;
                    ">
                        <div class="position-relative" style="overflow: hidden;">
                            <img src="<?php echo $course['image_url'] ?: 'https://images.unsplash.com/photo-1517077304055-6e89abbf09b0?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'; ?>" 
                                 alt="<?php echo $course['title']; ?>" class="course-image" style="
                                     width: 100%; 
                                     height: 180px; 
                                     object-fit: cover; 
                                     transition: transform 0.4s;
                                 ">
                            <span class="course-badge" style="
                                position: absolute; 
                                top: 15px; 
                                left: 15px; 
                                background: #007bff; 
                                color: #fff; 
                                padding: 5px 12px; 
                                border-radius: 50px; 
                                font-size: 0.8rem; 
                                font-weight: 600; 
                                text-transform: uppercase;
                            "><?php echo $course['category']; ?></span>
                        </div>
                        <div class="card-body" style="padding: 20px;">
                            <h5 class="card-title" style="font-weight: 700; color: #333;"><?php echo $course['title']; ?></h5>
                            <p class="card-text text-muted" style="font-size: 0.9rem; line-height: 1.5;">
                                <?php echo substr($course['short_description'], 0, 80) . '...'; ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <span class="text-primary fw-bold" style="font-size: 1rem;">₹<?php echo number_format($course['fee'], 0); ?>/yr</span>
                                <span class="badge bg-light text-dark" style="font-size: 0.85rem; padding: 5px 10px;"><?php echo $course['duration']; ?></span>
                            </div>
                            <div class="d-grid gap-2 mt-3">
                                <a href="course-details.php?id=<?php echo $course['id']; ?>" class="btn btn-outline-primary" style="
                                    font-weight: 600; 
                                    padding: 10px; 
                                    transition: all 0.3s;
                                ">
                                    <i class="fas fa-info-circle me-2"></i>Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p class="text-muted" style="font-size: 1rem;">No courses available at the moment.</p>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- View All Courses Button -->
        <div class="text-center mt-5">
            <a href="courses.php" class="btn btn-primary btn-lg" style="
                font-weight: 700; 
                padding: 12px 30px; 
                box-shadow: 0 6px 15px rgba(0,123,255,0.3); 
                transition: all 0.3s;
            ">
                <i class="fas fa-book me-2"></i>View All Courses
            </a>
        </div>
    </div>

    <!-- Hover Effects -->
    <style>
        .course-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }
        .course-card img.course-image:hover {
            transform: scale(1.08);
        }
        .btn-outline-primary:hover {
            background: #007bff;
            color: #fff;
            border-color: #007bff;
        }
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,123,255,0.4);
        }
    </style>
</section>


   

    <!-- Testimonials -->
   <section class="py-5" id="testimonials" style="background: linear-gradient(to right, #f9f9f9, #e9ecef);">
    <div class="container">
        <!-- Section Header -->
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="section-title" style="font-size: 2.5rem; font-weight: 700; color: #007bff;">Student Success Stories</h2>
                <p class="section-subtitle" style="font-size: 1.1rem; color: #6c757d;">Hear from our alumni community</p>
            </div>
        </div>
        
        <!-- Testimonials Carousel -->
        <div class="row">
    <div class="col-12">
        <!-- Owl Carousel Container -->
        <div class="owl-carousel testimonial-carousel" style="gap: 20px;">
            <?php if(mysqli_num_rows($testimonials_result) > 0): ?>
                <?php while($testimonial = mysqli_fetch_assoc($testimonials_result)): ?>
                <div class="testimonial-card" style="
                    background: #fff; 
                    border-radius: 15px; 
                    padding: 30px; 
                    box-shadow: 0 10px 25px rgba(0,0,0,0.1); 
                    text-align: center; 
                    transition: transform 0.3s;
                ">
                    <div style="margin-bottom: 20px;">
                        <img src="<?php echo $testimonial['student_image']; ?>" 
                             alt="<?php echo $testimonial['student_name']; ?>" 
                             style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%; border: 3px solid #007bff; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                        <h5 style="margin-top: 12px; font-weight: 600; color: #333;"><?php echo $testimonial['student_name']; ?></h5>
                        <p style="font-size: 0.9rem; color: #6c757d; margin-bottom: 5px;">
                            <?php echo $testimonial['course']; ?> - <?php echo $testimonial['batch_year']; ?>
                        </p>
                        <p style="font-size: 0.85rem; color: #495057; margin-bottom: 10px;">
                            <?php echo $testimonial['current_position']; ?> at <?php echo $testimonial['company']; ?>
                        </p>
                        <div class="testimonial-rating" style="color: #ffc107; margin-bottom: 10px;">
                            <?php for($i = 1; $i <= $testimonial['rating']; $i++): ?>
                                <i class="fas fa-star" style="margin-right: 2px;"></i>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <p style="font-style: italic; color: #495057; line-height: 1.5;">"<?php echo $testimonial['testimonial']; ?>"</p>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="testimonial-card" style="background: #fff; border-radius: 15px; padding: 25px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); text-align: center;">
                    <p style="font-size: 1rem; color: #6c757d;">Testimonials will be displayed here.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Owl Carousel JS + Initialization -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<script>
$(document).ready(function(){
    $('.testimonial-carousel').owlCarousel({
        loop:true,
        margin:20,
        nav:true,
        dots:true,
        autoplay:true,
        autoplayTimeout:5000,
        responsive:{
            0:{ items:1 },
            576:{ items:1 },
            768:{ items:2 },
            992:{ items:3 }
        },
        navText: [
            '<i class="fas fa-chevron-left" style="font-size:18px;color:#007bff;"></i>',
            '<i class="fas fa-chevron-right" style="font-size:18px;color:#007bff;"></i>'
        ]
    });

    // Hover effect for cards
    $('.testimonial-card').hover(function(){
        $(this).css('transform','translateY(-10px)');
    }, function(){
        $(this).css('transform','translateY(0)');
    });
});
</script>


    <!-- Optional: Hover animation -->
    <style>
        .testimonial-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.15);
        }
    </style>
</section>


    <!-- Events Section -->
    <section class="py-5" id="events">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="section-title">Upcoming Events</h2>
                    <p class="section-subtitle">Stay updated with campus activities</p>
                </div>
            </div>
            
            <div class="row g-4">
                <?php if(mysqli_num_rows($events_result) > 0): ?>
                    <?php while($event = mysqli_fetch_assoc($events_result)): 
                        $event_date = new DateTime($event['event_date']);
                    ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="event-card">
                            <div class="position-relative">
                                <img src="<?php echo $event['image_url'] ?: 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'; ?>" 
                                     alt="<?php echo $event['title']; ?>" class="img-fluid" style="height: 200px; width: 100%; object-fit: cover;">
                                <div class="event-date">
                                    <span class="event-day"><?php echo $event_date->format('d'); ?></span>
                                    <span class="event-month"><?php echo $event_date->format('M'); ?></span>
                                </div>
                            </div>
                            <div class="card-body">
                                <span class="badge bg-primary mb-2"><?php echo $event['event_type']; ?></span>
                                <h5 class="card-title"><?php echo $event['title']; ?></h5>
                                <p class="card-text text-muted"><?php echo substr($event['description'], 0, 100) . '...'; ?></p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small><i class="fas fa-clock me-1"></i> <?php echo date('h:i A', strtotime($event['event_time'])); ?></small>
                                    <small><i class="fas fa-map-marker-alt me-1"></i> <?php echo $event['venue']; ?></small>
                                </div>
                                <div class="d-grid gap-2 mt-3">
                                    <a href="#" class="btn btn-outline-primary">Learn More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12 text-center">
                        <p class="text-muted">No upcoming events at the moment.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
   <section class="py-5" id="gallery" style="background: linear-gradient(180deg,#f8f9fa,#ffffff);">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 style="
                    font-size: 2.6rem;
                    font-weight: 700;
                    color: #2c3e50;
                    margin-bottom: 10px;">
                    Campus Gallery
                </h2>
                <p style="
                    font-size: 1.1rem;
                    color: #6c757d;">
                    Explore life at Krish College
                </p>
            </div>
        </div>

        <div class="row">
            <?php if(mysqli_num_rows($gallery_result) > 0): ?>
                <?php while($gallery = mysqli_fetch_assoc($gallery_result)): ?>
                <div class="col-md-4 col-sm-6 mb-4">
                    <div style="
                        position: relative;
                        border-radius: 18px;
                        overflow: hidden;
                        height: 280px;
                        box-shadow: 0 12px 30px rgba(0,0,0,0.12);
                        transition: all 0.4s ease;
                        cursor: pointer;"
                        onmouseover="this.style.transform='translateY(-8px)'; this.querySelector('img').style.transform='scale(1.15)';"
                        onmouseout="this.style.transform='translateY(0)'; this.querySelector('img').style.transform='scale(1)';">

                        <!-- Image -->
                        <img src="<?php echo $gallery['image_url']; ?>"
                             alt="<?php echo $gallery['title']; ?>"
                             style="
                                width: 100%;
                                height: 100%;
                                object-fit: cover;
                                transition: transform 0.6s ease;">

                        <!-- Overlay -->
                        <div style="
                            position: absolute;
                            inset: 0;
                            background: linear-gradient(to top, rgba(0,0,0,0.75), rgba(0,0,0,0.15));
                            display: flex;
                            align-items: flex-end;
                            padding: 20px;
                            opacity: 0;
                            transition: opacity 0.4s ease;"
                            onmouseover="this.style.opacity='1';"
                            onmouseout="this.style.opacity='0';">

                            <div style="
                                width: 100%;
                                background: rgba(255,255,255,0.15);
                                backdrop-filter: blur(6px);
                                border-radius: 14px;
                                padding: 15px;
                                color: #fff;
                                text-align: center;">
                                <h5 style="font-weight: 600; margin-bottom: 5px;">
                                    <?php echo $gallery['title']; ?>
                                </h5>
                                <p style="font-size: 0.85rem; opacity: 0.9; margin: 0;">
                                    <?php echo substr($gallery['description'], 0, 55) . '...'; ?>
                                </p>
                            </div>
                        </div>

                        <!-- Badge -->
                        <span style="
                            position: absolute;
                            top: 15px;
                            left: 15px;
                            background: linear-gradient(45deg,#0d6efd,#6610f2);
                            color: #fff;
                            padding: 6px 14px;
                            font-size: 0.75rem;
                            border-radius: 30px;
                            font-weight: 500;
                            box-shadow: 0 5px 15px rgba(0,0,0,0.25);">
                            Campus
                        </span>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p style="color:#6c757d;">Gallery images will be added soon.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Button -->
        <div class="text-center mt-5">
            <a href="gallery.php"
               style="
                display: inline-block;
                padding: 14px 40px;
                border-radius: 50px;
                background: linear-gradient(45deg,#0d6efd,#6610f2);
                color: #fff;
                font-weight: 600;
                text-decoration: none;
                box-shadow: 0 10px 25px rgba(13,110,253,0.4);
                transition: all 0.3s ease;"
               onmouseover="this.style.transform='scale(1.05)';"
               onmouseout="this.style.transform='scale(1)';">
                <i class="fas fa-images me-2"></i>View Full Gallery
            </a>
        </div>
    </div>
</section>


    <!-- CTA Section -->
   <section class="cta-section" id="apply" style="
    background: linear-gradient(135deg, #007bff, #00c6ff);
    color: #fff;
    padding: 80px 0;
    text-align: center;
">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2 class="display-5 mb-4" style="
                    font-weight: 700; 
                    font-size: 2.8rem; 
                    text-shadow: 2px 2px 8px rgba(0,0,0,0.2);
                ">Ready to Begin Your Journey?</h2>

                <p class="lead mb-4" style="
                    font-size: 1.25rem; 
                    text-shadow: 1px 1px 5px rgba(0,0,0,0.15);
                ">
                    Join thousands of successful students who started their career at Krish College. Admissions for 2025-26 are now open.
                </p>

                <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
                    <?php if(isLoggedIn()): ?>
                        <a href="apply.php" class="btn btn-lg" style="
                            background: #fff;
                            color: #007bff;
                            font-weight: 700;
                            padding: 12px 40px;
                            border-radius: 50px;
                            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
                            transition: all 0.3s;
                            text-decoration: none;
                        " onmouseover="this.style.transform='translateY(-5px)';this.style.boxShadow='0 12px 35px rgba(0,0,0,0.3)';" 
                           onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 8px 25px rgba(0,0,0,0.2)';">
                            <i class="fas fa-edit me-2"></i>Apply Now
                        </a>
                    <?php else: ?>
                        <a href="register.php" class="btn btn-lg" style="
                            background: #fff;
                            color: #007bff;
                            font-weight: 700;
                            padding: 12px 40px;
                            border-radius: 50px;
                            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
                            transition: all 0.3s;
                            text-decoration: none;
                        " onmouseover="this.style.transform='translateY(-5px)';this.style.boxShadow='0 12px 35px rgba(0,0,0,0.3)';" 
                           onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 8px 25px rgba(0,0,0,0.2)';">
                            <i class="fas fa-user-plus me-2"></i>Register Now
                        </a>
                        <a href="login.php" class="btn btn-lg" style="
                            background: transparent;
                            border: 2px solid #fff;
                            color: #fff;
                            font-weight: 700;
                            padding: 12px 40px;
                            border-radius: 50px;
                            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
                            transition: all 0.3s;
                            text-decoration: none;
                        " onmouseover="this.style.background='rgba(255,255,255,0.2)';this.style.transform='translateY(-5px)';" 
                           onmouseout="this.style.background='transparent';this.style.transform='translateY(0)';">
                            <i class="fas fa-sign-in-alt me-2"></i>Login to Apply
                        </a>
                    <?php endif; ?>

                    <a href="courses.php" class="btn btn-lg" style="
                        background: transparent;
                        border: 2px solid #fff;
                        color: #fff;
                        font-weight: 700;
                        padding: 12px 40px;
                        border-radius: 50px;
                        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
                        transition: all 0.3s;
                        text-decoration: none;
                    " onmouseover="this.style.background='rgba(255,255,255,0.2)';this.style.transform='translateY(-5px)';" 
                       onmouseout="this.style.background='transparent';this.style.transform='translateY(0)';">
                        <i class="fas fa-book me-2"></i>Explore Courses
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>


    <!-- Contact Section -->
     <section class="py-5" id="contact" style="background: linear-gradient(135deg, #f0f4f8, #e9ecef);">
    <div class="container">
        <!-- Section Header -->
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="section-title" style="font-size: 2.8rem; font-weight: 700; color: #007bff;">Get In Touch</h2>
                <p class="section-subtitle" style="font-size: 1.1rem; color: #6c757d;">We'd love to hear from you</p>
            </div>
        </div>

        <div class="row">
            <!-- Contact Info -->
            <div class="col-lg-4 mb-4 mb-lg-0">
                <div class="contact-info">
                    <!-- Location -->
                    <div class="d-flex align-items-start mb-4" style="background: #fff; padding: 15px; border-radius: 12px; box-shadow: 0 10px 20px rgba(0,0,0,0.08); transition: transform 0.3s;">
                        <div class="bg-primary rounded-circle p-3 me-3 text-white" style="font-size: 1.2rem;">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h5 style="font-weight: 600; color: #333;">Our Location</h5>
                            <p class="text-muted mb-0" style="font-size: 0.9rem;">123 Education Street, Knowledge City, KC 56789</p>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="d-flex align-items-start mb-4" style="background: #fff; padding: 15px; border-radius: 12px; box-shadow: 0 10px 20px rgba(0,0,0,0.08); transition: transform 0.3s;">
                        <div class="bg-success rounded-circle p-3 me-3 text-white" style="font-size: 1.2rem;">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div>
                            <h5 style="font-weight: 600; color: #333;">Contact Numbers</h5>
                            <p class="text-muted mb-0" style="font-size: 0.9rem;">Admissions: +1 (555) 123-4567<br>General: +1 (555) 987-6543</p>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="d-flex align-items-start mb-4" style="background: #fff; padding: 15px; border-radius: 12px; box-shadow: 0 10px 20px rgba(0,0,0,0.08); transition: transform 0.3s;">
                        <div class="bg-warning rounded-circle p-3 me-3 text-white" style="font-size: 1.2rem;">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h5 style="font-weight: 600; color: #333;">Email Address</h5>
                            <p class="text-muted mb-0" style="font-size: 0.9rem;">admissions@krishcollege.edu<br>info@krishcollege.edu</p>
                        </div>
                    </div>

                    <!-- Hours -->
                    <div class="d-flex align-items-start" style="background: #fff; padding: 15px; border-radius: 12px; box-shadow: 0 10px 20px rgba(0,0,0,0.08); transition: transform 0.3s;">
                        <div class="bg-info rounded-circle p-3 me-3 text-white" style="font-size: 1.2rem;">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <h5 style="font-weight: 600; color: #333;">Working Hours</h5>
                            <p class="text-muted mb-0" style="font-size: 0.9rem;">Mon-Fri: 9:00 AM - 6:00 PM<br>Saturday: 9:00 AM - 2:00 PM</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-8">
                <div class="contact-form" style="background: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 15px 35px rgba(0,0,0,0.1);">
                    <div class="row mb-4">
                        <div class="col-12">
                            <h4 style="font-weight: 700; color: #007bff;">Quick Contact Form</h4>
                            <?php if(isset($contact_success)): ?>
                                <div class="alert alert-success"><?php echo $contact_success; ?></div>
                            <?php endif; ?>
                            <?php if(isset($contact_error)): ?>
                                <div class="alert alert-danger"><?php echo $contact_error; ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <input type="text" name="contact_name" class="form-control" placeholder="Your Name" required 
                                       style="border-radius: 10px; padding: 12px; border: 1px solid #ced4da; transition: all 0.3s;">
                            </div>
                            <div class="col-md-6 mb-3">
                                <input type="email" name="contact_email" class="form-control" placeholder="Your Email" required
                                       style="border-radius: 10px; padding: 12px; border: 1px solid #ced4da; transition: all 0.3s;">
                            </div>
                            <div class="col-12 mb-3">
                                <textarea name="contact_message" class="form-control" rows="5" placeholder="Your Message" required
                                          style="border-radius: 10px; padding: 12px; border: 1px solid #ced4da; transition: all 0.3s;"></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" name="quick_contact" class="btn btn-primary" style="
                                    font-weight: 700; 
                                    padding: 12px 25px; 
                                    border-radius: 10px; 
                                    box-shadow: 0 6px 15px rgba(0,123,255,0.3); 
                                    transition: all 0.3s;">
                                    <i class="fas fa-paper-plane me-2"></i>Send Message
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Newsletter -->
                    <div class="mt-5">
                        <h4 style="font-weight: 700; color: #007bff;">Subscribe to Newsletter</h4>
                        <p class="text-muted">Get updates on courses, events, and admissions.</p>

                        <?php if(isset($newsletter_success)): ?>
                            <div class="alert alert-success"><?php echo $newsletter_success; ?></div>
                        <?php endif; ?>
                        <?php if(isset($newsletter_error)): ?>
                            <div class="alert alert-danger"><?php echo $newsletter_error; ?></div>
                        <?php endif; ?>

                        <form method="POST" action="" class="newsletter-form" style="margin-top: 10px;">
                            <div class="input-group">
                                <input type="email" name="newsletter_email" class="form-control" placeholder="Enter your email" 
                                       style="border-radius: 10px 0 0 10px; padding: 12px; border: 1px solid #ced4da;">
                                <button type="submit" name="newsletter_submit" class="btn btn-primary" style="
                                    border-radius: 0 10px 10px 0; 
                                    padding: 12px 20px; 
                                    font-weight: 700; 
                                    transition: all 0.3s;">
                                    <i class="fas fa-paper-plane"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Hover & Focus Effects -->
    <style>
        .contact-info .d-flex:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }
        input.form-control:focus, textarea.form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 8px rgba(0,123,255,0.3);
            outline: none;
        }
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,123,255,0.4);
        }
    </style>
</section>


    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>


    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/waypoints/4.0.1/jquery.waypoints.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Counter-Up/1.0.0/jquery.counterup.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Initialize Owl Carousel
            $('.testimonial-carousel').owlCarousel({
                loop: true,
                margin: 20,
                nav: true,
                dots: true,
                responsive: {
                    0: {
                        items: 1
                    },
                    768: {
                        items: 2
                    },
                    992: {
                        items: 3
                    }
                }
            });

            // Counter Animation
            $('.stat-number').counterUp({
                delay: 10,
                time: 2000
            });

            // Smooth Scrolling
            $('a[href*="#"]').on('click', function(e) {
                if (this.hash !== "") {
                    e.preventDefault();
                    const hash = this.hash;
                    $('html, body').animate({
                        scrollTop: $(hash).offset().top - 80
                    }, 800);
                }
            });

            // Navbar background on scroll
            $(window).scroll(function() {
                if ($(window).scrollTop() > 100) {
                    $('.navbar').addClass('navbar-scrolled');
                    $('.navbar').css('padding', '10px 0');
                } else {
                    $('.navbar').removeClass('navbar-scrolled');
                    $('.navbar').css('padding', '15px 0');
                }
                
                // Back to top button
                if ($(this).scrollTop() > 300) {
                    $('.back-to-top').fadeIn();
                } else {
                    $('.back-to-top').fadeOut();
                }
            });

            // Back to top button
            $('.back-to-top').click(function(e) {
                e.preventDefault();
                $('html, body').animate({scrollTop: 0}, 800);
                return false;
            });

            // Newsletter form
            $('.newsletter-form').submit(function(e) {
                var email = $(this).find('input[type="email"]').val();
                if (email === '') {
                    e.preventDefault();
                    alert('Please enter your email address.');
                    return false;
                }
                return true;
            });

            // Form validation
            $('form').on('submit', function() {
                var valid = true;
                $(this).find('[required]').each(function() {
                    if ($(this).val() === '') {
                        $(this).addClass('is-invalid');
                        valid = false;
                    } else {
                        $(this).removeClass('is-invalid');
                    }
                });
                return valid;
            });

            // Gallery lightbox (simple version)
            $('.gallery-item').click(function() {
                var imgSrc = $(this).find('img').attr('src');
                var imgTitle = $(this).find('h5').text();
                var modalHtml = `
                    <div class="modal fade" id="imageModal" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">${imgTitle}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body text-center">
                                    <img src="${imgSrc}" class="img-fluid" alt="${imgTitle}">
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                $('body').append(modalHtml);
                $('#imageModal').modal('show');
                $('#imageModal').on('hidden.bs.modal', function () {
                    $(this).remove();
                });
            });
        });
    </script>
</body>
</html>
<?php
// Close database connection
mysqli_close($conn);
?>
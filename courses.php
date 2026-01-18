<?php
require_once 'config.php';

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 9;
$offset = ($page - 1) * $limit;

// Search and filter
$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';
$category = isset($_GET['category']) ? sanitize_input($_GET['category']) : '';
$sort = isset($_GET['sort']) ? sanitize_input($_GET['sort']) : 'newest';

// Build query
$where = "WHERE is_active = 1";
if (!empty($search)) {
    $where .= " AND (title LIKE '%$search%' OR short_description LIKE '%$search%' OR category LIKE '%$search%' OR course_code LIKE '%$search%')";
}
if (!empty($category) && $category != 'all') {
    $where .= " AND category = '$category'";
}

// Sort options
$order_by = "ORDER BY created_at DESC";
switch($sort) {
    case 'price_low':
        $order_by = "ORDER BY fee ASC";
        break;
    case 'price_high':
        $order_by = "ORDER BY fee DESC";
        break;
    case 'name':
        $order_by = "ORDER BY title ASC";
        break;
    case 'seats':
        $order_by = "ORDER BY seats_available DESC";
        break;
}

// Get total courses
$total_query = "SELECT COUNT(*) as total FROM courses $where";
$total_result = mysqli_query($conn, $total_query);
$total_row = mysqli_fetch_assoc($total_result);
$total_courses = $total_row['total'];
$total_pages = ceil($total_courses / $limit);

// Get courses for current page
$query = "SELECT *, 
          (seats_available/seats*100) as seat_percentage,
          (CASE 
            WHEN seats_available/seats*100 > 50 THEN 'available'
            WHEN seats_available/seats*100 > 10 THEN 'limited'
            ELSE 'full'
          END) as seat_status
          FROM courses $where $order_by LIMIT $limit OFFSET $offset";
$courses_result = mysqli_query($conn, $query);

// Get unique categories with counts
$categories_query = "SELECT category, COUNT(*) as count FROM courses WHERE is_active = 1 GROUP BY category ORDER BY category";
$categories_result = mysqli_query($conn, $categories_query);

// Get popular courses (for sidebar)
$popular_query = "SELECT * FROM courses WHERE is_active = 1 ORDER BY enrolled DESC LIMIT 3";
$popular_result = mysqli_query($conn, $popular_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses - Krish College | Find Your Perfect Program</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="Explore 50+ undergraduate and postgraduate courses at Krish College. Engineering, Management, Computer Applications, Arts & Science programs with 95% placement record.">
    <meta name="keywords" content="college courses, engineering courses, management programs, computer applications, arts & science, admission 2024">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Animate CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #1a237e;
            --secondary-color: #2962ff;
            --accent-color: #ff6b6b;
            --success-color: #00c853;
            --warning-color: #ff9800;
            --dark-color: #0d1b2a;
            --light-color: #f8f9fa;
            --text-color: #333333;
            --border-color: #e0e0e0;
            --shadow-color: rgba(0, 0, 0, 0.08);
            --gradient-primary: linear-gradient(135deg, #1a237e 0%, #2962ff 100%);
            --gradient-accent: linear-gradient(135deg, #ff6b6b 0%, #ff8e53 100%);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            color: var(--text-color);
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
            min-height: 100vh;
            line-height: 1.6;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            line-height: 1.3;
        }
        
        /* Hero Section */
        .courses-hero {
            background: var(--gradient-primary);
            color: white;
            padding: 120px 0 80px;
            position: relative;
            overflow: hidden;
        }
        
        .courses-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23000000" fill-opacity="0.05" d="M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,202.7C672,203,768,181,864,165.3C960,149,1056,139,1152,149.3C1248,160,1344,192,1392,208L1440,224L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-size: cover;
            background-position: bottom;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            background: linear-gradient(45deg, #fff 0%, #e0f7fa 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .hero-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto 40px;
        }
        
        /* Search Section */
        .search-container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .search-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .search-box {
            position: relative;
        }
        
        .search-input {
            width: 100%;
            padding: 18px 60px 18px 30px;
            border: 2px solid var(--border-color);
            border-radius: 15px;
            font-size: 1rem;
            transition: all 0.3s;
            background: white;
        }
        
        .search-input:focus {
            outline: none;
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(41, 98, 255, 0.1);
        }
        
        .search-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: var(--gradient-primary);
            border: none;
            color: white;
            padding: 12px 25px;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .search-btn:hover {
            transform: translateY(-50%) scale(1.05);
            box-shadow: 0 5px 15px rgba(41, 98, 255, 0.3);
        }
        
        /* Filter Tags */
        .filter-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 25px;
        }
        
        .filter-tag {
            padding: 8px 20px;
            background: rgba(41, 98, 255, 0.1);
            border: 2px solid transparent;
            border-radius: 25px;
            color: var(--secondary-color);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .filter-tag:hover, .filter-tag.active {
            background: var(--secondary-color);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(41, 98, 255, 0.2);
        }
        
        /* Courses Grid */
        .courses-section {
            padding: 80px 0;
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }
        
        .section-title {
            color: var(--dark-color);
            font-size: 2.5rem;
            margin-bottom: 15px;
            position: relative;
            display: inline-block;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--gradient-accent);
            border-radius: 2px;
        }
        
        .section-subtitle {
            color: #666;
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
        }
        
        /* Course Card */
        .course-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 10px 30px var(--shadow-color);
            height: 100%;
            position: relative;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .course-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        }
        
        .course-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--gradient-primary);
            z-index: 2;
        }
        
        .course-image-container {
            position: relative;
            height: 220px;
            overflow: hidden;
        }
        
        .course-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s;
        }
        
        .course-card:hover .course-image {
            transform: scale(1.1);
        }
        
        .course-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, transparent 50%, rgba(0, 0, 0, 0.7));
            display: flex;
            align-items: flex-end;
            padding: 20px;
        }
        
        .course-category {
            display: inline-block;
            padding: 8px 20px;
            background: rgba(255, 255, 255, 0.95);
            color: var(--primary-color);
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .course-body {
            padding: 25px;
        }
        
        .course-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--dark-color);
            line-height: 1.4;
        }
        
        .course-description {
            color: #666;
            font-size: 0.95rem;
            margin-bottom: 20px;
            line-height: 1.6;
        }
        
        .course-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 12px;
        }
        
        .course-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
        }
        
        .course-duration {
            display: flex;
            align-items: center;
            color: #666;
            font-size: 0.9rem;
        }
        
        .course-duration i {
            margin-right: 5px;
            color: var(--secondary-color);
        }
        
        .seat-indicator {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 15px;
        }
        
        .seat-progress {
            flex: 1;
            height: 6px;
            background: #e0e0e0;
            border-radius: 3px;
            overflow: hidden;
        }
        
        .seat-progress-bar {
            height: 100%;
            border-radius: 3px;
            transition: width 0.6s ease;
        }
        
        .seat-progress-bar.available {
            background: var(--success-color);
        }
        
        .seat-progress-bar.limited {
            background: var(--warning-color);
        }
        
        .seat-progress-bar.full {
            background: var(--accent-color);
        }
        
        .seat-text {
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        .seat-text.available {
            color: var(--success-color);
        }
        
        .seat-text.limited {
            color: var(--warning-color);
        }
        
        .seat-text.full {
            color: var(--accent-color);
        }
        
        .course-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        
        .btn-details {
            background: white;
            color: var(--secondary-color);
            border: 2px solid var(--secondary-color);
            padding: 12px;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .btn-details:hover {
            background: var(--secondary-color);
            color: white;
            transform: translateY(-2px);
        }
        
        .btn-apply {
            background: var(--gradient-accent);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .btn-apply:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 107, 107, 0.3);
        }
        
        /* Sidebar */
        .sidebar-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 30px var(--shadow-color);
            margin-bottom: 30px;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .sidebar-title {
            font-size: 1.3rem;
            color: var(--dark-color);
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--border-color);
            position: relative;
        }
        
        .sidebar-title::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 60px;
            height: 2px;
            background: var(--gradient-primary);
        }
        
        .category-list {
            list-style: none;
            padding: 0;
        }
        
        .category-item {
            margin-bottom: 12px;
            display: block;
        }
        
        .category-link {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 18px;
            background: #f8f9fa;
            border-radius: 12px;
            color: var(--text-color);
            text-decoration: none;
            transition: all 0.3s;
            border: 2px solid transparent;
        }
        
        .category-link:hover, .category-link.active {
            background: white;
            color: var(--secondary-color);
            border-color: var(--secondary-color);
            transform: translateX(5px);
        }
        
        .category-count {
            background: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--dark-color);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        
        .popular-course {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 12px;
            margin-bottom: 15px;
            transition: all 0.3s;
            text-decoration: none;
            color: inherit;
        }
        
        .popular-course:hover {
            background: white;
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .popular-course-img {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            object-fit: cover;
        }
        
        .popular-course-info h6 {
            margin-bottom: 5px;
            font-weight: 600;
        }
        
        .popular-course-info .price {
            color: var(--primary-color);
            font-weight: 700;
            font-size: 1rem;
        }
        
        /* Sort Options */
        .sort-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px var(--shadow-color);
        }
        
        .sort-select {
            padding: 10px 20px;
            border: 2px solid var(--border-color);
            border-radius: 10px;
            background: white;
            color: var(--text-color);
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .sort-select:focus {
            outline: none;
            border-color: var(--secondary-color);
        }
        
        /* Pagination */
        .pagination-container {
            margin-top: 60px;
        }
        
        .pagination {
            justify-content: center;
        }
        
        .page-link {
            padding: 12px 20px;
            margin: 0 5px;
            border: 2px solid var(--border-color);
            border-radius: 10px;
            color: var(--text-color);
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .page-link:hover {
            background: var(--secondary-color);
            color: white;
            border-color: var(--secondary-color);
            transform: translateY(-2px);
        }
        
        .page-item.active .page-link {
            background: var(--gradient-primary);
            border-color: var(--secondary-color);
            color: white;
            box-shadow: 0 5px 15px rgba(41, 98, 255, 0.2);
        }
        
        /* No Results */
        .no-results {
            text-align: center;
            padding: 80px 20px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px var(--shadow-color);
        }
        
        .no-results-icon {
            font-size: 4rem;
            color: #ddd;
            margin-bottom: 20px;
        }
        
        /* Stats Banner */
        .stats-banner {
            background: var(--gradient-primary);
            color: white;
            padding: 40px 0;
            border-radius: 20px;
            margin-top: 60px;
            box-shadow: 0 15px 40px rgba(26, 35, 126, 0.2);
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .stat-label {
            font-size: 1rem;
            opacity: 0.9;
        }
        
        /* Responsive Design */
        @media (max-width: 992px) {
            .hero-title {
                font-size: 2.8rem;
            }
            
            .course-card {
                margin-bottom: 30px;
            }
        }
        
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.2rem;
            }
            
            .hero-subtitle {
                font-size: 1rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .course-actions {
                grid-template-columns: 1fr;
            }
            
            .sort-options {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }
        
        @media (max-width: 576px) {
            .hero-title {
                font-size: 1.8rem;
            }
            
            .search-card {
                padding: 20px;
            }
            
            .filter-tags {
                justify-content: center;
            }
            
            .course-meta {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }
        }
        
        /* Animation Classes */
        .fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }
        
        .fade-in-down {
            animation: fadeInDown 0.6s ease-out;
        }
        
        .scale-in {
            animation: scaleIn 0.6s ease-out;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        /* Loading Animation */
        .loading {
            display: inline-block;
            width: 50px;
            height: 50px;
            border: 3px solid rgba(41, 98, 255, 0.3);
            border-radius: 50%;
            border-top-color: var(--secondary-color);
            animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Back to Top */
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: var(--gradient-primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s;
            z-index: 1000;
            box-shadow: 0 5px 20px rgba(41, 98, 255, 0.3);
        }
        
        .back-to-top.show {
            opacity: 1;
            visibility: visible;
        }
        
        .back-to-top:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(41, 98, 255, 0.4);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <?php include 'includes/navbar.php'; ?>

    <!-- Hero Section -->
    <section class="courses-hero">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center hero-content">
                    <h1 class="hero-title animate__animated animate__fadeInDown">
                        Discover Your Future
                    </h1>
                    <p class="hero-subtitle animate__animated animate__fadeInUp">
                        Explore 50+ undergraduate and postgraduate programs designed to shape tomorrow's leaders
                    </p>
                    
                    <!-- Search Form -->
                    <div class="search-container animate__animated animate__fadeInUp">
                        <div class="search-card">
                            <form method="GET" action="" class="search-box">
                                <div class="position-relative">
                                    <input type="text" name="search" class="search-input" 
                                           placeholder="Search courses by name, category, or code..." 
                                           value="<?php echo htmlspecialchars($search); ?>">
                                    <button type="submit" class="search-btn">
                                        <i class="fas fa-search me-2"></i>Search
                                    </button>
                                </div>
                                
                                <!-- Filter Tags -->
                                
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Courses Section -->
    <section class="courses-section">
        <div class="container">
            <div class="row">
                <!-- Sidebar -->
                <div class="col-lg-3 mb-5 mb-lg-0">
                    <!-- Categories -->
                    <div class="sidebar-card fade-in-left" data-aos="fade-right">
                        <h4 class="sidebar-title">Categories</h4>
                        <ul class="category-list">
                            <li class="category-item">
                                <a href="courses.php" class="category-link <?php echo empty($category) ? 'active' : ''; ?>">
                                    <span>All Categories</span>
                                    <span class="category-count"><?php echo $total_courses; ?></span>
                                </a>
                            </li>
                            <?php 
                            mysqli_data_seek($categories_result, 0);
                            while($cat = mysqli_fetch_assoc($categories_result)): 
                            ?>
                            <li class="category-item">
                                <a href="courses.php?category=<?php echo urlencode($cat['category']); ?>" 
                                   class="category-link <?php echo $category == $cat['category'] ? 'active' : ''; ?>">
                                    <span><?php echo $cat['category']; ?></span>
                                    <span class="category-count"><?php echo $cat['count']; ?></span>
                                </a>
                            </li>
                            <?php endwhile; ?>
                        </ul>
                    </div>
                    
                    <!-- Popular Courses -->
                    <div class="sidebar-card fade-in-left" data-aos="fade-right" data-aos-delay="100">
                        <h4 class="sidebar-title">Popular Courses</h4>
                        <?php while($popular = mysqli_fetch_assoc($popular_result)): ?>
                        <a href="course-details.php?id=<?php echo $popular['id']; ?>" class="popular-course">
                            <img src="<?php echo $popular['image_url'] ?: 'https://images.unsplash.com/photo-1517077304055-6e89abbf09b0?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80'; ?>" 
                                 alt="<?php echo $popular['title']; ?>" class="popular-course-img">
                            <div class="popular-course-info">
                                <h6><?php echo substr($popular['title'], 0, 30); ?>...</h6>
                                <div class="price">₹<?php echo number_format($popular['fee'], 0); ?>/yr</div>
                            </div>
                        </a>
                        <?php endwhile; ?>
                    </div>
                    
                    <!-- Quick Stats -->
                    <div class="sidebar-card fade-in-left" data-aos="fade-right" data-aos-delay="200">
                        <h4 class="sidebar-title">Quick Stats</h4>
                        <div class="text-center">
                            <div class="mb-4">
                                <div class="display-5 fw-bold text-primary"><?php echo $total_courses; ?>+</div>
                                <div class="text-muted">Courses Available</div>
                            </div>
                            <div class="mb-4">
                                <div class="display-5 fw-bold text-success">95%</div>
                                <div class="text-muted">Placement Rate</div>
                            </div>
                            <div>
                                <div class="display-5 fw-bold text-warning">50+</div>
                                <div class="text-muted">Expert Faculty</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Courses Grid -->
                <div class="col-lg-9">
                    <!-- Sort Options -->
                    <div class="sort-options fade-in-down" data-aos="fade-down">
                        <div>
                            <span class="fw-bold"><?php echo $total_courses; ?></span> courses found
                            <?php if(!empty($search)): ?>
                                <span class="text-muted">for "<?php echo htmlspecialchars($search); ?>"</span>
                            <?php endif; ?>
                            <?php if(!empty($category) && $category != 'all'): ?>
                                <span class="text-muted">in <?php echo $category; ?></span>
                            <?php endif; ?>
                        </div>
                        <div>
                            <select name="sort" class="sort-select" onchange="window.location.href='courses.php?sort='+this.value+'&search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>'">
                                <option value="newest" <?php echo $sort == 'newest' ? 'selected' : ''; ?>>Newest First</option>
                                
                                <option value="name" <?php echo $sort == 'name' ? 'selected' : ''; ?>>Name: A to Z</option>
                                <option value="seats" <?php echo $sort == 'seats' ? 'selected' : ''; ?>>Most Seats Available</option>
                            </select>
                        </div>
                    </div>
                    
                    <?php if(mysqli_num_rows($courses_result) > 0): ?>
                    <div class="row g-4">
                        <?php 
                        $delay = 0;
                        while($course = mysqli_fetch_assoc($courses_result)): 
                            $delay += 100;
                        ?>
                        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                            <div class="course-card">
                                <div class="course-image-container">
                                    <img src="<?php echo $course['image_url'] ?: 'https://images.unsplash.com/photo-1517077304055-6e89abbf09b0?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'; ?>" 
                                         alt="<?php echo $course['title']; ?>" class="course-image">
                                    <div class="course-overlay">
                                        <span class="course-category"><?php echo $course['category']; ?></span>
                                    </div>
                                </div>
                                <div class="course-body">
                                    <h5 class="course-title"><?php echo $course['title']; ?></h5>
                                    <p class="course-description">
                                        <?php echo substr($course['short_description'], 0, 90); ?>...
                                    </p>
                                    
                                    <!-- Seat Availability -->
                                    <div class="seat-indicator">
                                        <div class="seat-progress">
                                            <div class="seat-progress-bar <?php echo $course['seat_status']; ?>" 
                                                 style="width: <?php echo $course['seat_percentage']; ?>%"></div>
                                        </div>
                                        <span class="seat-text <?php echo $course['seat_status']; ?>">
                                            <?php 
                                            if($course['seat_status'] == 'available') echo 'Available';
                                            elseif($course['seat_status'] == 'limited') echo 'Limited';
                                            else echo 'Almost Full';
                                            ?>
                                        </span>
                                    </div>
                                    
                                    <div class="course-meta">
                                        <div class="course-price">₹<?php echo number_format($course['fee'], 0); ?>/yr</div>
                                        <div class="course-duration">
                                            <i class="fas fa-clock"></i> <?php echo $course['duration']; ?>
                                        </div>
                                    </div>
                                    
                                    <div class="course-actions">
                                        <a href="course-details.php?id=<?php echo $course['id']; ?>" class="btn-details">
                                            <i class="fas fa-info-circle"></i> Details
                                        </a>
                                        <?php if(isLoggedIn()): ?>
                                            <a href="apply.php?course_id=<?php echo $course['id']; ?>" class="btn-apply">
                                                <i class="fas fa-edit"></i> Apply Now
                                            </a>
                                        <?php else: ?>
                                            <a href="login.php?redirect=apply.php?course_id=<?php echo $course['id']; ?>" class="btn-apply">
                                                <i class="fas fa-sign-in-alt"></i> Login to Apply
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if($total_pages > 1): ?>
                    <div class="pagination-container" data-aos="fade-up">
                        <nav aria-label="Page navigation">
                            <ul class="pagination">
                                <?php if($page > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?php echo $page-1; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>&sort=<?php echo $sort; ?>">
                                        <i class="fas fa-chevron-left"></i> Previous
                                    </a>
                                </li>
                                <?php endif; ?>
                                
                                <?php 
                                $start = max(1, $page - 2);
                                $end = min($total_pages, $start + 4);
                                if($end - $start < 4) $start = max(1, $end - 4);
                                
                                for($i = $start; $i <= $end; $i++): 
                                ?>
                                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>&sort=<?php echo $sort; ?>">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                                <?php endfor; ?>
                                
                                <?php if($page < $total_pages): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?php echo $page+1; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>&sort=<?php echo $sort; ?>">
                                        Next <i class="fas fa-chevron-right"></i>
                                    </a>
                                </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                        <div class="text-center mt-3 text-muted">
                            Page <?php echo $page; ?> of <?php echo $total_pages; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php else: ?>
                    <!-- No Results -->
                    <div class="no-results" data-aos="fade-up">
                        <div class="no-results-icon">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <h3 class="mb-3">No Courses Found</h3>
                        <p class="text-muted mb-4">
                            <?php if(!empty($search)): ?>
                                No courses found for "<?php echo htmlspecialchars($search); ?>"
                            <?php else: ?>
                                No courses available at the moment. Please check back later.
                            <?php endif; ?>
                        </p>
                        <div class="d-flex flex-wrap justify-content-center gap-3">
                            <a href="courses.php" class="btn btn-primary">
                                <i class="fas fa-redo me-2"></i>Reset Filters
                            </a>
                            <a href="contact.php" class="btn btn-outline-primary">
                                <i class="fas fa-envelope me-2"></i>Contact Admissions
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Stats Banner -->
                    <div class="stats-banner" data-aos="fade-up">
                        <div class="row text-center">
                            <div class="col-md-3 col-6 mb-4">
                                <div class="stat-item">
                                    <div class="stat-number">5000+</div>
                                    <div class="stat-label">Students Enrolled</div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6 mb-4">
                                <div class="stat-item">
                                    <div class="stat-number">95%</div>
                                    <div class="stat-label">Placement Rate</div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="stat-item">
                                    <div class="stat-number">250+</div>
                                    <div class="stat-label">Expert Faculty</div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="stat-item">
                                    <div class="stat-number">35+</div>
                                    <div class="stat-label">Years Experience</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <!-- Back to Top Button -->
    <a href="#" class="back-to-top">
        <i class="fas fa-arrow-up"></i>
    </a>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.isotope/3.0.6/isotope.pkgd.min.js"></script>
    
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            offset: 100,
            once: true,
            easing: 'ease-out-cubic'
        });
        
        $(document).ready(function() {
            // Back to Top Button
            $(window).scroll(function() {
                if ($(this).scrollTop() > 300) {
                    $('.back-to-top').addClass('show');
                } else {
                    $('.back-to-top').removeClass('show');
                }
            });
            
            $('.back-to-top').click(function(e) {
                e.preventDefault();
                $('html, body').animate({scrollTop: 0}, 800);
                return false;
            });
            
            // Course Card Hover Effect
            $('.course-card').hover(
                function() {
                    $(this).find('.course-image').css('transform', 'scale(1.1)');
                },
                function() {
                    $(this).find('.course-image').css('transform', 'scale(1)');
                }
            );
            
            // Search Form Enhancement
            $('.search-input').on('focus', function() {
                $(this).parent().addClass('focused');
            }).on('blur', function() {
                $(this).parent().removeClass('focused');
            });
            
            // Filter Tags Active State
            $('.filter-tag').click(function() {
                $('.filter-tag').removeClass('active');
                $(this).addClass('active');
            });
            
            // Category Links Active State
            $('.category-link').click(function() {
                $('.category-link').removeClass('active');
                $(this).addClass('active');
            });
            
            // Sort Select Change
            $('.sort-select').change(function() {
                var url = new URL(window.location.href);
                url.searchParams.set('sort', $(this).val());
                window.location.href = url.toString();
            });
            
            // Loading Animation for AJAX (if needed)
            function showLoading() {
                $('.courses-grid').append('<div class="text-center py-5"><div class="loading"></div></div>');
            }
            
            // Course Card Animation on Scroll
            function animateOnScroll() {
                $('.course-card').each(function() {
                    var elementTop = $(this).offset().top;
                    var elementBottom = elementTop + $(this).outerHeight();
                    var viewportTop = $(window).scrollTop();
                    var viewportBottom = viewportTop + $(window).height();
                    
                    if (elementBottom > viewportTop && elementTop < viewportBottom) {
                        $(this).addClass('animated');
                    }
                });
            }
            
            // Initial animation check
            animateOnScroll();
            
            // Check animation on scroll
            $(window).scroll(function() {
                animateOnScroll();
            });
            
            // Apply Now Button Pulse Animation
            $('.btn-apply').hover(
                function() {
                    $(this).css('animation', 'pulse 1s infinite');
                },
                function() {
                    $(this).css('animation', 'none');
                }
            );
            
            // Add CSS for pulse animation
            $('head').append('<style>@keyframes pulse {0% {transform: scale(1);}50% {transform: scale(1.05);}100% {transform: scale(1);}}</style>');
            
            // Tooltip Initialization
            $('[data-bs-toggle="tooltip"]').tooltip();
            
            // Seat Progress Animation
            $('.seat-progress-bar').each(function() {
                var width = $(this).data('width') || $(this).css('width');
                $(this).css('width', '0');
                setTimeout(() => {
                    $(this).css('width', width);
                }, 300);
            });
            
            // Mobile Menu Enhancement
            if ($(window).width() < 992) {
                $('.sidebar-card').addClass('mb-4');
            }
            
            // Parallax Effect on Hero Section
            $(window).scroll(function() {
                var scrolled = $(window).scrollTop();
                $('.courses-hero').css('background-position', 'center ' + (scrolled * 0.5) + 'px');
            });
            
            // Filter Courses by Category (AJAX if needed)
            $('.filter-tag').click(function(e) {
                e.preventDefault();
                var category = $(this).data('category');
                var url = new URL(window.location.href);
                
                if (category === 'all') {
                    url.searchParams.delete('category');
                } else {
                    url.searchParams.set('category', category);
                }
                
                window.location.href = url.toString();
            });
            
            // Smooth Scrolling for Anchor Links
            $('a[href^="#"]').on('click', function(e) {
                if (this.hash !== "") {
                    e.preventDefault();
                    var hash = this.hash;
                    $('html, body').animate({
                        scrollTop: $(hash).offset().top - 80
                    }, 800);
                }
            });
            
            // Update Search Placeholder on Focus
            $('.search-input').focus(function() {
                $(this).attr('placeholder', 'Type course name, code, or keyword...');
            }).blur(function() {
                $(this).attr('placeholder', 'Search courses by name, category, or code...');
            });
            
            // Add Keyboard Shortcut for Search (Ctrl + K)
            $(document).keydown(function(e) {
                if ((e.ctrlKey || e.metaKey) && e.keyCode === 75) {
                    e.preventDefault();
                    $('.search-input').focus();
                }
            });
            
            // Show/Hide Filters on Mobile
            $('.filter-toggle').click(function() {
                $('.filter-tags').toggleClass('show');
            });
            
            // Initialize Isotope for filtering (if using AJAX filtering)
            if ($.fn.isotope) {
                var $grid = $('.courses-grid').isotope({
                    itemSelector: '.course-col',
                    layoutMode: 'fitRows'
                });
                
                // Filter items on button click
                $('.filter-tag').on('click', function() {
                    var filterValue = $(this).attr('data-filter');
                    $grid.isotope({ filter: filterValue });
                });
            }
        });
        
        // Add CSS for additional animations
        document.head.insertAdjacentHTML('beforeend', `
            <style>
                .fade-in-left {
                    animation: fadeInLeft 0.6s ease-out;
                }
                
                @keyframes fadeInLeft {
                    from {
                        opacity: 0;
                        transform: translateX(-30px);
                    }
                    to {
                        opacity: 1;
                        transform: translateX(0);
                    }
                }
                
                .course-card.animated {
                    animation: cardEntrance 0.6s ease-out;
                }
                
                @keyframes cardEntrance {
                    from {
                        opacity: 0;
                        transform: translateY(30px) scale(0.9);
                    }
                    to {
                        opacity: 1;
                        transform: translateY(0) scale(1);
                    }
                }
                
                /* Loading dots animation */
                .loading-dots {
                    display: inline-block;
                }
                
                .loading-dots span {
                    animation: dots 1.5s infinite;
                    display: inline-block;
                }
                
                .loading-dots span:nth-child(2) {
                    animation-delay: 0.2s;
                }
                
                .loading-dots span:nth-child(3) {
                    animation-delay: 0.4s;
                }
                
                @keyframes dots {
                    0%, 100% {
                        opacity: 0.2;
                    }
                    50% {
                        opacity: 1;
                    }
                }
            </style>
        `);
    </script>
</body>
</html>
<?php
// Close database connection
mysqli_close($conn);
?>
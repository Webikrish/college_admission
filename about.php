<?php
// about.php
require_once 'config.php';

// Fetch about page content from database if exists, otherwise use default
$about_query = "SELECT * FROM pages WHERE page_name = 'about'";
$about_result = mysqli_query($conn, $about_query);
// $about_data = mysqli_fetch_assoc($about_result);

// Fetch team members
$team_query = "SELECT * FROM team_members WHERE is_active = 1 ORDER BY display_order ASC";
$team_result = mysqli_query($conn, $team_query);

// Fetch milestones/achievements
$milestones_query = "SELECT * FROM achievements WHERE is_active = 1 ORDER BY year DESC";
$milestones_result = mysqli_query($conn, $milestones_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Krish College</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Open+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
        }
        
        body {
            font-family: 'Open Sans', sans-serif;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Montserrat', sans-serif;
        }
        
        .page-header {
            background: linear-gradient(rgba(44, 62, 80, 0.9), rgba(44, 62, 80, 0.9)), 
                        url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 120px 0 80px;
        }
        
        .breadcrumb {
            background: transparent;
        }
        
        .breadcrumb-item a {
            color: #bbb;
            text-decoration: none;
        }
        
        .breadcrumb-item.active {
            color: white;
        }
        
        .section-title {
            color: var(--primary-color);
            position: relative;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background: var(--secondary-color);
        }
        
        .section-title.center::after {
            left: 50%;
            transform: translateX(-50%);
        }
        
        .mission-vision {
            background: var(--light-color);
            border-radius: 15px;
            padding: 40px;
            height: 100%;
        }
        
        .mission-vision .icon {
            width: 70px;
            height: 70px;
            background: var(--secondary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            color: white;
            font-size: 1.5rem;
        }
        
        .team-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        
        .team-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }
        
        .team-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid var(--light-color);
            margin: -75px auto 20px;
        }
        
        .social-links a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: var(--light-color);
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            color: var(--dark-color);
            transition: all 0.3s;
            margin: 0 5px;
        }
        
        .social-links a:hover {
            background: var(--secondary-color);
            color: white;
            transform: translateY(-3px);
        }
        
        .timeline {
            position: relative;
            padding-left: 30px;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 3px;
            background: var(--secondary-color);
        }
        
        .timeline-item {
            position: relative;
            margin-bottom: 40px;
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -36px;
            top: 5px;
            width: 15px;
            height: 15px;
            border-radius: 50%;
            background: var(--secondary-color);
            border: 3px solid white;
        }
        
        .year-badge {
            background: var(--secondary-color);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            display: inline-block;
            margin-bottom: 10px;
        }
        
        .stats-box {
            text-align: center;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }
        
        .stats-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .stats-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--secondary-color);
            display: block;
        }
        
        .nav-link {
            color: var(--dark-color);
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .nav-link.active {
            color: var(--secondary-color);
            background: transparent;
        }
        
        .btn-primary {
            background: var(--secondary-color);
            border: none;
            padding: 10px 30px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }
        
        @media (max-width: 768px) {
            .page-header {
                padding: 100px 0 60px;
            }
            
            .team-img {
                width: 120px;
                height: 120px;
                margin: -60px auto 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation (Reuse from index.php or create separate header.php) -->

    
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h1 class="display-4 mb-3">About Krish College</h1>
                    <p class="lead mb-4">Shaping Future Leaders Since 1985</p>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">About Us</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>
    
    <!-- About Content -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center mb-5">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="section-title">Our Story</h2>
                    <?php if($about_data): ?>
                        <div class="about-content">
                            <?php echo $about_data['content']; ?>
                        </div>
                    <?php else: ?>
                        <p class="lead">Krish College was founded in 1985 with a vision to provide quality education that transforms lives and communities.</p>
                        <p>Over the past three decades, we have grown from a small institution to one of the leading educational centers in the region, recognized for our academic excellence, innovative teaching methods, and commitment to student success.</p>
                        <p>Our campus spans 50 acres of lush greenery, equipped with state-of-the-art facilities that create an ideal environment for learning and personal growth.</p>
                    <?php endif; ?>
                    <a href="#contact" class="btn btn-primary mt-3">Visit Our Campus</a>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1562774053-701939374585?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                         alt="Campus" class="img-fluid rounded shadow">
                </div>
            </div>
            
            <!-- Mission & Vision -->
            <div class="row mb-5">
                <div class="col-md-6 mb-4">
                    <div class="mission-vision">
                        <div class="icon">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <h3>Our Mission</h3>
                        <p>To provide a transformative educational experience that empowers students to become ethical leaders, innovative thinkers, and responsible global citizens.</p>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="mission-vision">
                        <div class="icon">
                            <i class="fas fa-eye"></i>
                        </div>
                        <h3>Our Vision</h3>
                        <p>To be recognized as a premier institution of higher learning that fosters intellectual growth, promotes research and innovation, and contributes to societal development.</p>
                    </div>
                </div>
            </div>
            
            <!-- Statistics -->
            <div class="row mb-5">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title center">By The Numbers</h2>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="stats-box">
                        <span class="stats-number">5000+</span>
                        <span class="stat-label">Students</span>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="stats-box">
                        <span class="stats-number">250+</span>
                        <span class="stat-label">Faculty</span>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="stats-box">
                        <span class="stats-number">50+</span>
                        <span class="stat-label">Programs</span>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="stats-box">
                        <span class="stats-number">95%</span>
                        <span class="stat-label">Placement Rate</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Timeline/Milestones -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title center">Our Journey</h2>
                </div>
                <div class="col-lg-8 mx-auto">
                    <div class="timeline">
                        <?php while($milestone = mysqli_fetch_assoc($milestones_result)): ?>
                        <div class="timeline-item">
                            <span class="year-badge"><?php echo $milestone['year']; ?></span>
                            <h4><?php echo $milestone['title']; ?></h4>
                            <p><?php echo $milestone['description']; ?></p>
                        </div>
                        <?php endwhile; ?>
                        
                        <!-- Default milestones if none in database -->
                        <?php if(mysqli_num_rows($milestones_result) == 0): ?>
                        <div class="timeline-item">
                            <span class="year-badge">1985</span>
                            <h4>College Founded</h4>
                            <p>Krish College was established with a vision to provide quality education</p>
                        </div>
                        <div class="timeline-item">
                            <span class="year-badge">1995</span>
                            <h4>University Affiliation</h4>
                            <p>Received university affiliation and expanded programs</p>
                        </div>
                        <div class="timeline-item">
                            <span class="year-badge">2005</span>
                            <h4>New Campus</h4>
                            <p>Moved to new 50-acre campus with modern facilities</p>
                        </div>
                        <div class="timeline-item">
                            <span class="year-badge">2015</span>
                            <h4>NAAC Accreditation</h4>
                            <p>Awarded 'A' Grade by NAAC for academic excellence</p>
                        </div>
                        <div class="timeline-item">
                            <span class="year-badge">2023</span>
                            <h4>International Collaboration</h4>
                            <p>Established partnerships with 20+ international universities</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Leadership Team -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title center">Leadership Team</h2>
                    <p class="lead">Meet the visionary leaders guiding our institution</p>
                </div>
            </div>
            <div class="row justify-content-center">
                <?php while($team = mysqli_fetch_assoc($team_result)): ?>
                <div class="col-md-4 mb-4">
                    <div class="team-card text-center p-4">
                        <img src="<?php echo $team['photo_url']; ?>" 
                             alt="<?php echo $team['name']; ?>" 
                             class="team-img">
                        <h4 class="mb-1"><?php echo $team['name']; ?></h4>
                        <p class="text-primary mb-2"><?php echo $team['position']; ?></p>
                        <p class="text-muted small"><?php echo $team['qualification']; ?></p>
                        <p><?php echo $team['description']; ?></p>
                        <div class="social-links">
                            <?php if($team['linkedin']): ?>
                                <a href="<?php echo $team['linkedin']; ?>"><i class="fab fa-linkedin-in"></i></a>
                            <?php endif; ?>
                            <?php if($team['twitter']): ?>
                                <a href="<?php echo $team['twitter']; ?>"><i class="fab fa-twitter"></i></a>
                            <?php endif; ?>
                            <?php if($team['email']): ?>
                                <a href="mailto:<?php echo $team['email']; ?>"><i class="fas fa-envelope"></i></a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
                
                <!-- Default team if none in database -->
                <?php if(mysqli_num_rows($team_result) == 0): ?>
                <div class="col-md-4 mb-4">
                    <div class="team-card text-center p-4">
                        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" 
                             alt="Dr. Rajesh Kumar" 
                             class="team-img">
                        <h4 class="mb-1">Dr. Rajesh Kumar</h4>
                        <p class="text-primary mb-2">Principal</p>
                        <p class="text-muted small">PhD in Computer Science, IIT Delhi</p>
                        <p>25+ years of academic experience with research in AI and Machine Learning</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="mailto:principal@krishcollege.edu"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="team-card text-center p-4">
                        <img src="https://images.unsplash.com/photo-1582750433449-648ed127bb54?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" 
                             alt="Prof. Meera Sharma" 
                             class="team-img">
                        <h4 class="mb-1">Prof. Meera Sharma</h4>
                        <p class="text-primary mb-2">Vice Principal</p>
                        <p class="text-muted small">M.Tech, PhD in Electronics</p>
                        <p>Specialized in curriculum development and academic administration</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="mailto:viceprincipal@krishcollege.edu"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="team-card text-center p-4">
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" 
                             alt="Dr. Arvind Patel" 
                             class="team-img">
                        <h4 class="mb-1">Dr. Arvind Patel</h4>
                        <p class="text-primary mb-2">Dean of Academics</p>
                        <p class="text-muted small">PhD in Mathematics, Cambridge University</p>
                        <p>Expert in educational research and quality assurance processes</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="mailto:dean@krishcollege.edu"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <?php include_once 'footer.php'; ?>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Smooth scrolling for anchor links
            $('a[href^="#"]').on('click', function(e) {
                if (this.hash !== "") {
                    e.preventDefault();
                    const hash = this.hash;
                    $('html, body').animate({
                        scrollTop: $(hash).offset().top - 80
                    }, 800);
                }
            });
        });
    </script>
</body>
</html>

<?php
mysqli_close($conn);
?>
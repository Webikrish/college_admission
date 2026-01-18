<?php
// navbar.php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top" id="mainNavbar">
    <div class="container">
        <!-- Logo/Brand -->
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <div class="logo-icon me-2">
                <i class="fas fa-graduation-cap text-primary"></i>
            </div>
            <div>
                <span class="fw-bold fs-4 text-primary">KRISH</span>
                <span class="fw-bold fs-4 text-secondary">COLLEGE</span>
                <small class="d-block text-muted fw-normal" style="font-size: 0.7rem; line-height: 1;">Excellence in Education</small>
            </div>
        </a>
        
        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Main Navigation -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'index.php' ? 'active' : ''; ?>" href="index.php">
                        <i class="fas fa-home me-1"></i> Home
                        <?php if($current_page == 'index.php'): ?>
                            <span class="nav-indicator"></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'courses.php' ? 'active' : ''; ?>" href="courses.php">
                        <i class="fas fa-home me-1"></i> Courses
                        <?php if($current_page == 'courses.php'): ?>
                            <span class="nav-indicator"></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'about.php' ? 'active' : ''; ?>" href="about.php">
                        <i class="fas fa-home me-1"></i> About Us
                        <?php if($current_page == 'about.php'): ?>
                            <span class="nav-indicator"></span>
                        <?php endif; ?>
                    </a>
                </li>
                
            
                   
                

                
                
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'contact.php' ? 'active' : ''; ?>" href="contact.php">
                        <i class="fas fa-envelope me-1"></i> Contact
                        <?php if($current_page == 'contact.php'): ?>
                            <span class="nav-indicator"></span>
                        <?php endif; ?>
                    </a>
                </li>
                
                <?php if(isLoggedIn() && isAdmin()): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-danger" href="#" id="adminDropdown" role="button" 
                       data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-cog me-1"></i> Admin
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="adminDropdown">
                        <li><a class="dropdown-item" href="admin/dashboard.php">
                            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                        </a></li>
                        <li><a class="dropdown-item" href="admin/applications.php">
                            <i class="fas fa-file-alt me-2"></i> Applications
                        </a></li>
                        <li><a class="dropdown-item" href="admin/courses.php">
                            <i class="fas fa-book me-2"></i> Manage Courses
                        </a></li>
                        <li><a class="dropdown-item" href="admin/users.php">
                            <i class="fas fa-users me-2"></i> Manage Users
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="admin/settings.php">
                            <i class="fas fa-sliders-h me-2"></i> Settings
                        </a></li>
                    </ul>
                </li>
                <?php endif; ?>
            </ul>
            
            <!-- User Actions -->
            <div class="d-flex align-items-center gap-2">
                <!-- Quick Actions -->
                <div class="dropdown me-2">
                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" 
                            data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-bolt me-1"></i> Quick Actions
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="apply.php">
                            <i class="fas fa-paper-plane me-2 text-primary"></i> Apply Now
                        </a></li>
                        <li><a class="dropdown-item" href="check_status.php">
                            <i class="fas fa-search me-2 text-primary"></i> Check Application Status
                        </a></li>
                        
                    </ul>
                </div>
                
                <!-- User Profile -->
                <?php if(isLoggedIn()): ?>
                    <div class="dropdown">
                        <button class="btn btn-primary dropdown-toggle d-flex align-items-center" type="button" 
                                data-bs-toggle="dropdown" aria-expanded="false">
                            <?php 
                            $user_initials = strtoupper(substr($_SESSION['full_name'], 0, 1));
                            if(isset($_SESSION['user_id']) && $_SESSION['user_id'] <= 3):
                            ?>
                                <div class="avatar me-2"><?php echo $user_initials; ?></div>
                            <?php else: ?>
                                <i class="fas fa-user-circle me-2"></i>
                            <?php endif; ?>
                            <span class="d-none d-md-inline"><?php echo $_SESSION['full_name']; ?></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li class="dropdown-header">
                                <div class="d-flex align-items-center">
                                    <?php if(isset($_SESSION['user_id']) && $_SESSION['user_id'] <= 3): ?>
                                        <div class="avatar me-2"><?php echo $user_initials; ?></div>
                                    <?php else: ?>
                                        <i class="fas fa-user-circle fa-2x me-2 text-muted"></i>
                                    <?php endif; ?>
                                    <div>
                                        <h6 class="mb-0"><?php echo $_SESSION['full_name']; ?></h6>
                                        <small class="text-muted"><?php echo $_SESSION['email']; ?></small>
                                    </div>
                                </div>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                           
                            <li><a class="dropdown-item" href="my-applications.php">
                                <i class="fas fa-file-alt me-2"></i>My Applications
                                <?php 
                                $app_count = 0;
                                if(isset($_SESSION['user_id'])) {
                                    $count_query = "SELECT COUNT(*) as count FROM applications WHERE user_id = " . $_SESSION['user_id'];
                                    $count_result = mysqli_query($conn, $count_query);
                                    if($count_result) {
                                        $count_data = mysqli_fetch_assoc($count_result);
                                        $app_count = $count_data['count'];
                                    }
                                }
                                if($app_count > 0): ?>
                                    <span class="badge bg-primary rounded-pill float-end"><?php echo $app_count; ?></span>
                                <?php endif; ?>
                            </a></li>
                           
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">
                                <i class="fas fa-sign-out-alt me-2 text-danger"></i>Logout
                            </a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <div class="d-flex gap-2">
                        <a href="login.php" class="btn btn-outline-primary d-flex align-items-center">
                            <i class="fas fa-sign-in-alt me-1 d-none d-md-inline"></i>
                            <span>Login</span>
                        </a>
                        <a href="register.php" class="btn btn-primary d-flex align-items-center">
                            <i class="fas fa-user-plus me-1 d-none d-md-inline"></i>
                            <span>Register</span>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- Announcement Bar -->
<div class="announcement-bar bg-primary text-white py-2">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <marquee behavior="scroll" direction="left" scrollamount="3" onmouseover="this.stop();" onmouseout="this.start();">
                    <i class="fas fa-bullhorn me-2"></i>
                    Admissions Open for 2024-25 Batch! 
                    <span class="mx-3">•</span> 
                    Last date to apply: March 31, 2024 
                    <span class="mx-3">•</span> 
                    Scholarship applications now open 
                    <span class="mx-3">•</span> 
                    Virtual campus tour available
                </marquee>
            </div>
            <div class="col-md-4 text-end">
                <small>
                    <i class="fas fa-phone-alt me-1"></i> Call: +91 98765 43210
                    <span class="mx-2">|</span>
                    <i class="fas fa-envelope me-1"></i> admissions@krishcollege.edu
                </small>
            </div>
        </div>
    </div>
</div>
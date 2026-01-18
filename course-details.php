<?php
require_once 'config.php';

if (!isset($_GET['id'])) {
    header('Location: courses.php');
    exit();
}

$course_id = (int)$_GET['id'];

// Get course details
$course_query = "SELECT *, 
                (seats_available/seats*100) as seat_percentage,
                CASE 
                    WHEN seats_available/seats*100 > 50 THEN 'available'
                    WHEN seats_available/seats*100 > 10 THEN 'limited'
                    ELSE 'full'
                END as seat_status
                FROM courses WHERE id = $course_id";
$course_result = mysqli_query($conn, $course_query);
$course = mysqli_fetch_assoc($course_result);

if (!$course) {
    header('Location: courses.php');
    exit();
}

// Get course faculty
$faculty_query = "SELECT f.* FROM faculty f
                  JOIN course_faculty cf ON f.id = cf.faculty_id
                  WHERE cf.course_id = $course_id AND f.is_active = 1
                  LIMIT 3";
$faculty_result = mysqli_query($conn, $faculty_query);

// Get course modules
$modules_query = "SELECT * FROM course_modules WHERE course_id = $course_id ORDER BY semester";
$modules_result = mysqli_query($conn, $modules_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($course['title']); ?> - Krish College</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="courses.php">Courses</a></li>
                        <li class="breadcrumb-item active"><?php echo substr($course['title'], 0, 30); ?>...</li>
                    </ol>
                </nav>
                
                <h1 class="display-5 fw-bold mb-3"><?php echo htmlspecialchars($course['title']); ?></h1>
                
                <div class="d-flex flex-wrap gap-3 mb-4">
                    <span class="badge bg-primary fs-6">
                        <i class="fas fa-graduation-cap me-1"></i> <?php echo $course['category']; ?>
                    </span>
                    <span class="badge bg-success fs-6">
                        <i class="fas fa-clock me-1"></i> <?php echo $course['duration']; ?>
                    </span>
                    <span class="badge bg-info fs-6">
                        <i class="fas fa-rupee-sign me-1"></i> ₹<?php echo number_format($course['fee'], 0); ?>/year
                    </span>
                </div>
                
                <div class="mb-4">
                    <h4 class="mb-3">About This Course</h4>
                    <p class="lead"><?php echo htmlspecialchars($course['short_description']); ?></p>
                    <p><?php echo nl2br(htmlspecialchars($course['description'])); ?></p>
                </div>
                
                <!-- Course Modules -->
                <?php if(mysqli_num_rows($modules_result) > 0): ?>
                <div class="mb-5">
                    <h4 class="mb-3">Course Structure</h4>
                    <div class="accordion" id="modulesAccordion">
                        <?php 
                        $semester_count = [];
                        while($module = mysqli_fetch_assoc($modules_result)): 
                            $semester = $module['semester'];
                            if(!isset($semester_count[$semester])) $semester_count[$semester] = 0;
                            $semester_count[$semester]++;
                        ?>
                        <?php endwhile; 
                        
                        mysqli_data_seek($modules_result, 0);
                        foreach($semester_count as $sem => $count): ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#semester<?php echo $sem; ?>">
                                    Semester <?php echo $sem; ?> (<?php echo $count; ?> Modules)
                                </button>
                            </h2>
                            <div id="semester<?php echo $sem; ?>" class="accordion-collapse collapse" data-bs-parent="#modulesAccordion">
                                <div class="accordion-body">
                                    <ul class="list-group">
                                        <?php while($module = mysqli_fetch_assoc($modules_result)): 
                                            if($module['semester'] == $sem): ?>
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                <div>
                                                    <h6 class="mb-1"><?php echo htmlspecialchars($module['module_name']); ?></h6>
                                                    <small class="text-muted"><?php echo htmlspecialchars($module['module_description']); ?></small>
                                                </div>
                                                <span class="badge bg-primary rounded-pill"><?php echo $module['credits']; ?> Credits</span>
                                            </li>
                                            <?php endif; ?>
                                        <?php endwhile; 
                                        mysqli_data_seek($modules_result, 0); ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Course Information</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Course Code:</span>
                                <span class="fw-bold"><?php echo $course['course_code']; ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Duration:</span>
                                <span class="fw-bold"><?php echo $course['duration']; ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Annual Fee:</span>
                                <span class="fw-bold">₹<?php echo number_format($course['fee'], 0); ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Total Seats:</span>
                                <span class="fw-bold"><?php echo $course['seats']; ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Seats Available:</span>
                                <span class="fw-bold <?php echo $course['seat_status'] == 'available' ? 'text-success' : ($course['seat_status'] == 'limited' ? 'text-warning' : 'text-danger'); ?>">
                                    <?php echo $course['seats_available']; ?>
                                </span>
                            </li>
                            <li class="list-group-item">
                                <div class="progress" style="height: 10px;">
                                    <div class="progress-bar bg-<?php echo $course['seat_status'] == 'available' ? 'success' : ($course['seat_status'] == 'limited' ? 'warning' : 'danger'); ?>" 
                                         style="width: <?php echo $course['seat_percentage']; ?>%"></div>
                                </div>
                                <small class="text-muted mt-2 d-block">
                                    <?php echo number_format($course['seat_percentage'], 1); ?>% seats filled
                                </small>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <!-- Apply Button -->
                <div class="card mb-4">
                    <div class="card-body text-center">
                        <?php if(isLoggedIn()): 
                            // Check if already applied
                            $check_query = "SELECT id FROM applications WHERE user_id = " . $_SESSION['user_id'] . " AND course_id = $course_id";
                            $check_result = mysqli_query($conn, $check_query);
                            if(mysqli_num_rows($check_result) > 0): ?>
                                <a href="my-applications.php" class="btn btn-success w-100">
                                    <i class="fas fa-check me-2"></i>Already Applied
                                </a>
                                <small class="text-muted mt-2 d-block">View your application status</small>
                            <?php else: ?>
                                <a href="apply.php?course_id=<?php echo $course_id; ?>" class="btn btn-primary btn-lg w-100 mb-2">
                                    <i class="fas fa-edit me-2"></i>Apply Now
                                </a>
                                <small class="text-muted">No application fee required</small>
                            <?php endif; ?>
                        <?php else: ?>
                            <a href="login.php?redirect=apply.php?course_id=<?php echo $course_id; ?>" class="btn btn-primary btn-lg w-100 mb-2">
                                <i class="fas fa-sign-in-alt me-2"></i>Login to Apply
                            </a>
                            <small class="text-muted">Already have an account? Login to apply</small>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Faculty -->
                <?php if(mysqli_num_rows($faculty_result) > 0): ?>
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-chalkboard-teacher me-2"></i>Course Faculty</h5>
                    </div>
                    <div class="card-body">
                        <?php while($faculty = mysqli_fetch_assoc($faculty_result)): ?>
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0">
                                    <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                        <i class="fas fa-user text-white"></i>
                                    </div>
                                </div>
                               <div class="flex-grow-1 ms-3">
    <h6 class="mb-0"><?php echo htmlspecialchars($faculty['name']); ?></h6>

    <small class="text-muted d-block">
        <?php echo htmlspecialchars($faculty['designation']); ?>
    </small>

    <small class="text-muted d-block">
        <?php echo htmlspecialchars($faculty['specialization']); ?>
    </small>

    <?php if (!empty($faculty['email'])): ?>
        <small class="d-block">
            <i class="fas fa-envelope text-primary me-1"></i>
            <a href="mailto:<?php echo $faculty['email']; ?>">
                <?php echo htmlspecialchars($faculty['email']); ?>
            </a>
        </small>
    <?php endif; ?>

    <?php if (!empty($faculty['phone'])): ?>
        <small class="d-block">
            <i class="fas fa-phone text-success me-1"></i>
            <a href="tel:<?php echo $faculty['phone']; ?>">
                <?php echo htmlspecialchars($faculty['phone']); ?>
            </a>
        </small>
    <?php endif; ?>
</div>

                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>
<?php mysqli_close($conn); ?>
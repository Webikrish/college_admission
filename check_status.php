<?php
// check_status.php
require_once 'config.php';

// Check if form is submitted
$application_no = '';
$email = '';
$application_details = null;
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $application_no = sanitize_input($_POST['application_no']);
    $email = sanitize_input($_POST['email']);
    
    // Validate inputs
    if (empty($application_no) || empty($email)) {
        $error = 'Please enter both Application Number and Email Address.';
    } else {
        // Query database for application
        $query = "SELECT a.*, c.title as course_name, c.duration as course_duration, 
                  c.fee as course_fee
                  FROM applications a
                  JOIN courses c ON a.course_id = c.id
                  WHERE a.application_no = '$application_no' AND a.email = '$email'";
        
        $result = mysqli_query($conn, $query);
        
        if (mysqli_num_rows($result) == 1) {
            $application_details = mysqli_fetch_assoc($result);
            $success = 'Application found successfully.';
        } else {
            $error = 'No application found with the provided details.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check Application Status - Krish College</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .header-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 0 40px;
            margin-bottom: 40px;
        }
        
        .search-form {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 40px;
        }
        
        .status-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .status-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .status-pending {
            background-color: #ff9800;
            color: white;
        }
        
        .status-under_review {
            background-color: #2196f3;
            color: white;
        }
        
        .status-shortlisted {
            background-color: #4caf50;
            color: white;
        }
        
        .status-accepted {
            background-color: #8bc34a;
            color: white;
        }
        
        .status-rejected {
            background-color: #f44336;
            color: white;
        }
        
        .status-waiting_list {
            background-color: #ffc107;
            color: white;
        }
        
        .info-section {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 4px solid #667eea;
        }
        
        .info-label {
            font-weight: 600;
            color: #667eea;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 1rem;
            color: #333;
            margin-bottom: 15px;
        }
        
        .progress-section {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .progress-step {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 8px;
            background: #f8f9fa;
        }
        
        .step-number {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 15px;
            flex-shrink: 0;
        }
        
        .step-active {
            background: #667eea;
            color: white;
        }
        
        .step-completed {
            background: #4caf50;
            color: white;
        }
        
        .footer {
            background: #333;
            color: white;
            padding: 30px 0;
            margin-top: 50px;
        }
        
        .print-section {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        
        @media (max-width: 768px) {
            .header-section {
                padding: 40px 0 30px;
            }
            
            .search-form {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header-section">
        <div class="container">
            <div class="row">
                <div class="col-md-8 mx-auto text-center">
                    <h1 class="mb-3">Check Application Status</h1>
                    <p class="lead mb-0">Track your admission application progress</p>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <!-- Messages -->
                <?php if($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if($success): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Search Form -->
                <div class="search-form">
                    <h3 class="mb-4"><i class="fas fa-search me-2"></i>Search Application</h3>
                    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Application Number</label>
                                <input type="text" class="form-control" name="application_no" 
                                       value="<?php echo $application_no; ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control" name="email" 
                                       value="<?php echo $email; ?>" required>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-search me-2"></i>Check Status
                                </button>
                            </div>
                        </div>
                    </form>
                    
                    <div class="mt-4">
                        <div class="alert alert-info">
                            <h6><i class="fas fa-info-circle me-2"></i>Need Help?</h6>
                            <p class="mb-0">If you've forgotten your application number, please contact admissions office.</p>
                        </div>
                    </div>
                </div>

                <!-- Application Details -->
                <?php if($application_details): ?>
                    <!-- Status Card -->
                    <div class="status-card">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="mb-1">Application Status</h4>
                                <p class="text-muted mb-0">Submitted on <?php echo date('F d, Y', strtotime($application_details['submitted_at'])); ?></p>
                            </div>
                            <div>
                                <span class="status-badge status-<?php echo $application_details['application_status']; ?>">
                                    <?php echo ucwords(str_replace('_', ' ', $application_details['application_status'])); ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-section">
                                    <h5 class="mb-3"><i class="fas fa-user me-2"></i>Personal Details</h5>
                                    <div>
                                        <div class="info-label">Application Number</div>
                                        <div class="info-value"><?php echo $application_details['application_no']; ?></div>
                                        
                                        <div class="info-label">Full Name</div>
                                        <div class="info-value"><?php echo $application_details['full_name']; ?></div>
                                        
                                        <div class="info-label">Email</div>
                                        <div class="info-value"><?php echo $application_details['email']; ?></div>
                                        
                                        <div class="info-label">Phone</div>
                                        <div class="info-value"><?php echo $application_details['phone']; ?></div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="info-section">
                                    <h5 class="mb-3"><i class="fas fa-graduation-cap me-2"></i>Course Details</h5>
                                    <div>
                                        <div class="info-label">Applied Course</div>
                                        <div class="info-value"><?php echo $application_details['course_name']; ?></div>
                                        
                                        <div class="info-label">Course Duration</div>
                                        <div class="info-value"><?php echo $application_details['course_duration']; ?></div>
                                        
                                        <div class="info-label">Course Fee</div>
                                        <div class="info-value">₹<?php echo number_format($application_details['course_fee'], 2); ?></div>
                                        
                                        <div class="info-label">Qualification</div>
                                        <div class="info-value"><?php echo $application_details['qualification']; ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Progress Steps -->
                        <div class="progress-section mt-4">
                            <h5 class="mb-3"><i class="fas fa-tasks me-2"></i>Application Progress</h5>
                            
                            <div class="progress-step">
                                <div class="step-number step-completed">1</div>
                                <div>
                                    <div class="fw-bold">Application Submitted</div>
                                    <small class="text-muted">Completed on <?php echo date('M d, Y', strtotime($application_details['submitted_at'])); ?></small>
                                </div>
                            </div>
                            
                            <?php 
                            $steps = [
                                'pending' => 2,
                                'under_review' => 2,
                                'shortlisted' => 3,
                                'waiting_list' => 4,
                                'accepted' => 4,
                                'rejected' => 4
                            ];
                            
                            $step_names = [
                                2 => 'Document Review',
                                3 => 'Shortlisting Process',
                                4 => 'Final Decision'
                            ];
                            
                            $current_step = $steps[$application_details['application_status']];
                            ?>
                            
                            <?php for($i = 2; $i <= 4; $i++): ?>
                                <div class="progress-step">
                                    <div class="step-number <?php echo $i < $current_step ? 'step-completed' : ($i == $current_step ? 'step-active' : ''); ?>">
                                        <?php echo $i; ?>
                                    </div>
                                    <div>
                                        <div class="fw-bold"><?php echo $step_names[$i]; ?></div>
                                        <small class="text-muted">
                                            <?php if($i < $current_step): ?>
                                                <i class="fas fa-check text-success me-1"></i>Completed
                                            <?php elseif($i == $current_step): ?>
                                                <i class="fas fa-spinner text-primary me-1"></i>In Progress
                                            <?php else: ?>
                                                <i class="far fa-clock text-muted me-1"></i>Pending
                                            <?php endif; ?>
                                        </small>
                                    </div>
                                </div>
                            <?php endfor; ?>
                        </div>
                        
                        <!-- Fee Status -->
                       
                            
                            <?php if($application_details['application_fee_status'] == 'pending' && $application_details['application_fee_amount'] > 0): ?>
                                <div class="mt-3">
                                    <a href="pay_fee.php?app_id=<?php echo $application_details['id']; ?>" class="btn btn-primary">
                                        <i class="fas fa-credit-card me-2"></i>Pay Application Fee
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <?php if(!empty($application_details['remarks'])): ?>
                            <div class="info-section mt-4">
                                <h5 class="mb-3"><i class="fas fa-comment me-2"></i>Remarks</h5>
                                <p class="mb-0"><?php echo nl2br($application_details['remarks']); ?></p>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Print Section -->
                        <div class="print-section">
                            <button onclick="window.print()" class="btn btn-outline-primary me-2">
                                <i class="fas fa-print me-2"></i>Print Application
                            </button>
                            
                            <a href="contact.php" class="btn btn-outline-secondary">
                                <i class="fas fa-question-circle me-2"></i>Contact Support
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- FAQ Section -->
                <div class="status-card mt-4">
                    <h5 class="mb-3"><i class="fas fa-question-circle me-2"></i>Frequently Asked Questions</h5>
                    
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    How long does the review process take?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    The initial review typically takes 3-5 working days. Complete processing may take 2-3 weeks.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    Can I update my application?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Minor corrections can be made by contacting our admissions team. Major changes may require a new application.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    What if my application is rejected?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    You can contact our admissions office for feedback or consider applying for other courses.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>Krish College</h5>
                    <p>Providing quality education since 1995.</p>
                </div>
                <div class="col-md-4">
                    <h5>Contact</h5>
                    <p class="mb-1"><i class="fas fa-map-marker-alt me-2"></i>Chennai, Tamil Nadu</p>
                    <p class="mb-1"><i class="fas fa-phone me-2"></i>+91 98765 43210</p>
                    <p class="mb-0"><i class="fas fa-envelope me-2"></i>info@krishcollege.edu</p>
                </div>
                <div class="col-md-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-light">Home</a></li>
                        <li><a href="courses.php" class="text-light">Courses</a></li>
                        <li><a href="apply.php" class="text-light">Apply Now</a></li>
                        <li><a href="gallery.php" class="text-light">Gallery</a></li>
                    </ul>
                </div>
            </div>
            <hr class="bg-light">
            <div class="text-center">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> Krish College. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Auto-fill form from URL parameters
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const appNo = urlParams.get('app_no');
            const email = urlParams.get('email');
            
            if(appNo && email) {
                const form = document.querySelector('form');
                form.querySelector('[name="application_no"]').value = appNo;
                form.querySelector('[name="email"]').value = email;
                form.submit();
            }
        });
    </script>
</body>
</html>
<?php
require_once 'config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
    header('Location: login.php');
    exit();
}

// Check if course_id is provided
if (!isset($_GET['course_id']) || empty($_GET['course_id'])) {
    $_SESSION['error'] = "Please select a course to apply.";
    header('Location: courses.php');
    exit();
}

$course_id = (int)$_GET['course_id'];
$user_id = $_SESSION['user_id'];

// Get course details
$course_query = "SELECT * FROM courses WHERE id = $course_id AND is_active = 1";
$course_result = mysqli_query($conn, $course_query);
$course = mysqli_fetch_assoc($course_result);

if (!$course) {
    $_SESSION['error'] = "Course not found or not available.";
    header('Location: courses.php');
    exit();
}

// Check if seats are available
if ($course['seats_available'] <= 0) {
    $_SESSION['error'] = "Sorry, no seats available for this course.";
    header('Location: courses.php');
    exit();
}

// Check if user already applied for this course
$check_query = "SELECT id FROM applications WHERE user_id = $user_id AND course_id = $course_id";
$check_result = mysqli_query($conn, $check_query);
if (mysqli_num_rows($check_result) > 0) {
    $_SESSION['error'] = "You have already applied for this course.";
    header('Location: my-applications.php');
    exit();
}

// Get user details
$user_query = "SELECT * FROM users WHERE id = $user_id";
$user_result = mysqli_query($conn, $user_query);
$user = mysqli_fetch_assoc($user_result);

// Document upload validation
$allowed_types = ['pdf', 'jpg', 'jpeg', 'png'];
$upload_dir = 'uploads/documents/';

if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

function uploadDocument($file, $type, $application_no, $allowed_types, $upload_dir) {

    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        throw new Exception("$type document is required");
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception("Error uploading $type");
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed_types)) {
        throw new Exception("$type must be PDF, JPG, or PNG");
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        throw new Exception("$type file size must be under 2MB");
    }

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $filename = $type . '_' . $application_no . '.' . $ext;
    $path = $upload_dir . $filename;

    if (!move_uploaded_file($file['tmp_name'], $path)) {
        throw new Exception("Failed to save $type file");
    }

    return $path;
}



// Process form submission
$errors = [];
$success = false;
$application_id = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate and sanitize input
    $full_name = sanitize_input($_POST['full_name']);
    $email = sanitize_input($_POST['email']);
    $phone = sanitize_input($_POST['phone']);
    $dob = sanitize_input($_POST['dob']);
    $gender = sanitize_input($_POST['gender']);
    $father_name = sanitize_input($_POST['father_name']);
    $mother_name = sanitize_input($_POST['mother_name']);
    $address = sanitize_input($_POST['address']);
    $city = sanitize_input($_POST['city']);
    $state = sanitize_input($_POST['state']);
    $pincode = sanitize_input($_POST['pincode']);
    $qualification = sanitize_input($_POST['qualification']);
    $marks_obtained = (float)$_POST['marks_obtained'];
    $board_university = sanitize_input($_POST['board_university']);
    $year_of_passing = sanitize_input($_POST['year_of_passing']);
    
    // Validation
    if (empty($full_name)) $errors[] = "Full name is required";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required";
    if (empty($phone) || strlen($phone) < 10) $errors[] = "Valid phone number is required";
    if (empty($dob)) $errors[] = "Date of birth is required";
    if (empty($address)) $errors[] = "Address is required";
    if (empty($qualification)) $errors[] = "Qualification is required";
    if (empty($marks_obtained) || $marks_obtained < 0 || $marks_obtained > 100) $errors[] = "Valid marks are required";
    if (empty($board_university)) $errors[] = "Board/University is required";
    if (empty($year_of_passing) || $year_of_passing < 1900 || $year_of_passing > date('Y')) $errors[] = "Valid year of passing is required";
    
    // Calculate age from DOB
    $birthDate = new DateTime($dob);
    $today = new DateTime();
    $age = $birthDate->diff($today)->y;
    
    if ($age < 16 || $age > 60) {
        $errors[] = "Age must be between 16 and 60 years";
    }
    
    // If no errors, insert application
    if (empty($errors)) {
        // Generate application number
        $application_no = generateApplicationNo();
        
        // Start transaction
        mysqli_begin_transaction($conn);
        
        try {
            // Insert application
            $insert_query = "INSERT INTO applications (
                user_id, course_id, application_no, full_name, email, phone, dob, gender,
                father_name, mother_name, address, city, state, pincode,
                qualification, marks_obtained, board_university, year_of_passing,
                application_status, application_fee_status, application_fee_amount
            ) VALUES (
                $user_id, $course_id, '$application_no', '$full_name', '$email', '$phone', '$dob', '$gender',
                '$father_name', '$mother_name', '$address', '$city', '$state', '$pincode',
                '$qualification', $marks_obtained, '$board_university', '$year_of_passing',
                'pending', 'pending', 0.00
            )";
            
            if (mysqli_query($conn, $insert_query)) {
                $application_id = mysqli_insert_id($conn);
                
                // Add to application history
                $history_query = "INSERT INTO application_history (application_id, status, remarks, changed_by) 
                                VALUES ($application_id, 'pending', 'Application submitted', $user_id)";
                mysqli_query($conn, $history_query);


                // Upload documents
$marksheet_path = uploadDocument(
    $_FILES['marksheet'],
    'marksheet',
    $application_no,
    $allowed_types,
    $upload_dir
);

$aadhar_path = uploadDocument(
    $_FILES['aadhar'],
    'aadhar',
    $application_no,
    $allowed_types,
    $upload_dir
);


// Save documents to DB
mysqli_query($conn, "
    INSERT INTO application_documents (application_id, document_type, file_path)
    VALUES 
    ($application_id, 'marksheet', '$marksheet_path'),
    ($application_id, 'aadhar', '$aadhar_path')
");

                
                // Update seats available
               
                
                // Commit transaction
                mysqli_commit($conn);
                
                $success = true;
                
                // Store application ID in session for receipt
                $_SESSION['last_application_id'] = $application_id;
                
            } else {
                throw new Exception("Failed to submit application: " . mysqli_error($conn));
            }
            
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $errors[] = $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for <?php echo htmlspecialchars($course['title']); ?> - Krish College</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #1a237e;
            --secondary-color: #2962ff;
            --accent-color: #ff6b6b;
            --success-color: #00c853;
            --warning-color: #ff9800;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
        }
        
        .apply-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .apply-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 40px 0;
            border-radius: 0 0 20px 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .course-info-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            margin-bottom: 30px;
            border-left: 5px solid var(--secondary-color);
        }
        
        .form-container {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
            margin-bottom: 50px;
        }
        
        .form-section {
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .section-title {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 25px;
            padding-bottom: 10px;
            border-bottom: 3px solid var(--secondary-color);
            display: inline-block;
        }
        
        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }
        
        .form-control, .form-select {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 12px 15px;
            transition: all 0.3s;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(41, 98, 255, 0.1);
        }
        
        .required::after {
            content: " *";
            color: var(--accent-color);
        }
        
        .btn-submit {
            background: linear-gradient(135deg, var(--secondary-color) 0%, var(--primary-color) 100%);
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s;
            display: block;
            margin: 40px auto 0;
        }
        
        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(41, 98, 255, 0.3);
        }
        
        .error-message {
            color: var(--accent-color);
            font-size: 0.9rem;
            margin-top: 5px;
            display: none;
        }
        
        .success-container {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
        }
        
        .success-icon {
            font-size: 5rem;
            color: var(--success-color);
            margin-bottom: 20px;
        }
        
        .application-details {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-top: 30px;
        }
        
        @media (max-width: 768px) {
            .form-container {
                padding: 20px;
            }
            
            .apply-header {
                padding: 30px 0;
            }
        }
    </style>
    
    <!-- JavaScript for validation -->
    <script>
        function validateForm() {
            let isValid = true;
            const requiredFields = document.querySelectorAll('[required]');
            
            requiredFields.forEach(field => {
                const errorElement = document.getElementById(`${field.id}-error`);
                if (!field.value.trim()) {
                    errorElement.textContent = 'This field is required';
                    errorElement.style.display = 'block';
                    field.classList.add('is-invalid');
                    isValid = false;
                } else {
                    errorElement.style.display = 'none';
                    field.classList.remove('is-invalid');
                }
            });
            
            // Email validation
            const emailField = document.getElementById('email');
            const emailError = document.getElementById('email-error');
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (emailField.value && !emailRegex.test(emailField.value)) {
                emailError.textContent = 'Please enter a valid email address';
                emailError.style.display = 'block';
                emailField.classList.add('is-invalid');
                isValid = false;
            }
            
            // Phone validation
            const phoneField = document.getElementById('phone');
            const phoneError = document.getElementById('phone-error');
            const phoneRegex = /^[0-9]{10}$/;
            if (phoneField.value && !phoneRegex.test(phoneField.value.replace(/\D/g, ''))) {
                phoneError.textContent = 'Please enter a valid 10-digit phone number';
                phoneError.style.display = 'block';
                phoneField.classList.add('is-invalid');
                isValid = false;
            }
            
            // Marks validation
            const marksField = document.getElementById('marks_obtained');
            const marksError = document.getElementById('marks_obtained-error');
            if (marksField.value) {
                const marks = parseFloat(marksField.value);
                if (isNaN(marks) || marks < 0 || marks > 100) {
                    marksError.textContent = 'Marks must be between 0 and 100';
                    marksError.style.display = 'block';
                    marksField.classList.add('is-invalid');
                    isValid = false;
                }
            }
            
            return isValid;
        }
        
        function formatPhone(input) {
            let phone = input.value.replace(/\D/g, '');
            if (phone.length > 10) phone = phone.substring(0, 10);
            input.value = phone;
        }
    </script>
</head>
<body>
    <!-- Navigation -->
    <?php include 'includes/navbar.php'; ?>
    
    <!-- Header -->
    <div class="apply-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-5 fw-bold mb-3">Application Form</h1>
                    <p class="lead mb-0">Complete the form below to apply for admission</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="bg-white text-primary p-3 rounded-pill d-inline-block">
                        <i class="fas fa-graduation-cap me-2"></i>
                        <span class="fw-bold">Step 1 of 3</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="container apply-container py-5">
        
        <?php if ($success): ?>
            <!-- Success Message -->
            <div class="success-container" data-aos="fade-up">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2 class="mb-3">Application Submitted Successfully!</h2>
                <p class="lead text-muted mb-4">
                    Your application has been received and is under review. We'll contact you soon.
                </p>
                
                <div class="application-details">
                    <h5 class="mb-3">Application Details</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>Application Number:</strong><br>
                            <span class="text-primary fw-bold"><?php echo $application_no; ?></span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Course Applied:</strong><br>
                            <?php echo htmlspecialchars($course['title']); ?>
                        </div>
                        <div class="col-md-6 mb-3">
    <strong>Date:</strong><br>
    <span id="currentTime"></span>
</div>

<script>
function updateTime() {
    const now = new Date();
    document.getElementById('currentTime').innerText =
        now.toLocaleString('en-IN', {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: true
        });
}
setInterval(updateTime, 1000);
updateTime();
</script>

                        <div class="col-md-6 mb-3">
                            <strong>Status:</strong><br>
                            <span class="badge bg-warning">Pending Review</span>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <a href="my-applications.php" class="btn btn-primary me-3">
                        <i class="fas fa-list me-2"></i>View My Applications
                    </a>
                    <a href="courses.php" class="btn btn-outline-primary">
                        <i class="fas fa-book me-2"></i>Browse More Courses
                    </a>
                </div>
            </div>
            
        <?php else: ?>
            <!-- Course Information -->
            <div class="course-info-card" data-aos="fade-up">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h3 class="mb-2"><?php echo htmlspecialchars($course['title']); ?></h3>
                        <p class="text-muted mb-2">
                            <i class="fas fa-book me-2"></i><?php echo htmlspecialchars($course['short_description']); ?>
                        </p>
                        <div class="d-flex flex-wrap gap-3">
                            <span class="badge bg-primary">
                                <i class="fas fa-clock me-1"></i> <?php echo htmlspecialchars($course['duration']); ?>
                            </span>
                            <span class="badge bg-success">
                                <i class="fas fa-rupee-sign me-1"></i> ₹<?php echo number_format($course['fee'], 0); ?>/year
                            </span>
                            <span class="badge bg-info">
                                <i class="fas fa-users me-1"></i> <?php echo $course['seats_available']; ?> seats available
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <div class="text-muted">Application Fee</div>
                        <div class="h3 text-primary mb-0">₹0.00</div>
                        <small class="text-success"><i class="fas fa-check-circle me-1"></i>No application fee</small>
                    </div>
                </div>
            </div>
            
            <!-- Error Messages -->
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger" data-aos="fade-up">
                    <h5><i class="fas fa-exclamation-triangle me-2"></i>Please fix the following errors:</h5>
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <!-- Application Form -->
            <form method="POST"
      action=""
      enctype="multipart/form-data"
      class="form-container"
      onsubmit="return validateForm()"
      data-aos="fade-up">

                
                <!-- Personal Information Section -->
                <div class="form-section">
                    <h3 class="section-title">
                        <i class="fas fa-user-circle me-2"></i>Personal Information
                    </h3>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="full_name" class="form-label required">Full Name</label>
                            <input type="text" class="form-control" id="full_name" name="full_name" required
                                   value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : htmlspecialchars($user['full_name']); ?>">
                            <div class="error-message" id="full_name-error"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label required">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" required
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : htmlspecialchars($user['email']); ?>">
                            <div class="error-message" id="email-error"></div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label required">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" name="phone" required
                                   value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : htmlspecialchars($user['phone']); ?>"
                                   oninput="formatPhone(this)" maxlength="10">
                            <div class="error-message" id="phone-error"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="dob" class="form-label required">Date of Birth</label>
                            <input type="date" class="form-control" id="dob" name="dob" required
                                   value="<?php echo isset($_POST['dob']) ? htmlspecialchars($_POST['dob']) : ''; ?>"
                                   max="<?php echo date('Y-m-d', strtotime('-16 years')); ?>"
                                   min="<?php echo date('Y-m-d', strtotime('-60 years')); ?>">
                            <div class="error-message" id="dob-error"></div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="gender" class="form-label required">Gender</label>
                            <select class="form-select" id="gender" name="gender" required>
                                <option value="">Select Gender</option>
                                <option value="Male" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                                <option value="Female" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                                <option value="Other" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                            </select>
                            <div class="error-message" id="gender-error"></div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="father_name" class="form-label">Father's Name</label>
                            <input type="text" class="form-control" id="father_name" name="father_name"
                                   value="<?php echo isset($_POST['father_name']) ? htmlspecialchars($_POST['father_name']) : ''; ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="mother_name" class="form-label">Mother's Name</label>
                            <input type="text" class="form-control" id="mother_name" name="mother_name"
                                   value="<?php echo isset($_POST['mother_name']) ? htmlspecialchars($_POST['mother_name']) : ''; ?>">
                        </div>
                    </div>
                </div>
                
                <!-- Address Information Section -->
                <div class="form-section">
                    <h3 class="section-title">
                        <i class="fas fa-home me-2"></i>Address Information
                    </h3>
                    
                    <div class="mb-3">
                        <label for="address" class="form-label required">Complete Address</label>
                        <textarea class="form-control" id="address" name="address" rows="3" required><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : htmlspecialchars($user['address']); ?></textarea>
                        <div class="error-message" id="address-error"></div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="city" class="form-label">City</label>
                            <input type="text" class="form-control" id="city" name="city"
                                   value="<?php echo isset($_POST['city']) ? htmlspecialchars($_POST['city']) : ''; ?>">
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="state" class="form-label">State</label>
                            <input type="text" class="form-control" id="state" name="state"
                                   value="<?php echo isset($_POST['state']) ? htmlspecialchars($_POST['state']) : ''; ?>">
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="pincode" class="form-label">PIN Code</label>
                            <input type="text" class="form-control" id="pincode" name="pincode" maxlength="6"
                                   value="<?php echo isset($_POST['pincode']) ? htmlspecialchars($_POST['pincode']) : ''; ?>">
                        </div>
                    </div>
                </div>
                
                <!-- Educational Information Section -->
                <div class="form-section">
                    <h3 class="section-title">
                        <i class="fas fa-graduation-cap me-2"></i>Educational Information
                    </h3>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="qualification" class="form-label required">Highest Qualification</label>
                            <select class="form-select" id="qualification" name="qualification" required>
                                <option value="">Select Qualification</option>
                                <option value="10th" <?php echo (isset($_POST['qualification']) && $_POST['qualification'] == '10th') ? 'selected' : ''; ?>>10th Standard</option>
                                <option value="12th" <?php echo (isset($_POST['qualification']) && $_POST['qualification'] == '12th') ? 'selected' : ''; ?>>12th Standard</option>
                                <option value="Diploma" <?php echo (isset($_POST['qualification']) && $_POST['qualification'] == 'Diploma') ? 'selected' : ''; ?>>Diploma</option>
                                <option value="Bachelor's Degree" <?php echo (isset($_POST['qualification']) && $_POST['qualification'] == "Bachelor's Degree") ? 'selected' : ''; ?>>Bachelor's Degree</option>
                                <option value="Master's Degree" <?php echo (isset($_POST['qualification']) && $_POST['qualification'] == "Master's Degree") ? 'selected' : ''; ?>>Master's Degree</option>
                                <option value="Other" <?php echo (isset($_POST['qualification']) && $_POST['qualification'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                            </select>
                            <div class="error-message" id="qualification-error"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="marks_obtained" class="form-label required">Percentage/CGPA</label>
                            <input type="number" class="form-control" id="marks_obtained" name="marks_obtained" 
                                   step="0.01" min="0" max="100" required
                                   value="<?php echo isset($_POST['marks_obtained']) ? htmlspecialchars($_POST['marks_obtained']) : ''; ?>"
                                   placeholder="Enter percentage">
                            <div class="error-message" id="marks_obtained-error"></div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="board_university" class="form-label required">Board/University</label>
                            <input type="text" class="form-control" id="board_university" name="board_university" required
                                   value="<?php echo isset($_POST['board_university']) ? htmlspecialchars($_POST['board_university']) : ''; ?>"
                                   placeholder="e.g., CBSE, State Board, University Name">
                            <div class="error-message" id="board_university-error"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="year_of_passing" class="form-label required">Year of Passing</label>
                            <input type="number" class="form-control" id="year_of_passing" name="year_of_passing" 
                                   min="1900" max="<?php echo date('Y'); ?>" required
                                   value="<?php echo isset($_POST['year_of_passing']) ? htmlspecialchars($_POST['year_of_passing']) : ''; ?>">
                            <div class="error-message" id="year_of_passing-error"></div>
                        </div>
                    </div>
                </div>

                <!-- Document Upload Section -->
<div class="form-section">
    <h3 class="section-title">
        <i class="fas fa-file-upload me-2"></i>Document Submission
    </h3>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="marksheet" class="form-label required">
                Marksheet (PDF / JPG / PNG)
            </label>
            <input type="file" class="form-control" id="marksheet" name="marksheet" required>
            <div class="error-message" id="marksheet-error"></div>
        </div>

        <div class="col-md-6 mb-3">
            <label for="aadhar" class="form-label required">
                Aadhaar Card (PDF / JPG / PNG)
            </label>
            <input type="file" class="form-control" id="aadhar" name="aadhar" required>
            <div class="error-message" id="aadhar-error"></div>
        </div>
    </div>

    <small class="text-muted">
        <i class="fas fa-info-circle me-1"></i>
        Maximum file size: 2MB each
    </small>
</div>

                
                <!-- Declaration -->
                <div class="alert alert-info">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="declaration" required>
                        <label class="form-check-label" for="declaration">
                            I hereby declare that all the information provided above is true and correct to the best of my knowledge.
                            I understand that any false information may lead to cancellation of my admission.
                        </label>
                    </div>
                    <div class="error-message" id="declaration-error"></div>
                </div>
                
                <!-- Submit Button -->
                <button type="submit" class="btn btn-submit">
                    <i class="fas fa-paper-plane me-2"></i>Submit Application
                </button>
                
                <p class="text-center text-muted mt-3">
                    <small>
                        <i class="fas fa-info-circle me-1"></i>
                        After submission, you can track your application status from "My Applications" section.
                    </small>
                </p>
            </form>
        <?php endif; ?>
    </div>
    
    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
        
        // Real-time validation
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const inputs = form.querySelectorAll('input, select, textarea');
            
            inputs.forEach(input => {
                input.addEventListener('blur', function() {
                    if (this.hasAttribute('required') && !this.value.trim()) {
                        const errorId = this.id + '-error';
                        const errorElement = document.getElementById(errorId);
                        if (errorElement) {
                            errorElement.textContent = 'This field is required';
                            errorElement.style.display = 'block';
                            this.classList.add('is-invalid');
                        }
                    } else {
                        const errorElement = document.getElementById(this.id + '-error');
                        if (errorElement) {
                            errorElement.style.display = 'none';
                            this.classList.remove('is-invalid');
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>
<?php mysqli_close($conn); ?>
<?php
// contact.php
require_once 'config.php';

// Handle contact form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['contact_submit'])) {
    $name = sanitize_input($_POST['name']);
    $email = sanitize_input($_POST['email']);
    $phone = sanitize_input($_POST['phone']);
    $subject = sanitize_input($_POST['subject']);
    $message = sanitize_input($_POST['message']);
    
    $insert_query = "INSERT INTO inquiries (name, email, phone, subject, message, inquiry_type, status) 
                     VALUES ('$name', '$email', '$phone', '$subject', '$message', 'general', 'new')";
    
    if (mysqli_query($conn, $insert_query)) {
        $success_message = "Thank you for contacting us! We'll get back to you within 24 hours.";
        
        // Send email notification (optional)
        // mail($admin_email, "New Contact Form Submission", $message);
    } else {
        $error_message = "Error submitting form. Please try again.";
    }
}

// Fetch contact information
$contact_query = "SELECT * FROM settings WHERE setting_key IN ('contact_phone', 'contact_email', 'contact_address', 'working_hours')";
$contact_result = mysqli_query($conn, $contact_query);

if (!$contact_result) {
    die("Contact query failed: " . mysqli_error($conn));
}

$contact_info = [];
while ($row = mysqli_fetch_assoc($contact_result)) {
    $contact_info[$row['setting_key']] = $row['setting_value'];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Krish College</title>
    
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
        
        .contact-info-box {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            transition: all 0.3s;
            height: 100%;
        }
        
        .contact-info-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .contact-icon {
            width: 70px;
            height: 70px;
            background: var(--light-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            color: var(--secondary-color);
            font-size: 1.5rem;
        }
        
        .contact-form {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        
        .form-control, .form-select {
            border: 1px solid #ddd;
            padding: 12px 15px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }
        
        .btn-primary {
            background: var(--secondary-color);
            border: none;
            padding: 12px 40px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            background: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .alert {
            border-radius: 8px;
            border: none;
        }
        
        .map-container {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        
        .department-contact {
            background: var(--light-color);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .department-contact h5 {
            color: var(--primary-color);
            margin-bottom: 15px;
        }
        
        .social-contact a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            background: var(--light-color);
            border-radius: 50%;
            color: var(--dark-color);
            font-size: 1.2rem;
            transition: all 0.3s;
            margin-right: 10px;
        }
        
        .social-contact a:hover {
            background: var(--secondary-color);
            color: white;
            transform: translateY(-3px);
        }
        
        .working-hours {
            list-style: none;
            padding-left: 0;
        }
        
        .working-hours li {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        
        .working-hours li:last-child {
            border-bottom: none;
        }
        
        @media (max-width: 768px) {
            .page-header {
                padding: 100px 0 60px;
            }
            
            .contact-form {
                padding: 25px;
            }
            
            .contact-info-box {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    
    <?php include_once 'includes/navbar.php'; ?>
    
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h1 class="display-4 mb-3">Contact Us</h1>
                    <p class="lead mb-4">Get in touch with us. We're here to help!</p>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Contact</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Contact Information -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="section-title center">Get in Touch</h2>
                    <p class="lead">Reach out to us through any of the following channels</p>
                </div>
            </div>
            
            <div class="row mb-5">
                <div class="col-md-4 mb-4">
                    <div class="contact-info-box text-center">
                        <div class="contact-icon mx-auto">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <h4>Our Location</h4>
                        <p>
                            <?php echo $contact_info['contact_address'] ?? '123 Education Street, Knowledge City, KC 56789'; ?>
                        </p>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="contact-info-box text-center">
                        <div class="contact-icon mx-auto">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <h4>Phone Numbers</h4>
                        <p>
                            Admissions: <?php echo $contact_info['contact_phone'] ?? '+1 (555) 123-4567'; ?><br>
                            General: <?php echo $contact_info['contact_phone_secondary'] ?? '+1 (555) 987-6543'; ?>
                        </p>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="contact-info-box text-center">
                        <div class="contact-icon mx-auto">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h4>Email Address</h4>
                        <p>
                            <?php echo $contact_info['contact_email'] ?? 'admissions@krishcollege.edu'; ?><br>
                            <?php echo $contact_info['contact_email_secondary'] ?? 'info@krishcollege.edu'; ?>
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form & Map -->
            <div class="row">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="contact-form">
                        <h3 class="section-title mb-4">Send Us a Message</h3>
                        
                        <?php if(isset($success_message)): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo $success_message; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>
                        
                        <?php if(isset($error_message)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo $error_message; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email Address *</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone Number</label>
                                    <input type="tel" name="phone" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Subject</label>
                                    <input type="text" name="subject" class="form-control" placeholder="What is this regarding?">
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label">Message *</label>
                                    <textarea name="message" class="form-control" rows="5" required></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" name="contact_submit" class="btn btn-primary">
                                        Send Message
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="map-container mb-4">
                        <!-- Google Maps Embed -->
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3024.177858804427!2d-73.98784468459418!3d40.70555197933207!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25a315c6b7f2b%3A0x8c6b5b5b5b5b5b5b!2sEducation%20Street!5e0!3m2!1sen!2sin!4v1620000000000!5m2!1sen!2sin" 
                            width="100%" 
                            height="300" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy">
                        </iframe>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <div class="department-contact">
                                <h5>Admissions Office</h5>
                                <p><i class="fas fa-phone me-2 text-primary"></i> +1 (555) 123-4567</p>
                                <p><i class="fas fa-envelope me-2 text-primary"></i> admissions@krishcollege.edu</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="department-contact">
                                <h5>Student Support</h5>
                                <p><i class="fas fa-phone me-2 text-primary"></i> +1 (555) 987-6543</p>
                                <p><i class="fas fa-envelope me-2 text-primary"></i> support@krishcollege.edu</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="contact-info-box">
                        <h5 class="mb-3">Working Hours</h5>
                        <ul class="working-hours">
                            <li>
                                <span class="fw-bold">Monday - Friday:</span>
                                <span class="float-end">9:00 AM - 6:00 PM</span>
                            </li>
                            <li>
                                <span class="fw-bold">Saturday:</span>
                                <span class="float-end">9:00 AM - 2:00 PM</span>
                            </li>
                            <li>
                                <span class="fw-bold">Sunday:</span>
                                <span class="float-end">Closed</span>
                            </li>
                        </ul>
                        
                        <div class="social-contact mt-4">
                            <h6 class="mb-3">Connect with us:</h6>
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- FAQ Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title center">Frequently Asked Questions</h2>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    What are the admission requirements?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Admission requirements vary by program. Generally, you need to have completed 12th grade with minimum marks as specified for each course. Some programs may require entrance exams or interviews.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    How can I schedule a campus tour?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    You can schedule a campus tour by calling our admissions office at +1 (555) 123-4567 or by filling out the contact form on this page. Tours are available Monday through Saturday.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    What scholarship opportunities are available?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    We offer various scholarships based on merit, financial need, sports achievements, and special talents. You can find detailed information on our scholarships page or contact the financial aid office.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                    How do I apply for international student admission?
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    International students should submit their academic transcripts, proof of English proficiency (TOEFL/IELTS), passport copy, and other required documents. Our international admissions office will guide you through the process.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <?php include_once 'includes/footer.php'; ?>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Form validation
            $('form').submit(function(e) {
                const name = $('input[name="name"]').val().trim();
                const email = $('input[name="email"]').val().trim();
                const message = $('textarea[name="message"]').val().trim();
                
                if (!name || !email || !message) {
                    e.preventDefault();
                    alert('Please fill in all required fields.');
                    return false;
                }
                
                if (!isValidEmail(email)) {
                    e.preventDefault();
                    alert('Please enter a valid email address.');
                    return false;
                }
                
                return true;
            });
            
            function isValidEmail(email) {
                const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return re.test(email);
            }
            
            // Smooth scrolling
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
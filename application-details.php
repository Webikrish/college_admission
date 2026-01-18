<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: my-applications.php');
    exit();
}

$application_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

// Get application details
$query = "SELECT a.*, c.title as course_title, c.course_code, c.duration, c.fee,
          u.username, u.email as user_email, u.phone as user_phone,
          DATE_FORMAT(a.dob, '%d %b %Y') as formatted_dob,
          DATE_FORMAT(a.submitted_at, '%d %b %Y at %h:%i %p') as formatted_submitted
          FROM applications a
          JOIN courses c ON a.course_id = c.id
          JOIN users u ON a.user_id = u.id
          WHERE a.id = $application_id AND a.user_id = $user_id";
$result = mysqli_query($conn, $query);
$application = mysqli_fetch_assoc($result);

if (!$application) {
    header('Location: my-applications.php');
    exit();
}

// Get application history
$history_query = "SELECT h.*, u.full_name as changed_by_name 
                  FROM application_history h
                  LEFT JOIN users u ON h.changed_by = u.id
                  WHERE h.application_id = $application_id
                  ORDER BY h.changed_at DESC";
$history_result = mysqli_query($conn, $history_query);

// Get application documents
$documents = [];

$docs_query = "
    SELECT TRIM(document_type) AS document_type, file_path
    FROM application_documents
    WHERE application_id = $application_id
";

$docs_result = mysqli_query($conn, $docs_query);

if ($docs_result && mysqli_num_rows($docs_result) > 0) {
    while ($row = mysqli_fetch_assoc($docs_result)) {
        $documents[$row['document_type']] = $row['file_path'];
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Details - Krish College</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container py-5">
        <div class="row mb-4">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="my-applications.php">My Applications</a></li>
                        <li class="breadcrumb-item active">Application Details</li>
                    </ol>
                </nav>
                
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h2 fw-bold">Application Details</h1>
                        <p class="mb-0"
   style="
     font-size: 18px;
     font-weight: 600;
     color: #212529;
     background: linear-gradient(135deg, #fff3cd, #ffe69c);
     padding: 8px 16px;
     border-radius: 10px;
     box-shadow: 0 4px 10px rgba(0,0,0,0.1);
     display: inline-block;
   ">
   Application No: 
   <span style="font-weight:700;">
     <?php echo $application['application_no']; ?>
   </span>
</p>

                    </div>
                    <a href="javascript:window.print()" class="btn btn-outline-primary">
                        <i class="fas fa-print me-2"></i>Print
                    </a>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- Left Column - Application Details -->
            <div class="col-lg-8 mb-4">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Application Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="text-muted">Course Applied</label>
                                <p class="fw-bold"><?php echo htmlspecialchars($application['course_title']); ?></p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted">Application Status</label>
                                <p>
                                    <?php 
                                    $status_class = [
                                        'pending' => 'warning',
                                        'under_review' => 'info',
                                        'shortlisted' => 'primary',
                                        'accepted' => 'success',
                                        'rejected' => 'danger',
                                        'waiting_list' => 'secondary'
                                    ];
                                    ?>
                                    <span class="badge bg-<?php echo $status_class[$application['application_status']]; ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $application['application_status'])); ?>
                                    </span>
                                </p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted">Submitted On</label>
                                <p class="fw-bold"><?php echo $application['formatted_submitted']; ?></p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted">Last Updated</label>
                                <p class="fw-bold"><?php echo date('d M Y, h:i A', strtotime($application['updated_at'])); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Personal Information -->
                <div class="card mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0"><i class="fas fa-user me-2"></i>Personal Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="text-muted">Full Name</label>
                                <p class="fw-bold"><?php echo htmlspecialchars($application['full_name']); ?></p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted">Email</label>
                                <p class="fw-bold"><?php echo htmlspecialchars($application['email']); ?></p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted">Phone</label>
                                <p class="fw-bold"><?php echo htmlspecialchars($application['phone']); ?></p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted">Date of Birth</label>
                                <p class="fw-bold"><?php echo $application['formatted_dob']; ?></p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted">Gender</label>
                                <p class="fw-bold"><?php echo htmlspecialchars($application['gender']); ?></p>
                            </div>
                        </div>
                        
                        <?php if($application['father_name'] || $application['mother_name']): ?>
                        <div class="row">
                            <?php if($application['father_name']): ?>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted">Father's Name</label>
                                <p class="fw-bold"><?php echo htmlspecialchars($application['father_name']); ?></p>
                            </div>
                            <?php endif; ?>
                            
                            <?php if($application['mother_name']): ?>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted">Mother's Name</label>
                                <p class="fw-bold"><?php echo htmlspecialchars($application['mother_name']); ?></p>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Address Information -->
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-home me-2"></i>Address Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="text-muted">Address</label>
                            <p class="fw-bold"><?php echo nl2br(htmlspecialchars($application['address'])); ?></p>
                        </div>
                        
                        <div class="row">
                            <?php if($application['city']): ?>
                            <div class="col-md-4 mb-3">
                                <label class="text-muted">City</label>
                                <p class="fw-bold"><?php echo htmlspecialchars($application['city']); ?></p>
                            </div>
                            <?php endif; ?>
                            
                            <?php if($application['state']): ?>
                            <div class="col-md-4 mb-3">
                                <label class="text-muted">State</label>
                                <p class="fw-bold"><?php echo htmlspecialchars($application['state']); ?></p>
                            </div>
                            <?php endif; ?>
                            
                            <?php if($application['pincode']): ?>
                            <div class="col-md-4 mb-3">
                                <label class="text-muted">PIN Code</label>
                                <p class="fw-bold"><?php echo htmlspecialchars($application['pincode']); ?></p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Uploaded Documents -->
            <!-- Uploaded Documents -->
<div class="card mb-4">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0">
            <i class="fas fa-file-upload me-2"></i>Uploaded Documents
        </h5>
    </div>
    <div class="card-body">
        <div class="row">

            <div class="col-md-6 mb-3">
                <label class="text-muted">Marksheet</label><br>
                <?php if (isset($documents['marksheet'])): ?>
                    <a href="<?php echo htmlspecialchars($documents['marksheet']); ?>"
                       target="_blank"
                       class="btn btn-outline-success btn-sm mt-2">
                        <i class="fas fa-file-image me-1"></i> View Marksheet
                    </a>
                <?php else: ?>
                    <span class="badge bg-danger mt-2">Not Uploaded</span>
                <?php endif; ?>
            </div>

            <div class="col-md-6 mb-3">
                <label class="text-muted">Aadhaar Card</label><br>
                <?php if (isset($documents['aadhar'])): ?>
                    <a href="<?php echo htmlspecialchars($documents['aadhar']); ?>"
                       target="_blank"
                       class="btn btn-outline-success btn-sm mt-2">
                        <i class="fas fa-id-card me-1"></i> View Aadhaar
                    </a>
                <?php else: ?>
                    <span class="badge bg-danger mt-2">Not Uploaded</span>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>


            
            <!-- Right Column - Status Timeline -->
            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-history me-2"></i>Application Timeline</h5>
                    </div>
                    <div class="card-body">
                        <?php if(mysqli_num_rows($history_result) > 0): ?>
                            <div class="timeline">
                                <?php while($history = mysqli_fetch_assoc($history_result)): ?>
                                    <div class="timeline-item mb-4">
                                        <div class="d-flex">
                                            <div class="timeline-icon me-3">
                                                <span class="badge bg-<?php echo $status_class[$application['application_status']]; ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $application['application_status'])); ?>
                                    </span>
                                            </div>
                                            <div>
                                                <!-- <h6 class="mb-1"><?php echo ucfirst(str_replace('_', ' ', $history['status'])); ?></h6> -->
                                                <p class="text-muted mb-1">
                                                    <?php echo date('d M Y, h:i A', strtotime($history['changed_at'])); ?>
                                                </p>
                                                <?php if($history['changed_by_name']): ?>
                                                    <p class="text-muted mb-0">
                                                        <small>By: <?php echo htmlspecialchars($history['changed_by_name']); ?></small>
                                                    </p>
                                                <?php endif; ?>
                                                <?php if($history['remarks']): ?>
                                                    <p class="mt-2 mb-0">
                                                        <small><i><?php echo htmlspecialchars($history['remarks']); ?></i></small>
                                                    </p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">No timeline available.</p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Course Details -->
                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0"><i class="fas fa-book me-2"></i>Course Details</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Course Code:</span>
                                <span class="fw-bold"><?php echo $application['course_code']; ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Duration:</span>
                                <span class="fw-bold"><?php echo $application['duration']; ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Annual Fee:</span>
                                <span class="fw-bold">₹<?php echo number_format($application['fee'], 0); ?></span>
                            </li>
                            <!-- <li class="list-group-item d-flex justify-content-between">
                                <span>Fee Status:</span>
                                <span class="badge <?php echo $application['application_fee_status'] == 'paid' ? 'bg-success' : 'bg-warning'; ?>">
                                    <?php echo ucfirst($application['application_fee_status']); ?>
                                </span>
                            </li> -->
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="d-flex justify-content-between">
                    <a href="my-applications.php" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Applications
                    </a>
                    
                    <?php if($application['application_status'] == 'pending'): ?>
                        <!-- <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#editModal">
                            <i class="fas fa-edit me-2"></i>Edit Application
                        </button> -->
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>
<?php mysqli_close($conn); ?>
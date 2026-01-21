<?php
require_once 'auth_check.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    $_SESSION['message'] = 'Invalid application ID.';
    $_SESSION['message_type'] = 'error';
    redirect('applications.php');
}

// Fetch application details
$query = "SELECT a.*, c.title as course_name, c.course_code, u.email as user_email, u.username 
          FROM applications a 
          JOIN courses c ON a.course_id = c.id 
          JOIN users u ON a.user_id = u.id 
          WHERE a.id = $id";
$result = mysqli_query($conn, $query);
$application = mysqli_fetch_assoc($result);

if (!$application) {
    $_SESSION['message'] = 'Application not found.';
    $_SESSION['message_type'] = 'error';
    redirect('applications.php');
}

// Fetch documents
$documents = mysqli_query($conn, "SELECT * FROM application_documents WHERE application_id = $id");

// Fetch application history
$history = mysqli_query($conn, "SELECT h.*, u.username as changed_by_name 
                                FROM application_history h 
                                LEFT JOIN users u ON h.changed_by = u.id 
                                WHERE h.application_id = $id 
                                ORDER BY h.changed_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Application - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            position: fixed;
            width: 250px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
            transition: 0.3s;
        }
        .sidebar a:hover {
            background: rgba(255,255,255,0.1);
            border-radius: 5px;
        }
        .sidebar a.active {
            background: rgba(255,255,255,0.2);
            border-radius: 5px;
        }
        .main-content {
            margin-left: 250px;
            padding: 20px;
            background-color: #f8f9fa;
            min-height: 100vh;
        }
        .info-card {
            border-radius: 10px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <div class="main-content">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Application Details</h2>
            <a href="applications.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Applications
            </a>
        </div>

        <!-- Application Info -->
        <div class="card info-card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Application Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Application Number:</strong> <?php echo $application['application_no']; ?></p>
                        <p><strong>Full Name:</strong> <?php echo $application['full_name']; ?></p>
                        <p><strong>Email:</strong> <?php echo $application['email']; ?></p>
                        <p><strong>Phone:</strong> <?php echo $application['phone']; ?></p>
                        <p><strong>Date of Birth:</strong> <?php echo $application['dob']; ?></p>
                        <p><strong>Gender:</strong> <?php echo $application['gender']; ?></p>
                        <p><strong>Father's Name:</strong> <?php echo $application['father_name']; ?></p>
                        <p><strong>Mother's Name:</strong> <?php echo $application['mother_name']; ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Course Applied:</strong> <?php echo $application['course_name']; ?> (<?php echo $application['course_code']; ?>)</p>
                        <p><strong>Application Status:</strong> 
                            <span class="badge bg-<?php 
                                switch($application['application_status']) {
                                    case 'pending': echo 'warning'; break;
                                    case 'under_review': echo 'info'; break;
                                    case 'accepted': echo 'success'; break;
                                    case 'rejected': echo 'danger'; break;
                                    case 'waiting_list': echo 'secondary'; break;
                                    default: echo 'secondary';
                                }
                            ?>">
                                <?php echo ucfirst(str_replace('_', ' ', $application['application_status'])); ?>
                            </span>
                        </p>
                        <p><strong>Application Fee Status:</strong> 
                            <span class="badge bg-<?php echo $application['application_fee_status'] == 'paid' ? 'success' : 'warning'; ?>">
                                <?php echo ucfirst($application['application_fee_status']); ?>
                            </span>
                        </p>
                        <p><strong>Submitted At:</strong> <?php echo date('d M Y, h:i A', strtotime($application['submitted_at'])); ?></p>
                        <p><strong>Last Updated:</strong> <?php echo date('d M Y, h:i A', strtotime($application['updated_at'])); ?></p>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-12">
                        <p><strong>Address:</strong> <?php echo $application['address']; ?></p>
                        <p><strong>City:</strong> <?php echo $application['city']; ?></p>
                        <p><strong>State:</strong> <?php echo $application['state']; ?></p>
                        <p><strong>Pincode:</strong> <?php echo $application['pincode']; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Educational Details -->
        <div class="card info-card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Educational Details</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Qualification:</strong> <?php echo $application['qualification']; ?></p>
                        <p><strong>Board/University:</strong> <?php echo $application['board_university']; ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Marks Obtained:</strong> <?php echo $application['marks_obtained']; ?>%</p>
                        <p><strong>Year of Passing:</strong> <?php echo $application['year_of_passing']; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Documents -->
        <div class="card info-card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Uploaded Documents</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php while($doc = mysqli_fetch_assoc($documents)): ?>
                        <div class="col-md-6 mb-3">
                            <p><strong><?php echo ucfirst($doc['document_type']); ?>:</strong></p>
                            <img src="../<?php echo $doc['file_path']; ?>" class="img-fluid" style="max-height: 300px;">
                            <p class="mt-2">
                                <a href="../<?php echo $doc['file_path']; ?>" target="_blank" class="btn btn-sm btn-primary">
                                    <i class="bi bi-download"></i> Download
                                </a>
                            </p>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>

        <!-- Application History -->
        <div class="card info-card">
            <div class="card-header bg-warning text-white">
                <h5 class="mb-0">Application History</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Date & Time</th>
                                <th>Status</th>
                                <th>Remarks</th>
                                <th>Changed By</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($h = mysqli_fetch_assoc($history)): ?>
                                <tr>
                                    <td><?php echo date('d M Y, h:i A', strtotime($h['changed_at'])); ?></td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            switch($h['status']) {
                                                case 'pending': echo 'warning'; break;
                                                case 'under_review': echo 'info'; break;
                                                case 'accepted': echo 'success'; break;
                                                case 'rejected': echo 'danger'; break;
                                                case 'waiting_list': echo 'secondary'; break;
                                                default: echo 'secondary';
                                            }
                                        ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $h['status'])); ?>
                                        </span>
                                    </td>
                                    <td><?php echo $h['remarks']; ?></td>
                                    <td><?php echo $h['changed_by_name'] ?? 'System'; ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
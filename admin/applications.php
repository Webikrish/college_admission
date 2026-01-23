<?php
require_once '../config.php';
require_once 'auth_check.php';

// Handle actions
$action = isset($_GET['action']) ? $_GET['action'] : '';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Handle status update
if (isset($_POST['update_status'])) {

    $app_id = intval($_POST['application_id']);
    $new_status = sanitize_input($_POST['status']);
    $remarks = sanitize_input($_POST['remarks']);

    // 1️⃣ Get current application status & course
    $app_query = "SELECT application_status, course_id 
                  FROM applications 
                  WHERE id = $app_id";
    $app_result = mysqli_query($conn, $app_query);
    $app = mysqli_fetch_assoc($app_result);

    $old_status = $app['application_status'];
    $course_id = $app['course_id'];

    // 2️⃣ Start transaction
    mysqli_begin_transaction($conn);

    try {

        // 3️⃣ Update application status
        $update_app = "UPDATE applications SET 
                       application_status = '$new_status',
                       remarks = '$remarks',
                       updated_at = NOW()
                       WHERE id = $app_id";
        mysqli_query($conn, $update_app);

        // 4️⃣ Reduce seat ONLY if newly accepted
        if ($old_status !== 'accepted' && $new_status === 'accepted') {

            $seat_update = "UPDATE courses 
                            SET seats_available = seats_available - 1,
                                enrolled = enrolled + 1
                            WHERE id = $course_id
                            AND seats_available > 0";

            mysqli_query($conn, $seat_update);
        }

        // 5️⃣ Insert history
        $history_query = "INSERT INTO application_history 
                          (application_id, status, remarks, changed_by) 
                          VALUES ($app_id, '$new_status', '$remarks', " . $_SESSION['user_id'] . ")";
        mysqli_query($conn, $history_query);

        // 6️⃣ Commit
        mysqli_commit($conn);

        $_SESSION['message'] = [
            'type' => 'success',
            'text' => 'Application status updated successfully!'
        ];

        header('Location: applications.php');
        exit();

    } catch (Exception $e) {
        mysqli_rollback($conn);

        $_SESSION['message'] = [
            'type' => 'danger',
            'text' => 'Something went wrong. Please try again.'
        ];
    }
}
 

// Handle delete
if ($action == 'delete' && $id > 0) {
    // Delete documents first
    $doc_query = "SELECT file_path FROM application_documents WHERE application_id = $id";
    $doc_result = mysqli_query($conn, $doc_query);
    while ($doc = mysqli_fetch_assoc($doc_result)) {
        if (file_exists('../' . $doc['file_path'])) {
            unlink('../' . $doc['file_path']);
        }
    }
    
    // Delete documents from DB
    mysqli_query($conn, "DELETE FROM application_documents WHERE application_id = $id");
    
    // Delete history
    mysqli_query($conn, "DELETE FROM application_history WHERE application_id = $id");
    
    // Delete application
    $delete_query = "DELETE FROM applications WHERE id = $id";
    if (mysqli_query($conn, $delete_query)) {
        $_SESSION['message'] = ['type' => 'success', 'text' => 'Application deleted successfully!'];
        header('Location: applications.php');
        exit();
    }
}

// Get filter parameters
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$course_filter = isset($_GET['course']) ? intval($_GET['course']) : 0;
$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';

// Build query
$query = "SELECT a.*, c.title as course_name, c.course_code, u.email 
          FROM applications a 
          JOIN courses c ON a.course_id = c.id 
          JOIN users u ON a.user_id = u.id 
          WHERE 1=1";

if (!empty($status_filter)) {
    $query .= " AND a.application_status = '$status_filter'";
}
if ($course_filter > 0) {
    $query .= " AND a.course_id = $course_filter";
}
if (!empty($search)) {
    $query .= " AND (a.full_name LIKE '%$search%' OR a.application_no LIKE '%$search%' OR a.email LIKE '%$search%')";
}

$query .= " ORDER BY a.submitted_at DESC";

// Execute query
$result = mysqli_query($conn, $query);

// Get all courses for filter
$courses_result = mysqli_query($conn, "SELECT id, title, course_code FROM courses ORDER BY title");

// Function to get documents for an application
function getApplicationDocuments($application_id, $conn) {
    $doc_query = "SELECT * FROM application_documents WHERE application_id = $application_id";
    $doc_result = mysqli_query($conn, $doc_query);
    $documents = [];
    while ($doc = mysqli_fetch_assoc($doc_result)) {
        $documents[] = $doc;
    }
    return $documents;
}

// Function to get application history
function getApplicationHistory($application_id, $conn) {
    $history_query = "SELECT h.*, u.full_name as changed_by_name 
                      FROM application_history h 
                      LEFT JOIN users u ON h.changed_by = u.id 
                      WHERE h.application_id = $application_id 
                      ORDER BY h.changed_at DESC";
    $history_result = mysqli_query($conn, $history_query);
    $history = [];
    while ($hist = mysqli_fetch_assoc($history_result)) {
        $history[] = $hist;
    }
    return $history;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Applications Management - Krish College</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/viewerjs/1.11.6/viewer.min.css" rel="stylesheet">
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
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-pending { background-color: #ffc107; color: #000; }
        .status-accepted { background-color: #28a745; color: #fff; }
        .status-rejected { background-color: #dc3545; color: #fff; }
        .status-under_review { background-color: #17a2b8; color: #fff; }
        .status-shortlisted { background-color: #6f42c1; color: #fff; }
        .status-waiting_list { background-color: #fd7e14; color: #fff; }
        .document-thumbnail {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
            cursor: pointer;
            transition: transform 0.3s;
        }
        .document-thumbnail:hover {
            transform: scale(1.05);
        }
        .nav-tabs .nav-link.active {
            border-color: #dee2e6 #dee2e6 #fff;
            font-weight: 600;
        }
        .history-timeline {
            position: relative;
            padding-left: 30px;
        }
        .history-timeline::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #dee2e6;
        }
        .timeline-item {
            position: relative;
            margin-bottom: 20px;
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -25px;
            top: 5px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #6c757d;
        }
        .timeline-item.accepted::before { background: #28a745; }
        .timeline-item.rejected::before { background: #dc3545; }
        .timeline-item.pending::before { background: #ffc107; }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <!-- Header -->
        <div style="display:flex; justify-content:space-between; align-items:center; padding:20px 24px; margin-bottom:24px; border-radius:12px; background:#ffffff; border-left:6px solid #4f46e5; box-shadow:0 6px 20px rgba(0,0,0,0.08);">
            <h2 style="margin:0; font-weight:700; color:#111827;">Applications Management</h2>
            <div style="color:#6b7280; font-size:14px;">
                Total: <strong><?php echo mysqli_num_rows($result); ?></strong> applications
            </div>
        </div>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message']['type']; ?> alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['message']['text']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <!-- Filters -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control" placeholder="Search by name or application no..." value="<?php echo $search; ?>">
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="under_review" <?php echo $status_filter == 'under_review' ? 'selected' : ''; ?>>Under Review</option>
                            <option value="shortlisted" <?php echo $status_filter == 'shortlisted' ? 'selected' : ''; ?>>Shortlisted</option>
                            <option value="accepted" <?php echo $status_filter == 'accepted' ? 'selected' : ''; ?>>Accepted</option>
                            <option value="rejected" <?php echo $status_filter == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                            <option value="waiting_list" <?php echo $status_filter == 'waiting_list' ? 'selected' : ''; ?>>Waiting List</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="course" class="form-select">
                            <option value="0">All Courses</option>
                            <?php 
                            mysqli_data_seek($courses_result, 0); // Reset pointer
                            while($course = mysqli_fetch_assoc($courses_result)): 
                            ?>
                                <option value="<?php echo $course['id']; ?>" <?php echo $course_filter == $course['id'] ? 'selected' : ''; ?>>
                                    <?php echo $course['course_code'] . ' - ' . $course['title']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                        <?php if (!empty($status_filter) || !empty($search) || $course_filter > 0): ?>
                            <a href="applications.php" class="btn btn-outline-secondary w-100 mt-2">Clear Filters</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- Applications Table -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="applicationsTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>App No.</th>
                                <th>Name</th>
                                <th>Course</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th>Applied On</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $counter = 1;
                            while($row = mysqli_fetch_assoc($result)): 
                                $documents = getApplicationDocuments($row['id'], $conn);
                            ?>
                            <tr>
                                <td><?php echo $counter++; ?></td>
                                <td>
                                    <strong><?php echo $row['application_no']; ?></strong>
                                </td>
                                <td>
                                    <div><?php echo $row['full_name']; ?></div>
                                    <small class="text-muted">DOB: <?php echo date('d M Y', strtotime($row['dob'])); ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-info"><?php echo $row['course_code']; ?></span><br>
                                    <small><?php echo substr($row['course_name'], 0, 30); ?>...</small>
                                </td>
                                <td><?php echo $row['email']; ?></td>
                                <td><?php echo $row['phone']; ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $row['application_status']; ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $row['application_status'])); ?>
                                    </span>
                                    <?php if ($row['remarks']): ?>
                                        <br><small class="text-muted" title="<?php echo $row['remarks']; ?>">
                                            <?php echo substr($row['remarks'], 0, 20); ?>...
                                        </small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php echo date('d M Y', strtotime($row['submitted_at'])); ?><br>
                                    <small class="text-muted"><?php echo date('h:i A', strtotime($row['submitted_at'])); ?></small>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $row['id']; ?>" title="View Details">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#documentsModal<?php echo $row['id']; ?>" title="View Documents">
                                            <i class="bi bi-file-earmark"></i>
                                        </button>
                                        <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#statusModal<?php echo $row['id']; ?>" title="Update Status">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <a href="?action=delete&id=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this application? This will also delete all associated documents and history.')" title="Delete Application">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                    
                                    <!-- View Details Modal -->
                                    <div class="modal fade" id="viewModal<?php echo $row['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog modal-xl">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">
                                                        <i class="bi bi-file-text me-2"></i>Application Details - <?php echo $row['application_no']; ?>
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <ul class="nav nav-tabs" id="applicationTab<?php echo $row['id']; ?>" role="tablist">
                                                        <li class="nav-item" role="presentation">
                                                            <button class="nav-link active" id="details-tab-<?php echo $row['id']; ?>" data-bs-toggle="tab" data-bs-target="#details-<?php echo $row['id']; ?>" type="button" role="tab">Details</button>
                                                        </li>
                                                        <li class="nav-item" role="presentation">
                                                            <button class="nav-link" id="education-tab-<?php echo $row['id']; ?>" data-bs-toggle="tab" data-bs-target="#education-<?php echo $row['id']; ?>" type="button" role="tab">Education</button>
                                                        </li>
                                                        <li class="nav-item" role="presentation">
                                                            <button class="nav-link" id="history-tab-<?php echo $row['id']; ?>" data-bs-toggle="tab" data-bs-target="#history-<?php echo $row['id']; ?>" type="button" role="tab">History</button>
                                                        </li>
                                                    </ul>
                                                    <div class="tab-content p-3 border border-top-0 rounded-bottom">
                                                        <!-- Details Tab -->
                                                        <div class="tab-pane fade show active" id="details-<?php echo $row['id']; ?>" role="tabpanel">
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <h6 class="border-bottom pb-2 mb-3">Personal Information</h6>
                                                                    <table class="table table-sm">
                                                                        <tr>
                                                                            <th width="40%">Full Name:</th>
                                                                            <td><?php echo $row['full_name']; ?></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Email:</th>
                                                                            <td><?php echo $row['email']; ?></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Phone:</th>
                                                                            <td><?php echo $row['phone']; ?></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Date of Birth:</th>
                                                                            <td><?php echo date('d M Y', strtotime($row['dob'])); ?></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Gender:</th>
                                                                            <td><?php echo $row['gender']; ?></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Father's Name:</th>
                                                                            <td><?php echo $row['father_name'] ?: 'N/A'; ?></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Mother's Name:</th>
                                                                            <td><?php echo $row['mother_name'] ?: 'N/A'; ?></td>
                                                                        </tr>
                                                                    </table>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <h6 class="border-bottom pb-2 mb-3">Address Information</h6>
                                                                    <table class="table table-sm">
                                                                        <tr>
                                                                            <th width="40%">Address:</th>
                                                                            <td><?php echo $row['address']; ?></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>City:</th>
                                                                            <td><?php echo $row['city'] ?: 'N/A'; ?></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>State:</th>
                                                                            <td><?php echo $row['state'] ?: 'N/A'; ?></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>PIN Code:</th>
                                                                            <td><?php echo $row['pincode'] ?: 'N/A'; ?></td>
                                                                        </tr>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <!-- Education Tab -->
                                                        <div class="tab-pane fade" id="education-<?php echo $row['id']; ?>" role="tabpanel">
                                                            <h6 class="border-bottom pb-2 mb-3">Educational Information</h6>
                                                            <table class="table table-sm">
                                                                <tr>
                                                                    <th width="40%">Highest Qualification:</th>
                                                                    <td><?php echo $row['qualification']; ?></td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Marks Obtained:</th>
                                                                    <td><?php echo $row['marks_obtained']; ?>%</td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Board/University:</th>
                                                                    <td><?php echo $row['board_university']; ?></td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Year of Passing:</th>
                                                                    <td><?php echo $row['year_of_passing']; ?></td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Course Applied:</th>
                                                                    <td>
                                                                        <span class="badge bg-info"><?php echo $row['course_code']; ?></span>
                                                                        <?php echo $row['course_name']; ?>
                                                                    </td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                        
                                                        <!-- History Tab -->
                                                        <div class="tab-pane fade" id="history-<?php echo $row['id']; ?>" role="tabpanel">
                                                            <h6 class="border-bottom pb-2 mb-3">Application History</h6>
                                                            <?php 
                                                            $history = getApplicationHistory($row['id'], $conn);
                                                            if (!empty($history)): ?>
                                                                <div class="history-timeline">
                                                                    <?php foreach ($history as $hist): ?>
                                                                        <div class="timeline-item <?php echo $hist['status']; ?>">
                                                                            <div class="card mb-2">
                                                                                <div class="card-body py-2">
                                                                                    <div class="d-flex justify-content-between align-items-center">
                                                                                        <div>
                                                                                            <strong class="text-capitalize"><?php echo str_replace('_', ' ', $hist['status']); ?></strong>
                                                                                            <?php if ($hist['changed_by_name']): ?>
                                                                                                <br><small>By: <?php echo $hist['changed_by_name']; ?></small>
                                                                                            <?php endif; ?>
                                                                                        </div>
                                                                                        <div class="text-muted small text-end">
                                                                                            <?php echo date('d M Y, h:i A', strtotime($hist['changed_at'])); ?>
                                                                                        </div>
                                                                                    </div>
                                                                                    <?php if ($hist['remarks']): ?>
                                                                                        <div class="mt-2">
                                                                                            <small class="text-muted">Remarks: <?php echo $hist['remarks']; ?></small>
                                                                                        </div>
                                                                                    <?php endif; ?>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    <?php endforeach; ?>
                                                                </div>
                                                            <?php else: ?>
                                                                <div class="alert alert-info">No history available.</div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Documents Modal -->
                                    <div class="modal fade" id="documentsModal<?php echo $row['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">
                                                        <i class="bi bi-files me-2"></i>Documents - <?php echo $row['application_no']; ?>
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <?php if (!empty($documents)): ?>
                                                        <div class="row">
                                                            <?php foreach ($documents as $doc): 
                                                                $file_ext = pathinfo($doc['file_path'], PATHINFO_EXTENSION);
                                                                $is_image = in_array(strtolower($file_ext), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                                            ?>
                                                            <div class="col-md-6 mb-4">
                                                                <div class="card">
                                                                    <div class="card-header">
                                                                        <strong class="text-capitalize"><?php echo $doc['document_type']; ?></strong>
                                                                    </div>
                                                                    <div class="card-body text-center">
                                                                        <?php if ($is_image): ?>
                                                                           <img src="../<?php echo $doc['file_path']; ?>"
     class="document-thumbnail"
     alt="<?php echo $doc['document_type']; ?>"
     data-title="<?php echo $row['full_name'] . ' - ' . $doc['document_type']; ?>">

                                                                        <?php else: ?>
                                                                            <div class="py-4">
                                                                                <i class="bi bi-file-earmark-pdf display-1 text-danger"></i>
                                                                                <p class="mt-2">PDF Document</p>
                                                                            </div>
                                                                        <?php endif; ?>
                                                                        
                                                                        <div class="mt-3">
                                                                            <small class="text-muted d-block">Uploaded: <?php echo date('d M Y, h:i A', strtotime($doc['uploaded_at'])); ?></small>
                                                                            <div class="btn-group btn-group-sm mt-2">
                                                                                <a href="<?php echo SITE_URL . $doc['file_path']; ?>" 
                                                                                   class="btn btn-outline-primary" 
                                                                                   target="_blank" 
                                                                                   download>
                                                                                    <i class="bi bi-download"></i> Download
                                                                                </a>
                                                                                <?php if ($is_image): ?>
                                                                                    <button type="button" 
                                                                                            class="btn btn-outline-info view-image"
                                                                                            data-image="<?php echo SITE_URL . $doc['file_path']; ?>"
                                                                                            data-title="<?php echo $row['full_name'] . ' - ' . $doc['document_type']; ?>">
                                                                                        <i class="bi bi-zoom-in"></i> View
                                                                                    </button>
                                                                                <?php else: ?>
                                                                                    <a href="<?php echo SITE_URL . $doc['file_path']; ?>" 
                                                                                       class="btn btn-outline-info" 
                                                                                       target="_blank">
                                                                                        <i class="bi bi-eye"></i> View
                                                                                    </a>
                                                                                <?php endif; ?>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <?php endforeach; ?>
                                                        </div>
                                                    <?php else: ?>
                                                        <div class="alert alert-warning text-center py-5">
                                                            <i class="bi bi-file-earmark-x display-1 text-muted mb-3"></i>
                                                            <h5>No Documents Found</h5>
                                                            <p class="text-muted">No documents have been uploaded for this application.</p>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Status Update Modal -->
                                    <div class="modal fade" id="statusModal<?php echo $row['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form method="POST">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Update Application Status</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <input type="hidden" name="application_id" value="<?php echo $row['id']; ?>">
                                                        <div class="mb-3">
                                                            <label class="form-label">Application No:</label>
                                                            <input type="text" class="form-control" value="<?php echo $row['application_no']; ?>" readonly>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Name:</label>
                                                            <input type="text" class="form-control" value="<?php echo $row['full_name']; ?>" readonly>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Current Status:</label>
                                                            <input type="text" class="form-control" value="<?php echo ucfirst(str_replace('_', ' ', $row['application_status'])); ?>" readonly>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">New Status:</label>
                                                            <select name="status" class="form-select" required>
                                                                <option value="pending" <?php echo $row['application_status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                                <option value="under_review" <?php echo $row['application_status'] == 'under_review' ? 'selected' : ''; ?>>Under Review</option>
                                                                <option value="shortlisted" <?php echo $row['application_status'] == 'shortlisted' ? 'selected' : ''; ?>>Shortlisted</option>
                                                                <option value="accepted" <?php echo $row['application_status'] == 'accepted' ? 'selected' : ''; ?>>Accepted</option>
                                                                <option value="rejected" <?php echo $row['application_status'] == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                                                <option value="waiting_list" <?php echo $row['application_status'] == 'waiting_list' ? 'selected' : ''; ?>>Waiting List</option>
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Remarks:</label>
                                                            <textarea name="remarks" class="form-control" rows="3" placeholder="Enter remarks for status change..."><?php echo $row['remarks']; ?></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" name="update_status" class="btn btn-primary">Update Status</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Image Viewer Modal -->
    <div class="modal fade" id="imageViewerModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalTitle"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="" id="modalImage" class="img-fluid" style="max-height: 70vh;">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <a href="#" id="downloadImage" class="btn btn-primary" download>
                        <i class="bi bi-download me-2"></i>Download
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/viewerjs/1.11.6/viewer.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize DataTable
            $('#applicationsTable').DataTable({
                order: [[7, 'desc']],
                pageLength: 25,
                language: {
                    search: "Search applications:",
                    lengthMenu: "Show _MENU_ applications per page",
                    info: "Showing _START_ to _END_ of _TOTAL_ applications"
                }
            });

            // Image viewer functionality
            $(document).on('click', '.document-thumbnail', function () {
    const imageUrl = $(this).attr('src');
    const title = $(this).data('title');

    $('#modalImage').attr('src', imageUrl);
    $('#imageModalTitle').text(title);
    $('#downloadImage').attr('href', imageUrl);

    $('#imageViewerModal').modal('show');
});


            // Initialize image viewer for all images
            const gallery = document.querySelectorAll('.document-thumbnail');
            if (gallery.length > 0) {
                const viewer = new Viewer(gallery, {
                    inline: false,
                    toolbar: {
                        zoomIn: 1,
                        zoomOut: 1,
                        oneToOne: 1,
                        reset: 1,
                        prev: 1,
                        play: 0,
                        next: 1,
                        rotateLeft: 1,
                        rotateRight: 1,
                        flipHorizontal: 1,
                        flipVertical: 1,
                    },
                });
            }

            // Tab functionality for modals
            $('button[data-bs-toggle="tab"]').on('click', function(e) {
                e.preventDefault();
                $(this).tab('show');
            });

            // Status filter auto-submit on change
            $('select[name="status"]').on('change', function() {
                if ($(this).val() !== '') {
                    $(this).closest('form').submit();
                }
            });

            // Course filter auto-submit on change
            $('select[name="course"]').on('change', function() {
                if ($(this).val() !== '0') {
                    $(this).closest('form').submit();
                }
            });
        });
    </script>
</body>
</html>
<?php mysqli_close($conn); ?>
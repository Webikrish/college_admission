<?php
require_once 'auth_check.php';

// Handle status update
if (isset($_POST['update_status'])) {
    $app_id = sanitize_input($_POST['application_id']);
    $status = sanitize_input($_POST['status']);
    $remarks = sanitize_input($_POST['remarks']);
    
    $query = "UPDATE applications SET application_status = '$status', remarks = '$remarks' WHERE id = $app_id";
    if (mysqli_query($conn, $query)) {
        // Add to history
        $history_query = "INSERT INTO application_history (application_id, status, remarks, changed_by) 
                         VALUES ($app_id, '$status', '$remarks', {$_SESSION['user_id']})";
        mysqli_query($conn, $history_query);
        
        $_SESSION['message'] = 'Status updated successfully!';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = 'Error updating status!';
        $_SESSION['message_type'] = 'error';
    }
}


// Handle status update
if (isset($_POST['update_status'])) {

    $app_id  = (int) $_POST['application_id'];
    $new_status = sanitize_input($_POST['status']);
    $remarks = sanitize_input($_POST['remarks']);

    // 1️⃣ Get current application details
    $appQuery = mysqli_query($conn, "
        SELECT application_status, course_id 
        FROM applications 
        WHERE id = $app_id
    ");

    if (!$appQuery || mysqli_num_rows($appQuery) == 0) {
        $_SESSION['message'] = 'Invalid application!';
        $_SESSION['message_type'] = 'error';
        redirect('applications.php');
    }

    $appData = mysqli_fetch_assoc($appQuery);
    $old_status = $appData['application_status'];
    $course_id  = $appData['course_id'];

    // 2️⃣ Update application status
    $updateApp = mysqli_query($conn, "
        UPDATE applications 
        SET application_status = '$new_status', remarks = '$remarks' 
        WHERE id = $app_id
    ");

    if ($updateApp) {

        // 3️⃣ Reduce seat ONLY if:
        // old status != accepted AND new status == accepted
        if ($old_status !== 'accepted' && $new_status === 'accepted') {

            // Check seat availability
            $seatCheck = mysqli_query($conn, "
                SELECT seats_available 
                FROM courses 
                WHERE id = $course_id
            ");

            $course = mysqli_fetch_assoc($seatCheck);

            if ($course['seats_available'] > 0) {

                mysqli_query($conn, "
                    UPDATE courses 
                    SET 
                        seats_available = seats_available - 1,
                        enrolled = enrolled + 1
                    WHERE id = $course_id
                ");

            } else {
                // No seats available → rollback status
                mysqli_query($conn, "
                    UPDATE applications 
                    SET application_status = '$old_status'
                    WHERE id = $app_id
                ");

                $_SESSION['message'] = 'No seats available for this course!';
                $_SESSION['message_type'] = 'error';
                redirect('applications.php');
            }
        }

        // 4️⃣ Add history
        mysqli_query($conn, "
            INSERT INTO application_history (application_id, status, remarks, changed_by)
            VALUES ($app_id, '$new_status', '$remarks', {$_SESSION['user_id']})
        ");

        $_SESSION['message'] = 'Application status updated successfully!';
        $_SESSION['message_type'] = 'success';

    } else {
        $_SESSION['message'] = 'Error updating status!';
        $_SESSION['message_type'] = 'error';
    }

    redirect('applications.php');
}


// Filter applications
$where = "1=1";
if (isset($_GET['status']) && $_GET['status'] != '') {
    $where .= " AND a.application_status = '" . sanitize_input($_GET['status']) . "'";
}
if (isset($_GET['course']) && $_GET['course'] != '') {
    $where .= " AND a.course_id = " . (int)$_GET['course'];
}

$applications = mysqli_query($conn, "
    SELECT a.*, c.title as course_name, c.course_code, u.email as user_email 
    FROM applications a 
    JOIN courses c ON a.course_id = c.id 
    JOIN users u ON a.user_id = u.id 
    WHERE $where 
    ORDER BY a.submitted_at DESC
");

$courses = mysqli_query($conn, "SELECT * FROM courses ORDER BY title");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Applications - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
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
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <div class="main-content">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Manage Applications</h2>
            <div>
                <a href="dashboard.php" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </div>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message_type'] == 'error' ? 'danger' : 'success'; ?>">
                <?php echo $_SESSION['message']; unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
            </div>
        <?php endif; ?>

        <!-- Filter Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Filter Applications</h5>
            </div>
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label>Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="pending" <?php echo isset($_GET['status']) && $_GET['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="under_review" <?php echo isset($_GET['status']) && $_GET['status'] == 'under_review' ? 'selected' : ''; ?>>Under Review</option>
                            <option value="accepted" <?php echo isset($_GET['status']) && $_GET['status'] == 'accepted' ? 'selected' : ''; ?>>Accepted</option>
                            <option value="rejected" <?php echo isset($_GET['status']) && $_GET['status'] == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label>Course</label>
                        <select name="course" class="form-select">
                            <option value="">All Courses</option>
                            <?php while($course = mysqli_fetch_assoc($courses)): ?>
                                <option value="<?php echo $course['id']; ?>" 
                                    <?php echo isset($_GET['course']) && $_GET['course'] == $course['id'] ? 'selected' : ''; ?>>
                                    <?php echo $course['title']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="bi bi-filter"></i> Filter
                        </button>
                        <a href="applications.php" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Clear
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Applications Table -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Applications List</h5>
                <span class="badge bg-primary">Total: <?php echo mysqli_num_rows($applications); ?></span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="applicationsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Application No.</th>
                                <th>Name</th>
                                <th>Course</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Applied Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($app = mysqli_fetch_assoc($applications)): ?>
                            <tr>
                                <td><?php echo $app['id']; ?></td>
                                <td><?php echo $app['application_no']; ?></td>
                                <td><?php echo $app['full_name']; ?></td>
                                <td><?php echo $app['course_name']; ?></td>
                                <td><?php echo $app['email']; ?></td>
                                <td>
                                    <span class="badge bg-<?php 
                                        switch($app['application_status']) {
                                            case 'pending': echo 'warning'; break;
                                            case 'under_review': echo 'info'; break;
                                            case 'accepted': echo 'success'; break;
                                            case 'rejected': echo 'danger'; break;
                                            case 'waiting_list': echo 'secondary'; break;
                                            default: echo 'secondary';
                                        }
                                    ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $app['application_status'])); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d M Y', strtotime($app['submitted_at'])); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" 
                                            data-bs-target="#viewModal<?php echo $app['id']; ?>">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" 
                                            data-bs-target="#statusModal<?php echo $app['id']; ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                </td>
                            </tr>

                            <!-- View Modal -->
                            <div class="modal fade" id="viewModal<?php echo $app['id']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Application Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <p><strong>Application No:</strong> <?php echo $app['application_no']; ?></p>
                                                    <p><strong>Name:</strong> <?php echo $app['full_name']; ?></p>
                                                    <p><strong>Email:</strong> <?php echo $app['email']; ?></p>
                                                    <p><strong>Phone:</strong> <?php echo $app['phone']; ?></p>
                                                    <p><strong>DOB:</strong> <?php echo $app['dob']; ?></p>
                                                    <p><strong>Gender:</strong> <?php echo $app['gender']; ?></p>
                                                </div>
                                                <div class="col-md-6">
                                                    <p><strong>Course:</strong> <?php echo $app['course_name']; ?></p>
                                                    <p><strong>Qualification:</strong> <?php echo $app['qualification']; ?></p>
                                                    <p><strong>Marks:</strong> <?php echo $app['marks_obtained']; ?>%</p>
                                                    <p><strong>Board/University:</strong> <?php echo $app['board_university']; ?></p>
                                                    <p><strong>Year of Passing:</strong> <?php echo $app['year_of_passing']; ?></p>
                                                </div>
                                            </div>
                                            <?php if ($app['address']): ?>
                                            <hr>
                                            <p><strong>Address:</strong> <?php echo $app['address']; ?></p>
                                            <?php endif; ?>
                                            <?php if ($app['remarks']): ?>
                                            <hr>
                                            <p><strong>Remarks:</strong> <?php echo $app['remarks']; ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Status Update Modal -->
                            <div class="modal fade" id="statusModal<?php echo $app['id']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form method="POST">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Update Application Status</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <input type="hidden" name="application_id" value="<?php echo $app['id']; ?>">
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Current Status</label>
                                                    <input type="text" class="form-control" value="<?php echo ucfirst(str_replace('_', ' ', $app['application_status'])); ?>" readonly>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">New Status</label>
                                                    <select name="status" class="form-select" required>
                                                        <option value="pending">Pending</option>
                                                        <option value="under_review">Under Review</option>
                                                        <option value="accepted">Accepted</option>
                                                        <option value="rejected">Rejected</option>
                                                        <option value="waiting_list">Waiting List</option>
                                                    </select>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Remarks</label>
                                                    <textarea name="remarks" class="form-control" rows="3"></textarea>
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
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#applicationsTable').DataTable({
                order: [[0, 'desc']]
            });
        });
    </script>
</body>
</html>
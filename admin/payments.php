<?php
// admin/payments.php
require_once 'auth_check.php';

// Filter payments
$where = "1=1";
if (isset($_GET['status']) && $_GET['status'] != '') {
    $where .= " AND status = '" . sanitize_input($_GET['status']) . "'";
}
if (isset($_GET['date_from']) && $_GET['date_from'] != '') {
    $where .= " AND DATE(payment_date) >= '" . sanitize_input($_GET['date_from']) . "'";
}
if (isset($_GET['date_to']) && $_GET['date_to'] != '') {
    $where .= " AND DATE(payment_date) <= '" . sanitize_input($_GET['date_to']) . "'";
}

$payments = mysqli_query($conn, "
    SELECT p.*, a.application_no, a.full_name, a.email, c.title as course_name 
    FROM payments p 
    LEFT JOIN applications a ON p.application_id = a.id 
    LEFT JOIN courses c ON a.course_id = c.id 
    WHERE $where 
    ORDER BY p.payment_date DESC
");

// Calculate totals
$total_query = mysqli_query($conn, "SELECT SUM(amount) as total FROM payments WHERE status = 'success'");
$total = mysqli_fetch_assoc($total_query)['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Payments - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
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
            <h2>Manage Payments</h2>
            <div class="text-muted">
                Total Received: ₹<?php echo number_format($total, 2); ?>
            </div>
        </div>

        <!-- Filter Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Filter Payments</h5>
            </div>
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label>Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="pending" <?php echo isset($_GET['status']) && $_GET['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="success" <?php echo isset($_GET['status']) && $_GET['status'] == 'success' ? 'selected' : ''; ?>>Success</option>
                            <option value="failed" <?php echo isset($_GET['status']) && $_GET['status'] == 'failed' ? 'selected' : ''; ?>>Failed</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Date From</label>
                        <input type="date" name="date_from" class="form-control" 
                               value="<?php echo isset($_GET['date_from']) ? $_GET['date_from'] : ''; ?>">
                    </div>
                    <div class="col-md-3">
                        <label>Date To</label>
                        <input type="date" name="date_to" class="form-control" 
                               value="<?php echo isset($_GET['date_to']) ? $_GET['date_to'] : ''; ?>">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="bi bi-filter"></i> Filter
                        </button>
                        <a href="payments.php" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Clear
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Payments Table -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Payments List</h5>
                <span class="badge bg-primary">Total: <?php echo mysqli_num_rows($payments); ?></span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="paymentsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Transaction ID</th>
                                <th>Application No.</th>
                                <th>Student Name</th>
                                <th>Course</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Payment Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($payment = mysqli_fetch_assoc($payments)): ?>
                            <tr>
                                <td><?php echo $payment['id']; ?></td>
                                <td><?php echo $payment['transaction_id'] ?? 'N/A'; ?></td>
                                <td><?php echo $payment['application_no'] ?? 'N/A'; ?></td>
                                <td><?php echo $payment['full_name'] ?? 'N/A'; ?></td>
                                <td><?php echo $payment['course_name'] ?? 'N/A'; ?></td>
                                <td>₹<?php echo number_format($payment['amount'], 2); ?></td>
                                <td>
                                    <span class="badge bg-<?php 
                                        switch($payment['status']) {
                                            case 'success': echo 'success'; break;
                                            case 'pending': echo 'warning'; break;
                                            case 'failed': echo 'danger'; break;
                                            default: echo 'secondary';
                                        }
                                    ?>">
                                        <?php echo ucfirst($payment['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo $payment['payment_date'] ? date('d M Y, h:i A', strtotime($payment['payment_date'])) : 'N/A'; ?></td>
                                <td>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" 
                                            data-bs-target="#viewModal<?php echo $payment['id']; ?>">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </td>
                            </tr>

                            <!-- View Modal -->
                            <div class="modal fade" id="viewModal<?php echo $payment['id']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Payment Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p><strong>Transaction ID:</strong> <?php echo $payment['transaction_id'] ?? 'N/A'; ?></p>
                                            <p><strong>Application No:</strong> <?php echo $payment['application_no'] ?? 'N/A'; ?></p>
                                            <p><strong>Student Name:</strong> <?php echo $payment['full_name'] ?? 'N/A'; ?></p>
                                            <p><strong>Email:</strong> <?php echo $payment['email'] ?? 'N/A'; ?></p>
                                            <p><strong>Course:</strong> <?php echo $payment['course_name'] ?? 'N/A'; ?></p>
                                            <p><strong>Amount:</strong> ₹<?php echo number_format($payment['amount'], 2); ?></p>
                                            <p><strong>Status:</strong> 
                                                <span class="badge bg-<?php 
                                                    switch($payment['status']) {
                                                        case 'success': echo 'success'; break;
                                                        case 'pending': echo 'warning'; break;
                                                        case 'failed': echo 'danger'; break;
                                                        default: echo 'secondary';
                                                    }
                                                ?>">
                                                    <?php echo ucfirst($payment['status']); ?>
                                                </span>
                                            </p>
                                            <p><strong>Payment Date:</strong> <?php echo $payment['payment_date'] ? date('d M Y, h:i A', strtotime($payment['payment_date'])) : 'N/A'; ?></p>
                                            <p><strong>Created At:</strong> <?php echo date('d M Y, h:i A', strtotime($payment['created_at'])); ?></p>
                                        </div>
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
            $('#paymentsTable').DataTable();
        });
    </script>
</body>
</html>
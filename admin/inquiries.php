<?php
// admin/inquiries.php
require_once 'auth_check.php';

// Handle actions
if (isset($_GET['mark_read'])) {
    $id = (int)$_GET['mark_read'];
    mysqli_query($conn, "UPDATE inquiries SET status = 'read' WHERE id = $id");
    $_SESSION['message'] = 'Inquiry marked as read!';
    $_SESSION['message_type'] = 'success';
    redirect('inquiries.php');
}

if (isset($_GET['mark_replied'])) {
    $id = (int)$_GET['mark_replied'];
    mysqli_query($conn, "UPDATE inquiries SET status = 'replied' WHERE id = $id");
    $_SESSION['message'] = 'Inquiry marked as replied!';
    $_SESSION['message_type'] = 'success';
    redirect('inquiries.php');
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM inquiries WHERE id = $id");
    $_SESSION['message'] = 'Inquiry deleted!';
    $_SESSION['message_type'] = 'success';
    redirect('inquiries.php');
}

// Filter inquiries
$where = "1=1";
if (isset($_GET['status']) && $_GET['status'] != '') {
    $where .= " AND status = '" . sanitize_input($_GET['status']) . "'";
}

$inquiries = mysqli_query($conn, "SELECT * FROM inquiries WHERE $where ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <style>
.main-content {
    margin-left: 260px;   /* same as sidebar width */
    padding: 20px;
    min-height: 100vh;
    background: #f8f9fa;
}
</style>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Inquiries - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <div class="main-content">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Manage Inquiries</h2>
            <div class="text-muted">
                <?php 
                $new_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM inquiries WHERE status = 'new'"))['count'];
                if ($new_count > 0): ?>
                <span class="badge bg-danger">New: <?php echo $new_count; ?></span>
                <?php endif; ?>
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
                <h5 class="mb-0">Filter Inquiries</h5>
            </div>
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label>Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="new" <?php echo isset($_GET['status']) && $_GET['status'] == 'new' ? 'selected' : ''; ?>>New</option>
                            <option value="read" <?php echo isset($_GET['status']) && $_GET['status'] == 'read' ? 'selected' : ''; ?>>Read</option>
                            <option value="replied" <?php echo isset($_GET['status']) && $_GET['status'] == 'replied' ? 'selected' : ''; ?>>Replied</option>
                        </select>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="bi bi-filter"></i> Filter
                        </button>
                        <a href="inquiries.php" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Clear
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Inquiries Table -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Inquiries List</h5>
                <span class="badge bg-primary">Total: <?php echo mysqli_num_rows($inquiries); ?></span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="inquiriesTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Subject</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($inquiry = mysqli_fetch_assoc($inquiries)): ?>
                            <tr class="<?php echo $inquiry['status'] == 'new' ? 'table-warning' : ''; ?>">
                                <td><?php echo $inquiry['id']; ?></td>
                                <td><?php echo $inquiry['name']; ?></td>
                                <td><?php echo $inquiry['email']; ?></td>
                                <td><?php echo $inquiry['phone']; ?></td>
                                <td><?php echo $inquiry['subject']; ?></td>
                                <td>
                                    <span class="badge bg-<?php 
                                        switch($inquiry['status']) {
                                            case 'new': echo 'warning'; break;
                                            case 'read': echo 'info'; break;
                                            case 'replied': echo 'success'; break;
                                            default: echo 'secondary';
                                        }
                                    ?>">
                                        <?php echo ucfirst($inquiry['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d M Y', strtotime($inquiry['created_at'])); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" 
                                            data-bs-target="#viewModal<?php echo $inquiry['id']; ?>">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <?php if ($inquiry['status'] == 'new'): ?>
                                    <a href="?mark_read=<?php echo $inquiry['id']; ?>" 
                                       class="btn btn-sm btn-success">
                                        <i class="bi bi-check"></i>
                                    </a>
                                    <?php endif; ?>
                                    <?php if ($inquiry['status'] != 'replied'): ?>
                                    <a href="?mark_replied=<?php echo $inquiry['id']; ?>" 
                                       class="btn btn-sm btn-primary">
                                        <i class="bi bi-reply"></i>
                                    </a>
                                    <?php endif; ?>
                                    <a href="?delete=<?php echo $inquiry['id']; ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Are you sure you want to delete this inquiry?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>

                            <!-- View Modal -->
                            <div class="modal fade" id="viewModal<?php echo $inquiry['id']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Inquiry Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p><strong>Name:</strong> <?php echo $inquiry['name']; ?></p>
                                            <p><strong>Email:</strong> <?php echo $inquiry['email']; ?></p>
                                            <p><strong>Phone:</strong> <?php echo $inquiry['phone']; ?></p>
                                            <p><strong>Subject:</strong> <?php echo $inquiry['subject']; ?></p>
                                            <p><strong>Status:</strong> 
                                                <span class="badge bg-<?php 
                                                    switch($inquiry['status']) {
                                                        case 'new': echo 'warning'; break;
                                                        case 'read': echo 'info'; break;
                                                        case 'replied': echo 'success'; break;
                                                        default: echo 'secondary';
                                                    }
                                                ?>">
                                                    <?php echo ucfirst($inquiry['status']); ?>
                                                </span>
                                            </p>
                                            <p><strong>Message:</strong></p>
                                            <div class="border p-3 rounded">
                                                <?php echo nl2br($inquiry['message']); ?>
                                            </div>
                                            <p class="mt-3"><strong>Submitted:</strong> <?php echo date('d M Y, h:i A', strtotime($inquiry['created_at'])); ?></p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <a href="mailto:<?php echo $inquiry['email']; ?>" class="btn btn-primary">
                                                <i class="bi bi-envelope"></i> Reply
                                            </a>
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
            $('#inquiriesTable').DataTable();
        });
    </script>
</body>
</html>
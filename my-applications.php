<?php
require_once 'config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user applications
$query = "SELECT a.*, c.title as course_title, c.course_code, c.fee, 
          DATE_FORMAT(a.submitted_at, '%d %b %Y') as submitted_date
          FROM applications a
          JOIN courses c ON a.course_id = c.id
          WHERE a.user_id = $user_id
          ORDER BY a.submitted_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Applications - Krish College</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #1a237e;
            --secondary-color: #2962ff;
        }
        
        body {
            background: #f8f9fa;
        }
        
        .applications-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .application-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            border-left: 5px solid var(--secondary-color);
            transition: transform 0.3s;
        }
        
        .application-card:hover {
            transform: translateY(-5px);
        }
        
        .status-badge {
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .status-pending { background: #fff3cd; color: #856404; }
        .status-under_review { background: #cce5ff; color: #004085; }
        .status-shortlisted { background: #d4edda; color: #155724; }
        .status-accepted { background: #d1ecf1; color: #0c5460; }
        .status-rejected { background: #f8d7da; color: #721c24; }
        .status-waiting_list { background: #e2e3e5; color: #383d41; }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }
    </style>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container applications-container py-5">
        <div class="row mb-5">
            <div class="col-12">
                <h1 class="display-5 fw-bold text-primary">My Applications</h1>
                <p class="lead text-muted">Track and manage all your submitted applications</p>
            </div>
        </div>
        
        <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="row">
                <?php while($application = mysqli_fetch_assoc($result)): ?>
                    <div class="col-md-6">
                        <div class="application-card">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($application['course_title']); ?></h5>
                                    <p class="text-muted mb-0">
                                        <small>Application No: <?php echo $application['application_no']; ?></small>
                                    </p>
                                </div>
                                <span class="status-badge status-<?php echo $application['application_status']; ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $application['application_status'])); ?>
                                </span>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-6">
                                    <small class="text-muted">Submitted Date</small>
                                    <p class="mb-0 fw-bold"><?php echo $application['submitted_date']; ?></p>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted">Course Fee</small>
                                    <p class="mb-0 fw-bold">₹<?php echo number_format($application['fee'], 0); ?>/year</p>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <small class="text-muted">Fee Status:</small>
                                    <span class="badge <?php echo $application['application_fee_status'] == 'paid' ? 'bg-success' : 'bg-warning'; ?> ms-2">
                                        <?php echo ucfirst($application['application_fee_status']); ?>
                                    </span>
                                </div>
                                <a href="application-details.php?id=<?php echo $application['id']; ?>" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye me-1"></i> View Details
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-file-alt fa-4x text-muted mb-4"></i>
                <h3 class="mb-3">No Applications Found</h3>
                <p class="text-muted mb-4">You haven't submitted any applications yet.</p>
                <a href="courses.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-search me-2"></i> Browse Courses
                </a>
            </div>
        <?php endif; ?>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>
<?php mysqli_close($conn); ?>
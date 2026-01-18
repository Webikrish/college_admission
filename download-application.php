<?php
require_once 'config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

if (!isset($_GET['id'])) {
    redirect('my-applications.php');
}

$application_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

// Verify application belongs to user
$query = "SELECT a.*, c.title as course_name, c.course_code, c.duration, c.fee 
          FROM applications a 
          JOIN courses c ON a.course_id = c.id 
          WHERE a.id = $application_id AND a.user_id = $user_id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Application not found';
    redirect('my-applications.php');
}

$application = mysqli_fetch_assoc($result);

// Generate PDF (simplified version - you can use TCPDF or FPDF for full implementation)
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="application_' . $application['application_no'] . '.pdf"');

// For now, create a simple HTML page that users can print
// In production, use a PDF library like TCPDF or Dompdf
?>
<!DOCTYPE html>
<html>
<head>
    <title>Application <?php echo $application['application_no']; ?></title>
    <style>
        body { font-family: Arial, sans-serif; }
        .header { text-align: center; margin-bottom: 30px; }
        .section { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #f5f5f5; }
        .footer { margin-top: 50px; text-align: center; font-size: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Krish College - Admission Application</h1>
        <h3>Application No: <?php echo $application['application_no']; ?></h3>
        <p>Date: <?php echo date('d/m/Y', strtotime($application['applied_date'])); ?></p>
    </div>
    
    <div class="section">
        <h2>Course Details</h2>
        <table>
            <tr>
                <th>Course Name</th>
                <td><?php echo $application['course_name']; ?></td>
            </tr>
            <tr>
                <th>Course Code</th>
                <td><?php echo $application['course_code']; ?></td>
            </tr>
            <tr>
                <th>Duration</th>
                <td><?php echo $application['duration']; ?></td>
            </tr>
            <tr>
                <th>Annual Fee</th>
                <td>₹<?php echo number_format($application['fee'], 2); ?></td>
            </tr>
        </table>
    </div>
    
    <div class="section">
        <h2>Personal Information</h2>
        <table>
            <tr>
                <th>Full Name</th>
                <td><?php echo $application['full_name']; ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?php echo $application['email']; ?></td>
            </tr>
            <tr>
                <th>Phone</th>
                <td><?php echo $application['phone']; ?></td>
            </tr>
            <tr>
                <th>Date of Birth</th>
                <td><?php echo date('d/m/Y', strtotime($application['dob'])); ?></td>
            </tr>
            <tr>
                <th>Gender</th>
                <td><?php echo $application['gender']; ?></td>
            </tr>
            <tr>
                <th>Address</th>
                <td><?php echo nl2br($application['address']); ?></td>
            </tr>
        </table>
    </div>
    
    <div class="section">
        <h2>Educational Information</h2>
        <table>
            <tr>
                <th>Qualification</th>
                <td><?php echo $application['qualification']; ?></td>
            </tr>
            <tr>
                <th>Percentage/CGPA</th>
                <td><?php echo $application['marks_obtained']; ?>%</td>
            </tr>
            <tr>
                <th>Board/University</th>
                <td><?php echo $application['board_university']; ?></td>
            </tr>
            <tr>
                <th>Year of Passing</th>
                <td><?php echo $application['year_of_passing']; ?></td>
            </tr>
        </table>
    </div>
    
    <div class="footer">
        <p>This is a computer-generated document. No signature is required.</p>
        <p>Krish College | <?php echo date('d/m/Y H:i:s'); ?></p>
    </div>
    
    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>
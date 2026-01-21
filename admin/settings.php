<?php
// admin/settings.php
require_once 'auth_check.php';

// Fetch current settings
$settings_query = mysqli_query($conn, "SELECT * FROM settings");
$current_settings = [];
while ($row = mysqli_fetch_assoc($settings_query)) {
    $current_settings[$row['setting_key']] = $row['setting_value'];
}

// Handle form submission
if (isset($_POST['save_settings'])) {
    foreach ($_POST['settings'] as $key => $value) {
        $value = sanitize_input($value);
        // Check if setting exists
        $check_query = "SELECT COUNT(*) as count FROM settings WHERE setting_key = '$key'";
        $check_result = mysqli_fetch_assoc(mysqli_query($conn, $check_query));
        
        if ($check_result['count'] > 0) {
            // Update existing
            $query = "UPDATE settings SET setting_value = '$value' WHERE setting_key = '$key'";
        } else {
            // Insert new
            $query = "INSERT INTO settings (setting_key, setting_value) VALUES ('$key', '$value')";
        }
        mysqli_query($conn, $query);
    }
    
    $_SESSION['message'] = 'Settings saved successfully!';
    $_SESSION['message_type'] = 'success';
    redirect('settings.php');
}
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
    <title>Settings - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <div class="main-content">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Settings</h2>
            <div class="text-muted">
                <i class="bi bi-gear"></i> System Configuration
            </div>
        </div>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message_type'] == 'error' ? 'danger' : 'success'; ?>">
                <?php echo $_SESSION['message']; unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
            </div>
        <?php endif; ?>

        <!-- Settings Form -->
        <form method="POST">
            <div class="row">
                <!-- Contact Settings -->
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Contact Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="text" name="settings[contact_phone]" 
                                       class="form-control" 
                                       value="<?php echo $current_settings['contact_phone'] ?? '+91 98765 43210'; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="settings[contact_email]" 
                                       class="form-control" 
                                       value="<?php echo $current_settings['contact_email'] ?? 'info@krishcollege.edu'; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <textarea name="settings[contact_address]" 
                                          class="form-control" 
                                          rows="3"><?php echo $current_settings['contact_address'] ?? 'Krish College, Chennai, Tamil Nadu'; ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Working Hours</label>
                                <input type="text" name="settings[working_hours]" 
                                       class="form-control" 
                                       value="<?php echo $current_settings['working_hours'] ?? 'Mon–Fri 9AM–6PM'; ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Application Settings -->
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">Application Settings</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Application Fee Amount (₹)</label>
                                <input type="number" name="settings[application_fee]" 
                                       class="form-control" step="0.01"
                                       value="<?php echo $current_settings['application_fee'] ?? '500.00'; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Minimum Marks Required (%)</label>
                                <input type="number" name="settings[min_marks]" 
                                       class="form-control" min="0" max="100"
                                       value="<?php echo $current_settings['min_marks'] ?? '50'; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Max File Size (MB)</label>
                                <input type="number" name="settings[max_file_size]" 
                                       class="form-control"
                                       value="<?php echo $current_settings['max_file_size'] ?? '2'; ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Site Settings -->
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">Site Settings</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Site Name</label>
                                <input type="text" name="settings[site_name]" 
                                       class="form-control" 
                                       value="<?php echo $current_settings['site_name'] ?? 'Krish College'; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Site URL</label>
                                <input type="url" name="settings[site_url]" 
                                       class="form-control" 
                                       value="<?php echo $current_settings['site_url'] ?? 'http://localhost/krish_college/'; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Admin Email</label>
                                <input type="email" name="settings[admin_email]" 
                                       class="form-control" 
                                       value="<?php echo $current_settings['admin_email'] ?? 'admin@krishcollege.edu'; ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Settings -->
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header bg-warning text-white">
                            <h5 class="mb-0">Payment Settings</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Payment Gateway (Test Mode)</label>
                                <select name="settings[payment_gateway]" class="form-select">
                                    <option value="razorpay" <?php echo ($current_settings['payment_gateway'] ?? 'razorpay') == 'razorpay' ? 'selected' : ''; ?>>Razorpay</option>
                                    <option value="paytm" <?php echo ($current_settings['payment_gateway'] ?? 'razorpay') == 'paytm' ? 'selected' : ''; ?>>Paytm</option>
                                    <option value="stripe" <?php echo ($current_settings['payment_gateway'] ?? 'razorpay') == 'stripe' ? 'selected' : ''; ?>>Stripe</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Razorpay Key ID</label>
                                <input type="text" name="settings[razorpay_key]" 
                                       class="form-control" 
                                       value="<?php echo $current_settings['razorpay_key'] ?? ''; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Razorpay Key Secret</label>
                                <input type="password" name="settings[razorpay_secret]" 
                                       class="form-control" 
                                       value="<?php echo $current_settings['razorpay_secret'] ?? ''; ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="card">
                <div class="card-body text-center">
                    <button type="submit" name="save_settings" class="btn btn-primary btn-lg">
                        <i class="bi bi-save"></i> Save All Settings
                    </button>
                    <button type="reset" class="btn btn-secondary btn-lg ms-2">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </button>
                </div>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
// admin/events.php
require_once 'auth_check.php';

// Handle form submissions
if (isset($_POST['add_event'])) {
    $title = sanitize_input($_POST['title']);
    $description = sanitize_input($_POST['description']);
    $event_date = sanitize_input($_POST['event_date']);
    $event_time = sanitize_input($_POST['event_time']);
    $venue = sanitize_input($_POST['venue']);
    $event_type = sanitize_input($_POST['event_type']);
    $image_url = sanitize_input($_POST['image_url']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    $query = "INSERT INTO events (title, description, event_date, event_time, venue, event_type, image_url, is_active) 
              VALUES ('$title', '$description', '$event_date', '$event_time', '$venue', '$event_type', '$image_url', $is_active)";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['message'] = 'Event added successfully!';
        $_SESSION['message_type'] = 'success';
        redirect('events.php');
    } else {
        $_SESSION['message'] = 'Error adding event!';
        $_SESSION['message_type'] = 'error';
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM events WHERE id = $id");
    $_SESSION['message'] = 'Event deleted successfully!';
    $_SESSION['message_type'] = 'success';
    redirect('events.php');
}

$events = mysqli_query($conn, "SELECT * FROM events ORDER BY event_date DESC");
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
    <title>Manage Events - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <div class="main-content">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Manage Events</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addEventModal">
                <i class="bi bi-plus-circle"></i> Add New Event
            </button>
        </div>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message_type'] == 'error' ? 'danger' : 'success'; ?>">
                <?php echo $_SESSION['message']; unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
            </div>
        <?php endif; ?>

        <!-- Events Table -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Events List</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="eventsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Venue</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($event = mysqli_fetch_assoc($events)): ?>
                            <tr>
                                <td><?php echo $event['id']; ?></td>
                                <td><?php echo $event['title']; ?></td>
                                <td><?php echo date('d M Y', strtotime($event['event_date'])); ?></td>
                                <td><?php echo date('h:i A', strtotime($event['event_time'])); ?></td>
                                <td><?php echo $event['venue']; ?></td>
                                <td>
                                    <span class="badge bg-info"><?php echo ucfirst($event['event_type']); ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo $event['is_active'] ? 'success' : 'danger'; ?>">
                                        <?php echo $event['is_active'] ? 'Active' : 'Inactive'; ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" 
                                            data-bs-target="#viewModal<?php echo $event['id']; ?>">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <a href="edit_event.php?id=<?php echo $event['id']; ?>" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="?delete=<?php echo $event['id']; ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Are you sure you want to delete this event?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>

                            <!-- View Modal -->
                            <div class="modal fade" id="viewModal<?php echo $event['id']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Event Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <h4><?php echo $event['title']; ?></h4>
                                                    <p><strong>Description:</strong></p>
                                                    <p><?php echo $event['description']; ?></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <?php if ($event['image_url']): ?>
                                                    <img src="<?php echo $event['image_url']; ?>" class="img-fluid rounded mb-3">
                                                    <?php endif; ?>
                                                    <div class="card">
                                                        <div class="card-body">
                                                            <p><strong>Date:</strong> <?php echo date('d M Y', strtotime($event['event_date'])); ?></p>
                                                            <p><strong>Time:</strong> <?php echo date('h:i A', strtotime($event['event_time'])); ?></p>
                                                            <p><strong>Venue:</strong> <?php echo $event['venue']; ?></p>
                                                            <p><strong>Type:</strong> <?php echo ucfirst($event['event_type']); ?></p>
                                                            <p><strong>Status:</strong> 
                                                                <span class="badge bg-<?php echo $event['is_active'] ? 'success' : 'danger'; ?>">
                                                                    <?php echo $event['is_active'] ? 'Active' : 'Inactive'; ?>
                                                                </span>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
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

    <!-- Add Event Modal -->
    <div class="modal fade" id="addEventModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Event</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Event Title *</label>
                                <input type="text" name="title" class="form-control" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Description *</label>
                                <textarea name="description" class="form-control" rows="3" required></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Event Date *</label>
                                <input type="date" name="event_date" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Event Time *</label>
                                <input type="time" name="event_time" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Venue *</label>
                                <input type="text" name="venue" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Event Type *</label>
                                <select name="event_type" class="form-select" required>
                                    <option value="workshop">Workshop</option>
                                    <option value="seminar">Seminar</option>
                                    <option value="conference">Conference</option>
                                    <option value="cultural">Cultural</option>
                                    <option value="sports">Sports</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Image URL</label>
                                <input type="text" name="image_url" class="form-control" 
                                       placeholder="https://example.com/image.jpg">
                            </div>
                            <div class="col-md-12 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_active" 
                                           id="is_active" value="1" checked>
                                    <label class="form-check-label" for="is_active">
                                        Active Event
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_event" class="btn btn-primary">Add Event</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#eventsTable').DataTable();
        });
    </script>
</body>
</html>
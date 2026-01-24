<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<style>
/* Sidebar base */
.admin-sidebar {
    width: 260px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background: linear-gradient(180deg, #1e3c72, #2a5298);
    color: #fff;
    overflow-y: auto;
    box-shadow: 4px 0 20px rgba(0,0,0,0.15);
    z-index: 1000;
}

/* Scrollbar */
.admin-sidebar::-webkit-scrollbar {
    width: 6px;
}
.admin-sidebar::-webkit-scrollbar-thumb {
    background: rgba(255,255,255,0.35);
    border-radius: 10px;
}

/* Brand */
.sidebar-brand {
    position: sticky;
    top: 0;
    background: linear-gradient(180deg, #1e3c72, #2a5298);
    z-index: 10;
    border-bottom: 1px solid rgba(255,255,255,0.15);
}

/* Menu link */
.sidebar-link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 18px;
    margin: 4px 8px;
    border-radius: 10px;
    color: #fff;
    text-decoration: none;
    font-size: 15px;
    transition: all 0.25s ease;
    position: relative;
}

/* Hover */
.sidebar-link:hover {
    background: rgba(255,255,255,0.18);
    color: #fff;
}

/* Active */
.sidebar-link.active {
    background: rgba(255,255,255,0.25);
    box-shadow: inset 4px 0 0 #fff;
}

/* Icon */
.sidebar-link i {
    font-size: 18px;
}

/* Logout */
.sidebar-logout {
    background: rgba(255,0,0,0.15);
}
.sidebar-logout:hover {
    background: rgba(255,0,0,0.3);
}
</style>

<div class="admin-sidebar">

    <!-- Brand -->
    <div class="sidebar-brand text-center p-4">
        <h4 class="fw-bold mb-0">Krish College</h4>
        <small class="opacity-75">Admin Panel</small>
    </div>

    <!-- Menu -->
    <nav class="mt-3">

        <a href="index.php" class="sidebar-link <?= $current_page == 'index.php' ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <a href="applications.php" class="sidebar-link <?= $current_page == 'applications.php' ? 'active' : '' ?>">
            <i class="bi bi-file-earmark-text"></i> Applications
        </a>

        <a href="courses.php" class="sidebar-link <?= $current_page == 'courses.php' ? 'active' : '' ?>">
            <i class="bi bi-book"></i> Courses
        </a>

        <a href="users.php" class="sidebar-link <?= $current_page == 'users.php' ? 'active' : '' ?>">
            <i class="bi bi-people"></i> Users
        </a>

        <a href="payments.php" class="sidebar-link <?= $current_page == 'payments.php' ? 'active' : '' ?>">
            <i class="bi bi-credit-card"></i> Payments
        </a>

        <a href="events.php" class="sidebar-link <?= $current_page == 'events.php' ? 'active' : '' ?>">
            <i class="bi bi-calendar-event"></i> Events
        </a>

        <a href="testimonials.php" class="sidebar-link <?= $current_page == 'testimonials.php' ? 'active' : '' ?>">
            <i class="bi bi-chat-quote"></i> Testimonials
        </a>

        <a href="gallery.php" class="sidebar-link <?= $current_page == 'gallery.php' ? 'active' : '' ?>">
            <i class="bi bi-images"></i> Gallery
        </a>

        <!-- <a href="faculty.php" class="sidebar-link <?= $current_page == 'faculty.php' ? 'active' : '' ?>">
            <i class="bi bi-person-badge"></i> Faculty
        </a> -->

        <a href="inquiries.php" class="sidebar-link <?= $current_page == 'inquiries.php' ? 'active' : '' ?>">
            <i class="bi bi-envelope"></i> Inquiries
        </a>

        <a href="settings.php" class="sidebar-link <?= $current_page == 'settings.php' ? 'active' : '' ?>">
            <i class="bi bi-gear"></i> Settings
        </a>

        <hr class="mx-3 border-light opacity-25">

        <a href="logout.php" class="sidebar-link sidebar-logout">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>

    </nav>
</div>

<?php
require_once '../config.php';

if (!isLoggedIn() || !isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    redirect('login.php');
}
?>
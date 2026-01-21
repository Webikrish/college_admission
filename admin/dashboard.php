<?php
require_once 'auth_check.php';
// This file can include the dashboard content from index.php
// Or you can redirect index.php to dashboard.php
header('Location: index.php');
exit();
?>
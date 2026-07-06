<?php
require_once 'config.php';

// The requirement is that once registration is completed, user can run other pages.
if (!isset($_SESSION['registered']) || $_SESSION['registered'] !== true) {
    // Redirect to registration page
    header("Location: register.php");
    exit();
}
?>

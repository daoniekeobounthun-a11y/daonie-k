<?php
    // Check if a session is already started before calling session_start()
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (empty($_SESSION['cus_id'])) {
        header("Location: login.php");
        exit(); // Always use exit() after a header redirect!
    }
?>
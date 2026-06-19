<?php

/* =====================================
   START SESSION SAFELY
===================================== */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* =====================================
   AUTH CHECK (SECURITY GUARD)
===================================== */
if (empty($_SESSION["user_id"])) {

    // Prevent caching of protected pages
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Pragma: no-cache");

    // Redirect to login
    header("Location: /Php/Population/Authentication/login.php");
    exit();
}

?>
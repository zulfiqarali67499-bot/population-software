<?php

session_start();
include("../Config/conn.php");

/* =========================
   LOGIN HANDLER
========================= */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submit"])) {

    $email = trim($_POST["email"] ?? '');
    $pwd   = $_POST["pwd"] ?? '';

    if (empty($email) || empty($pwd)) {
        header("Location: login.php?error=Please fill all fields");
        exit();
    }

    /* =========================
       FETCH USER SECURELY
    ========================= */
    $sql = "SELECT * FROM users WHERE u_email = ? LIMIT 1";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    /* =========================
       VERIFY PASSWORD
    ========================= */
    if ($user && password_verify($pwd, $user["u_password"])) {

        // Prevent session fixation attack
        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["u_id"];
        $_SESSION["name"]    = $user["u_name"];
        $_SESSION["role"]    = $user["u_role"];

        /* =========================
           UPDATE LAST LOGIN
        ========================= */
        $update = "UPDATE users SET last_login = NOW() WHERE u_id = ?";
        $stmt2 = mysqli_prepare($conn, $update);
        mysqli_stmt_bind_param($stmt2, "i", $user["u_id"]);
        mysqli_stmt_execute($stmt2);

        /* =========================
           REDIRECT DASHBOARD
        ========================= */
        header("Location: ../index.php");
        exit();

    } else {

        // Generic error (security best practice)
        header("Location: login.php?error=Invalid email or password");
        exit();
    }
}
?>
<?php
include "../Config/conn.php";

if (!isset($_POST['token'], $_POST['new_password'])) {
    die("Invalid request");
}

$token = trim($_POST['token']);
$new_password = trim($_POST['new_password']);

if ($token === '' || $new_password === '') {
    die("All fields are required");
}

/* =========================
   GET TOKEN DATA
========================= */
$sql = "SELECT user_id, expire_at FROM reset_pass WHERE token = ? LIMIT 1";
$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "s", $token);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Invalid or expired token");
}

/* =========================
   CHECK EXPIRY
========================= */
if (strtotime($row['expire_at']) < time()) {
    die("Token expired");
}

$user_id = (int)$row['user_id'];

/* =========================
   HASH PASSWORD
========================= */
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

/* =========================
   UPDATE PASSWORD
========================= */
$update = "UPDATE users SET u_password = ? WHERE u_id = ?";
$stmt2 = mysqli_prepare($conn, $update);
mysqli_stmt_bind_param($stmt2, "si", $hashed_password, $user_id);

if (!mysqli_stmt_execute($stmt2)) {
    die("Failed to update password");
}

/* =========================
   DELETE TOKEN
========================= */
$delete = "DELETE FROM reset_pass WHERE token = ?";
$stmt3 = mysqli_prepare($conn, $delete);
mysqli_stmt_bind_param($stmt3, "s", $token);
mysqli_stmt_execute($stmt3);

/* =========================
   REDIRECT (SAFE)
========================= */
header("Location: login.php?success=Password updated");
exit;
?>
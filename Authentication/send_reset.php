<?php
include "../Config/conn.php";

if (!isset($_POST['email']) || empty(trim($_POST['email']))) {
    die("Email is required");
}

$email = trim($_POST['email']);

/* =========================
   FIND USER
========================= */
$sql = "SELECT u_id, u_name FROM users WHERE u_email = ? LIMIT 1";
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Database error");
}

mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    die("No account found with this email");
}

$user_id = $user['u_id'];
$name    = $user['u_name'];

/* =========================
   GENERATE TOKEN
========================= */
$token  = bin2hex(random_bytes(32));
$expiry = date("Y-m-d H:i:s", strtotime("+1 hour"));

/* =========================
   REMOVE OLD TOKENS
========================= */
$del = "DELETE FROM reset_pass WHERE user_id = ?";
$stmtDel = mysqli_prepare($conn, $del);
mysqli_stmt_bind_param($stmtDel, "i", $user_id);
mysqli_stmt_execute($stmtDel);

/* =========================
   INSERT NEW TOKEN
========================= */
$insert = "INSERT INTO reset_pass (user_id, token, expire_at, create_at)
           VALUES (?, ?, ?, NOW())";

$stmtIns = mysqli_prepare($conn, $insert);
mysqli_stmt_bind_param($stmtIns, "iss", $user_id, $token, $expiry);

if (!mysqli_stmt_execute($stmtIns)) {
    die("Failed to create reset token");
}

/* =========================
   RESET LINK
========================= */
$link = "http://localhost/Php/Population/Authentication/reset_pass.php?token=" . $token;

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Password Reset Link</title>

<style>
body{
    margin:0;
    font-family:Segoe UI;
    background:#0f172a;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    color:#f8fafc;
}

.card{
    background:#1e293b;
    padding:30px;
    border-radius:14px;
    width:360px;
    text-align:center;
    border:1px solid #334155;
    box-shadow:0 20px 40px rgba(0,0,0,0.4);
    animation:fade .3s ease;
}

h2{
    margin-bottom:10px;
}

a{
    display:inline-block;
    margin-top:15px;
    padding:12px 16px;
    background:linear-gradient(135deg,#38bdf8,#0ea5e9);
    color:#001018;
    text-decoration:none;
    border-radius:10px;
    font-weight:600;
}

a:hover{
    transform:translateY(-2px);
}

@keyframes fade{
    from{opacity:0; transform:translateY(10px);}
    to{opacity:1; transform:translateY(0);}
}
</style>

</head>

<body>

<div class="card">

    <h2>Hello <?= htmlspecialchars($name) ?> 👋</h2>
    <p>Your password reset link is ready:</p>

    <a href="<?= htmlspecialchars($link) ?>">Reset Password</a>

</div>

</body>
</html>
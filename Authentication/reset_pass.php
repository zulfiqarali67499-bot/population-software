<?php
include "../Config/conn.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_GET['token'])) {
    die("Invalid request");
}

$token = $_GET['token'];

$sql = "SELECT * FROM reset_pass WHERE token = ? LIMIT 1";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $token);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Invalid token");
}

if (strtotime($row['expire_at']) < time()) {
    die("Token expired");
}

$user_id = $row['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reset Password - PopuTrack</title>

<style>
:root{
    --bg:#0f172a;
    --card:#1e293b;
    --text:#f8fafc;
    --muted:#94a3b8;
    --border:#334155;
    --primary:#38bdf8;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Segoe UI, sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:var(--bg);
    color:var(--text);
}

/* floating glow */
body::before{
    content:"";
    position:absolute;
    width:500px;
    height:500px;
    background:radial-gradient(circle, rgba(56,189,248,0.08), transparent 70%);
    top:-100px;
    left:-100px;
}

.card{
    width:100%;
    max-width:380px;
    background:var(--card);
    border:1px solid var(--border);
    border-radius:16px;
    padding:35px;
    box-shadow:0 20px 50px rgba(0,0,0,0.5);
    animation:fadeUp .4s ease;
    position:relative;
    z-index:2;
}

h2{
    text-align:center;
    margin-bottom:20px;
    font-size:22px;
}

p{
    text-align:center;
    color:var(--muted);
    font-size:13px;
    margin-bottom:20px;
}

.input-group{
    position:relative;
}

input{
    width:100%;
    padding:14px;
    border-radius:10px;
    border:1px solid var(--border);
    background:#0b1220;
    color:#fff;
    outline:none;
    transition:.3s;
}

input:focus{
    border-color:var(--primary);
    box-shadow:0 0 0 4px rgba(56,189,248,0.15);
}

.eye{
    position:absolute;
    right:12px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
    color:var(--muted);
}

button{
    width:100%;
    margin-top:18px;
    padding:14px;
    border:none;
    border-radius:10px;
    background:linear-gradient(135deg,var(--primary),#0ea5e9);
    color:#001018;
    font-weight:600;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    transform:translateY(-2px);
}

@keyframes fadeUp{
    from{opacity:0; transform:translateY(10px);}
    to{opacity:1; transform:translateY(0);}
}
</style>

</head>

<body>

<div class="card">

    <h2>Reset Password</h2>
    <p>Create a new secure password</p>

    <form method="POST" action="update_pass.php">

        <input type="hidden" name="token"
               value="<?= htmlspecialchars($token) ?>">

        <div class="input-group">
            <input type="password" id="password" name="new_password"
                   placeholder="New Password" required>

            <span class="eye" onclick="togglePassword()">👁️</span>
        </div>

        <button type="submit">Update Password</button>

    </form>

</div>

<script>
function togglePassword(){
    const pass = document.getElementById("password");
    pass.type = pass.type === "password" ? "text" : "password";
}
</script>

</body>
</html>
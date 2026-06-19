<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* =========================
   CSRF TOKEN GENERATION
========================= */
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/* =========================
   REDIRECT IF LOGGED IN
========================= */
if (!empty($_SESSION["user_id"])) {
    header("Location: ../index.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — PopuTrack</title>

    <link rel="stylesheet" href="../Assets/css/auth.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="login-wrapper">

<!-- Background Glow -->
<div class="bg-glow-1"></div>
<div class="bg-glow-2"></div>

<div class="login-box">

    <div class="login-brand">
        <h2>Popu<span>Track</span></h2>
        <p>Population Management Platform</p>
    </div>

    <!-- ERROR MESSAGE -->
    <?php if (!empty($_GET['error'])): ?>
        <div class="form-error-msg">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <?= htmlspecialchars($_GET['error']); ?>
        </div>
    <?php endif; ?>

    <!-- LOGIN FORM -->
    <form method="POST" action="login_process.php" autocomplete="off">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION['csrf_token']); ?>">

        <!-- EMAIL -->
        <div class="form-group">
            <label>Email Address</label>
            <div class="input-icon-wrapper">
                <i class="fa-regular fa-envelope field-icon"></i>
                <input type="email"
                       name="email"
                       placeholder="name@company.com"
                       required
                       autocomplete="username">
            </div>
        </div>

        <!-- PASSWORD -->
        <div class="form-group">
            <label>Password</label>
            <div class="input-icon-wrapper">
                <i class="fa-solid fa-lock field-icon"></i>
                <input type="password"
                       id="passwordField"
                       name="pwd"
                       placeholder="••••••••"
                       required
                       autocomplete="current-password">

                <i class="fa-regular fa-eye toggle-password"
                   id="togglePasswordBtn"></i>
            </div>
        </div>

        <!-- BUTTONS -->
        <button type="submit" name="submit" class="prime-btn">
            Login to Dashboard
            <i class="fa-solid fa-arrow-right-to-bracket" style="margin-left:8px;"></i>
        </button>

        <a href="./sign_up.php" class="prime-btn" style="margin-top:10px;">
            Create Account
            <i class="fa-solid fa-user-plus" style="margin-left:8px;"></i>
        </a>

    </form>

    <!-- FORGOT PASSWORD -->
    <div class="recovery-link">
        <a href="forget_pass.php">Forgot Password?</a>
    </div>

</div>

<!-- PASSWORD TOGGLE SCRIPT -->
<script>
const toggleBtn = document.getElementById('togglePasswordBtn');
const passwordField = document.getElementById('passwordField');

toggleBtn.addEventListener('click', function () {
    const isPassword = passwordField.type === 'password';
    passwordField.type = isPassword ? 'text' : 'password';

    this.classList.toggle('fa-eye');
    this.classList.toggle('fa-eye-slash');
});
</script>

</body>
</html>
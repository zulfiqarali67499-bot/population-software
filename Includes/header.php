<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>PopuTrack</title>

<link rel="stylesheet" href="/Php/Population/Assets/css/style.css">
</head>

<body>

<header class="main-header">
    <nav class="navbar">

        <!-- LOGO -->
        <div class="logo">
            <h1>PopuTrack</h1>
        </div>

        <!-- MENU -->
        <ul class="nav-list">

            <li><a href="/Php/Population/index.php">Dashboard</a></li>
            <li><a href="/Php/Population/Modules/add_person.php">Add Person</a></li>
            <li><a href="/Php/Population/Modules/view_all.php">View Records</a></li>
            <li><a href="/Php/Population/Modules/reports.php">Reports</a></li>
            <li><a href="/Php/Population/Authentication/logout.php" class="logout">Logout</a></li>

        </ul>

        <!-- MOBILE BUTTON -->
        <div class="menu-toggle" onclick="toggleMenu()" style='visibility:hidden'>☰</div>

    </nav>
</header>

<script>
function toggleMenu(){
    document.querySelector(".nav-list").classList.toggle("active");
}
</script>

</body>
</html>
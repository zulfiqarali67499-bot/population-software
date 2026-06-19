<?php
include_once("../Config/conn.php");

/* =========================
   SAFE QUERY EXECUTION
========================= */
$sql = "
SELECT
COUNT(*) AS total_population,
SUM(gender='Male') AS total_males,
SUM(gender='Female') AS total_females,
SUM(marital_status='Married') AS total_married,
SUM(marital_status='Single') AS total_single,
AVG(family_members) AS avg_family
FROM people
";

$result = mysqli_query($conn, $sql);

/* =========================
   ERROR HANDLING
========================= */
if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}

$data = mysqli_fetch_assoc($result);

/* =========================
   SAFE DEFAULT VALUES
========================= */
$total_population = $data['total_population'] ?? 0;
$total_males      = $data['total_males'] ?? 0;
$total_females    = $data['total_females'] ?? 0;
$total_married    = $data['total_married'] ?? 0;
$total_single     = $data['total_single'] ?? 0;
$avg_family       = $data['avg_family'] ?? 0;

$avg_family = round($avg_family, 1);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports</title>

    <link rel="stylesheet" href="../Assets/css/reports.css">
</head>

<body>

<?php include_once("../Includes/header.php"); ?>

<div class="dashboard-container">

    <div class="welcome-header">
        <h2>Reports Dashboard</h2>
        <p>Population statistics overview</p>
    </div>

    <div class="stats-grid">

        <div class="stat-card">
            <h3>Total Population</h3>
            <h1><?php echo htmlspecialchars($total_population); ?></h1>
        </div>

        <div class="stat-card">
            <h3>Total Males</h3>
            <h1><?php echo htmlspecialchars($total_males); ?></h1>
        </div>

        <div class="stat-card">
            <h3>Total Females</h3>
            <h1><?php echo htmlspecialchars($total_females); ?></h1>
        </div>

        <div class="stat-card">
            <h3>Married People</h3>
            <h1><?php echo htmlspecialchars($total_married); ?></h1>
        </div>

        <div class="stat-card">
            <h3>Single People</h3>
            <h1><?php echo htmlspecialchars($total_single); ?></h1>
        </div>

        <div class="stat-card">
            <h3>Avg Family Members</h3>
            <h1><?php echo htmlspecialchars($avg_family); ?></h1>
        </div>

    </div>

</div>

<?php include_once("../Includes/footer.php"); ?>

</body>
</html>
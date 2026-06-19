<?php
include_once("Authentication/check_auth.php");
include_once("Config/conn.php");

/* ==============================
   STATS QUERY
============================== */
$sql = "
SELECT 
COUNT(*) as total,
SUM(gender='Male') as male,
SUM(gender='Female') as female,
SUM(marital_status='Married') as married
FROM people
";

$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);

$total   = $data['total'] ?? 0;
$male    = $data['male'] ?? 0;
$female  = $data['female'] ?? 0;
$married = $data['married'] ?? 0;

/* ==============================
   PEOPLE DATA (FIXED)
============================== */
$q_people = mysqli_query($conn, "
    SELECT * 
    FROM people 
    ORDER BY id DESC
");

/* ==============================
   HEADER
============================== */
include_once("Includes/header.php");
?>

<div class="dashboard-container">

    <div class="welcome-header">
        <h2>
            Welcome back, <?php echo htmlspecialchars($_SESSION["name"]); ?> 👋
        </h2>
        <p>Real-time population statistics dashboard</p>
    </div>

    <!-- STATS -->
    <div class="stat-cards-grid">

        <div class="stat-card">
            <span>Total Population</span>
            <h2><?php echo number_format($total); ?></h2>
        </div>

        <div class="stat-card">
            <span>Male</span>
            <h2><?php echo number_format($male); ?></h2>
        </div>

        <div class="stat-card">
            <span>Female</span>
            <h2><?php echo number_format($female); ?></h2>
        </div>

        <div class="stat-card">
            <span>Married</span>
            <h2><?php echo number_format($married); ?></h2>
        </div>

    </div>

    <div class="combine">
        <h1>Population Records</h1>
    </div>

    <div class="table-wrapper">
        <table border="1">

            <thead>
                <tr>
                    <th>S.N</th>
                    <th>Full Name</th>
                    <th>Father Name</th>
                    <th>CNIC</th>
                    <th>Gender</th>
                    <th>DOB</th>
                    <th>Marital Status</th>
                    <th>Phone</th>
                    <th>Occupation</th>
                    <th>City</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            <?php if (mysqli_num_rows($q_people) > 0) { ?>

                <?php $sn = 1; ?>

                <?php while ($row = mysqli_fetch_assoc($q_people)) { ?>

                    <tr>
                        <td><?php echo $sn++; ?></td>

                        <td><?php echo htmlspecialchars($row["full_name"]); ?></td>
                        <td><?php echo htmlspecialchars($row["father_name"]); ?></td>
                        <td><?php echo htmlspecialchars($row["cnic"]); ?></td>
                        <td><?php echo htmlspecialchars($row["gender"]); ?></td>
                        <td><?php echo htmlspecialchars($row["date_of_birth"]); ?></td>
                        <td><?php echo htmlspecialchars($row["marital_status"]); ?></td>
                        <td><?php echo htmlspecialchars($row["phone"]); ?></td>
                        <td><?php echo htmlspecialchars($row["occupation"]); ?></td>
                        <td><?php echo htmlspecialchars($row["city"]); ?></td>

                        <td>
                            <a href="/Php/Population/Modules/edit.php?id=<?php echo $row['id']; ?>">
                                Edit
                            </a>

                            ||

                            <a href="/Php/Population/Modules/query.php?dp=<?php echo $row['id']; ?>"
                               onclick="return confirm('Delete this record?')">
                                Delete
                            </a>
                        </td>
                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="11" style="color:red; text-align:center;">
                        No record found
                    </td>
                </tr>

            <?php } ?>

            </tbody>

        </table>
    </div>

</div>

<?php include_once("Includes/footer.php"); ?>
```php
<?php
include_once("../Config/conn.php");

/* =========================
   GET FILTER VALUES
========================= */
$gender  = $_GET['gender'] ?? '';
$marital = $_GET['marital_status'] ?? '';
$city    = $_GET['city'] ?? '';
$search  = $_GET['search'] ?? '';

/* =========================
   BASE QUERY
========================= */
$sql = "SELECT * FROM people WHERE 1=1";
$params = [];
$types  = "";

/* =========================
   APPLY FILTERS
========================= */
if ($gender !== '') {
    $sql .= " AND gender = ?";
    $params[] = $gender;
    $types .= "s";
}

if ($marital !== '') {
    $sql .= " AND marital_status = ?";
    $params[] = $marital;
    $types .= "s";
}

if ($city !== '') {
    $sql .= " AND city LIKE ?";
    $params[] = "%$city%";
    $types .= "s";
}

if ($search !== '') {
    $sql .= " AND full_name LIKE ?";
    $params[] = "%$search%";
    $types .= "s";
}

$sql .= " ORDER BY id DESC";

/* =========================
   EXECUTE QUERY
========================= */
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Query Error : " . mysqli_error($conn));
}

if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Records</title>

    <link rel="stylesheet" href="../Assets/css/dashboard.css">

</head>
<body>

<?php include_once("../Includes/header.php"); ?>

<div class="dashboard-container">

    <!-- PAGE HEADER -->
    <div class="welcome-header">

        <h2>Population Records</h2>

        <p>
            Search, filter and manage all registered citizens
        </p>

    </div>


    <!-- FILTER FORM -->
    <form method="GET" class="filter-box">

        <input
            type="text"
            name="search"
            placeholder="Search Name..."
            value="<?= htmlspecialchars($search); ?>"
        >

        <select name="gender">

            <option value="">All Gender</option>

            <option value="Male"
                <?= ($gender=="Male") ? "selected" : ""; ?>>
                Male
            </option>

            <option value="Female"
                <?= ($gender=="Female") ? "selected" : ""; ?>>
                Female
            </option>

        </select>


        <select name="marital_status">

            <option value="">Marital Status</option>

            <option value="Single"
                <?= ($marital=="Single") ? "selected" : ""; ?>>
                Single
            </option>

            <option value="Married"
                <?= ($marital=="Married") ? "selected" : ""; ?>>
                Married
            </option>

            <option value="Divorced"
                <?= ($marital=="Divorced") ? "selected" : ""; ?>>
                Divorced
            </option>

        </select>


        <input
            type="text"
            name="city"
            placeholder="City..."
            value="<?= htmlspecialchars($city); ?>"
        >

        <button type="submit">
            Filter
        </button>

        <a href="view_all.php" class="reset-btn">
            Reset
        </a>

    </form>


    <!-- TABLE -->
    <div class="table-wrapper">

        <table>

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Name</th>
                    <th>Father Name</th>
                    <th>Gender</th>
                    <th>CNIC</th>
                    <th>City</th>
                    <th>Phone</th>
                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

            <?php if ($result && mysqli_num_rows($result) > 0) : ?>

                <?php while($row = mysqli_fetch_assoc($result)) : ?>

                    <tr>

                        <td>
                            <?= $row['id']; ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['full_name']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['father_name']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['gender']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['cnic']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['city']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['phone']); ?>
                        </td>

                        <td class="action-btns">

                            <a
                                href="edit.php?id=<?= $row['id']; ?>"
                                class="edit"
                            >
                                Edit
                            </a>

                            <a
                                href="delete.php?dp=<?= $row['id']; ?>"
                                class="delete"
                                onclick="return confirm('Are you sure you want to delete this record?')"
                            >
                                Delete
                            </a>

                        </td>

                    </tr>

                <?php endwhile; ?>

            <?php else : ?>

                <tr>

                    <td colspan="8" class="no-data">
                        No Records Found
                    </td>

                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php include_once("../Includes/footer.php"); ?>

</body>
</html>
```

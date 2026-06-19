<?php
include_once("../Config/conn.php");

/* =========================
   VALIDATE ID
========================= */
if (!isset($_GET["id"]) || empty($_GET["id"])) {
    die("Invalid request");
}

$id = (int) $_GET["id"];

/* =========================
   FETCH RECORD SAFELY
========================= */
$query = "SELECT * FROM people WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);

if (!$stmt) {
    die("Database error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Record not found");
}

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Record</title>

<link rel="stylesheet" href="/Php/Population/Assets/css/form.css">
</head>

<body>

<?php include_once("../Includes/header.php"); ?>

<main class="page-wrapper">

<section class="form-card">

    <div class="form-header">
        <h2>Edit Record</h2>
        <p>Update information below</p>
    </div>

    <form action="./query.php" method="POST" class="data-form">

        <!-- ID -->
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

        <div class="form-grid">

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name"
                    value="<?php echo htmlspecialchars($row['full_name']); ?>" required>
            </div>

            <div class="form-group">
                <label>Father Name</label>
                <input type="text" name="father_name"
                    value="<?php echo htmlspecialchars($row['father_name']); ?>" required>
            </div>

            <div class="form-group">
                <label>CNIC</label>
                <input type="text" name="cnic"
                    value="<?php echo htmlspecialchars($row['cnic']); ?>" required>
            </div>

            <div class="form-group">
                <label>Gender</label>
                <select name="gender" required>
                    <option value="Male" <?php if($row['gender']=="Male") echo "selected"; ?>>Male</option>
                    <option value="Female" <?php if($row['gender']=="Female") echo "selected"; ?>>Female</option>
                </select>
            </div>

            <div class="form-group">
                <label>Date of Birth</label>
                <?php
                    $dob = !empty($row['date_of_birth'])
                        ? date('Y-m-d', strtotime($row['date_of_birth']))
                        : '';
                ?>
                <input type="date" name="dob" value="<?php echo $dob; ?>" required>
            </div>

            <div class="form-group">
                <label>Marital Status</label>
                <select name="marital_status">
                    <option value="Single" <?php if($row['marital_status']=="Single") echo "selected"; ?>>Single</option>
                    <option value="Married" <?php if($row['marital_status']=="Married") echo "selected"; ?>>Married</option>
                    <option value="Divorced" <?php if($row['marital_status']=="Divorced") echo "selected"; ?>>Divorced</option>
                </select>
            </div>

            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone"
                    value="<?php echo htmlspecialchars($row['phone']); ?>" required>
            </div>

            <div class="form-group">
                <label>Occupation</label>
                <input type="text" name="occupation"
                    value="<?php echo htmlspecialchars($row['occupation']); ?>">
            </div>

            <div class="form-group">
                <label>Address</label>
                <input type="text" name="address"
                    value="<?php echo htmlspecialchars($row['address']); ?>">
            </div>

            <div class="form-group">
                <label>Province</label>
                <input type="text" name="province"
                    value="<?php echo htmlspecialchars($row['province']); ?>">
            </div>

            <div class="form-group">
                <label>District</label>
                <input type="text" name="district"
                    value="<?php echo htmlspecialchars($row['district']); ?>">
            </div>

            <div class="form-group">
                <label>Tehsil</label>
                <input type="text" name="tehsil"
                    value="<?php echo htmlspecialchars($row['tehsil']); ?>">
            </div>

            <div class="form-group">
                <label>City</label>
                <input type="text" name="city"
                    value="<?php echo htmlspecialchars($row['city']); ?>">
            </div>

            <div class="form-group">
                <label>Family Members</label>
                <input type="number" name="family_members"
                    value="<?php echo $row['family_members']; ?>" min="1">
            </div>

        </div>

        <button type="submit" name="update">
            Update Record
        </button>

    </form>

</section>

</main>

<?php include_once("../Includes/footer.php"); ?>

</body>
</html>
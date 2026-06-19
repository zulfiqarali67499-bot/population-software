<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create Record</title>

<link rel="stylesheet" href="/Php/Population/Assets/css/form.css">
</head>

<body>

<?php include_once("../Includes/header.php"); ?>

<main class="page-wrapper">

<section class="form-card">

    <div class="form-header">
        <h2>Create Record</h2>
        <p>Fill all required information carefully</p>
    </div>

    <form action="./query.php" method="POST" class="data-form">

        <div class="form-grid">

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" required>
            </div>

            <div class="form-group">
                <label>Father Name</label>
                <input type="text" name="father_name" required>
            </div>

            <!-- FIXED CNIC -->
            <div class="form-group">
                <label>CNIC</label>
                <input type="text"
                       name="cnic"
                       placeholder="12345-1234567-1"
                       required>
            </div>

            <div class="form-group">
                <label>Gender</label>
                <select name="gender" required>
                    <option value="">Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </div>

            <div class="form-group">
                <label>Date of Birth</label>
                <input type="date" name="dob" required>
            </div>

            <div class="form-group">
                <label>Marital Status</label>
                <select name="marital_status">
                    <option value="">Select Status</option>
                    <option value="Single">Single</option>
                    <option value="Married">Married</option>
                    <option value="Divorced">Divorced</option>
                </select>
            </div>

            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" placeholder="03xx-xxxxxxx" required>
            </div>

            <div class="form-group">
                <label>Occupation</label>
                <input type="text" name="occupation">
            </div>

            <div class="form-group">
                <label>Address</label>
                <input type="text" name="address">
            </div>

            <div class="form-group">
                <label>Province</label>
                <input type="text" name="province">
            </div>

            <div class="form-group">
                <label>District</label>
                <input type="text" name="district">
            </div>

            <div class="form-group">
                <label>Tehsil</label>
                <input type="text" name="tehsil">
            </div>

            <div class="form-group">
                <label>City</label>
                <input type="text" name="city">
            </div>

            <div class="form-group">
                <label>Family Members</label>
                <input type="number" name="family_members" min="1" placeholder="e.g. 5">
            </div>

        </div>

        <button type="submit" name="submit">
            Save Record
        </button>

    </form>

</section>

</main>

<?php include_once("../Includes/footer.php"); ?>

</body>
</html>
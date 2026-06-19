<?php
include_once("../Config/conn.php");

/* =========================
   ADD USER
========================= */
if (isset($_POST["sign_up"])) {

    $u_name = $_POST["u_name"];
    $email  = $_POST["email"];
    $pwd    = password_hash($_POST["pwd"], PASSWORD_DEFAULT);
    $p_num  = $_POST["p_num"];

    /* IMAGE */
    $img_name = basename($_FILES["img"]["name"]);
    $img_tmp  = $_FILES["img"]["tmp_name"];

    $folder = "../Uploads/" . $img_name;

    move_uploaded_file($img_tmp, $folder);

    $role   = $_POST["role"];
    $status = $_POST["status"];

    $sql = "INSERT INTO users 
        (u_name, u_email, u_password, u_phone_num, profile_image, u_role, u_status, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssssss",
        $u_name,
        $email,
        $pwd,
        $p_num,
        $img_name,
        $role,
        $status
    );

    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    header("Location: ../Authentication/sign_up.php");
    exit;
}


/* =========================
   ADD PEOPLE
========================= */
if (isset($_POST["submit"])) {

    $sql1 = "INSERT INTO people 
    (full_name, father_name, cnic, gender, date_of_birth, marital_status, phone, occupation, address, province, district, tehsil, city, family_members)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt1 = mysqli_prepare($conn, $sql1);

    mysqli_stmt_bind_param(
        $stmt1,
        "ssssssssssssss",
        $_POST["full_name"],
        $_POST["father_name"],
        $_POST["cnic"],
        $_POST["gender"],
        $_POST["dob"],
        $_POST["marital_status"],
        $_POST["phone"],
        $_POST["occupation"],
        $_POST["address"],
        $_POST["province"],
        $_POST["district"],
        $_POST["tehsil"],
        $_POST["city"],
        $_POST["family_members"]
    );

    mysqli_stmt_execute($stmt1);
    mysqli_stmt_close($stmt1);

    header("Location: ../index.php");
    exit;
}


/* =========================
   UPDATE PEOPLE (FIXED)
========================= */
if (isset($_POST["update"])) {

    $sql1 = "UPDATE people SET
        full_name=?,
        father_name=?,
        cnic=?,
        gender=?,
        date_of_birth=?,
        marital_status=?,
        phone=?,
        occupation=?,
        address=?,
        province=?,
        district=?,
        tehsil=?,
        city=?,
        family_members=?
        WHERE id=?";

    $stmt1 = mysqli_prepare($conn, $sql1);

    mysqli_stmt_bind_param(
        $stmt1,
        "ssssssssssssssi",
        $_POST["full_name"],
        $_POST["father_name"],
        $_POST["cnic"],
        $_POST["gender"],
        $_POST["dob"],
        $_POST["marital_status"],
        $_POST["phone"],
        $_POST["occupation"],
        $_POST["address"],
        $_POST["province"],
        $_POST["district"],
        $_POST["tehsil"],
        $_POST["city"],
        $_POST["family_members"],
        $_POST["id"]
    );

    mysqli_stmt_execute($stmt1);
    mysqli_stmt_close($stmt1);

    header("Location: ../index.php");
    exit;
}


/* =========================
   DELETE PEOPLE (FIXED)
========================= */
if (isset($_GET["dp"])) {

    $id = (int) $_GET["dp"];

    $sql = "DELETE FROM people WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);

    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    header("Location: ../index.php");
    exit;
}
?>
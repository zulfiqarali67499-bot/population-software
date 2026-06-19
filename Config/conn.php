<?php

/* =====================================
   DATABASE CONFIG (CENTRALIZED)
===================================== */
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "population";

/* =====================================
   CREATE CONNECTION
===================================== */
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

/* =====================================
   CHECK CONNECTION
===================================== */
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

/* =====================================
   SET UTF-8 (IMPORTANT FOR URDU / CNIC)
===================================== */
$conn->set_charset("utf8mb4");

?>
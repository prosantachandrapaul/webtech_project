<?php
session_start();
if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") != "staff") {
    header("Location: login.php");
    exit();
}
require_once __DIR__ . "/../models/Staff.php";
$staffModel = new Staff($conn);
$me = $staffModel->findUser($_SESSION["user_id"]);
$staff = $staffModel->findStaff($_SESSION["user_id"]);
if ($staff) { $staffModel->assignAvailableCases($staff["staff_id"]); }
if (!$me || $me["status"] != "active") {
    session_destroy();
    header("Location: login.php");
    exit();
}
// Existing registration normally creates this profile row; create it if it is missing.
if (!$staff) {
    mysqli_query($conn, "INSERT INTO staff (user_id) VALUES (".(int)$_SESSION["user_id"].")");
    $staff = $staffModel->findStaff($_SESSION["user_id"]);
}
if (!$staff) { die("Staff profile could not be loaded."); }
$stats = $staffModel->dashboard($staff["staff_id"]);
require __DIR__ . "/../views/staff.php";
?>
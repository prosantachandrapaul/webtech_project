<?php
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: login.php");
    exit();
}
require_once __DIR__ . "/../models/Admin.php";
$admin = new Admin($conn);
$me = $admin->findUser($_SESSION["user_id"]);
if (!$me || $me["status"] != "active") {
    header("Location: login.php");
    exit();
}
$message = "";
$reports = [
"Users by role" => $admin->countBy("user", "role"),
"Users by status" => $admin->countBy("user", "status"),
"Lawyer verification" => $admin->countBy("lawyers", "verification_status"),
"Cases by status" => $admin->countBy("cases", "status"),
"Cases by category" => $admin->casesByCategory(),
"Complaints by status" => $admin->countBy("complaints", "status"),
"Appointments by status" => $admin->countBy("appointments", "status")
];
$recent = $admin->recentUsers();
require __DIR__ . "/../views/reports.php";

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
$stats = [
"Clients" => $admin->count("user", "role='client'"),
"Lawyers" => $admin->count("user", "role='lawyer'"),
"Lawyers waiting for verification" => $admin->count("lawyers", "verification_status='pending'"),
"Admins waiting for approval" => $admin->count("user", "role='admin' AND status='pending'"),
"Ongoing cases" => $admin->count("cases", "status<>'closed'"),
"Unresolved complaints" => $admin->count("complaints", "status<>'resolved'")
];
require __DIR__ . "/../views/dashboard.php";

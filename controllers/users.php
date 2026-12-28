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
$roles = ["client", "lawyer", "staff", "admin"];
$role = in_array($_GET["role"] ?? "", $roles) ? $_GET["role"] : "client";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = (int)$_POST["id"];
    if ($id == $me["user_id"]) {
        $message = "You cannot deactivate your own account.";
    }
    else {
        $admin->setStatus($id, $_POST["status"] == "active" ? "active" : "inactive");
        $message = "Status updated.";
    }
}
$users = $admin->users($role);
require __DIR__ . "/../views/users.php";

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
$user = $admin->findUser($_GET["id"] ?? 0);
if (!$user) {
     header("Location: users.php");
     exit();
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user["full_name"] = trim($_POST["name"]);
    $user["email"] = trim($_POST["email"]);
    $user["phone"] = trim($_POST["phone"]);
    if ($user["full_name"] == "" || $user["email"] == "") {
        $message = "Name and email are required.";
    }
    else if ($admin->emailTaken($user["email"], $user["user_id"])) {
        $message = "This email is already used.";
    }
    else {
        $admin->updateUser($user["user_id"], $user["full_name"], $user["email"], $user["phone"]);
        $message = "Account updated.";
    }
}
require __DIR__ . "/../views/editUser.php";
?>
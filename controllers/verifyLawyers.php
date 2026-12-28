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
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = (int)$_POST["id"];
    $licence = trim($_POST["licence"]);
    $status = isset($_POST["verify"]) ? "verified" : "rejected";
    if ($status == "verified" && $licence == "") {
        $message = "Bar licence number is required to verify.";
    }
    else if ($licence != "" && $admin->licenceTaken($licence, $id)) {
        $message = "This licence number belongs to another lawyer.";
    }
    else {
        $admin->verifyLawyer($id, $status, $licence, $me["user_id"]);
        $message = "Lawyer $status.";
    }
}
$lawyers = $admin->lawyers();
require __DIR__ . "/../views/verifyLawyers.php";

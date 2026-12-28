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
    $status = $_POST["status"];
    $note = trim($_POST["note"]);
    if (!in_array($status, ["open", "in_review", "resolved"])) {
        $message = "Invalid status.";
    }
    else if ($status == "resolved" && $note == "") {
        $message = "Write a resolution note first.";
    }
    else {
        $admin->updateComplaint($_POST["id"], $status, $note, $me["user_id"]);
        $message = "Complaint updated.";
    }
}
$complaints = $admin->complaints();
require __DIR__ . "/../views/complaints.php";

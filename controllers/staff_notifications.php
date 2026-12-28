<?php
session_start();
if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") != "staff") {
    header("Location: login.php"); exit();
}
require_once __DIR__ . "/../models/Staff.php";
$staffModel = new Staff($conn);
$me = $staffModel->findUser($_SESSION["user_id"]);
$staff = $staffModel->findStaff($_SESSION["user_id"]);
if ($staff) { $staffModel->assignAvailableCases($staff["staff_id"]); }
if (!$me || !$staff || $me["status"] != "active") {
    header("Location: login.php"); exit();
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ok = $staffModel->sendNotification($_POST["case_id"] ?? 0, $staff["staff_id"], $_SESSION["user_id"], $_POST["sendTo"] ?? "Client", trim($_POST["message"] ?? ""));
    $_SESSION["flash"] = $ok ? "Notification sent!" : "Could not send notification. Check the selected case and its client/lawyer.";
    header("Location: staff_notifications.php"); exit();
}
$notifications = $staffModel->notifications($_SESSION["user_id"]);
$caseOptions = $staffModel->caseOptions($staff["staff_id"]);
require __DIR__ . "/../views/staff_notifications.php";
?>
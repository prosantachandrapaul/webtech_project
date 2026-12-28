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
    $action = $_POST["action"] ?? "";
    if ($action == "add") {
        $ok = $staffModel->addHearing($_POST["case_id"] ?? 0, $staff["staff_id"], $_POST["hearDate"] ?? "", $_POST["hearTime"] ?? "", trim($_POST["hearLocation"] ?? ""));
        $_SESSION["flash"] = $ok ? "Hearing scheduled!" : "Could not schedule hearing.";
    } elseif ($action == "update") {
        $ok = $staffModel->updateHearing($_POST["hearing_id"] ?? 0, $staff["staff_id"], $_POST["hearDate"] ?? "", $_POST["hearTime"] ?? "", trim($_POST["hearLocation"] ?? ""));
        $_SESSION["flash"] = $ok ? "Hearing details updated!" : "Could not update hearing.";
    } elseif ($action == "delete") {
        $ok = $staffModel->deleteHearing($_POST["hearing_id"] ?? 0, $staff["staff_id"]);
        $_SESSION["flash"] = $ok ? "Hearing deleted." : "Could not delete hearing.";
    }
    header("Location: staff_hearings.php"); exit();
}
$hearings = $staffModel->hearings($staff["staff_id"]);
$caseOptions = $staffModel->caseOptions($staff["staff_id"]);
require __DIR__ . "/../views/staff_hearings.php";
?>
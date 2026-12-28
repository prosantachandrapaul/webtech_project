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
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST["action"] ?? "";
    if ($action == "add") {
        $result = $staffModel->addCase($staff["staff_id"], trim($_POST["title"] ?? ""), trim($_POST["client"] ?? ""), trim($_POST["lawyer"] ?? ""));
        $_SESSION["flash"] = ($result === true) ? "Case record added!" : $result;
    } elseif ($action == "update") {
        $ok = $staffModel->updateCase($_POST["case_id"] ?? 0, $staff["staff_id"], $_SESSION["user_id"], trim($_POST["title"] ?? ""), $_POST["status"] ?? "open");
        $_SESSION["flash"] = $ok ? "Case details/status updated!" : "Could not update this case.";
    } elseif ($action == "delete") {
        $ok = $staffModel->deleteAssignment($_POST["case_id"] ?? 0, $staff["staff_id"]);
        $_SESSION["flash"] = $ok ? "Case removed from your assigned list." : "Could not remove this case.";
    }
    header("Location: staff_cases.php"); exit();
}
$search = trim($_GET["search"] ?? "");
$cases = $staffModel->cases($staff["staff_id"], $search);
require __DIR__ . "/../views/staff_cases.php";
?>
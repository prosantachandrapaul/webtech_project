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
$status = $_GET["status"] ?? "ongoing";
$cases = $admin->cases($status);
$id = (int)($_GET["id"] ?? 0);
$updates = $id ? $admin->caseUpdates($id) : [];
$hearings = $id ? $admin->hearings($id) : [];
require __DIR__ . "/../views/cases (2).php";

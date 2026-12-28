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
$edit = ["category_id" => 0, "name" => "", "description" => ""];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["delete"])) {
        $message = $admin->deleteCategory($_POST["id"]) ? "Category removed." : "Category is in use, cannot remove.";
    }
     else {
        $id = (int)$_POST["id"];
        $name = trim($_POST["name"]);
        if ($name == "") {
            $message = "Enter category name.";
        }
        else if ($admin->categoryExists($name, $id)) {
            $message = "Category already exists.";
        }
        else {
            $admin->saveCategory($id, $name, trim($_POST["description"]));
            $message = "Category saved.";
        }
    }
}
$categories = $admin->categories();
foreach ($categories as $c)
if ($c["category_id"] == ($_GET["edit"] ?? 0)) {
    $edit = $c;
}
require __DIR__ . "/../views/categories.php";

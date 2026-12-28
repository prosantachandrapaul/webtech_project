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
    if ($action == "add" && isset($_FILES["docFile"]) && $_FILES["docFile"]["error"] == UPLOAD_ERR_OK) {
        $file = $_FILES["docFile"];
        $allowed = ["pdf", "doc", "docx", "jpg", "jpeg", "png"];
        $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed, true)) {
            $_SESSION["flash"] = "Only PDF, DOC, DOCX, JPG and PNG files are allowed.";
        } elseif ($file["size"] > 10 * 1024 * 1024) {
            $_SESSION["flash"] = "File size must be 10 MB or less.";
        } else {
            $uploadDir = __DIR__ . "/../uploads/documents";
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $newName = uniqid("document_", true) . "." . $ext;
            $relative = "uploads/documents/" . $newName;
            if (move_uploaded_file($file["tmp_name"], __DIR__ . "/../" . $relative)) {
                $ok = $staffModel->addDocument($_POST["case_id"] ?? 0, $staff["staff_id"], $_SESSION["user_id"], $file["name"], $relative, $_POST["docType"] ?? "Other");
                $_SESSION["flash"] = $ok ? "Document added!" : "Could not save document.";
                if (!$ok) @unlink(__DIR__ . "/../" . $relative);
            } else $_SESSION["flash"] = "File upload failed.";
        }
    } elseif ($action == "delete") {
        $ok = $staffModel->deleteDocument($_POST["document_id"] ?? 0, $staff["staff_id"]);
        $_SESSION["flash"] = $ok ? "Document deleted." : "Could not delete document.";
    } else $_SESSION["flash"] = "Please choose a document file.";
    header("Location: staff_documents.php"); exit();
}
$documents = $staffModel->documents($staff["staff_id"]);
$caseOptions = $staffModel->caseOptions($staff["staff_id"]);
require __DIR__ . "/../views/staff_documents.php";
?>
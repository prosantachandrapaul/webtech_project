
<?php
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "lawyer")
{
    header("Location: login.php");
    exit();
}
require_once __DIR__ . '/../models/db.php';
$userId = $_SESSION["user_id"];
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $caseId = $_POST["docCase"];
    $title = $_POST["docTitle"];
    $fileName = $_FILES["docFile"]["name"];
    $tempName = $_FILES["docFile"]["tmp_name"];
    if (empty($caseId) || empty($title) || empty($fileName))
    {
        $message = "Please fill up all fields";
    }
    else
    {
        if (!is_dir("uploads"))
        {
            mkdir("uploads");
        }
        $filePath = "uploads/" . basename($fileName);
        if (move_uploaded_file($tempName, $filePath))
        {
            $title = mysqli_real_escape_string($conn, $title);
            $filePath = mysqli_real_escape_string($conn, $filePath);
            $sql = "INSERT INTO documents
            (case_id, uploaded_by, file_name, file_path)
            VALUES('$caseId', '$userId', '$title', '$filePath')";
            if (mysqli_query($conn, $sql))
            {
                $message = "Document Uploaded";
            }
            else
            {
                $message = "Database Error";
            }
        }
        else
        {
            $message = "File Upload Failed";
        }
    }
}
$lawyerSql = "SELECT lawyer_id FROM lawyers
              WHERE user_id='$userId'";
$lawyerResult = mysqli_query($conn, $lawyerSql);
$lawyer = mysqli_fetch_assoc($lawyerResult);
if (!$lawyer)
{
    die("Lawyer not found");
}
$lawyerId = $lawyer["lawyer_id"];
?>
<?php
require __DIR__ . '/../views/documents.php';

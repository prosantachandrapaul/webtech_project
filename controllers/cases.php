
<?php
session_start();
require_once __DIR__ . '/../models/db.php';
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "lawyer")
{
    header("Location: login.php");
    exit();
}
$userId = (int)$_SESSION["user_id"];
$sql = mysqli_query($conn,
"SELECT lawyer_id FROM lawyers WHERE user_id='$userId'");
$lawyer = mysqli_fetch_assoc($sql);
if (!$lawyer) {
    die("Lawyer not found.");
}
$lawyerId = (int)$lawyer["lawyer_id"];
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $caseId = (int)$_POST["statusCase"];
    $newStatus = $_POST["newStatus"];
    $allowedStatus = array(
    "open",
    "in_progress",
    "closed"
    );
    if (empty($caseId) || !in_array($newStatus, $allowedStatus))
    {
        $message = "Select Case and Status";
    }
    else
    {
        $sql = "UPDATE cases
                SET status='$newStatus'
                WHERE case_id='$caseId'
                AND request_id IN
                (
                    SELECT request_id
                    FROM hiring_requests
                    WHERE lawyer_id='$lawyerId'
                )";
        if (mysqli_query($conn, $sql) && mysqli_affected_rows($conn) >= 0)
        {
            $message = "Case Status Updated";
        }
        else
        {
            $message = "Update Failed";
        }
    }
}
$caseSql = "SELECT c.*
            FROM cases c
            JOIN hiring_requests h
            ON c.request_id=h.request_id
            WHERE h.lawyer_id='$lawyerId'";
$result = mysqli_query($conn, $caseSql);
?>
<?php
require __DIR__ . '/../views/cases.php';


<?php
session_start();
require_once __DIR__ . '/../models/db.php';
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "lawyer")
{
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION["user_id"];
$user_sql = "SELECT * FROM user WHERE user_id='$user_id'";
$user_result = mysqli_query($conn, $user_sql);
$user = mysqli_fetch_assoc($user_result);
$lawyer_sql = "SELECT lawyer_id FROM lawyers WHERE user_id='$user_id'";
$lawyer_result = mysqli_query($conn, $lawyer_sql);
$lawyer = mysqli_fetch_assoc($lawyer_result);
$lawyer_id = $lawyer["lawyer_id"];
$request_sql = "SELECT COUNT(*) AS total FROM hiring_requests
WHERE lawyer_id='$lawyer_id' AND status='pending'";
$request_result = mysqli_query($conn, $request_sql);
$request = mysqli_fetch_assoc($request_result);
$case_sql = "SELECT COUNT(*) AS total FROM cases
WHERE request_id IN
(SELECT request_id FROM hiring_requests WHERE lawyer_id='$lawyer_id')
AND status='open'";
$case_result = mysqli_query($conn, $case_sql);
$cases = mysqli_fetch_assoc($case_result);
$appointment_sql = "SELECT COUNT(*) AS total FROM appointments
WHERE availability_id IN
(SELECT availability_id FROM lawyer_availability WHERE lawyer_id='$lawyer_id')";
$appointment_result = mysqli_query($conn, $appointment_sql);
$appointments = mysqli_fetch_assoc($appointment_result);
$document_sql = "SELECT COUNT(*) AS total FROM documents
WHERE uploaded_by='$user_id'";
$document_result = mysqli_query($conn, $document_sql);
$documents = mysqli_fetch_assoc($document_result);
?>
<?php
require __DIR__ . '/../views/lawyer.php';
?>
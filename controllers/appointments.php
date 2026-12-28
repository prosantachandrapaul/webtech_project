
<?php
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "lawyer")
{
    header("Location: login.php");
    exit();
}
require_once __DIR__ . '/../models/db.php';
$userId = $_SESSION["user_id"];
$sql = mysqli_query($conn,
"SELECT lawyer_id FROM lawyers WHERE user_id='$userId'");
$lawyer = mysqli_fetch_assoc($sql);
if (!$lawyer)
{
    die("Lawyer not found");
}
$lawyerId = $lawyer["lawyer_id"];
?>
<?php
require __DIR__ . '/../views/appointments.php';

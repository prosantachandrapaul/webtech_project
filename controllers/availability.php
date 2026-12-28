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
    $date = $_POST["availDate"];
    $start = $_POST["startTime"];
    $end = $_POST["endTime"];
    if (empty($date) || empty($start) || empty($end))
    {
        $message = "Please fill up all fields";
    }
    elseif ($end <= $start)
    {
        $message = "End Time must be greater than Start Time";
    }
    else
    {
        $sql = "INSERT INTO lawyer_availability
        (lawyer_id, available_date, start_time, end_time)
        VALUES ('$lawyerId', '$date', '$start', '$end')";
        if (mysqli_query($conn, $sql))
        {
            $message = "Availability Added Successfully";
        }
        else
        {
            $message = "Failed to Add Availability";
        }
    }
}
?>
<?php
require __DIR__ . '/../views/availability.php';

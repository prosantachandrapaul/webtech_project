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
    $clientId = $_POST["msgClient"];
    $subject = $_POST["msgSubject"];
    $body = $_POST["msgBody"];
    if (empty($clientId) || empty($subject) || empty($body))
    {
        $message = "Please fill up all fields";
    }
    else
    {
        $text = mysqli_real_escape_string(
        $conn,
        "Subject: " . $subject . " Message: " . $body
        );
        $sql = "INSERT INTO messages
                (sender_id, receiver_id, message_text)
                VALUES('$userId', '$clientId', '$text')";
        if (mysqli_query($conn, $sql))
        {
            $message = "Message Sent";
        }
        else
        {
            $message = "Message Failed";
        }
    }
}
?>
<?php
require __DIR__ . '/../views/messages.php';

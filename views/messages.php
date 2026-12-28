<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Messages - Lawyer Portal</title>

    <link rel="stylesheet" href="../views/css/style.css">

</head>

<body>

<div class="container">

    <div class="sidebar">

        <h3>Lawyer Panel</h3>

        <a href="lawyer.php">Dashboard</a>

        <a href="profile.php">Profile</a>

        <a href="availability.php">Availability</a>

        <a href="cases.php">Cases</a>

        <a href="documents.php">Documents</a>

        <a href="appointments.php">Appointments</a>

        <a href="messages.php" class="active">Messages</a>

        <a href="requests.php">Hiring Requests</a>

        <a href="logout.php" class="logout">Logout</a>

    </div>

    <div class="main">

        <div class="top">

            <h3>
                Log in,
                <?php echo htmlspecialchars($_SESSION["full_name"]);
 ?>
            </h3>

        </div>

        <hr>

        <h3>Messages</h3>

        <div class="form-box">

            <h3>Send Message to Client</h3>

            <form id="messageForm"
                  method="post"
                  action="messages.php">

                <div class="field">

                    <label for="msgClient">Client</label>

                    <select name="msgClient" id="msgClient">

                        <option value="">Select Client</option>

                        <?php
$result = mysqli_query($conn,
"SELECT user_id, full_name
                             FROM user
                             WHERE role='client'");
while ($row = mysqli_fetch_assoc($result))
{
    ?>

                        <option value="<?php echo $row["user_id"];
     ?>">

                            <?php
 echo htmlspecialchars($row["full_name"]);
    ?>

                        </option>

                        <?php
}
?>

                    </select>

                </div>

                <div class="field">

                    <label for="msgSubject">Subject</label>

                    <input type="text"
                           name="msgSubject"
                           id="msgSubject">

                </div>

                <div class="field">

                    <label for="msgBody">Message</label>

                    <textarea name="msgBody"
                              id="msgBody"
                              rows="3"></textarea>

                </div>

                <button type="submit" id="sendButton">

                    Send

                </button>

                <p class="message" id="messageStatus">

                    <?php
 echo htmlspecialchars($message);
?>

                </p>

            </form>

        </div>

        <div class="chat-box">

            <h3>Message History</h3>

            <?php
$sql = "SELECT m.*, u.full_name
                    FROM messages m
                    JOIN user u
                    ON m.sender_id=u.user_id

                    WHERE m.receiver_id='$userId'
                    OR m.sender_id='$userId'

                    ORDER BY m.sent_at";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0)
{
    while ($row = mysqli_fetch_assoc($result))
    {
        ?>

            <div class="chat-message <?php echo ($row["sender_id"] == $userId) ? "sent" : "";
         ?>">

                <b>
                    <?php
 echo htmlspecialchars($row["full_name"]);
        ?>
                </b>

                <?php
 echo htmlspecialchars($row["message_text"]);
        ?>

            </div>

            <?php
    }
}
else
{
    ?>

            <p>No Messages Found</p>

            <?php
}
?>

        </div>

    </div>

</div>

<div class="footer">

    <hr>

    Copyright &copy; <?php echo date("Y");
 ?>

    Lawyer Management System. All Rights Reserved.

</div>

</body>

</html>
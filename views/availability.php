<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Availability - Lawyer Portal</title>

    <link rel="stylesheet" href="../views/css/style.css">

</head>

<body>

<div class="container">

    <div class="sidebar">

        <h3>Lawyer Panel</h3>

        <a href="lawyer.php">Dashboard</a>

        <a href="profile.php">Profile</a>

        <a href="availability.php" class="active">Availability</a>

        <a href="cases.php">Cases</a>

        <a href="documents.php">Documents</a>

        <a href="appointments.php">Appointments</a>

        <a href="messages.php">Messages</a>

        <a href="requests.php">Hiring Requests</a>

        <a href="logout.php" class="logout">Logout</a>

    </div>

    <div class="main">

        <div class="top">

            <h3>
                Log in, <?php
 echo htmlspecialchars($_SESSION["full_name"]);
?>
            </h3>

        </div>

        <hr>

        <h3>Set Availability</h3>

        <div class="form-box">

            <form id="availabilityForm"
                  method="post"
                  action="availability.php">

                <div class="form-grid">

                    <div class="field">

                        <label for="availDate">Date</label>

                        <input type="date"
                               name="availDate"
                               id="availDate"
                               required>

                    </div>

                    <div class="field">

                        <label for="startTime">Start Time</label>

                        <input type="time"
                               name="startTime"
                               id="startTime"
                               required>

                    </div>

                    <div class="field">

                        <label for="endTime">End Time</label>

                        <input type="time"
                               name="endTime"
                               id="endTime"
                               required>

                    </div>

                </div>

                <button type="submit" id="addSlotButton">
                    Add Slot
                </button>

                <p class="message">
                    <?php echo htmlspecialchars($message);
 ?>
                </p>

            </form>

        </div>

        <div class="table-box">

            <table class="availability-table">

                <tr>

                    <th>Date</th>

                    <th>Start</th>

                    <th>End</th>

                    <th>Status</th>

                </tr>

                <?php
$sql = "SELECT * FROM lawyer_availability
                        WHERE lawyer_id='$lawyerId'";
$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($result))
{
    ?>

                <tr>

                    <td>
                        <?php
 echo htmlspecialchars($row["available_date"]);
    ?>
                    </td>

                    <td>
                        <?php
 echo htmlspecialchars($row["start_time"]);
    ?>
                    </td>

                    <td>
                        <?php
 echo htmlspecialchars($row["end_time"]);
    ?>
                    </td>

                    <td>

                        <?php
    if ($row["is_booked"] == 1)
    {
        echo "Booked";
    }
    else
    {
        echo "Available";
    }
    ?>

                    </td>

                </tr>

                <?php
}
?>

            </table>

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
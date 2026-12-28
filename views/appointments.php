<!DOCTYPE html>
<html>

<head>
    <title>Appointments - Lawyer Portal</title>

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

        <a href="appointments.php" class="active">Appointments</a>

        <a href="messages.php">Messages</a>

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

        <h3>Appointments</h3>

        <div class="table-box">

            <table id="appointmentTable">

                <tr>

                    <th>Appointment ID</th>

                    <th>Date</th>

                    <th>Start Time</th>

                    <th>End Time</th>

                    <th>Status</th>

                    <th>Notes</th>

                </tr>

                <?php
$sql = "SELECT a.*,
                        l.available_date,
                        l.start_time,
                        l.end_time

                        FROM appointments a

                        JOIN lawyer_availability l

                        ON a.availability_id=l.availability_id

                        WHERE l.lawyer_id='$lawyerId'";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0)
{
    while ($row = mysqli_fetch_assoc($result))
    {
        ?>

                <tr>

                    <td>

                        <?php
 echo htmlspecialchars($row["appointment_id"]);
        ?>

                    </td>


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
 echo htmlspecialchars($row["status"]);
        ?>

                    </td>


                    <td>

                        <?php
 echo htmlspecialchars($row["notes"] ?? "");
        ?>

                    </td>

                </tr>

                <?php
    }
}
else
{
    ?>

                <tr>

                    <td colspan="6" align="center">

                        No Appointments Found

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

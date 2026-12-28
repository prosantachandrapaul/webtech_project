<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Cases - Lawyer Portal</title>

    <link rel="stylesheet" href="../views/css/style.css">

</head>

<body>

<div class="container">

    

    <div class="sidebar">

        <h3>Lawyer Panel</h3>

        <a href="lawyer.php">Dashboard</a>

        <a href="profile.php">Profile</a>

        <a href="availability.php">Availability</a>

        <a href="cases.php" class="active">Cases</a>

        <a href="documents.php">Documents</a>

        <a href="appointments.php">Appointments</a>

        <a href="messages.php">Messages</a>

        <a href="requests.php">Hiring Requests</a>

        <a href="logout.php" class="logout">Logout</a>

    </div>

    

    <div class="main">

        <div class="top">

            <h3>
                Log in,
                <?php
 echo htmlspecialchars($_SESSION["full_name"]);
?>
            </h3>

        </div>

        <hr>

        

        <h3>Update Case Status</h3>

        <div class="form-box">

            <form method="post" action="cases.php">

                <div class="form-grid">

                    <div class="field">

                        <label for="statusCase">Case</label>

                        <select name="statusCase"
                                id="statusCase"
                                required>

                            <option value="">
                                Select Case
                            </option>

                            <?php
$dropdownResult = mysqli_query($conn, $caseSql);
while ($row = mysqli_fetch_assoc($dropdownResult))
{
    ?>

                            <option value="<?php echo $row["case_id"];
     ?>">

                                <?php
 echo htmlspecialchars($row["title"]);
    ?>

                            </option>

                            <?php
}
?>

                        </select>

                    </div>

                    <div class="field">

                        <label for="newStatus">New Status</label>

                        <select name="newStatus"
                                id="newStatus"
                                required>

                            <option value="">
                                Select Status
                            </option>

                            <option value="open">
                                Open
                            </option>

                            <option value="in_progress">
                                In Progress
                            </option>

                            <option value="closed">
                                Closed
                            </option>

                        </select>

                    </div>

                    <div class="field">

                        <label for="statusNote">Message to Client</label>

                        <textarea name="statusNote"
                                  id="statusNote"
                                  rows="3"></textarea>

                    </div>

                </div>

                <button type="submit" id="updateStatusButton">
                    Update Status
                </button>

                <p class="message">
                    <?php
 echo htmlspecialchars($message);
?>
                </p>

            </form>

        </div>

        

        <h3>My Cases</h3>

        <div class="table-box">

            <table class="case-table">

                <tr>

                    <th>Case No.</th>

                    <th>Title</th>

                    <th>Description</th>

                    <th>Status</th>

                </tr>

                <?php
while ($row = mysqli_fetch_assoc($result))
{
    ?>

                <tr>

                    <td>
                        <?php
 echo htmlspecialchars($row["case_id"]);
    ?>
                    </td>

                    <td>
                        <?php
 echo htmlspecialchars($row["title"]);
    ?>
                    </td>

                    <td>
                        <?php
 echo htmlspecialchars($row["description"]);
    ?>
                    </td>

                    <td>
                        <?php
 echo htmlspecialchars($row["status"]);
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

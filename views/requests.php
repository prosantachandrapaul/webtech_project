<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Hiring Requests</title>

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

        <a href="messages.php">Messages</a>

        <a href="requests.php" class="active">Hiring Requests</a>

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

        <h3>Hiring Requests</h3>

        <div class="table-box">

            <table>

                <tr>

                    <th>Client</th>

                    <th>Case Type</th>

                    <th>Details</th>

                    <th>Status</th>

                    <th>Action</th>

                </tr>

                <?php
$sql = "SELECT h.*, u.full_name, cc.name AS category_name
                        FROM hiring_requests h
                        LEFT JOIN client c ON h.client_id=c.client_id
                        LEFT JOIN user u ON c.user_id=u.user_id
                        LEFT JOIN case_categories cc ON cc.category_id=h.category_id
                        WHERE h.lawyer_id='$lawyerId'
                        ORDER BY h.requested_at DESC";
$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($result)) {
    ?>

                <tr>

                    <td>
                        <?php echo $row["full_name"];
     ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row["category_name"] ?? "");
     ?>
                    </td>

                    <td>
                        <?php echo $row["description"];
     ?>
                    </td>

                    <td>

                        <?php if ($row["status"] == "accepted") {
         ?>

                            <span class="accepted">

                                Accepted

                            </span>

                        <?php
    }
     else if ($row["status"] == "rejected") {
         ?>

                            <span class="rejected">

                                Rejected

                            </span>

                        <?php
    }
     else {
         ?>

                            <?php echo $row["status"];
         ?>

                        <?php
    }
     ?>

                    </td>

                    <td>

                        <?php if ($row["status"] == "pending") {
         ?>

                            <form method="post" action="requests.php">

                                <input type="hidden" name="requestId"
                                value="<?php echo $row["request_id"];
         ?>">

                                <button type="submit" name="status"
                                value="accepted" class="accept">

                                    Accept

                                </button>

                                <button type="submit" name="status"
                                value="rejected" class="reject">

                                    Reject

                                </button>

                            </form>

                        <?php
    }
     else {
         ?>

                            Done

                        <?php
    }
     ?>

                    </td>

                </tr>

                <?php
}
 ?>

            </table>

        </div>

        <p class="message">

            <?php echo $message;
 ?>

        </p>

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
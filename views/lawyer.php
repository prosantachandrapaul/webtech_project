<!DOCTYPE html>
<html>

<head>

    <title>Lawyer Dashboard</title>

    <link rel="stylesheet" href="../views/css/style.css">

</head>

<body>

<div class="container">

    <div class="sidebar">

        <h3>Lawyer Panel</h3>

        <a href="lawyer.php" class="active">Dashboard</a>

        <a href="profile.php">Profile</a>

        <a href="availability.php">Availability</a>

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
                Log in, <?php echo htmlspecialchars($user["full_name"]);
 ?>
            </h3>

        </div>

        <hr>

        <h3>Dashboard Statistics</h3>

        <div class="cards">

            <div class="card">

                <h2>
                    <?php echo $request["total"];
 ?>
                </h2>

                <p>Pending Requests</p>

            </div>

            <div class="card">

                <h2>
                    <?php echo $cases["total"];
 ?>
                </h2>

                <p>Active Cases</p>

            </div>

            <div class="card">

                <h2>
                    <?php echo $appointments["total"];
 ?>
                </h2>

                <p>Appointments</p>

            </div>

            <div class="card">

                <h2>
                    <?php echo $documents["total"];
 ?>
                </h2>

                <p>Documents</p>

            </div>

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

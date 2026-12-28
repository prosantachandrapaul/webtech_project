<!DOCTYPE html>
<html>
<head>
    <title>Client Dashboard</title>
    <link rel="stylesheet" href="style1.css">
</head>
<body>
    <div class="sidebar">
        <h2>LexTrack Portal</h2>
        <p> 
		    <?php echo $_SESSION["full_name"];
 ?>
		</p>
        <hr>
		<a href="client.php" class="active-link">Dashboard</a>
		<a href="search_lawyer.php">Lawyers</a>
		<a href="submit_detail.php"> Submit Details</a>
		<a href="manage_profile.php"> Manage Profile</a>
        <a href="logout.php" class="logout-link" onclick="logout(); return false;">Logout</a>
    </div>
	
    <div class="main-container">

        <div class="header">
            <h1>Client Dashboard</h1>
            <p>Welcome back, <?php echo htmlspecialchars($_SESSION["full_name"] ?? "Client"); ?></p>
        </div>
        <?php if (!empty($_SESSION['case_message'])): ?>
        <p><?php echo htmlspecialchars($_SESSION['case_message']); unset($_SESSION['case_message']); ?></p>
        <?php endif; ?>
        <div>
            <h2>Dashboard Overview</h2>
            <div class="dashboard-cards">
                <form>
                    <h3>ACTIVE CASES</h3>
                    <p><?php echo $booked_count;
 ?></p>
                </form>
                <form>
                    <h3>HIRED LAWYERS</h3>
                    <p><?php echo $hired_count;
 ?></p>
                </form>
                <form>
                    <h3>UPCOMING HEARING</h3>
                    <p><?php echo $upcoming_hire_date;
 ?></p>
                </form>
            </div>
        </div>

    </div>
</body>
</html>
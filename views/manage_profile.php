<!DOCTYPE html>
<html>
<head>
    <title>Submit Details</title>
    <link rel="stylesheet" href="style4.css?v=2">
</head>
<body>
    <div class="sidebar">
        <h2>LexTrack Portal</h2>
        <p>Adin Ahmed</p>
        <hr>
        <a href="client.php">Dashboard</a>
        <a href="search_lawyer.php">Lawyers</a>
        <a href="submit_detail.php">Submit Details</a>
		<a href="manage_profile.php" class="active-link"> Manage Profile</a>
        <a href="logout.php" class="logout-link">Logout</a>
    </div>

    <div class="main-container">
        <div class="header">
            <h1>Manage Profile</h1>
            <p>View and update your client account details.</p>
        </div>
		<form id="profileDetailsForm" action="manage_profile.php" method="POST">
		<div class="form-row">
                <div>
                    <label for="fullName">FULL NAME</label>
                    <input type="text" name="fullName" id="fullName" value="<?php echo htmlspecialchars($profile["full_name"] ?? ""); ?>">
                </div><br>

                <div>
                    <label for="email">EMAIL ADDRESS</label>
                    <input type="text" name="email" id="email" value="<?php echo htmlspecialchars($profile["email"] ?? ""); ?>">
                </div><br>
            </div>

            <div class="form-row">
                <div>
                    <label for="phone">PHONE NUMBER</label>
                    <input type="text" name="phone" id="phone" value="<?php echo htmlspecialchars($profile["phone"] ?? ""); ?>">
                </div><br>

            </div>

            <div>
                <label for="address">ADDRESS</label>
                <textarea name="address" id="address"><?php echo htmlspecialchars($profile["address"] ?? ""); ?></textarea>
            </div><br>

            <div>
                <button type="submit">Save Profile Changes</button>
                <button type="reset">Clear</button>
            </div>
        </form>

        <br>
        <?php if ($message !== ""): ?>
            <p><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>
        <div id="output4"></div>
    </div>
</body>
</html>
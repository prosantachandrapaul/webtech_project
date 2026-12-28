<!DOCTYPE html>
<html>
<head>
    <title>Submit Details</title>
    <link rel="stylesheet" href="style3.css?v=2">
</head>
<body>
    <div class="sidebar">
        <h2>LexTrack Portal</h2>
        <p><?php echo htmlspecialchars($_SESSION["full_name"] ?? "Client");
 ?></p>
        <hr>
        <a href="client.php">Dashboard</a>
        <a href="search_lawyer.php">Lawyers</a>
        <a href="submit_detail.php" class="active-link">Submit Details</a>
		<a href="manage_profile.php"> Manage Profile</a>
        <a href="logout.php" class="logout-link">Logout</a>
    </div>

    <div class="main-container">
        <div class="header">
            <h1>Submit New Case Details</h1>
            <p>Provide legal case details and upload initial documents for lawyer evaluation.</p>
        </div>

        <form id="caseDetailsForm" action="caseupdate.php" method="POST">
            <div class="form-row">
                <div>
                    <label for="caseCategory">CASE CATEGORY </label>
                    <select name="caseCategory" id="caseCategory" required>
                        <option value="" selected disabled>Select Category</option>
                        <?php if($categories): while($c=mysqli_fetch_assoc($categories)): ?>
                        <option value="<?php echo (int)$c['category_id'];
 ?>"><?php echo htmlspecialchars($c['name']);
 ?></option>
                        <?php endwhile;
 endif;
 ?>
                    </select>
					<br>
                </div><br>

                <div>
                    <label for="preferredLawyer">PREFERRED LAWYER</label>
                    <select name="preferredLawyer" id="preferredLawyer">
                        <option value="" selected>Auto-Assign Best Match</option>
                        <?php if($lawyers): while($l=mysqli_fetch_assoc($lawyers)): ?>
                        <option value="<?php echo (int)$l['lawyer_id'];
 ?>"><?php echo htmlspecialchars($l['full_name']);
 ?></option>
                        <?php endwhile;
 endif;
 ?>
                    </select>
                </div><br>
            </div>

            <div>
                <label for="Title">CASE TITLE</label>
                <input type="text" name="Title" id="Title"required>
            </div><br>

            <div>
                <label for="opposingParty">OPPOSING PARTY NAME / ORGANIZATION</label>
                <input type="text" name="opposingParty" id="opposingParty">
            </div><br>

            <div>
                <label for="Description">DETAILED CASE DESCRIPTION</label>
                <textarea name="Description" id="Description"required></textarea>
            </div><br>

            <div>
                <label for="Document">UPLOAD INITIAL DOCUMENT (OPTIONAL)</label>
                <input type="file" name="Document" id="Document">
            </div><br>

            <div>
                <button type="submit">Submit Case Details</button>
                <button type="reset">Clear</button>
            </div>
        </form>

        <br>
        <div id="output3"></div>
    </div>

</body>
</html>
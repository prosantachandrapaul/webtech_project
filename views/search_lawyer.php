<!DOCTYPE html>
<html>
<head>
    <title>Search Lawyers</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>
    <div class="sidebar">
        <h2>LexTrack Portal</h2>
        <p><?php echo htmlspecialchars($_SESSION["full_name"] ?? "Client");
 ?></p>
        <hr>
        <a href="client.php">Dashboard</a>
        <a href="search_lawyer.php" class="active-link">Lawyers</a>
		<a href="submit_detail.php"> Submit Details</a>
		<a href="manage_profile.php"> Manage Profile</a>
        <a href="logout.php" class="logout-link">Logout</a>
    </div>

    <div class="main-container">
        <div class="header">
            <h1>Lawyers</h1>
            <p>Find, hire, or book an appointment with verified legal experts</p>
        </div>

        <div id="searchLawyersSection">
		    Search
            <br>
            <input
            type="text"
            id="search"
            onkeyup="searchLawyer()"
            placeholder="Enter lawyer name or experience">
            <br><br>
            <h2>Available Lawyers</h2>
            <div class="lawyer-cards" id="result">
                <?php if (!$lawyers): ?><p>No active lawyers found in the database.</p><?php endif;
 ?>
                <?php foreach ($lawyers as $l): ?>
<form action="check_profile.php" method="get">
<h3><?php echo htmlspecialchars($l['full_name']);
 ?></h3>
<p><b>Specialization:</b> <?php echo htmlspecialchars($l['specialization'] ?: 'Not specified');
 ?></p>
<p><b>Experience:</b> <?php echo $l['experince_years'] === null ? 'Not provided' : (int)$l['experince_years'].' years';
 ?></p>
<p><?php echo htmlspecialchars($l['bio'] ?: 'No profile description added.');
 ?></p>
<p><b>Consultation Fee:</b> <?php echo $l['consultation_fee'] === null ? 'Not provided' : '৳'.htmlspecialchars((string)$l['consultation_fee']);
 ?></p>
<p><b>Rating:</b> <?php echo $l['rating'] === null ? 'No reviews yet' : htmlspecialchars((string)$l['rating']).'/5';
 ?></p>
<p><b>Verification:</b> <?php echo htmlspecialchars($l['verification_status']);
 ?></p>
<input type="hidden" name="lawyer_id" value="<?php echo (int)$l['lawyer_id'];
 ?>">
<button type="submit">Check Profile</button>
<button type="button" onclick="location='hire.php?lawyer_id=<?php echo (int)$l['lawyer_id'];
 ?>'">Hire</button>
<button type="button" onclick="location='book.php?lawyer_id=<?php echo (int)$l['lawyer_id'];
 ?>'">Book</button>
</form>
                <?php endforeach;
 ?>
            </div>
			<br>
	        <div id="output2"></div>
        </div>
    </div>
    <script>
    function searchLawyer()
    {
        var value = document.getElementById("search").value;
        var xhr = new XMLHttpRequest();
        xhr.onreadystatechange = function()
        {
            if(xhr.readyState==4&&xhr.status==200)
            {
                document.getElementById("result").innerHTML = xhr.responseText;
            }
        };

        xhr.open("POST","search_lawyer_ajax.php",true);
        xhr.setRequestHeader(
            "Content-type",
            "application/x-www-form-urlencoded"
        );

        xhr.send("value=" + encodeURIComponent(value));
    }
	searchLawyer();
    </script>
</body>
</html>

  
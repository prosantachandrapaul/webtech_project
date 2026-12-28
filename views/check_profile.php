<!DOCTYPE html>
<html>
<head>
    <title>Lawyer Profile Details</title>
    <link rel="stylesheet" href="style10.css">
</head>
<body>

    <h1>Lawyer Profile Details</h1>
    <hr>
    <?php if ($error !== ""): ?><p><?php echo htmlspecialchars($error); ?></p><?php else: ?>
    <table id="lawyerTable">
        <tr>
            <th>Lawyer ID</th>
            <td><?php echo htmlspecialchars((string)$lawyer_id);
 ?></td>
        </tr>
        <tr>
            <th>User ID</th>
            <td><?php echo htmlspecialchars((string)$user_id);
 ?></td>
        </tr>
        <tr>
            <th>Name</th>
            <td><?php echo htmlspecialchars((string)$name);
 ?></td>
        </tr>
        <tr>
            <th>Specialization</th>
            <td><?php echo htmlspecialchars((string)$specialization);
 ?></td>
        </tr>
        <tr>
            <th>Experience (years)</th>
            <td><?php echo htmlspecialchars((string)$experience_years);
 ?></td>
        </tr>
        <tr>
            <th>Rating</th>
            <td><?php echo htmlspecialchars((string)$rating);
 ?></td>
        </tr>
        <tr>
            <th>Consultation Fee</th>
            <td><?php echo htmlspecialchars((string)$consultation_fee);
 ?></td>
        </tr>
        <tr><th>Bio</th><td><?php echo htmlspecialchars((string)$bio);
 ?></td></tr>
        <tr><th>Verification</th><td><?php echo htmlspecialchars((string)$verification_status);
 ?></td></tr>
    </table>

    <br>
    <h2 style="text-align:center;">Client Reviews</h2>
    <?php if (!empty($_SESSION['review_message'])): ?>
        <p style="text-align:center;color:green;"><?php echo htmlspecialchars($_SESSION['review_message']);
 unset($_SESSION['review_message']);
 ?></p>
    <?php endif;
 ?>
    <?php if (!empty($reviews)): foreach($reviews as $review): ?>
        <p><b><?php echo htmlspecialchars($review['full_name']);
 ?></b> — <?php echo (int)$review['rating'];
 ?>/5<br>
        <?php echo htmlspecialchars($review['comment']);
 ?></p><hr>
    <?php endforeach;
 else: ?><p style="text-align:center;">No reviews yet.</p><?php endif;
 ?>
    <form method="post" action="review.php" style="text-align:center;">
        <input type="hidden" name="lawyer_id" value="<?php echo (int)$lawyer_id;
 ?>">
        <label>Rating</label>
        <select name="rating" required>
            <option value="">Select rating</option>
            <option value="5">5 - Excellent</option><option value="4">4 - Very Good</option>
            <option value="3">3 - Average</option><option value="2">2 - Poor</option><option value="1">1 - Terrible</option>
        </select><br><br>
        <textarea name="comment" rows="3" cols="45" placeholder="Write your review" required></textarea><br><br>
        <button type="submit">Submit Review</button>
    </form>
    <br>

    <center>
        <a href="search_lawyer.php">
            <input type="button" value="Back">
        </a>
    </center>

    <?php endif; ?>
    <hr>

    <p align="center">
        Copyright &copy; <?php echo date("Y");
 ?>
    </p>

</body>
</html>
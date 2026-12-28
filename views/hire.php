<!DOCTYPE html>
<html><head><title>Hire Request Details</title><link rel="stylesheet" href="style10.css"></head>
<body><h1>Hire Request Details</h1><hr>
<?php if($message!==''): ?><p style="color:green;text-align:center;font-weight:bold;"><?php echo htmlspecialchars($message);
 ?></p><?php endif;
 ?>
<?php if($error!==''): ?><p style="color:red;text-align:center;"><?php echo htmlspecialchars($error);
 ?></p><?php endif;
 ?>
<table id="hireTable">
<tr><th>Client ID</th><td><?php echo (int)$client_id;
 ?></td></tr>
<tr><th>Lawyer ID</th><td><?php echo (int)$valid_lawyer_id;
 ?></td></tr>
<tr><th>Lawyer Name</th><td><?php echo htmlspecialchars($lawyer_name);
 ?></td></tr>
<tr><th>Latest Request ID</th><td><?php echo htmlspecialchars((string)$request_id);
 ?></td></tr>
<tr><th>Category ID</th><td><?php echo htmlspecialchars((string)$valid_category_id);
 ?></td></tr>
<tr><th>Description</th><td><?php echo htmlspecialchars((string)$description);
 ?></td></tr>
<tr><th>Status</th><td><?php echo htmlspecialchars((string)$status);
 ?></td></tr>
<tr><th>Requested At</th><td><?php echo htmlspecialchars((string)$requested_at);
 ?></td></tr>
<tr><th>Responded At</th><td><?php echo htmlspecialchars((string)$responded_at);
 ?></td></tr>
</table><br><center>
<?php if($valid_lawyer_id!==''): ?>
<form method="post">
<input type="hidden" name="lawyer_id" value="<?php echo (int)$valid_lawyer_id;
 ?>">
<label>Case category</label><select name="category_id" required><option value="">Select category</option>
<?php if($categories): while($c=mysqli_fetch_assoc($categories)): ?><option value="<?php echo (int)$c['category_id'];
 ?>"><?php echo htmlspecialchars($c['name']);
 ?></option><?php endwhile;
 endif;
 ?></select><br><br>
<label>Description</label><br><textarea name="description" rows="4" cols="45" required></textarea><br><br>
<input type="submit" name="hire_btn" value="Submit Hire Request" style="background-color:royalblue;color:white;border:0;padding:8px 20px;">
<?php if($request_id && $status==='pending'): ?><input type="hidden" name="request_id" value="<?php echo (int)$request_id;
 ?>"><input type="submit" name="cancel_hire" value="Cancel Pending Request"><?php endif;
 ?>
</form><?php endif;
 ?>
<a href="search_lawyer.php"><input type="button" value="Back"></a></center><hr><p align="center">Copyright &copy; <?php echo date('Y');
 ?></p></body></html>

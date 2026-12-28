<!DOCTYPE html>
<html>
<head>
<title>Book Appointment</title>
<link rel="stylesheet" href="style10.css">
</head>
<body>
<h1>Book Appointment</h1>
<hr>
<?php if($message!==''): ?>
<p class="message-success">
<?php echo htmlspecialchars($message);?>
</p>
<?php endif;?>
<?php if($error!==''): ?>
<p style="color:red;text-align:center;">
<?php echo htmlspecialchars($error);?>
</p>
<?php endif;?>
<h2 style="text-align:center"><?php echo htmlspecialchars($name);?></h2>
<?php if(!$slots): ?>
<p style="text-align:center">No available appointment slots found. Please check again later.</p><?php else: ?>
<table id="lawyerTable">
<tr>
<th>Date</th>
<th>Start Time</th>
<th>End Time</th>
<th>Action</th>
</tr>
<?php foreach($slots as $slot): ?>
<tr>
<td><?php echo htmlspecialchars($slot['available_date']);?>
</td>
<td>
<?php echo htmlspecialchars($slot['start_time']);?>
</td>
<td>
<?php echo htmlspecialchars($slot['end_time']);?>
</td>
<td>
<form method="post">
<input type="hidden" name="lawyer_id" value="<?php echo (int)$lawyer_id;?>">
<input type="hidden" name="availability_id" value="<?php echo (int)$slot['availability_id'];?>">
<button type="submit" name="book_btn">Request Booking</button>
</form>
</td>
</tr>
<?php endforeach;?>
</table>
<?php endif;?>
<center>
<a href="search_lawyer.php">
<input type="button" value="Back">
</a>
</center>
<hr>
<p align="center">Copyright &copy; <?php echo date('Y');?></p>
</body>
</html>

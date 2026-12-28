<!DOCTYPE html>
<html>
<head>

<title>Case Update</title>
<link rel="stylesheet" href="style10.css">

</head>
<body>
<h1 align="center">
Case Update
</h1>

<hr>

<form method="post">

<input type="hidden" name="update_id" value="<?php echo $update_id;
?>">

Status
<br>
<input
type="text"
name="status"
value="<?php echo $status;
?>">

<br><br>

Note
<br>
<textarea name="note" rows="5" cols="50"><?php echo $note;
?></textarea>

<br><br>

<input
type="submit"
name="update_btn"
value="Update">

<a href="submit_detail.php">
<input
type="button"
value="Back">
</a>

<br><br>

<span style="color:green;">
<?php echo $message;
?>
</span>

</form>

<hr>
<p align="center">
Copyright &copy;
<?php echo date("Y");
?>
</p>

</body>
</html>
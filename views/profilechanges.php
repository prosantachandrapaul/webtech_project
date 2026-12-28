<!DOCTYPE html>
<html>
<head>
<title>Profile Changes</title>
<link rel="stylesheet" href="style10.css">
</head>
<body>
<h1 align="center">
Profile Changes
</h1>
<hr>

<form method="post">
Full Name

<br>

<input
type="text"
name="fullName"
value="<?php echo $fullName;
?>">

<br><br>

Email
<br>
<input
type="text"
name="email"
value="<?php echo $email;
?>">

<br><br>

Phone
<br>
<input
type="text"
name="phone"
value="<?php echo $phone;
?>">

<br><br>

NID
<br>
<input
type="text"
name="nid"
value="<?php echo $nid;
?>">

<br><br>

Address
<br>
<textarea name="address" rows="5" cols="50"><?php echo $address;
?></textarea>

<br><br>
<input
type="submit"
name="update_btn"
value="Update">

<a href="manage_profile.php">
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
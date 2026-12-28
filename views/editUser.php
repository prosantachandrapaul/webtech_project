<!DOCTYPE html>

<html>

<head>

<title>View / Edit Account</title>

<link rel="stylesheet" href="../views/css/admin.css">

<script src="js/validation.js"></script>

</head>

<body>

<div class="sidebar">

<div class="sidebar-brand">LegalConnect</div>

<div class="role">
<?php echo htmlspecialchars($me["full_name"]);
 ?> (Admin)
</div>

<a href="dashboard.php">Dashboard</a>

<a href="users.php?role=client" class="<?php if ($user["role"] == "client") echo "active";
 ?>">Manage Clients</a>

<a href="users.php?role=lawyer" class="<?php if ($user["role"] == "lawyer") echo "active";
 ?>">Manage Lawyers</a>

<a href="users.php?role=staff" class="<?php if ($user["role"] == "staff") echo "active";
 ?>">Manage Staff</a>

<a href="users.php?role=admin" class="<?php if ($user["role"] == "admin") echo "active";
 ?>">Manage Admins</a>

<a href="verifyLawyers.php">Verify Lawyers</a>

<a href="categories.php">Case Categories</a>

<a href="cases%20(2).php">Monitor Cases</a>

<a href="complaints.php">Complaints</a>

<a href="reports.php">Reports</a>

<a href="logout.php">Logout</a>

</div>

<div class="main">

<h1>

View / Edit Account

</h1>

<p class="success">

<?php echo htmlspecialchars($message);
 ?>

</p>

<fieldset>

<legend>

<b>

<?php echo ucfirst($user["role"]);
 ?>

(

<?php echo $user["status"];
 ?>

), joined

<?php echo $user["created_at"];
 ?>

</b>

</legend>

<form method="post" onsubmit="return checkAccount(this)" novalidate>

<p id="jsError" class="error">

</p>

Full Name

<br>

<input
type="text"
name="name"
value="<?php echo htmlspecialchars($user["full_name"] ?? "");
 ?>">

<br><br>

Email

<br>

<input
type="email"
name="email"
value="<?php echo htmlspecialchars($user["email"] ?? "");
 ?>">

<br><br>

Phone

<br>

<input
type="text"
name="phone"
value="<?php echo htmlspecialchars($user["phone"] ?? "");
 ?>">

<br><br>

<input type="submit" value="Update">

<a href="users.php?role=<?php echo $user["role"];
 ?>">

<input type="button" value="Back">

</a>

</form>

</fieldset>

<p class="note">

Copyright &copy;

<?php echo date("Y");
 ?>

Lawyer Management System

</p>

</div>

</body>

</html>

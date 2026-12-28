<!DOCTYPE html>

<html>

<head>

<title>Case Categories</title>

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

<a href="users.php?role=client">Manage Clients</a>

<a href="users.php?role=lawyer">Manage Lawyers</a>

<a href="users.php?role=staff">Manage Staff</a>

<a href="users.php?role=admin">Manage Admins</a>

<a href="verifyLawyers.php">Verify Lawyers</a>

<a href="categories.php" class="active">Case Categories</a>

<a href="cases%20(2).php">Monitor Cases</a>

<a href="complaints.php">Complaints</a>

<a href="reports.php">Reports</a>

<a href="logout.php">Logout</a>

</div>

<div class="main">

<h1>

Case Categories

</h1>

<p class="success">

<?php echo htmlspecialchars($message);
 ?>

</p>

<fieldset>

<legend>

<b>

<?php echo $edit["category_id"] ? "Edit" : "Add";
 ?>

Category

</b>

</legend>

<form method="post" action="categories.php" onsubmit="return checkCategory(this)" novalidate>

<p id="jsError" class="error">

</p>

<input
type="hidden"
name="id"
value="<?php echo $edit["category_id"];
 ?>">

Name

<br>

<input
type="text"
name="name"
maxlength="100"
value="<?php echo htmlspecialchars($edit["name"] ?? "");
 ?>">

<br><br>

Description

<br>

<textarea name="description"><?php echo htmlspecialchars($edit["description"] ?? "");
 ?></textarea>

<br><br>

<input type="submit" value="Save">

</form>

</fieldset>

<br>

<div class="table-wrap">

<table>

<tr>

<th>Name</th>

<th>Description</th>

<th>Action</th>

</tr>

<?php
foreach ($categories as $c)
{
    ?>

<tr>

<td><?php echo htmlspecialchars($c["name"] ?? "");
     ?></td>

<td><?php echo htmlspecialchars($c["description"] ?? "");
     ?></td>

<td>

<a href="categories.php?edit=<?php echo $c["category_id"];
     ?>">

Edit

</a>

<form method="post" onsubmit="return confirm('Remove this category?')">

<input
type="hidden"
name="id"
value="<?php echo $c["category_id"];
     ?>">

<input
type="submit"
name="delete"
value="Remove">

</form>

</td>

</tr>

<?php
}
?>

</table>

</div>

<p class="note">

Copyright &copy;

<?php echo date("Y");
 ?>

Lawyer Management System

</p>

</div>

</body>

</html>

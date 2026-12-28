<!DOCTYPE html>

<html>

<head>

<title>Admin Dashboard</title>

<link rel="stylesheet" href="../views/css/admin.css">

</head>

<body>

<div class="sidebar">

<div class="sidebar-brand">LegalConnect</div>

<div class="role">
<?php echo htmlspecialchars($me["full_name"]);
 ?> (Admin)
</div>

<a href="dashboard.php" class="active">Dashboard</a>

<a href="users.php?role=client">Manage Clients</a>

<a href="users.php?role=lawyer">Manage Lawyers</a>

<a href="users.php?role=staff">Manage Staff</a>

<a href="users.php?role=admin">Manage Admins</a>

<a href="verifyLawyers.php">Verify Lawyers</a>

<a href="categories.php">Case Categories</a>

<a href="cases%20(2).php">Monitor Cases</a>

<a href="complaints.php">Complaints</a>

<a href="reports.php">Reports</a>

<a href="logout.php">Logout</a>

</div>

<div class="main">

<h1>

Admin Dashboard

</h1>

<p class="success">

<?php echo htmlspecialchars($message);
 ?>

</p>

<div class="cards">

<?php
foreach ($stats as $label => $total)
{
    ?>

<div class="card">

<div class="num"><?php echo $total;
     ?></div>

<div class="label"><?php echo $label;
     ?></div>

</div>

<?php
}
?>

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

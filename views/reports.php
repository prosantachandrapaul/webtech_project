<!DOCTYPE html>

<html>

<head>

<title>System Reports</title>

<link rel="stylesheet" href="../views/css/admin.css">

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

<a href="categories.php">Case Categories</a>

<a href="cases%20(2).php">Monitor Cases</a>

<a href="complaints.php">Complaints</a>

<a href="reports.php" class="active">Reports</a>

<a href="logout.php">Logout</a>

</div>

<div class="main">

<h1>

System Reports

</h1>

<p class="success">

<?php echo htmlspecialchars($message);
 ?>

</p>

<?php
foreach ($reports as $heading => $rows)
{
    ?>

<h3>

<?php echo $heading;
     ?>

</h3>

<div class="table-wrap">

<table>

<?php
    foreach ($rows as $r)
    {
        ?>

<tr>

<td><?php echo htmlspecialchars($r["label"] ?? "");
         ?></td>

<td><?php echo $r["total"];
         ?></td>

</tr>

<?php
    }
    if (!$rows)
    {
        ?>

<tr>

<td>No data yet</td>

</tr>

<?php
    }
    ?>

</table>

</div>

<?php
}
?>

<h3>

Recent registrations

</h3>

<div class="table-wrap">

<table>

<tr>

<th>Name</th>

<th>Role</th>

<th>Status</th>

<th>Date</th>

</tr>

<?php
foreach ($recent as $r)
{
    ?>

<tr>

<?php
    foreach ($r as $v)
    {
        ?>

<td><?php echo htmlspecialchars($v ?? "");
         ?></td>

<?php
    }
    ?>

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

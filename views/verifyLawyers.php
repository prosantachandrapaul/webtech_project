<!DOCTYPE html>

<html>

<head>

<title>Verify Lawyers</title>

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

<a href="verifyLawyers.php" class="active">Verify Lawyers</a>

<a href="categories.php">Case Categories</a>

<a href="cases%20(2).php">Monitor Cases</a>

<a href="complaints.php">Complaints</a>

<a href="reports.php">Reports</a>

<a href="logout.php">Logout</a>

</div>

<div class="main">

<h1>

Verify Lawyers

</h1>

<p class="success">

<?php echo htmlspecialchars($message);
 ?>

</p>

<div class="table-wrap">

<table>

<tr>

<th>Lawyer</th>

<th>Experience</th>

<th>Fee</th>

<th>Specialization</th>

<th>Bio</th>

<th>Status</th>

<th>Licence No / Action</th>

</tr>

<?php
foreach ($lawyers as $l)
{
    ?>

<tr>

<td><?php echo htmlspecialchars($l["full_name"] ?? "");
     ?><br><?php echo htmlspecialchars($l["email"] ?? "");
     ?></td>

<td><?php echo htmlspecialchars($l["experince_years"] ?? "");
     ?></td>

<td><?php echo htmlspecialchars($l["consultation_fee"] ?? "");
     ?></td>

<td><?php echo htmlspecialchars($l["skills"] ?? "");
     ?></td>

<td><?php echo htmlspecialchars($l["bio"] ?? "");
     ?></td>

<td><span class="badge <?php echo $l["verification_status"];
     ?>"><?php echo $l["verification_status"];
     ?></span></td>

<td>

<form method="post">

<input
type="hidden"
name="id"
value="<?php echo $l["lawyer_id"];
     ?>">

<input
type="text"
name="licence"
value="<?php echo htmlspecialchars($l["bar_licence_no"] ?? "");
     ?>">

<input
type="submit"
name="verify"
value="Verify">

<input
type="submit"
name="reject"
value="Reject">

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

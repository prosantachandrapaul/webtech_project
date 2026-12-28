<!DOCTYPE html>

<html>

<head>

<title>Handle Complaints</title>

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

<a href="complaints.php" class="active">Complaints</a>

<a href="reports.php">Reports</a>

<a href="logout.php">Logout</a>

</div>

<div class="main">

<h1>

Handle Complaints

</h1>

<p class="success">

<?php echo htmlspecialchars($message);
 ?>

</p>

<div class="table-wrap">

<table>

<tr>

<th>From</th>

<th>Against</th>

<th>Complaint</th>

<th>Date</th>

<th>Action</th>

</tr>

<?php
foreach ($complaints as $c)
{
    ?>

<tr>

<td><?php echo htmlspecialchars($c["sender"] ?? "");
     ?></td>

<td><?php echo htmlspecialchars($c["against"] ?? "");
     ?></td>

<td>

<b>

<?php echo htmlspecialchars($c["subject"] ?? "");
     ?>

</b>

<br>

<?php echo htmlspecialchars($c["description"] ?? "");
     ?>

</td>

<td><?php echo $c["created_at"];
     ?></td>

<td>

<form method="post">

<input
type="hidden"
name="id"
value="<?php echo $c["complaint_id"];
     ?>">

<select name="status">

<?php
    foreach (["open", "in_review", "resolved"] as $s)
    {
        ?>

<option <?php if ($c["status"] == $s) echo "selected";
         ?>><?php echo $s;
         ?></option>

<?php
    }
    ?>

</select>

<br>

<textarea name="note" placeholder="Resolution note"><?php echo htmlspecialchars($c["resolution_note"] ?? "");
     ?></textarea>

<br>

<input type="submit" value="Save">

</form>

</td>

</tr>

<?php
}
if (!$complaints)
{
    ?>

<tr>

<td colspan="5">No complaint found.</td>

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

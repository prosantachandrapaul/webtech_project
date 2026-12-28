<!DOCTYPE html>

<html>

<head>

<title>Monitor Cases</title>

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

<a href="cases%20(2).php" class="active">Monitor Cases</a>

<a href="complaints.php">Complaints</a>

<a href="reports.php">Reports</a>

<a href="logout.php">Logout</a>

</div>

<div class="main">

<h1>

Monitor Cases

</h1>

<p class="success">

<?php echo htmlspecialchars($message);
 ?>

</p>

<p class="center">

<?php
foreach (["ongoing", "open", "in_progress", "closed", "all"] as $s)
{
    ?>

<a href="cases%20(2).php?status=<?php echo $s;
     ?>">

<?php echo $s;
     ?>

</a>

&nbsp;

<?php
}
?>

</p>

<div class="table-wrap">

<table>

<tr>

<th>ID</th>

<th>Title</th>

<th>Client</th>

<th>Lawyer</th>

<th>Category</th>

<th>Status</th>

<th>Opened</th>

<th></th>

</tr>

<?php
foreach ($cases as $c)
{
    ?>

<tr>

<?php
    foreach (["case_id", "title", "client", "lawyer", "category", "status", "opened_at"] as $k)
    {
        ?>

<td><span class="<?php if ($k == "status") echo "badge " . $c[$k];
         ?>"><?php echo htmlspecialchars($c[$k] ?? "");
         ?></span></td>

<?php
    }
    ?>

<td>

<a href="cases%20(2).php?status=<?php echo urlencode($status);
     ?>&id=<?php echo $c["case_id"];
     ?>">

Details

</a>

</td>

</tr>

<?php
}
if (!$cases)
{
    ?>

<tr>

<td colspan="8">No case found.</td>

</tr>

<?php
}
?>

</table>

</div>

<?php
if ($id)
{
    ?>

<h3>

Case #

<?php echo $id;
     ?>

updates

</h3>

<ul>

<?php
    foreach ($updates as $u)
    {
        ?>

<li>

<?php echo htmlspecialchars(implode(" | ", $u) ?? "");
         ?>

</li>

<?php
    }
    ?>

</ul>

<h3>

Hearings

</h3>

<ul>

<?php
    foreach ($hearings as $h)
    {
        ?>

<li>

<?php echo htmlspecialchars(implode(" | ", $h) ?? "");
         ?>

</li>

<?php
    }
    ?>

</ul>

<?php
}
?>

<p class="note">

Copyright &copy;

<?php echo date("Y");
 ?>

Lawyer Management System

</p>

</div>

</body>

</html>

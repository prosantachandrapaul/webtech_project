<!DOCTYPE html>

<html>

<head>

<title>Manage Accounts</title>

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

<a href="users.php?role=client" class="<?php if ($role == "client") echo "active";
 ?>">Manage Clients</a>

<a href="users.php?role=lawyer" class="<?php if ($role == "lawyer") echo "active";
 ?>">Manage Lawyers</a>

<a href="users.php?role=staff" class="<?php if ($role == "staff") echo "active";
 ?>">Manage Staff</a>

<a href="users.php?role=admin" class="<?php if ($role == "admin") echo "active";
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

Manage Accounts

</h1>

<p class="success">

<?php echo htmlspecialchars($message);
 ?>

</p>

<h3>

<?php echo ucfirst($role);
 ?>

accounts

</h3>

<p class="center">

Search

<input
type="text"
onkeyup="searchUser(this.value)"
placeholder="Name or email">

</p>

<div class="table-wrap">

<table>

<tr>

<th>ID</th>

<th>Name</th>

<th>Email</th>

<th>Phone</th>

<th>Status</th>

<th>Action</th>

</tr>

<tbody id="result">

<?php require __DIR__ . "/userRows.php";
 ?>

</tbody>

</table>

</div>

<script>
function searchUser(value)
{
    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4 && xhr.status == 200)
            document.getElementById("result").innerHTML = xhr.responseText;
    };
    xhr.open("POST", "search.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhr.send("role=<?php echo $role;
 ?>&value=" + encodeURIComponent(value));
}
</script>

<p class="note">

Copyright &copy;

<?php echo date("Y");
 ?>

Lawyer Management System

</p>

</div>

</body>

</html>

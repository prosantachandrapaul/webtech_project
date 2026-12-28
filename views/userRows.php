<?php

foreach ($users as $u)
{

?>

<tr>

<td><?php echo $u["user_id"]; ?></td>

<td><?php echo htmlspecialchars($u["full_name"] ?? ""); ?></td>

<td><?php echo htmlspecialchars($u["email"] ?? ""); ?></td>

<td><?php echo htmlspecialchars($u["phone"] ?? ""); ?></td>

<td><span class="badge <?php echo $u["status"]; ?>"><?php echo $u["status"]; ?></span></td>

<td>

<a href="editUser.php?id=<?php echo $u["user_id"]; ?>">

View / Edit

</a>

<form method="post" action="users.php?role=<?php echo htmlspecialchars($u["role"] ?? ""); ?>">

<input
type="hidden"
name="id"
value="<?php echo $u["user_id"]; ?>">

<?php

if ($u["status"] == "active")
{

?>

<button name="status" value="inactive">

Deactivate

</button>

<?php

} else {

?>

<button name="status" value="active">

<?php echo $u["status"] == "pending" ? "Approve" : "Activate"; ?>

</button>

<?php

}

?>

</form>

</td>

</tr>

<?php

}

if (!$users)
{

?>

<tr>

<td colspan="6">No account found.</td>

</tr>

<?php

}

?>

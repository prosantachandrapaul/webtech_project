<!DOCTYPE html>
<html>
 <head>
  <title>Registration</title>
  <link rel="stylesheet" href="style10.css">
 </head>

 <body>
 <h1 align="center">Registration </h1>
 <hr>
 <fieldset>
 <legend><b>Create New Account</b></legend>
 
 <form method="post"align="center">
 Full Name
 <input type="text" name="regName" value="<?php echo htmlspecialchars($name);
 ?>">
 <br><br>
 Email
 <input type="text" name="regEmail" value="<?php echo htmlspecialchars($email);
 ?>">
 <br><br>
 Password
 <input type="password" name="regPassword">
 <br><br>

 Confirm Password
 <input type="password" name="regConfirm">
 <br><br>
 Role
 <select name="regRole">
 <option value="" selected disabled>Select Role</option>
 <option value="client">Client</option>
 <option value="lawyer">Lawyer</option>
 <option value="staff">Legal Assistant / Court Staff</option>
 <option value="admin">Admin</option>
 </select>
 <br><br>
 <input type="submit" value="Register">
 <a href="login.php">
 <input type="button" value="Sign In"></a>
 <br><br>
 <span style="color:red;">
 <?php echo $error;
 ?></span>
 <br><br>

 <span style="color:green;">
 <?php echo htmlspecialchars($success);
 ?></span>
 <br><br>
 </form>
</fieldset>
<hr>

<p align="center">Copyright &copy;
<?php echo date("Y");
 ?>Lawyer Management System. All Rights Reserved.</p>

</body>

</html>

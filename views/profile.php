<!DOCTYPE html>
<html>

<head>

    <title>Lawyer Profile</title>

    <link rel="stylesheet" href="../views/css/style.css">

</head>

<body>

<div class="container">

    <div class="sidebar">

        <h3>Lawyer Panel</h3>

        <a href="lawyer.php">Dashboard</a>

        <a href="profile.php" class="active">Profile</a>

        <a href="availability.php">Availability</a>

        <a href="cases.php">Cases</a>

        <a href="documents.php">Documents</a>

        <a href="appointments.php">Appointments</a>

        <a href="messages.php">Messages</a>

        <a href="requests.php">Hiring Requests</a>

        <a href="logout.php" class="logout">Logout</a>

    </div>

    <div class="main">

        <div class="top">

            <h3>
                Log in, <?php echo htmlspecialchars($name);
 ?>
            </h3>

        </div>

        <hr>
        <p><?php echo htmlspecialchars($message);
 ?></p>
        <h3>Manage Profile</h3>

        <div class="form-box">

            <form id="profileForm" method="post" action="profile.php">

                <div class="form-grid">

                    <div class="field">

                        <label for="profName">Full Name</label>

                        <input type="text"
                               name="profName"
                               id="profName"
                               value="<?php echo htmlspecialchars($name);
 ?>"
                               required>

                    </div>

                    <div class="field">

                        <label for="expertise">Area of Expertise</label>

                        <select name="expertise" id="expertise">

                            <option value="">Select Expertise</option>
                            <?php if ($specializations) while ($sp = mysqli_fetch_assoc($specializations)) {
     ?>
                                <option value="<?php echo (int)$sp['specialization_id'];
     ?>" <?php echo $selectedSpecializationId === (int)$sp['specialization_id'] ? 'selected' : '';
     ?>><?php echo htmlspecialchars($sp['name']);
     ?></option>
                            <?php
}
 ?>

                        </select>

                    </div>

                    <div class="field">

                        <label for="experience">Years of Experience</label>

                        <input type="number"
                               name="experience"
                               id="experience"
                               value="<?php echo htmlspecialchars($experience);
 ?>"
                               required>

                    </div>

                    <div class="field">

                        <label for="barId">Bar Council ID</label>

                        <input type="text"
                               name="barId"
                               id="barId"
                               value="<?php echo htmlspecialchars($barId);
 ?>"
                               required>

                    </div>

                    <div class="field bio">

                        <label for="bio">Short Bio</label>

                        <textarea name="bio"
                                  id="bio"><?php echo htmlspecialchars($bio);
 ?></textarea>

                    </div>

                </div>

                <button type="submit" id="saveProfileButton">
                    Save Profile
                </button>

                <p class="message">
                    <?php echo htmlspecialchars($message);
 ?>
                </p>

            </form>

        </div>

        <br>

        <h3>My Profile Information</h3>

        <div class="table-box">

            <table class="profile-table">

                <tr>
                    <th>User ID</th>
                    <th>Lawyer ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Years of Experience</th>
                    <th>Bar Council ID</th>
                    <th>Short Bio</th>
                </tr>

                <?php
if ($row = mysqli_fetch_assoc($profileResult))
{
    ?>

                <tr>

                    <td><?php echo htmlspecialchars($row["user_id"]);
     ?></td>

                    <td><?php echo htmlspecialchars($row["lawyer_id"]);
     ?></td>

                    <td><?php echo htmlspecialchars($row["full_name"]);
     ?></td>

                    <td><?php echo htmlspecialchars($row["email"]);
     ?></td>

                    <td><?php echo htmlspecialchars($row["experince_years"]);
     ?></td>

                    <td><?php echo htmlspecialchars($row["bar_licence_no"]);
     ?></td>

                    <td><?php echo htmlspecialchars($row["bio"]);
     ?></td>

                </tr>

                <?php
}
else
{
    ?>

                <tr>
                    <td colspan="8">No Profile Information Found.</td>
                </tr>

                <?php
}
?>

            </table>

        </div>

    </div>

</div>

<div class="footer">

    <hr>

    Copyright &copy; <?php echo date("Y");
 ?>

    Lawyer Management System. All Rights Reserved.

</div>

</body>

</html>
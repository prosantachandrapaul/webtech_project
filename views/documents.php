<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Documents - Lawyer Portal</title>

    <link rel="stylesheet" href="../views/css/style.css">

</head>

<body>

<div class="container">

    <div class="sidebar">

        <h3>Lawyer Panel</h3>

        <a href="lawyer.php">Dashboard</a>

        <a href="profile.php">Profile</a>

        <a href="availability.php">Availability</a>

        <a href="cases.php">Cases</a>

        <a href="documents.php" class="active">Documents</a>

        <a href="appointments.php">Appointments</a>

        <a href="messages.php">Messages</a>

        <a href="requests.php">Hiring Requests</a>

        <a href="logout.php" class="logout">Logout</a>

    </div>

    <div class="main">

        <div class="top">

            <h3>

                Log in,
                <?php echo htmlspecialchars($_SESSION["full_name"]);
 ?>

            </h3>

        </div>

        <hr>

        <h3>Documents</h3>

        <div class="form-box">

            <form id="documentForm"
                  method="post"
                  action="documents.php"
                  enctype="multipart/form-data">

                <div class="form-grid">

                    <div class="field">

                        <label for="docCase">Case</label>

                        <select name="docCase" id="docCase">

                            <option value="">Select Case</option>

                            <?php
$sql = "SELECT c.*
                                    FROM cases c
                                    JOIN hiring_requests h
                                    ON c.request_id=h.request_id
                                    WHERE h.lawyer_id='$lawyerId'";
$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($result))
{
    ?>

                            <option value="<?php echo $row["case_id"];
     ?>">

                                <?php echo htmlspecialchars($row["title"]);
     ?>

                            </option>

                            <?php
}
?>

                        </select>

                    </div>

                    <div class="field">

                        <label for="docTitle">Document Title</label>

                        <input type="text"
                               name="docTitle"
                               id="docTitle">

                    </div>

                </div>

                <div class="file-field">

                    <label for="docFile">Choose File</label>

                    <input type="file"
                           name="docFile"
                           id="docFile">

                </div>

                <button type="submit" id="uploadButton">

                    Upload

                </button>

                <div id="documentMessage">

                    <?php echo htmlspecialchars($message);
 ?>

                </div>

            </form>

        </div>

        <h3>My Uploaded Documents</h3>

        <div class="table-box">

            <table id="documentTable">

                <tr>

                    <th>Case ID</th>

                    <th>Case Title</th>

                    <th>Uploaded By</th>

                    <th>Document Title</th>

                    <th>File</th>

                    <th>Upload Date</th>

                </tr>

                <?php
$sql = "SELECT d.*, c.title AS case_title
                        FROM documents d
                        LEFT JOIN cases c
                        ON d.case_id = c.case_id
                        WHERE d.uploaded_by='$userId'
                        ORDER BY d.uploaded_at DESC";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0)
{
    while ($row = mysqli_fetch_assoc($result))
    {
        ?>

                <tr>

                    <td>

                        <?php
 echo htmlspecialchars($row["case_id"]);
        ?>

                    </td>

                    <td>

                        <?php
 echo htmlspecialchars($row["case_title"] ?? "N/A");
        ?>

                    </td>

                    <td>

                        <?php
 echo htmlspecialchars($row["uploaded_by"]);
        ?>

                    </td>

                    <td>

                        <?php
 echo htmlspecialchars($row["file_name"]);
        ?>

                    </td>

                    <td>

                        <a href="<?php echo htmlspecialchars($row["file_path"]);
         ?>"
                           target="_blank">

                            View Document

                        </a>

                    </td>

                    <td>

                        <?php
 echo htmlspecialchars($row["uploaded_at"]);
        ?>

                    </td>

                </tr>

                <?php
    }
}
else
{
    ?>

                <tr>

                    <td colspan="6" align="center">

                        No Documents Found

                    </td>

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

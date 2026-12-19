<?php
include "../CONTROL/viewaccountantControl.php";
?>

<!DOCTYPE html>
<html>

<head>
    <title>View Account</title>
</head>

<body>

<center>

    <h1>MicroFinance Management</h1>

    <h3>Account Information</h3>

    <table border="1" cellpadding="5">

        <tr>
            <td>First Name</td>
            <td><?php echo $firstname; ?></td>
        </tr>

        <tr>
            <td>Last Name</td>
            <td><?php echo $lastname; ?></td>
        </tr>

        <tr>
            <td>Employee ID</td>
            <td><?php echo $employeeid; ?></td>
        </tr>

        <tr>
            <td>Phone</td>
            <td><?php echo $phone; ?></td>
        </tr>

        <tr>
            <td>Email</td>
            <td><?php echo $email; ?></td>
        </tr>

        <tr>
            <td>Username</td>
            <td><?php echo $username; ?></td>
        </tr>

        <tr>
            <td>Photo</td>
            <td>
                <img src="../uploads/<?php echo $filename; ?>"
                     width="100">
            </td>
        </tr>

    </table>

    <br><br>
<a href="editAccountant.php">Edit My Account</a>

<br><br>

<a href="home.php">Back to Home</a>

</center>

</body>

</html>
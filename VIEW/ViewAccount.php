
<?php include "../CONTROL/ViewAccountControl.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>View Account</title>
</head>
<body>

<center>
    <h2>MicroFinance Management</h2>
    <h3>My Account Information</h3>
</center>

<?php if ($row) { ?>

<table border="1" cellpadding="10" align="center">

    <tr>
        <td>Admin ID</td>
        <td><?php echo htmlspecialchars($row["id"]); ?></td>
    </tr>

    <tr>
        <td>First Name</td>
        <td><?php echo htmlspecialchars($row["firstname"]); ?></td>
    </tr>

    <tr>
        <td>Last Name</td>
        <td><?php echo htmlspecialchars($row["lastname"]); ?></td>
    </tr>

    <tr>
        <td>Gender</td>
        <td><?php echo htmlspecialchars($row["gender"]); ?></td>
    </tr>

    <tr>
        <td>Phone</td>
        <td><?php echo htmlspecialchars($row["phone"]); ?></td>
    </tr>

    <tr>
        <td>Email</td>
        <td><?php echo htmlspecialchars($row["email"]); ?></td>
    </tr>

    <tr>
        <td>Username</td>
        <td><?php echo htmlspecialchars($row["username"]); ?></td>
    </tr>

    <tr>
        <td>Document</td>
        <td><?php echo htmlspecialchars($row["document"]); ?></td>
    </tr>

</table>

<?php } else { ?>

<center>
    <p>Please Login First</p>
    <a href="LoginPageView.php">Go to Login</a>
</center>

<?php } ?>

</body>
</html>

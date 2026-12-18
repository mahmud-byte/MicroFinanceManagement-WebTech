
<?php include "../CONTROL/SearchAdminControl.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Admin</title>
</head>
<body>

<center>
    <h2>MicroFinance Management</h2>
    <h3>Search Admin</h3>

    <?php
    if (isset($_GET["message"])) {
        echo "<p>" . htmlspecialchars($_GET["message"]) . "</p>";
    }
    ?>
</center>

<form method="POST" action="">
    <center>
        <label>Enter Username:</label>

        <input type="text" name="username"
            value="<?php echo htmlspecialchars($username); ?>">

        <input type="submit" name="search" value="Search">
    </center>
</form>

<br>

<?php
if (isset($_POST["search"])) {

    if ($result && $result->num_rows > 0) {

        $row = $result->fetch_assoc();
?>

<center>

    <table border="1" cellpadding="10">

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

    </table>

    <br>

    <form method="POST" action="../CONTROL/DeleteAdminControl.php"
        onsubmit="return confirm('Are you sure you want to delete this admin?');">

        <input type="hidden" name="admin_id"
            value="<?php echo htmlspecialchars($row["id"]); ?>">

        <input type="submit" name="delete" value="Delete">

    </form>

</center>

<?php
    } else {
        echo "<center>Admin Not Found.</center>";
    }
}
?>

</body>
</html>


<?php include "../CONTROL/UpdateAdminControl.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Admin</title>
</head>
<body>

<center>
    <h2>MicroFinance Management</h2>
    <h3>Update Admin Information</h3>

    <p><?php echo htmlspecialchars($message); ?></p>

    <?php if ($row) { ?>

    <form method="POST" action="">

        First Name:
        <input type="text" name="firstname"
            value="<?php echo htmlspecialchars($row["firstname"]); ?>" required>
        <br><br>

        Last Name:
        <input type="text" name="lastname"
            value="<?php echo htmlspecialchars($row["lastname"]); ?>" required>
        <br><br>

        Gender:
        <select name="gender" required>
            <option value="Male" <?php if ($row["gender"] == "Male") echo "selected"; ?>>Male</option>
            <option value="Female" <?php if ($row["gender"] == "Female") echo "selected"; ?>>Female</option>
            <option value="Other" <?php if ($row["gender"] == "Other") echo "selected"; ?>>Other</option>
        </select>
        <br><br>

        Phone:
        <input type="text" name="phone"
            value="<?php echo htmlspecialchars($row["phone"]); ?>" required>
        <br><br>

        Email:
        <input type="email" name="email"
            value="<?php echo htmlspecialchars($row["email"]); ?>" required>
        <br><br>

        <input type="submit" name="update" value="Update">

    </form>

    <?php } else { ?>
        <p>Admin Information Not Found.</p>
    <?php } ?>

    <br>
    <a href="ViewAccount.php">Back to My Account</a>

</center>

</body>
</html>
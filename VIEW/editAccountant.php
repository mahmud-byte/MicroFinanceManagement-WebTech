
<?php
include "../CONTROL/viewaccountantControl.php";
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Account</title>
</head>

<body>

<center>

    <h1>MicroFinance Management</h1>

    <h3>Edit Account Information</h3>

    <form action="../CONTROL/updateAccountantControl.php" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="id"
               value="<?php echo htmlspecialchars($id); ?>">

        First Name:
        <input type="text" name="firstname"
               value="<?php echo htmlspecialchars($firstname); ?>">
        <br><br>

        Last Name:
        <input type="text" name="lastname"
               value="<?php echo htmlspecialchars($lastname); ?>">
        <br><br>

        Employee ID:
        <input type="text" name="employeeid"
               value="<?php echo htmlspecialchars($employeeid); ?>">
        <br><br>

        Phone:
        <input type="text" name="phone"
               value="<?php echo htmlspecialchars($phone); ?>">
        <br><br>

        Email:
        <input type="email" name="email"
               value="<?php echo htmlspecialchars($email); ?>">
        <br><br>

        Username:
        <input type="text" name="username"
               value="<?php echo htmlspecialchars($username); ?>">
        <br><br>
        <br><br>

Current Photo:
<br>
<img src="../uploads/<?php echo htmlspecialchars($filename); ?>"
     width="100">

<br><br>

Change Photo:
<input type="file" name="filename" accept="image/jpeg,image/png">

        <input type="submit" name="update" value="Update Account">

    </form>

    <br>
    <a href="viewaccount.php">Back to My Account</a>

</center>

</body>
</html>

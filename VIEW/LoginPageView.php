
<?php include "../CONTROL/LoginPageControl.php"; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

<center>
    <h1>MicroFinance Management</h1>
    <h3>Admin Login</h3>
</center>

<form action="" method="POST">

    <fieldset>
        <legend>Login Information</legend>

        <table cellpadding="5">

            <tr>
                <td>Username or Email:</td>
                <td>
                    <input
                        type="text"
                        name="username"
                        value="<?php echo htmlspecialchars($_COOKIE["remember_username"] ?? ""); ?>"
                    >

                    <span style="color:red">
                        <?php echo $usernameError; ?>
                    </span>
                </td>
            </tr>

            <tr>
                <td>Password:</td>
                <td>
                    <input type="password" name="password">

                    <span style="color:red">
                        <?php echo $passwordError; ?>
                    </span>
                </td>
            </tr>

            <tr>
                <td></td>
                <td>
                    <input type="checkbox" name="remember" value="yes">
                    Remember Username
                </td>
            </tr>

        </table>

    </fieldset>

    <br>

    <center>

        <input type="submit" name="login" value="Login">

        <p style="color:green">
            <?php echo $loginError; ?>
        </p>

        <?php if (isset($_SESSION["admin_id"])) { ?>

            <p>
                Welcome, <?php echo htmlspecialchars($_SESSION["admin_username"]); ?>
            </p>

            <a href="../CONTROL/LogoutControl.php">Logout</a>

        <?php } ?>

    </center>

</form>

</body>
</html>

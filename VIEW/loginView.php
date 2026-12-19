
<?php include "../CONTROL/loginControl.php"; ?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Accountant Login</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

</head>

<body>

<center>

    <h1>MicroFinance Management</h1>

    <h3>Accountant Login</h3>

</center>


<form action="" method="POST" novalidate>

    <fieldset>

        <legend>Login Information</legend>

        <table cellpadding="5">

            <!-- USERNAME -->

            <tr>

                <td>
                    <label for="username">
                        Username or Email:
                    </label>
                </td>

                <td>

                    <input type="text"
                           id="username"
                           name="username"
                           placeholder="Enter username or email"
                           value="<?php echo htmlspecialchars($rememberedUsername); ?>">

                    <span style="color:red">

                        <?php echo $usernameError; ?>

                    </span>

                </td>

            </tr>


            <!-- PASSWORD -->

            <tr>

                <td>
                    <label for="password">
                        Password:
                    </label>
                </td>

                <td>

                    <input type="password"
                           id="password"
                           name="password"
                           placeholder="Enter password">

                    <span style="color:red">

                        <?php echo $passwordError; ?>

                    </span>

                </td>

            </tr>


            <!-- REMEMBER USERNAME -->

            <tr>

                <td></td>

                <td>

                    <input type="checkbox"
                           id="remember"
                           name="remember"
                           value="yes"
                           <?php echo !empty($rememberedUsername) ? "checked" : ""; ?>>

                    <label for="remember">
                        Remember Username
                    </label>

                </td>

            </tr>


            <!-- BUTTON -->

            <tr>

                <td colspan="2" align="center">

                    <input type="submit"
                           name="submit"
                           value="Login">

                    <input type="reset"
                           value="Reset">

                </td>

            </tr>

        </table>


        
        <?php if (!empty($successMessage)) { ?>

            <center>

                <p style="color:
                    <?php echo ($successMessage == "Login Successful!") ? "green" : "red"; ?>">

                    <?php echo $successMessage; ?>

                </p>

            </center>

        <?php } ?>


        <!-- SESSION INFORMATION -->

        <?php if (isset($_SESSION["accountant_id"])) { ?>

            <center>

                <h3 style="color:green">

                    Welcome,

                    <?php echo htmlspecialchars(
                        $_SESSION["accountant_username"]
                    ); ?>

                </h3>

                <p style="color:green">
                    You are successfully logged in.
                </p>

                <p>
               <a href="viewaccount.php">
                   View My Account
               </a>
                </p>

                <a href="../CONTROL/logoutControl.php">
                    Logout
                </a>

            </center>

        <?php } ?>


    </fieldset>

</form>

</body>

</html>

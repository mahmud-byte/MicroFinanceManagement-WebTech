
<?php include "../CONTROL/LoginPageControl.php"; ?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Login Page</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

</head>

<body>


    <!-- HEADER -->

    <left>

        <h1>MicroFinance Management</h1>

</left>


    <!-- LOGIN FORM -->

    <form action="" method="POST" novalidate>

        <fieldset>

            <legend>Login Information</legend>

            <table cellpadding="5">


                <!-- USERNAME OR EMAIL -->

                <tr>

                    <td>
                        <label for="username">Username or Email:</label>
                    </td>

                    <td>

                        <input type="text"
                               id="username"
                               name="username"
                               placeholder="Enter username or email">

                        <span style="color:red">
                            <?php echo $usernameError; ?>
                        </span>

                    </td>

                </tr>


                <!-- PASSWORD -->

                <tr>

                    <td>
                        <label for="password">Password:</label>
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


                <!-- BUTTONS -->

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


            <!-- SUCCESS MESSAGE -->

            <p style="color:green">

                <?php echo $successMessage; ?>

            </p>


        </fieldset>

    </form>


</body>

</html>

<?php include "../CONTROL/AdminRegistrationControl.php"; ?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Admin Registration</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

</head>

<body>

<center>

    <h1>MicroFinance Management</h1>

    <h3>Admin Registration Form</h3>

</center>


<form action="" method="POST" enctype="multipart/form-data" novalidate>


    <!-- PERSONAL INFORMATION -->

    <fieldset>

        <legend>Personal Information</legend>

        <table cellpadding="5">

            <tr>

                <td>
                    <label for="firstname">First Name:</label>
                </td>

                <td>

                    <input type="text"
                           id="firstname"
                           name="firstname">

                    <span style="color:red">
                        <?php echo $firstnameError; ?>
                    </span>

                </td>

            </tr>


            <tr>

                <td>
                    <label for="lastname">Last Name:</label>
                </td>

                <td>

                    <input type="text"
                           id="lastname"
                           name="lastname">

                    <span style="color:red">
                        <?php echo $lastnameError; ?>
                    </span>

                </td>

            </tr>


            <tr>

                <td>Gender:</td>

                <td>

                    <input type="radio"
                           id="male"
                           name="gender"
                           value="Male">

                    <label for="male">Male</label>

                    <input type="radio"
                           id="female"
                           name="gender"
                           value="Female">

                    <label for="female">Female</label>

                </td>

            </tr>


            <tr>

                <td>
                    <label for="phone">Phone Number:</label>
                </td>

                <td>

                    <input type="tel"
                           id="phone"
                           name="phone">

                    <span style="color:red">
                        <?php echo $phoneError; ?>
                    </span>

                </td>

            </tr>


            <tr>

                <td>
                    <label for="email">Email Address:</label>
                </td>

                <td>

                    <input type="text"
                           id="email"
                           name="email">

                    <span style="color:red">
                        <?php echo $emailError; ?>
                    </span>

                </td>

            </tr>

        </table>

    </fieldset>


    <br>


    <!-- ACCOUNT INFORMATION -->

    <fieldset>

        <legend>Account Information</legend>

        <table cellpadding="5">

            <tr>

                <td>
                    <label for="username">Username:</label>
                </td>

                <td>

                    <input type="text"
                           id="username"
                           name="username">

                    <span style="color:red">
                        <?php echo $usernameError; ?>
                    </span>

                </td>

            </tr>


            <tr>

                <td>
                    <label for="password">Password:</label>
                </td>

                <td>

                    <input type="password"
                           id="password"
                           name="password">

                    <span style="color:red">
                        <?php echo $passwordError; ?>
                    </span>

                </td>

            </tr>

        </table>

    </fieldset>


    <br>


    <!-- FILE UPLOAD -->

    <fieldset>

        <legend>Upload Document</legend>

        <table cellpadding="5">

            <tr>

                <td>
                    <label for="myfile">Choose File:</label>
                </td>

                <td>

                    <input type="file"
                           id="myfile"
                           name="myfile"
                           accept=".jpg,.jpeg,.png">

                    <span style="color:red">
                        <?php echo $fileError; ?>
                    </span>

                </td>

            </tr>

        </table>

    </fieldset>


    <br>


    <center>

        <input type="submit"
               name="submit"
               value="Submit">

        <input type="reset"
               value="Reset">

        <br><br>

        <span style="color:green">
            <?php echo $successMessage; ?>
        </span>

    </center>


</form>

</body>

</html>

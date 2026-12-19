
<?php include "../CONTROL/AccountantregistrationControl.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Accountant Registration</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

</head>

<body>

<center class="page-header">
    <h1>MicroFinance Management</h1>
    <h3>Accountant Registration</h3>
</center>

<br>

<form class="registration-form" action="" method="POST" enctype="multipart/form-data" novalidate>

    <center>
    <fieldset class="section-card">
        <legend>Personal Details</legend>

        <table cellpadding="5">

            <tr>
                <td>First Name:</td>
                <td>
                    <input type="text" id="firstname" name="firstname"
                           onkeyup="checkFirstName()">
                    <span id="firstnameMessage"></span>
                    <span style="color:red;">
                        <?php echo $firstnameError; ?>
                    </span>
                </td>
            </tr>

            <tr>
                <td>Last Name:</td>
                <td>
                    <input type="text" id="lastname" name="lastname"
                           onkeyup="checkLastName()">
                    <span id="lastnameMessage"></span>
                    <span style="color:red;">
                        <?php echo $lastnameError; ?>
                    </span>
                </td>
            </tr>

            <tr>
                <td>Employee ID:</td>
                <td>
                    <input type="text" id="employeeid" name="employeeid">
                    <span style="color:red;">
                        <?php echo $employeeidError; ?>
                    </span>
                    <span id="employeeidMessage"></span>
                </td>
            </tr>

            <tr>
                <td>Phone:</td>
                <td>
                    <input type="tel" id="phone" name="phone"
                           onkeyup="checkPhone()">
                    <span id="phoneMessage"></span>
                    <span style="color:red;">
                        <?php echo $phoneError; ?>
                    </span>
                </td>
            </tr>

            <tr>
                <td>Email:</td>
                <td>
                    <input type="text" id="email" name="email"
                           onkeyup="checkEmail()">
                    <span id="emailMessage"></span>
                    <span style="color:red;">
                        <?php echo $emailError; ?>
                    </span>
                </td>
            </tr>

            <tr>
                <td>Choose File:</td>
                <td>
                    <input type="file" id="myfile" name="myfile">
                    <span style="color:red;">
                        <?php echo $fileError; ?>
                    </span>
                </td>
            </tr>

        </table>
    </fieldset>
    </center>

    <br>

    <center>
    <fieldset class="section-card">
        <legend>Login Details</legend>

        <table cellpadding="5">

            <tr>
                <td>Username:</td>
                <td>
                    <input type="text" id="username" name="username"
                           onkeyup="checkUsername()">
                    <span id="usernameMessage"></span>
                    <span style="color:red;">
                        <?php echo $usernameError; ?>
                    </span>
                </td>
            </tr>

            <tr>
                <td>Password:</td>
                <td>
                    <input type="password" id="password" name="password"
                           onkeyup="checkPassword()">
                    <span id="passwordMessage"></span>
                    <span style="color:red;">
                        <?php echo $passwordError; ?>
                    </span>
                </td>
            </tr>

        </table>
    </fieldset>
    </center>

    <br>

    <center class="form-actions">
        <button type="submit" class="btn-submit" name="submit" value="submit">
            Submit
        </button>

        <button type="reset" class="btn-reset" onclick="clearMessages()">
            Reset
        </button>

        <p id="successMessage">
            <?php echo $success; ?>
        </p>
    </center>

</form>

<br>

<center>
    <p>&copy; 2026 MicroFinance Management. All Rights Reserved.</p>
</center>
<script src="../js/ajax.js"></script>
</body>
</html>

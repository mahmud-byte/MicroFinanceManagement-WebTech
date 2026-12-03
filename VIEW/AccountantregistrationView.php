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
                           value="<?php echo htmlspecialchars($old['firstname'] ?? ''); ?>"
                           onkeyup="checkFirstName()">
                    <span id="firstnameMessage"></span>
                    <span style="color:red;">
                        <?php echo $errors['firstname'] ?? ''; ?>
                    </span>
                </td>
            </tr>

            <tr>
                <td>Last Name:</td>
                <td>
                    <input type="text" id="lastname" name="lastname"
                           value="<?php echo htmlspecialchars($old['lastname'] ?? ''); ?>"
                           onkeyup="checkLastName()">
                    <span id="lastnameMessage"></span>
                    <span style="color:red;">
                        <?php echo $errors['lastname'] ?? ''; ?>
                    </span>
                </td>
            </tr>

            <tr>
                <td>Employee ID:</td>
                <td>
                    <input type="text" id="employeeid" name="employeeid"
                           value="<?php echo htmlspecialchars($old['employeeid'] ?? ''); ?>">
                    <span style="color:red;">
                        <?php echo $errors['employeeid'] ?? ''; ?>
                    </span>
                </td>
            </tr>

            <tr>
                <td>Phone:</td>
                <td>
                    <input type="tel" id="phone" name="phone"
                           value="<?php echo htmlspecialchars($old['phone'] ?? ''); ?>"
                           onkeyup="checkPhone()">
                    <span id="phoneMessage"></span>
                    <span style="color:red;">
                        <?php echo $errors['phone'] ?? ''; ?>
                    </span>
                </td>
            </tr>

            <tr>
                <td>Email:</td>
                <td>
                    <input type="text" id="email" name="email"
                           value="<?php echo htmlspecialchars($old['email'] ?? ''); ?>"
                           onkeyup="checkEmail()">
                    <span id="emailMessage"></span>
                    <span style="color:red;">
                        <?php echo $errors['email'] ?? ''; ?>
                    </span>
                </td>
            </tr>

            <tr>
                <td>Choose File:</td>
                <td>
                    <input type="file" id="myfile" name="myfile">
                    <span style="color:red;">
                        <?php echo $errors['myfile'] ?? ''; ?>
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
                           value="<?php echo htmlspecialchars($old['username'] ?? ''); ?>"
                           onkeyup="checkUsername()">
                    <span id="usernameMessage"></span>
                    <span style="color:red;">
                        <?php echo $errors['username'] ?? ''; ?>
                    </span>
                </td>
            </tr>

            <tr>
                <td>Password:</td>
                <td>
                    <input type="password" id="password" name="password"
                           onkeyup="checkPassword()">
                    <span style="color:red;">
                        <?php echo $errors['password'] ?? ''; ?>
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
            <?php echo $success ?? ''; ?>
        </p>
    </center>

</form>



<br>

<center>
    <p>&copy; 2026 MicroFinance Management. All Rights Reserved.</p>
</center>

</body>
</html>
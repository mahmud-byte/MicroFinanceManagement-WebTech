
<?php require_once __DIR__ . "/../CONTROL/LoginPageControl.php"; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login Page</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../LoanOfficer/LoginPage.css">
</head>

<body>

    <center class="header">
        <h1>MicroFinance Management</h1>
    </center>

    <form class="login-form" action="" method="POST"
          onsubmit="return validateForm()" novalidate>

        <fieldset class="login-box">
            <legend>Login Information</legend>

            <table class="login-table">

                <tr>
                    <td>
                        <label for="username">Username or Email:</label>
                    </td>
                    <td>
                        <input type="text"
                               id="username"
                               name="username"
                               placeholder="Enter username or email"
                               onkeyup="checkUsername()">

                        <span style="color:red">
                            <?php echo $usernameError; ?>
                        </span>

                        <span id="usernameMessage"></span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label for="password">Password:</label>
                    </td>
                    <td>
                        <input type="password"
                               id="password"
                               name="password"
                               placeholder="Enter password"
                               onkeyup="checkPassword()">

                        <span style="color:red">
                            <?php echo $passwordError; ?>
                        </span>

                        <span id="passwordMessage"></span>
                    </td>
                </tr>

                <input type="hidden"
                       name="category"
                       value="LoanOfficer">

                <tr>
                    <td colspan="2" align="center">

                        <input type="submit"
                               name="submit"
                               value="Login"
                               class="login-button">

                        <input type="reset"
                               value="Reset"
                               class="reset-button"
                               onclick="clearMessages()">

                    </td>
                </tr>

            </table>

            <p style="color:red">
                <?php echo $categoryError; ?>
            </p>

            <p style="color:green">
                <?php echo $successMessage; ?>
            </p>

        </fieldset>
    </form>

    <center class="register-section">

        <p>Don't have an account?</p>

        <a href="LoanOfficerRegistrationView.php"
           class="page-link">
            Register Here
        </a>

        <p>
            <a href="../VIEW/home.html"
               class="page-link">
                Back to Home
            </a>
        </p>

    </center>

    <script src="../LoanOfficer/LoginPage.js"></script>

</body>
</html>

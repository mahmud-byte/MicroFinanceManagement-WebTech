
<?php
include __DIR__ . "/../CONTROL/LoanOfficerLoginControl.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Loan Officer Login</title>

    <link rel="stylesheet" href="../LoanOfficer/LoginPage.css?v=2">
</head>

<body>

    <center class="header">
        <h1>MicroFinance Management</h1>
    </center>

    <form class="login-form"
          action=""
          method="POST"
          onsubmit="return validateForm()"
          novalidate>

        <fieldset class="login-box">

            <legend>Login Information</legend>

            <table class="login-table">

                <tr>
                    <td>
                        <label for="username">Username:</label>
                    </td>

                    <td>
                        <input type="text"
                               id="username"
                               name="username"
                               placeholder="Enter username"
                               onkeyup="checkUsername()"
                               value="<?php echo htmlspecialchars($username); ?>"
                               required>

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
                               onkeyup="checkPassword()"
                               required>

                        <span id="passwordMessage"></span>
                    </td>
                </tr>

                <input type="hidden"
                       name="category"
                       value="LoanOfficer">

                <tr>
                    <td colspan="2" align="center">

                        <button type="submit"
                                name="submit"
                                class="login-button">
                            Login
                        </button>

                        <button type="reset"
                                class="reset-button"
                                onclick="clearMessages()">
                            Reset
                        </button>

                    </td>
                </tr>

            </table>

            <?php if ($loginError !== ""): ?>
                <p style="color:red;">
                    <?php echo htmlspecialchars($loginError); ?>
                </p>
            <?php endif; ?>

            <?php if ($loginSuccess !== ""): ?>
                <p style="color:green;">
                    <?php echo htmlspecialchars($loginSuccess); ?>
                </p>
            <?php endif; ?>

        </fieldset>

    </form>

    <center class="register-section">

        <p>Don't have an account?</p>

        <a href="LoanOfficerRegistrationView.php" class="page-link">
            Register Here
        </a>

        <p>
            <a href="../VIEW/home.html" class="page-link">
                Back to Home
            </a>
        </p>

    </center>

    <script src="../LoanOfficer/LoginPage.js"></script>

</body>
</html>

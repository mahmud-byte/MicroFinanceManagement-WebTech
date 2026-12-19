
<?php

// Include Login Controller
require_once __DIR__ . "/../Control/LoginPageControl.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Login - MicroFinance Management</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../Borrower/LoginPage.css?v=20261219">

</head>

<body>

    <!-- HEADER -->

    <center class="header">

        <h1>MicroFinance Management</h1>

        <h2>User Login</h2>

        <p>Login to your account</p>

    </center>


    <!-- NAVIGATION BAR -->

    <center class="navbar">

        <a href="Home.php" class="nav-link">Home</a> |

        <a href="LoginPageView.php" class="nav-link active">Login</a> |

        <a href="../Control/BorrowerRegistrationControl.php" class="nav-link">
            Borrower Registration
        </a>

    </center>


    <!-- LOGIN FORM -->

    <div class="login-container">

        <h2>Login Form</h2>

        <form
            action="LoginPageView.php"
            method="POST"
            id="loginForm"
            autocomplete="off"
            novalidate
        >

            <!-- USERNAME OR EMAIL -->

            <div class="form-group">

                <label for="borrower_username">
                    Username or Email:
                </label>

                <input
                    type="text"
                    id="borrower_username"
                    name="borrower_username"
                    placeholder="Enter username or email"
                    value="<?= htmlspecialchars($username ?? '') ?>"
                    autocomplete="off"
                    required
                >

                <p class="error-message">
                    <?= htmlspecialchars($usernameError ?? '') ?>
                </p>

            </div>

            <!-- PASSWORD -->

            <div class="form-group">

                <label for="password">Password:</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter password"
                    autocomplete="current-password"
                    required
                >

                <p class="error-message">
                    <?= htmlspecialchars($passwordError ?? '') ?>
                </p>

            </div>


            <!-- CATEGORY -->

            <div class="form-group">

                <label for="category">Login As:</label>

                <select id="category" name="category" required>

                    <option value="">Select Category</option>

                    <option value="Borrower"
                        <?= ($category ?? "") === "Borrower" || empty($category) ? "selected" : "" ?>>
                        Borrower
                    </option>

                </select>

                <p class="error-message">
                    <?= htmlspecialchars($categoryError ?? '') ?>
                </p>

            </div>


            <!-- BUTTONS -->

            <div class="form-buttons">

                <button type="submit" name="login" value="1">
                    Login
                </button>

                <button type="reset">
                    Reset
                </button>

            </div>


            <!-- SUCCESS MESSAGE -->

            <p class="success-message">
                <?= htmlspecialchars($successMessage ?? '') ?>
            </p>

        </form>


        <!-- REGISTRATION LINK -->

        <p class="register-text">

            Don't have an account?

            <a href="../Control/BorrowerRegistrationControl.php">
                Register Here
            </a>

        </p>

    </div>


    <!-- FOOTER -->

    <hr>

    <center class="footer">

        <p>
            &copy; 2026 MicroFinance Management. All Rights Reserved.
        </p>

    </center>

</body>

</html>

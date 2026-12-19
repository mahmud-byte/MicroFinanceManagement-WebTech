
<?php
include __DIR__ . "/../CONTROL/LoanOfficerRegistrationControl.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Loan Officer Registration</title>

    <link rel="stylesheet" href="../LoanOfficer/loanofficerregistration.css">
</head>

<body>

    <header class="header">
        <h1>MicroFinance Management</h1>
        <p>Loan Officer Registration Portal</p>
    </header>

    <nav class="navbar">

        <a href="../VIEW/home.html" class="nav-link">Home</a>

        <a href="../LoanOfficer/LoginPage.html" class="nav-link">Login</a>

        <a href="LoanOfficerRegistrationView.php"
           class="nav-link active">
            Loan Officer Registration
        </a>

    </nav>

    <main class="main-container">

        <section class="form-container">

            <h2>Loan Officer Registration</h2>

            <?php if ($successMessage !== ""): ?>
                <p>
                    <?php echo htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8'); ?>
                </p>
            <?php endif; ?>

            <p class="form-description">
                Please fill in the following information to register
                as a loan officer.
            </p>

            <form action="LoanOfficerRegistrationView.php"
                  method="POST"
                  novalidate
                  onsubmit="return validateRegistration()">

                <fieldset class="form-section">

                    <legend>Personal Information</legend>

                    <div class="form-group">

                        <label for="firstName">First Name:</label>

                        <input type="text" id="firstName"
                               name="firstName"
                               placeholder="Enter first name"
                               onkeyup="checkFirstName()"
                               value="<?php echo htmlspecialchars($firstName, ENT_QUOTES, 'UTF-8'); ?>">

                        <span id="firstNameMessage">
                            <?php echo htmlspecialchars($firstNameError, ENT_QUOTES, 'UTF-8'); ?>
                        </span>

                    </div>

                    <div class="form-group">

                        <label for="lastName">Last Name:</label>

                        <input type="text" id="lastName"
                               name="lastName"
                               placeholder="Enter last name"
                               onkeyup="checkLastName()"
                               value="<?php echo htmlspecialchars($lastName, ENT_QUOTES, 'UTF-8'); ?>">

                        <span id="lastNameMessage">
                            <?php echo htmlspecialchars($lastNameError, ENT_QUOTES, 'UTF-8'); ?>
                        </span>

                    </div>

                    <div class="form-group">

                        <label for="fatherName">Father's Name:</label>

                        <input type="text" id="fatherName"
                               name="fatherName"
                               placeholder="Enter father's name"
                               value="<?php echo htmlspecialchars($fatherName, ENT_QUOTES, 'UTF-8'); ?>">

                        <span>
                            <?php echo htmlspecialchars($fatherNameError, ENT_QUOTES, 'UTF-8'); ?>
                        </span>

                    </div>

                    <div class="form-group">

                        <label for="dob">Date of Birth:</label>

                        <input type="date" id="dob"
                               name="dob"
                               value="<?php echo htmlspecialchars($dob, ENT_QUOTES, 'UTF-8'); ?>">

                        <span>
                            <?php echo htmlspecialchars($dobError, ENT_QUOTES, 'UTF-8'); ?>
                        </span>

                    </div>

                    <div class="form-group">

                        <label for="gender">Gender:</label>

                        <select id="gender" name="gender">

                            <option value="">Select Gender</option>

                            <option value="Male" <?php if ($gender === "Male") echo "selected"; ?>>
                                Male
                            </option>

                            <option value="Female" <?php if ($gender === "Female") echo "selected"; ?>>
                                Female
                            </option>

                            <option value="Other" <?php if ($gender === "Other") echo "selected"; ?>>
                                Other
                            </option>

                        </select>

                        <span>
                            <?php echo htmlspecialchars($genderError, ENT_QUOTES, 'UTF-8'); ?>
                        </span>

                    </div>

                    <div class="form-group">

                        <label for="phone">Phone Number:</label>

                        <input type="text" id="phone"
                               name="phone"
                               placeholder="Enter 11 digit phone number"
                               onkeyup="checkPhone()"
                               value="<?php echo htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'); ?>">

                        <span id="phoneMessage">
                            <?php echo htmlspecialchars($phoneError, ENT_QUOTES, 'UTF-8'); ?>
                        </span>

                    </div>

                    <div class="form-group">

                        <label for="email">Email Address:</label>

                        <input type="text" id="email"
                               name="email"
                               placeholder="Enter email address"
                               onkeyup="checkEmail()"
                               value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">

                        <span id="emailMessage">
                            <?php echo htmlspecialchars($emailError, ENT_QUOTES, 'UTF-8'); ?>
                        </span>

                    </div>

                    <div class="form-group">

                        <label for="address">Present Address:</label>

                        <textarea id="address" name="address"
                                  rows="3"
                                  placeholder="Enter present address"
                                  onkeyup="checkAddress()"><?php echo htmlspecialchars($address, ENT_QUOTES, 'UTF-8'); ?></textarea>

                        <span id="addressMessage">
                            <?php echo htmlspecialchars($addressError, ENT_QUOTES, 'UTF-8'); ?>
                        </span>

                    </div>

                </fieldset>


                <fieldset class="form-section">

                    <legend>Job Information</legend>

                    <div class="form-group">

                        <label for="employeeId">Employee ID:</label>

                        <input type="text" id="employeeId"
                               name="employeeId"
                               placeholder="Enter employee ID"
                               value="<?php echo htmlspecialchars($employeeId, ENT_QUOTES, 'UTF-8'); ?>">

                        <span>
                            <?php echo htmlspecialchars($employeeIdError, ENT_QUOTES, 'UTF-8'); ?>
                        </span>

                    </div>

                    <div class="form-group">

                        <label for="branch">Branch Name:</label>

                        <input type="text" id="branch"
                               name="branch"
                               placeholder="Enter branch name"
                               value="<?php echo htmlspecialchars($branch, ENT_QUOTES, 'UTF-8'); ?>">

                        <span>
                            <?php echo htmlspecialchars($branchError, ENT_QUOTES, 'UTF-8'); ?>
                        </span>

                    </div>

                    <div class="form-group">

                        <label for="joiningDate">Joining Date:</label>

                        <input type="date" id="joiningDate"
                               name="joiningDate"
                               value="<?php echo htmlspecialchars($joiningDate, ENT_QUOTES, 'UTF-8'); ?>">

                        <span>
                            <?php echo htmlspecialchars($joiningDateError, ENT_QUOTES, 'UTF-8'); ?>
                        </span>

                    </div>

                </fieldset>


                <fieldset class="form-section">

                    <legend>Account Information</legend>

                    <div class="form-group">

                        <label for="username">Username:</label>

                        <input type="text" id="username"
                               name="username"
                               placeholder="Create a username"
                               onkeyup="checkUsername()"
                               value="<?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>">

                        <span id="usernameMessage">
                            <?php echo htmlspecialchars($usernameError, ENT_QUOTES, 'UTF-8'); ?>
                        </span>

                    </div>

                    <div class="form-group">

                        <label for="password">Password:</label>

                        <input type="password" id="password"
                               name="password"
                               placeholder="Create a password">

                        <span>
                            <?php echo htmlspecialchars($passwordError, ENT_QUOTES, 'UTF-8'); ?>
                        </span>

                    </div>

                    <div class="form-group">

                        <label for="confirmPassword">Confirm Password:</label>

                        <input type="password" id="confirmPassword"
                               name="confirmPassword"
                               placeholder="Confirm password">

                        <span>
                            <?php echo htmlspecialchars($confirmPasswordError, ENT_QUOTES, 'UTF-8'); ?>
                        </span>

                    </div>

                </fieldset>


                <div class="button-group">

                    <button type="submit" name="submit" value="submit"
                            class="submit-button">
                        Register
                    </button>

                    <button type="reset" class="reset-button"
                            onclick="clearRegistrationMessages()">
                        Reset
                    </button>

                </div>

            </form>


            <div class="register-section">

                <p>
                    Already have an account?

                    <a href="../LoanOfficer/LoginPage.html" class="page-link">
                        Login Here
                    </a>
                </p>

                <p>
                    <a href="../VIEW/home.html" class="page-link">
                        Back to Home
                    </a>
                </p>

            </div>

        </section>

    </main>


    <footer class="footer">

        <p>
            &copy; 2026 MicroFinance Management.
            All Rights Reserved.
        </p>

    </footer>


    <script src="../LoanOfficer/loanofficerregistration.js"></script>

</body>
</html>

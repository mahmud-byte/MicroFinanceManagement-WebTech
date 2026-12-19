
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrower Registration - MicroFinance Management</title>
    <link rel="stylesheet" href="../Borrower/BorrowerRegistration.css?v=20261219">
</head>
<body>
    <header>
        <div class="header-inner">
            <h1>MicroFinance Management</h1>
            <p>Borrower Registration</p>
        </div>
    </header>

    <nav aria-label="Main navigation">
        <div class="nav-inner">
            <a href="../View/Home.php">Home</a>
            <a href="../View/LoginPageView.php">Login</a>
            <a class="active" href="../Control/BorrowerRegistrationControl.php">Registration</a>
        </div>
    </nav>

    <main>
        <div class="container">
            <div class="form-header">
                <h2>Create your borrower account</h2>
                <p>Complete the form below. Fields marked by validation are required.</p>
            </div>

            <form method="POST" action="../Control/BorrowerRegistrationControl.php"
                  id="registrationForm" class="registration-form" novalidate>
                <input type="hidden" name="form_token"
                       value="<?= htmlspecialchars($_SESSION["form_token"], ENT_QUOTES, "UTF-8") ?>">

                <?php if (!empty($formError)): ?>
                    <p class="error-message" role="alert">
                        <?= htmlspecialchars($formError, ENT_QUOTES, "UTF-8") ?>
                    </p>
                <?php endif; ?>
                <?php if (!empty($successMessage)): ?>
                    <p class="success-message">
                        <?= htmlspecialchars($successMessage, ENT_QUOTES, "UTF-8") ?>
                    </p>
                <?php endif; ?>

                <section class="form-section">
                    <h3>Personal information</h3>
                    <div class="form-grid">

                        <div class="form-group">
                            <label for="firstname">First Name</label>
                            <input type="text" id="firstname" name="firstname"
                                   maxlength="100"
                                   autocomplete="given-name" placeholder="Enter first name"
                                   value="<?= htmlspecialchars($values['firstname'] ?? '') ?>">
                            <p id="firstnameMessage" class="error-message"><?= htmlspecialchars($errors['firstname'] ?? '') ?></p>
                        </div>

                        <div class="form-group">
                            <label for="lastname">Last Name</label>
                            <input type="text" id="lastname" name="lastname"
                                   maxlength="100"
                                   autocomplete="family-name" placeholder="Enter last name"
                                   value="<?= htmlspecialchars($values['lastname'] ?? '') ?>">
                            <p id="lastnameMessage" class="error-message"><?= htmlspecialchars($errors['lastname'] ?? '') ?></p>
                        </div>

                        <div class="form-group">
                            <label for="dob">Date of Birth</label>
                            <input type="date" id="dob" name="dob"
                                   value="<?= htmlspecialchars($values['dob'] ?? '') ?>">
                            <p id="dobMessage" class="error-message"><?= htmlspecialchars($errors['dob'] ?? '') ?></p>
                        </div>

                        <div class="form-group">
                            <label for="nid">NID Number</label>
                            <input type="text" id="nid" name="nid"
                                   maxlength="20" inputmode="numeric" placeholder="Enter NID number"
                                   value="<?= htmlspecialchars($values['nid'] ?? '') ?>">
                            <p id="nidMessage" class="error-message"><?= htmlspecialchars($errors['nid'] ?? '') ?></p>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone"
                                   maxlength="11" autocomplete="tel" inputmode="numeric" placeholder="11-digit phone number"
                                   value="<?= htmlspecialchars($values['phone'] ?? '') ?>">
                            <p id="phoneMessage" class="error-message"><?= htmlspecialchars($errors['phone'] ?? '') ?></p>
                        </div>

                        <div class="form-group">
                            <label for="email">Email (Optional)</label>
                            <input type="email" id="email" name="email"
                                   maxlength="150" autocomplete="email" placeholder="name@example.com"
                                   value="<?= htmlspecialchars($values['email'] ?? '') ?>">
                            <p id="emailMessage" class="error-message"><?= htmlspecialchars($errors['email'] ?? '') ?></p>
                        </div>

                    </div>
                </section>

                <section class="form-section">
                    <h3>Address</h3>
                    <div class="form-grid">

                        <div class="form-group full-width">
                            <label for="presentaddress">Present Address</label>
                            <textarea id="presentaddress" name="presentaddress"
                                      autocomplete="street-address"
                                      placeholder="Enter your present address"><?= htmlspecialchars($values['presentaddress'] ?? '') ?></textarea>
                            <p id="presentaddressMessage" class="error-message"><?= htmlspecialchars($errors['presentaddress'] ?? '') ?></p>
                        </div>

                        <div class="form-group full-width">
                            <label for="permanentaddress">Permanent Address</label>
                            <textarea id="permanentaddress" name="permanentaddress"
                                      placeholder="Enter your permanent address"><?= htmlspecialchars($values['permanentaddress'] ?? '') ?></textarea>
                            <p id="permanentaddressMessage" class="error-message"><?= htmlspecialchars($errors['permanentaddress'] ?? '') ?></p>
                        </div>

                    </div>
                </section>

                <section class="form-section">
                    <h3>Account and loan information</h3>
                    <div class="form-grid">

                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username"
                                   minlength="3" maxlength="50"
                                   autocomplete="username" placeholder="Choose a username"
                                   data-availability-url="../Control/UsernameAvailabilityControl.php"
                                   value="<?= htmlspecialchars($values['username'] ?? '') ?>">
                            <p id="usernameMessage" class="error-message" aria-live="polite"><?= htmlspecialchars($errors['username'] ?? '') ?></p>
                        </div>

                        <!-- New Password Field -->
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password"
                                   autocomplete="new-password"
                                   placeholder="Enter password">
                            <p id="passwordMessage" class="error-message"><?= htmlspecialchars($errors['password'] ?? '') ?></p>
                        </div>

                        <!-- New Confirm Password Field -->
                        <div class="form-group">
                            <label for="confirm_password">Confirm Password</label>
                            <input type="password" id="confirm_password" name="confirm_password"
                                   autocomplete="new-password"
                                   placeholder="Confirm your password">
                            <p id="confirm_passwordMessage" class="error-message"><?= htmlspecialchars($errors['confirm_password'] ?? '') ?></p>
                        </div>

                        <div class="form-group">
                            <label for="occupation">Occupation</label>
                            <input type="text" id="occupation" name="occupation"
                                   maxlength="100"
                                   placeholder="Your occupation"
                                   value="<?= htmlspecialchars($values['occupation'] ?? '') ?>">
                            <p id="occupationMessage" class="error-message"><?= htmlspecialchars($errors['occupation'] ?? '') ?></p>
                        </div>

                        <div class="form-group">
                            <label for="income">Monthly Income</label>
                            <input type="text" id="income" name="income"
                                   inputmode="numeric" placeholder="Minimum 1000"
                                   value="<?= htmlspecialchars($values['income'] ?? '') ?>">
                            <p id="incomeMessage" class="error-message"><?= htmlspecialchars($errors['income'] ?? '') ?></p>
                        </div>

                        <div class="form-group">
                            <label for="purpose">Loan Purpose</label>
                            <input type="text" id="purpose" name="purpose"
                                   placeholder="Purpose of the loan"
                                   value="<?= htmlspecialchars($values['purpose'] ?? '') ?>">
                            <p id="purposeMessage" class="error-message"><?= htmlspecialchars($errors['purpose'] ?? '') ?></p>
                        </div>

                    </div>
                </section>

                <section class="form-section">
                    <h3>Nominee information</h3>
                    <div class="form-grid">

                        <div class="form-group">
                            <label for="nominee">Nominee Name</label>
                            <input type="text" id="nominee" name="nominee"
                                   maxlength="100"
                                   placeholder="Enter nominee name"
                                   value="<?= htmlspecialchars($values['nominee'] ?? '') ?>">
                            <p id="nomineeMessage" class="error-message"><?= htmlspecialchars($errors['nominee'] ?? '') ?></p>
                        </div>

                        <div class="form-group">
                            <label for="relationship">Relationship with Nominee</label>
                            <input type="text" id="relationship" name="relationship"
                                   maxlength="50"
                                   placeholder="e.g. Father or Spouse"
                                   value="<?= htmlspecialchars($values['relationship'] ?? '') ?>">
                            <p id="relationshipMessage" class="error-message"><?= htmlspecialchars($errors['relationship'] ?? '') ?></p>
                        </div>

                        <div class="form-group">
                            <label for="nomineenid">Nominee NID</label>
                            <input type="text" id="nomineenid" name="nomineenid"
                                   maxlength="20" inputmode="numeric" placeholder="Enter nominee NID"
                                   value="<?= htmlspecialchars($values['nomineenid'] ?? '') ?>">
                            <p id="nomineenidMessage" class="error-message"><?= htmlspecialchars($errors['nomineenid'] ?? '') ?></p>
                        </div>

                    </div>
                </section>

                <div class="button-group">
                    <button type="reset">Reset</button>
                    <button type="submit">Register</button>
                </div>

            </form>

            <p class="login-link">
                Already have an account?
                <a href="../View/LoginPageView.php">Login here</a>
            </p>
        </div>
    </main>

    <footer>
        <p>&copy; 2026 MicroFinance Management. All Rights Reserved.</p>
    </footer>
<script src="../Borrower/BorrowerRegistration.js?v=20261219"></script>
</body>
</html>

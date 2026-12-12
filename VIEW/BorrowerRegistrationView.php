<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrower Registration - MicroFinance Management</title>
    <link rel="stylesheet" href="../Borrower/BorrowerRegistration.css?v=20261212">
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
            <a href="../View/Home.html">Home</a>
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

                <?php if (!empty($successMessage)): ?>
                    <p class="success-message">
                        <?= htmlspecialchars($successMessage) ?>
                    </p>
                <?php endif; ?>

                <section class="form-section">
                    <h3>Personal information</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="firstname">First Name</label>
                            <input type="text" id="firstname" name="firstname"
                                   autocomplete="given-name" placeholder="Enter first name"
                                   value="<?= htmlspecialchars($values['firstname'] ?? '') ?>">
                            <p class="error-message"><?= htmlspecialchars($errors['firstname'] ?? '') ?></p>
                        </div>

                        <div class="form-group">
                            <label for="lastname">Last Name</label>
                            <input type="text" id="lastname" name="lastname"
                                   autocomplete="family-name" placeholder="Enter last name"
                                   value="<?= htmlspecialchars($values['lastname'] ?? '') ?>">
                            <p class="error-message"><?= htmlspecialchars($errors['lastname'] ?? '') ?></p>
                        </div>

                        <div class="form-group">
                            <label for="dob">Date of Birth</label>
                            <input type="date" id="dob" name="dob"
                                   value="<?= htmlspecialchars($values['dob'] ?? '') ?>">
                            <p class="error-message"><?= htmlspecialchars($errors['dob'] ?? '') ?></p>
                        </div>

                        <div class="form-group">
                            <label for="nid">NID Number</label>
                            <input type="text" id="nid" name="nid"
                                   inputmode="numeric" placeholder="Enter NID number"
                                   value="<?= htmlspecialchars($values['nid'] ?? '') ?>">
                            <p class="error-message"><?= htmlspecialchars($errors['nid'] ?? '') ?></p>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone"
                                   autocomplete="tel" inputmode="numeric" placeholder="11-digit phone number"
                                   value="<?= htmlspecialchars($values['phone'] ?? '') ?>">
                            <p class="error-message"><?= htmlspecialchars($errors['phone'] ?? '') ?></p>
                        </div>

                        <div class="form-group">
                            <label for="email">Email (Optional)</label>
                            <input type="email" id="email" name="email"
                                   autocomplete="email" placeholder="name@example.com"
                                   value="<?= htmlspecialchars($values['email'] ?? '') ?>">
                            <p class="error-message"><?= htmlspecialchars($errors['email'] ?? '') ?></p>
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
                            <p class="error-message"><?= htmlspecialchars($errors['presentaddress'] ?? '') ?></p>
                        </div>

                        <div class="form-group full-width">
                            <label for="permanentaddress">Permanent Address</label>
                            <textarea id="permanentaddress" name="permanentaddress"
                                      placeholder="Enter your permanent address"><?= htmlspecialchars($values['permanentaddress'] ?? '') ?></textarea>
                            <p class="error-message"><?= htmlspecialchars($errors['permanentaddress'] ?? '') ?></p>
                        </div>
                    </div>
                </section>

                <section class="form-section">
                    <h3>Account and loan information</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username"
                                   autocomplete="username" placeholder="Choose a username"
                                   value="<?= htmlspecialchars($values['username'] ?? '') ?>">
                            <p class="error-message"><?= htmlspecialchars($errors['username'] ?? '') ?></p>
                        </div>

                        <div class="form-group">
                            <label for="occupation">Occupation</label>
                            <input type="text" id="occupation" name="occupation"
                                   placeholder="Your occupation"
                                   value="<?= htmlspecialchars($values['occupation'] ?? '') ?>">
                            <p class="error-message"><?= htmlspecialchars($errors['occupation'] ?? '') ?></p>
                        </div>

                        <div class="form-group">
                            <label for="income">Monthly Income</label>
                            <input type="text" id="income" name="income"
                                   inputmode="numeric" placeholder="Minimum 1000"
                                   value="<?= htmlspecialchars($values['income'] ?? '') ?>">
                            <p class="error-message"><?= htmlspecialchars($errors['income'] ?? '') ?></p>
                        </div>

                        <div class="form-group">
                            <label for="purpose">Loan Purpose</label>
                            <input type="text" id="purpose" name="purpose"
                                   placeholder="Purpose of the loan"
                                   value="<?= htmlspecialchars($values['purpose'] ?? '') ?>">
                            <p class="error-message"><?= htmlspecialchars($errors['purpose'] ?? '') ?></p>
                        </div>
                    </div>
                </section>

                <section class="form-section">
                    <h3>Nominee information</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="nominee">Nominee Name</label>
                            <input type="text" id="nominee" name="nominee"
                                   placeholder="Enter nominee name"
                                   value="<?= htmlspecialchars($values['nominee'] ?? '') ?>">
                            <p class="error-message"><?= htmlspecialchars($errors['nominee'] ?? '') ?></p>
                        </div>

                        <div class="form-group">
                            <label for="relationship">Relationship with Nominee</label>
                            <input type="text" id="relationship" name="relationship"
                                   placeholder="e.g. Father or Spouse"
                                   value="<?= htmlspecialchars($values['relationship'] ?? '') ?>">
                            <p class="error-message"><?= htmlspecialchars($errors['relationship'] ?? '') ?></p>
                        </div>

                        <div class="form-group">
                            <label for="nomineenid">Nominee NID</label>
                            <input type="text" id="nomineenid" name="nomineenid"
                                   inputmode="numeric" placeholder="Enter nominee NID"
                                   value="<?= htmlspecialchars($values['nomineenid'] ?? '') ?>">
                            <p class="error-message"><?= htmlspecialchars($errors['nomineenid'] ?? '') ?></p>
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
</body>
</html>

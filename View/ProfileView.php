<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - MicroFinance Management</title>
    <link rel="stylesheet" href="../Borrower/BorrowerRegistration.css?v=20261219-edit-profile-1">
</head>
<body>
    <header>
        <div class="header-inner">
            <div>
                <h1>MicroFinance Management</h1>
                <p>My Borrower Profile</p>
            </div>
        </div>
    </header>
    <nav aria-label="Main navigation">
        <div class="nav-inner">
            <a href="../View/Home.php">Home</a>
            <a href="../View/Dashboard.php">Dashboard</a>
            <a href="../Control/LoanApplicationsControl.php">My Loan Applications</a>
            <a class="active" href="../Control/ProfileControl.php" aria-current="page">My Profile</a>
            <form action="../Control/LogoutControl.php" method="POST" class="nav-logout-form">
                <input type="hidden" name="token"
                       value="<?= htmlspecialchars($_SESSION["logout_token"], ENT_QUOTES, "UTF-8") ?>">
                <button type="submit" class="nav-logout-button">Logout</button>
            </form>
        </div>
    </nav>
    <main>
        <div class="container">
            <div class="form-header">
                <h2 id="profileFormTitle">My Profile</h2>
                <p>Review your borrower account details. Select Edit Profile to make changes.</p>
            </div>
            <form method="POST" action="ProfileControl.php" class="registration-form"
                  id="profileForm" data-editing="<?= $isEditing ? "true" : "false" ?>" novalidate>
                <input type="hidden" name="form_token"
                       value="<?= htmlspecialchars($_SESSION["form_token"], ENT_QUOTES, "UTF-8") ?>">
                <input type="hidden" name="action" value="update_profile">

                <?php if ($message !== ""): ?>
                    <p class="success-message" role="status"><?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?></p>
                <?php endif; ?>
                <?php if ($formError !== "" && $action === "update_profile"): ?>
                    <p class="error-message" role="alert"><?= htmlspecialchars($formError, ENT_QUOTES, "UTF-8") ?></p>
                <?php endif; ?>

                <section class="form-section">
                    <h3>Personal and account information</h3>
                    <div class="form-grid">
                        <?php
                        $profileFields = [
                            "firstname" => ["First Name", "text"],
                            "lastname" => ["Last Name", "text"],
                            "dob" => ["Date of Birth", "date"],
                            "nid" => ["NID Number", "text"],
                            "phone" => ["Phone Number", "tel"],
                            "email" => ["Email (Optional)", "email"],
                            "username" => ["Username", "text"],
                            "occupation" => ["Occupation", "text"],
                            "income" => ["Monthly Income", "number"],
                            "purpose" => ["Loan Purpose", "text"],
                            "nominee" => ["Nominee Name", "text"],
                            "relationship" => ["Relationship with Nominee", "text"],
                            "nomineenid" => ["Nominee NID", "text"],
                        ];
                        foreach ($profileFields as $field => [$label, $type]):
                        ?>
                            <div class="form-group">
                                <label for="<?= $field ?>"><?= htmlspecialchars($label, ENT_QUOTES, "UTF-8") ?></label>
                                <input type="<?= $type ?>" id="<?= $field ?>" name="<?= $field ?>"
                                       data-profile-field
                                       value="<?= htmlspecialchars((string)($values[$field] ?? ""), ENT_QUOTES, "UTF-8") ?>">
                                <p class="error-message"><?= htmlspecialchars($errors[$field] ?? "", ENT_QUOTES, "UTF-8") ?></p>
                            </div>
                        <?php endforeach; ?>
                        <?php foreach (["presentaddress" => "Present Address", "permanentaddress" => "Permanent Address"] as $field => $label): ?>
                            <div class="form-group full-width">
                                <label for="<?= $field ?>"><?= htmlspecialchars($label, ENT_QUOTES, "UTF-8") ?></label>
                                <textarea id="<?= $field ?>" name="<?= $field ?>"
                                          data-profile-field><?= htmlspecialchars((string)($values[$field] ?? ""), ENT_QUOTES, "UTF-8") ?></textarea>
                                <p class="error-message"><?= htmlspecialchars($errors[$field] ?? "", ENT_QUOTES, "UTF-8") ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
                <div class="button-group">
                    <button type="button" id="editProfileButton" hidden>Edit Profile</button>
                    <button type="button" id="cancelProfileEditButton" class="profile-cancel-button" hidden>Cancel</button>
                    <button type="submit" id="saveProfileButton">Save Changes</button>
                </div>
            </form>

            <form method="POST" action="ProfileControl.php" class="registration-form" novalidate>
                <input type="hidden" name="form_token"
                       value="<?= htmlspecialchars($_SESSION["form_token"], ENT_QUOTES, "UTF-8") ?>">
                <input type="hidden" name="action" value="change_password">
                <section class="form-section">
                    <h3>Change password</h3>
                    <?php if ($formError !== "" && $action === "change_password"): ?>
                        <p class="error-message" role="alert"><?= htmlspecialchars($formError, ENT_QUOTES, "UTF-8") ?></p>
                    <?php endif; ?>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="current_password">Current Password</label>
                            <input type="password" id="current_password" name="current_password" required>
                        </div>
                        <div class="form-group">
                            <label for="new_password">New Password</label>
                            <input type="password" id="new_password" name="new_password" minlength="8" required>
                        </div>
                        <div class="form-group">
                            <label for="confirm_password">Confirm New Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" minlength="8" required>
                        </div>
                    </div>
                </section>
                <div class="button-group">
                    <button type="submit">Change Password</button>
                </div>
            </form>

            <form method="POST" action="ProfileControl.php" class="registration-form" novalidate>
                <input type="hidden" name="form_token"
                       value="<?= htmlspecialchars($_SESSION["form_token"], ENT_QUOTES, "UTF-8") ?>">
                <input type="hidden" name="action" value="delete_account">
                <section class="form-section" id="deleteAccountSection">
                    <h3>Delete account</h3>
                    <p>This permanently deletes your borrower account and its pending loan applications.</p>
                    <?php if ($formError !== "" && $action === "delete_account"): ?>
                        <p class="error-message" id="deleteAccountError" role="alert" tabindex="-1"><?= htmlspecialchars($formError, ENT_QUOTES, "UTF-8") ?></p>
                    <?php endif; ?>
                    <div class="form-group">
                        <label for="delete_password">Confirm with your password</label>
                        <input type="password" id="delete_password" name="delete_password" required>
                    </div>
                    <label>
                        <input type="checkbox" name="confirm_delete" value="1" required>
                        I understand this action cannot be undone.
                    </label>
                </section>
                <div class="button-group">
                    <button type="submit">Delete Account</button>
                </div>
            </form>

            <?php if ($formError !== "" && !in_array($action, ["update_profile", "change_password", "delete_account"], true)): ?>
                <p class="error-message" role="alert"><?= htmlspecialchars($formError, ENT_QUOTES, "UTF-8") ?></p>
            <?php endif; ?>
        </div>
    </main>
    <footer>
        <p>&copy; 2026 MicroFinance Management. All Rights Reserved.</p>
    </footer>
    <script src="../Borrower/ProfileEdit.js?v=20261219-2"></script>
</body>
</html>

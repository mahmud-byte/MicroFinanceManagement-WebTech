<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Loan Applications - MicroFinance Management</title>
    <link rel="stylesheet" href="../Borrower/BorrowerRegistration.css?v=20261219">
</head>
<body>
    <header>
        <div class="header-inner">
            <div>
                <h1>MicroFinance Management</h1>
                <p>My Loan Applications</p>
            </div>
        </div>
    </header>
    <nav aria-label="Main navigation">
        <div class="nav-inner">
            <a href="../View/Home.php">Home</a>
            <a href="../View/Dashboard.php">Dashboard</a>
            <a class="active" href="../Control/LoanApplicationsControl.php" aria-current="page">My Loan Applications</a>
            <a href="../Control/ProfileControl.php">My Profile</a>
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
                <h2>Submit a loan application</h2>
                <p>You can edit or delete an application while its status is Pending.</p>
            </div>

            <?php if ($message !== ""): ?>
                <p class="success-message" role="status"><?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?></p>
            <?php endif; ?>
            <?php if ($formError !== ""): ?>
                <p class="error-message" role="alert"><?= htmlspecialchars($formError, ENT_QUOTES, "UTF-8") ?></p>
            <?php endif; ?>

            <form method="POST" action="LoanApplicationsControl.php" class="registration-form">
                <input type="hidden" name="form_token"
                       value="<?= htmlspecialchars($_SESSION["form_token"], ENT_QUOTES, "UTF-8") ?>">
                <input type="hidden" name="action" value="create">
                <section class="form-section">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="amount">Loan Amount</label>
                            <input type="number" id="amount" name="amount" min="0.01" step="0.01" required>
                            <p class="error-message"><?= htmlspecialchars($errors["amount"] ?? "", ENT_QUOTES, "UTF-8") ?></p>
                        </div>
                        <div class="form-group">
                            <label for="term_months">Term (months)</label>
                            <input type="number" id="term_months" name="term_months" min="1" max="120" required>
                            <p class="error-message"><?= htmlspecialchars($errors["term_months"] ?? "", ENT_QUOTES, "UTF-8") ?></p>
                        </div>
                        <div class="form-group full-width">
                            <label for="purpose">Loan Purpose</label>
                            <textarea id="purpose" name="purpose" maxlength="500" required></textarea>
                            <p class="error-message"><?= htmlspecialchars($errors["purpose"] ?? "", ENT_QUOTES, "UTF-8") ?></p>
                        </div>
                    </div>
                </section>
                <div class="button-group">
                    <button type="submit">Submit Application</button>
                </div>
            </form>

            <section class="registration-form">
                <div class="form-section">
                    <h3>My applications</h3>
                    <div class="form-group">
                        <label for="loanSearch">Search by application ID, purpose, status, or username</label>
                        <input type="search" id="loanSearch"
                               data-search-url="../Control/LoanSearchJsonControl.php"
                               placeholder="Type to search">
                        <p id="loanSearchMessage" class="error-message" aria-live="polite"></p>
                    </div>
                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Amount</th>
                                    <th>Purpose</th>
                                    <th>Term</th>
                                    <th>Status</th>
                                    <th>Submitted</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="loanRows">
                                <?php foreach ($applications as $application): ?>
                                    <tr data-loan-id="<?= (int)$application["id"] ?>">
                                        <td><?= (int)$application["id"] ?></td>
                                        <td><?= htmlspecialchars((string)$application["amount"], ENT_QUOTES, "UTF-8") ?></td>
                                        <td><?= htmlspecialchars($application["purpose"], ENT_QUOTES, "UTF-8") ?></td>
                                        <td><?= (int)$application["term_months"] ?> months</td>
                                        <td><?= htmlspecialchars($application["status"], ENT_QUOTES, "UTF-8") ?></td>
                                        <td><?= htmlspecialchars($application["created_at"], ENT_QUOTES, "UTF-8") ?></td>
                                        <td>
                                            <?php if ($application["status"] === "Pending"): ?>
                                                <details>
                                                    <summary>Manage</summary>
                                                    <form method="POST" action="LoanApplicationsControl.php">
                                                        <input type="hidden" name="form_token"
                                                               value="<?= htmlspecialchars($_SESSION["form_token"], ENT_QUOTES, "UTF-8") ?>">
                                                        <input type="hidden" name="action" value="update">
                                                        <input type="hidden" name="application_id" value="<?= (int)$application["id"] ?>">
                                                        <label>
                                                            Amount
                                                            <input type="number" name="amount" min="0.01" step="0.01"
                                                                   value="<?= htmlspecialchars((string)$application["amount"], ENT_QUOTES, "UTF-8") ?>" required>
                                                        </label>
                                                        <label>
                                                            Purpose
                                                            <textarea name="purpose" maxlength="500" required><?= htmlspecialchars($application["purpose"], ENT_QUOTES, "UTF-8") ?></textarea>
                                                        </label>
                                                        <label>
                                                            Term (months)
                                                            <input type="number" name="term_months" min="1" max="120"
                                                                   value="<?= (int)$application["term_months"] ?>" required>
                                                        </label>
                                                        <button type="submit">Save</button>
                                                    </form>
                                                    <form method="POST" action="LoanApplicationsControl.php"
                                                          onsubmit="return confirm('Delete this pending application?');">
                                                        <input type="hidden" name="form_token"
                                                               value="<?= htmlspecialchars($_SESSION["form_token"], ENT_QUOTES, "UTF-8") ?>">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="application_id" value="<?= (int)$application["id"] ?>">
                                                        <button type="submit">Delete</button>
                                                    </form>
                                                </details>
                                            <?php else: ?>
                                                <span>Read only</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (!$applications): ?>
                                    <tr id="emptyLoansRow"><td colspan="7">No loan applications yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>
    </main>
    <footer>
        <p>&copy; 2026 MicroFinance Management. All Rights Reserved.</p>
    </footer>
    <script src="../Borrower/LoanApplications.js?v=20261219-search-fix"></script>
</body>
</html>

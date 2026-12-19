<?php

session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

if (
    empty($_SESSION["borrower_id"]) ||
    ($_SESSION["user_category"] ?? "") !== "Borrower"
) {
    header("Location: LoginPageView.php");
    exit;
}

if (empty($_SESSION["logout_token"])) {
    $_SESSION["logout_token"] = bin2hex(random_bytes(32));
}

$displayName = htmlspecialchars(
    (string)($_SESSION["borrower_username"] ?? ""),
    ENT_QUOTES,
    "UTF-8"
);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrower Dashboard - MicroFinance Management</title>
    <link rel="stylesheet" href="../Borrower/LoginPage.css?v=20261219">
    <link rel="stylesheet" href="../Borrower/DashboardSimple.css?v=20261219-2">
</head>
<body class="dashboard-page">
    <header class="header dashboard-header">
        <h1>MicroFinance Management</h1>
        <h2>Borrower Dashboard</h2>
        <p>Manage your account and loan applications</p>
    </header>

    <nav class="navbar dashboard-navbar" aria-label="Main navigation">
        <a href="Home.php" class="nav-link">Home</a>
        <span aria-hidden="true">|</span>
        <a href="Dashboard.php" class="nav-link active" aria-current="page">Dashboard</a>
        <span aria-hidden="true">|</span>
        <a href="../Control/ProfileControl.php" class="nav-link">My Profile</a>
        <span aria-hidden="true">|</span>
        <a href="../Control/LoanApplicationsControl.php" class="nav-link">Loan Applications</a>
        <form action="../Control/LogoutControl.php" method="POST" class="dashboard-logout">
            <input type="hidden" name="token"
                   value="<?= htmlspecialchars($_SESSION["logout_token"], ENT_QUOTES, "UTF-8") ?>">
            <button type="submit" class="nav-link logout-button">Logout</button>
        </form>
    </nav>

    <main class="dashboard-main">
        <section class="dashboard-card" aria-labelledby="dashboard-title">
            <p class="dashboard-kicker">BORROWER ACCOUNT</p>
            <h2 id="dashboard-title">Welcome back, <?= $displayName ?>.</h2>
            <p class="dashboard-intro">You are signed in to your borrower account. Choose an option below to continue.</p>
            <div class="dashboard-actions">
                <a class="dashboard-button" href="../Control/ProfileControl.php">Manage Profile</a>
                <a class="dashboard-button" href="../Control/LoanApplicationsControl.php">Loan Applications</a>
            </div>
            <a class="dashboard-home-link" href="Home.php">Visit Public Home</a>
        </section>
    </main>

    <footer class="footer dashboard-footer">
        <p>&copy; 2026 MicroFinance Management <span>All rights reserved.</span></p>
    </footer>
</body>
</html>

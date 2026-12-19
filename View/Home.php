
<?php

session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

$isLoggedIn = !empty($_SESSION["borrower_id"])
    && ($_SESSION["user_category"] ?? "") === "Borrower";

if ($isLoggedIn && empty($_SESSION["logout_token"])) {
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

    <title>Home - MicroFinance Management</title>

    <link rel="stylesheet" href="../Borrower/HomePage.css?v=20261219">

</head>

<body>

    <!-- HEADER -->

    <center class="header">

        <h1>MicroFinance Management</h1>

        <p>Welcome to Our System</p>

    </center>


    <!-- NAVIGATION BAR -->

    <center class="navbar">

        <a href="Home.php" class="nav-link active">Home</a>

        <?php if ($isLoggedIn): ?>
            <a href="Dashboard.php" class="nav-link">Dashboard</a>
            <form action="../Control/LogoutControl.php" method="POST" class="logout-form">
                <input type="hidden" name="token"
                       value="<?= htmlspecialchars($_SESSION["logout_token"], ENT_QUOTES, "UTF-8") ?>">
                <button type="submit" class="nav-link logout-button">Logout</button>
            </form>
        <?php else: ?>
            <a href="LoginPageView.php" class="nav-link">Login</a>

            <a href="../Control/BorrowerRegistrationControl.php" class="nav-link">
                Borrower Registration
            </a>
        <?php endif; ?>

    </center>


    <!-- WELCOME SECTION -->

    <center class="welcome">

        <h2>Welcome!</h2>

        <p class="welcome-text">
            A Simple and Reliable MicroFinance Management System
        </p>

        <p>
            Manage your microfinance activities easily and efficiently
            through our platform.
        </p>

        <?php if ($isLoggedIn): ?>
            <p>Welcome back, <?= $displayName ?>.</p>
            <a href="Dashboard.php" class="button-link">
                <button class="main-button">Open Dashboard</button>
            </a>
        <?php else: ?>
            <a href="LoginPageView.php" class="button-link">
                <button class="main-button">Login Now</button>
            </a>

            <a href="../Control/BorrowerRegistrationControl.php" class="button-link">
                <button class="main-button">Register Now</button>
            </a>
        <?php endif; ?>

    </center>


    <!-- ABOUT SECTION -->

    <section class="about-section">

        <center>

            <h2>About Our System</h2>

        </center>

        <div class="about-content">

            <p>
                MicroFinance Management System is a web-based
                application designed to make microfinance activities
                easier, faster and more organized.
            </p>

            <p>
                Borrowers can create an account, maintain their profile,
                and submit and manage their loan applications.
            </p>

        </div>

    </section>


    <!-- SERVICES SECTION -->

    <section class="services-section">

        <center>

            <h2>Our Services</h2>

        </center>

        <div class="services-content">

            <h3 class="service-title">Borrower Access</h3>

            <p>
                Registered borrowers can sign in to view their dashboard
                and account information.
            </p>

            <a href="LoginPageView.php" class="button-link">
                <button class="main-button">Borrower Login</button>
            </a>


            <h3 class="service-title">Borrower Registration</h3>

            <p>
                New borrowers can register by providing their
                personal and necessary information.
            </p>

            <a href="../Control/BorrowerRegistrationControl.php" class="button-link">
                <button class="main-button">Register Now</button>
            </a>


            <h3 class="service-title">Loan Applications</h3>

            <p>
                Signed-in borrowers can submit, search, update, and delete
                their pending loan applications.
            </p>

            <a href="../Control/BorrowerRegistrationControl.php" class="button-link">
                <button class="main-button">Create Borrower Account</button>
            </a>

        </div>

    </section>


    <!-- CONTACT SECTION -->

    <section class="contact-section">

        <center>

            <h2>Contact Information</h2>

            <p class="contact-text">
                For any information or assistance, please contact us.
            </p>

        </center>

    </section>


    <!-- FOOTER -->

    <center class="footer">

        <p>
            &copy; 2026 MicroFinance Management. All Rights Reserved.
        </p>

    </center>


</body>

</html>


<?php

session_start();

// Check Loan Officer Login Session
if (
    !isset($_SESSION["loan_officer_id"]) ||
    !isset($_SESSION["user_category"]) ||
    $_SESSION["user_category"] !== "LoanOfficer"
) {
    header("Location: LoginPage.html");
    exit;
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>HomePage</title>
    <link rel="stylesheet" href="HomePage.css">
</head>

<body>

    <center class="header">
        <h1>MicroFinance Management</h1>
    </center>

    <center class="navbar">
        <a href="HomePage.php" class="nav-link active">Home</a> |
        <a href="../VIEW/LoanOfficerRegistrationView.php" class="nav-link">Loan Officer</a> |
        <a href="#about" class="nav-link">About Us</a> |
        <a href="#services" class="nav-link">Our Services</a> |
        <a href="#contact" class="nav-link">Contact Us</a>
    </center>

    <center class="welcome">

        <p class="welcome-text">
            Welcome to MicroFinance Management
        </p>

        <p>
            Our system helps organize financial activities and
            makes daily management easier
        </p>

        <br>

        <p>
            Welcome,
            <?php echo htmlspecialchars($_SESSION["loan_officer_name"]); ?>!
        </p>

        <button class="main-button" type="button"
                onclick="window.location.href='../VIEW/LoanOfficerRegistrationView.php'">
            <a href="../VIEW/LoanOfficerRegistrationView.php" class="button-link">
                Register Here
            </a>
        </button>

        <!-- View Profile Button -->
        <button class="main-button" type="button"
                onclick="window.location.href='../VIEW/LoanOfficerProfileView.php'">
            <a href="../VIEW/LoanOfficerProfileView.php" class="button-link">
                View Profile
            </a>
        </button>

        <!-- Search Loan Officer Button -->
        <button class="main-button" type="button"
                onclick="window.location.href='../VIEW/LoanOfficerSearchView.php'">
            <a href="../VIEW/LoanOfficerSearchView.php" class="button-link">
                Search Loan Officer
            </a>
        </button>

        <!-- Change Password Button -->
        <button class="main-button" type="button"
                onclick="window.location.href='../VIEW/LoanOfficerChangePasswordView.php'">
            <a href="../VIEW/LoanOfficerChangePasswordView.php" class="button-link">
                Change Password
            </a>
        </button>

        <button class="main-button" type="button"
                onclick="window.location.href='Logout.php'">
            <a href="Logout.php" class="button-link">
                Logout
            </a>
        </button>

    </center>

    <center class="about-section">
        <h2 id="about">About Us</h2>
    </center>

    <center class="about-content">
        <p>
            MicroFinance Management is a system designed to
            simplify and organize microfinance activities.
            It helps manage customer information, loan records,
            payment details and financial reports efficiently.
            Our goal is to make financial record management
            easier, faster and more organized for microfinance
            institutions and their employees.
            Our vision is to support efficient microfinance
            operations through better information management
            and improved accessibility of financial records.
        </p>
    </center>

    <center class="services-section">
        <h2 id="services">Our Services</h2>
    </center>

    <center class="services-content">

        <h3 class="service-title">Customer Management</h3>

        <p>
            Maintain customer information and personal records.
        </p>

        <h3 class="service-title">Loan Management</h3>

        <p>
            Organize loan information, applications and loan records.
        </p>

        <h3 class="service-title">Payment Management</h3>

        <p>
            Maintain payment records and transaction information.
        </p>

        <h3 class="service-title">Financial Reports</h3>

        <p>
            View organized financial information and account summaries.
        </p>

    </center>

    <center class="contact-section">

        <h2 id="contact">Contact Us</h2>

        <p class="contact-text">
            Please contact us for further information.
        </p>

        <p class="contact-text">
            <label>Email:</label>
            <a href="mailto:microfinance@gmail.com">
                microfinance@gmail.com
            </a>
        </p>

        <p class="contact-text">
            <label>Phone:</label>
            <a href="tel:+8801234567890">
                +8801234567890
            </a>
        </p>

    </center>

    <center class="footer">
        <p>
            &copy; 2026 MicroFinance Management.
            All Rights Reserved.
        </p>
    </center>

</body>
</html>


<?php
include __DIR__ . "/../CONTROL/LoanOfficerProfileControl.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Loan Officer Profile</title>

    <link rel="stylesheet" href="../LoanOfficer/LoanOfficerProfile.css">

</head>

<body>

    <center class="header">

        <h1>MicroFinance Management</h1>

    </center>


    <center class="profile-container">

        <h2>Loan Officer Profile</h2>

        <?php if ($profileError !== ""): ?>

            <p class="error-message">
                <?php echo htmlspecialchars($profileError); ?>
            </p>

        <?php elseif ($profile !== null): ?>

            <table class="profile-table">

                <tr>
                    <th>Loan Officer ID</th>
                    <td><?php echo htmlspecialchars($profile["id"]); ?></td>
                </tr>

                <tr>
                    <th>First Name</th>
                    <td><?php echo htmlspecialchars($profile["first_name"]); ?></td>
                </tr>

                <tr>
                    <th>Last Name</th>
                    <td><?php echo htmlspecialchars($profile["last_name"]); ?></td>
                </tr>

                <tr>
                    <th>Father Name</th>
                    <td><?php echo htmlspecialchars($profile["father_name"] ?? ""); ?></td>
                </tr>

                <tr>
                    <th>Date of Birth</th>
                    <td><?php echo htmlspecialchars($profile["dob"] ?? ""); ?></td>
                </tr>

                <tr>
                    <th>Gender</th>
                    <td><?php echo htmlspecialchars($profile["gender"] ?? ""); ?></td>
                </tr>

                <tr>
                    <th>Phone</th>
                    <td><?php echo htmlspecialchars($profile["phone"]); ?></td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td><?php echo htmlspecialchars($profile["email"]); ?></td>
                </tr>

                <tr>
                    <th>Address</th>
                    <td><?php echo htmlspecialchars($profile["address"]); ?></td>
                </tr>

                <tr>
                    <th>Employee ID</th>
                    <td><?php echo htmlspecialchars($profile["employee_id"] ?? ""); ?></td>
                </tr>

                <tr>
                    <th>Branch</th>
                    <td><?php echo htmlspecialchars($profile["branch"] ?? ""); ?></td>
                </tr>

                <tr>
                    <th>Joining Date</th>
                    <td><?php echo htmlspecialchars($profile["joining_date"] ?? ""); ?></td>
                </tr>

                <tr>
                    <th>Username</th>
                    <td><?php echo htmlspecialchars($profile["username"]); ?></td>
                </tr>

            </table>

        <?php endif; ?>


        <br>

        <a href="LoanOfficerUpdateProfileView.php" class="profile-button">
            Edit Profile
        </a>

        <a href="../LoanOfficer/HomePage.php" class="profile-button">
            Back to Dashboard
        </a>

        <!-- Delete Account -->
        <form method="POST"
              action="../CONTROL/LoanOfficerDeleteControl.php"
              onsubmit="return confirm('Are you sure you want to permanently delete your account? This action cannot be undone.');">

            <button type="submit" name="deleteAccount" class="delete-button">
                Delete Account
            </button>

        </form>

    </center>

</body>

</html>

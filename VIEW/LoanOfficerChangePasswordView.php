
<?php
include __DIR__ . "/../CONTROL/LoanOfficerChangePasswordControl.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Change Password</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Times New Roman', serif;
            background-color: #f4eee7;
        }

        .header {
            background-color: #654321;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .password-container {
            width: 90%;
            max-width: 450px;
            margin: 50px auto;
            padding: 30px;
            background-color: white;
            border: 2px solid #8b6f47;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        h2 {
            color: #654321;
            text-align: center;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 7px;
            font-weight: bold;
            color: #654321;
        }

        input {
            width: 100%;
            padding: 11px;
            border: 1px solid #a58b65;
            border-radius: 5px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #654321;
        }

        .error-message {
            color: #c62828;
            font-size: 14px;
            margin-top: 5px;
        }

        .success-message {
            color: #267326;
            text-align: center;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .submit-button,
        .back-button {
            display: inline-block;
            background-color: #654321;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 11px 20px;
            margin-top: 22px;
            font-family: 'Times New Roman', serif;
            font-size: 16px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
        }

        .submit-button:hover,
        .back-button:hover {
            background-color: #8b6f47;
        }

        .back-container {
            text-align: center;
        }

        @media (max-width: 480px) {
            .password-container {
                padding: 20px;
            }
        }
    </style>

</head>

<body>

    <div class="header">
        <h1>MicroFinance Management</h1>
    </div>

    <div class="password-container">

        <h2>Change Password</h2>

        <?php if ($changePasswordMessage !== ""): ?>
            <p class="success-message">
                <?php echo htmlspecialchars($changePasswordMessage); ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="">

            <label for="currentPassword">Current Password</label>

            <input
                type="password"
                id="currentPassword"
                name="currentPassword"
                placeholder="Enter current password"
                required
            >

            <?php if ($currentPasswordError !== ""): ?>
                <p class="error-message">
                    <?php echo htmlspecialchars($currentPasswordError); ?>
                </p>
            <?php endif; ?>


            <label for="newPassword">New Password</label>

            <input
                type="password"
                id="newPassword"
                name="newPassword"
                placeholder="Enter new password"
                minlength="8"
                required
            >

            <?php if ($newPasswordError !== ""): ?>
                <p class="error-message">
                    <?php echo htmlspecialchars($newPasswordError); ?>
                </p>
            <?php endif; ?>


            <label for="confirmPassword">Confirm New Password</label>

            <input
                type="password"
                id="confirmPassword"
                name="confirmPassword"
                placeholder="Confirm new password"
                minlength="8"
                required
            >

            <?php if ($confirmPasswordError !== ""): ?>
                <p class="error-message">
                    <?php echo htmlspecialchars($confirmPasswordError); ?>
                </p>
            <?php endif; ?>


            <div class="back-container">

                <button
                    type="submit"
                    name="changePassword"
                    class="submit-button">
                    Change Password
                </button>

                <br>

                <a href="../LoanOfficer/HomePage.php" class="back-button">
                    Back to Dashboard
                </a>

            </div>

        </form>

    </div>

</body>
</html>

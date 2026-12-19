
<?php

require_once __DIR__ . "/../MODEL/db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check Loan Officer Login Session
if (
    !isset($_SESSION["loan_officer_id"]) ||
    !isset($_SESSION["user_category"]) ||
    $_SESSION["user_category"] !== "LoanOfficer"
) {
    header("Location: ../LoanOfficer/LoginPage.html");
    exit;
}

$currentPassword = "";
$newPassword = "";
$confirmPassword = "";

$currentPasswordError = "";
$newPasswordError = "";
$confirmPasswordError = "";
$changePasswordMessage = "";

if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["changePassword"])
) {

    $currentPassword = trim($_POST["currentPassword"] ?? "");
    $newPassword = trim($_POST["newPassword"] ?? "");
    $confirmPassword = trim($_POST["confirmPassword"] ?? "");

    // Current Password Validation
    if ($currentPassword === "") {
        $currentPasswordError = "Current password is required.";
    }

    // New Password Validation
    if ($newPassword === "") {
        $newPasswordError = "New password is required.";
    } elseif (strlen($newPassword) < 8) {
        $newPasswordError = "Password must contain at least 8 characters.";
    }

    // Confirm Password Validation
    if ($confirmPassword === "") {
        $confirmPasswordError = "Please confirm your new password.";
    } elseif ($newPassword !== $confirmPassword) {
        $confirmPasswordError = "New password and confirm password do not match.";
    }

    // Database Operation
    if (
        $currentPasswordError === "" &&
        $newPasswordError === "" &&
        $confirmPasswordError === ""
    ) {

        $db = null;
        $conn = null;

        try {

            $db = new mydb();
            $conn = $db->openConn();

            $loanOfficerId = $_SESSION["loan_officer_id"];

            // Get Existing Password Hash
            $storedPassword = $db->getLoanOfficerPassword(
                $conn,
                $loanOfficerId
            );

            if (
                $storedPassword === null ||
                !password_verify($currentPassword, $storedPassword)
            ) {

                $currentPasswordError = "Current password is incorrect.";

            } elseif (password_verify($newPassword, $storedPassword)) {

                $newPasswordError = "New password must be different from current password.";

            } else {

                // Hash New Password
                $hashedPassword = password_hash(
                    $newPassword,
                    PASSWORD_DEFAULT
                );

                // Update Password
                $db->updateLoanOfficerPassword(
                    $conn,
                    $loanOfficerId,
                    $hashedPassword
                );

                $changePasswordMessage = "Password changed successfully!";
            }

        } catch (Throwable $e) {

            error_log("Change Password Error: " . $e->getMessage());

            $changePasswordMessage = "Something went wrong. Please try again.";

        } finally {

            if ($conn !== null && $db !== null) {
                $db->closeConn($conn);
            }
        }
    }
}

?>

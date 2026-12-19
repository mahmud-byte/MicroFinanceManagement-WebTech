
<?php

require_once __DIR__ . "/../MODEL/db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check Login Session
if (
    !isset($_SESSION["loan_officer_id"]) ||
    !isset($_SESSION["user_category"]) ||
    $_SESSION["user_category"] !== "LoanOfficer"
) {
    header("Location: ../LoanOfficer/LoginPage.html");
    exit;
}

$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["deleteAccount"])) {

    $db = null;
    $conn = null;

    try {

        $loanOfficerId = (int) $_SESSION["loan_officer_id"];

        $db = new mydb();
        $conn = $db->openConn();

        // Delete only the logged-in Loan Officer
        $sql = "DELETE FROM loan_officers WHERE id = ?";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            throw new Exception($conn->error);
        }

        $stmt->bind_param("i", $loanOfficerId);

        if (!$stmt->execute()) {
            throw new Exception($stmt->error);
        }

        if ($stmt->affected_rows === 1) {

            $stmt->close();
            $db->closeConn($conn);

            // Destroy Session
            $_SESSION = [];
            session_destroy();

            header("Location: ../LoanOfficer/LoginPage.html");
            exit;

        } else {
            throw new Exception("Account could not be deleted.");
        }

    } catch (Throwable $e) {

        error_log("Loan Officer Delete Error: " . $e->getMessage());
        $errorMessage = "Account deletion failed. Please try again.";

        if ($conn !== null && $db !== null) {
            $db->closeConn($conn);
        }
    }
}
?>

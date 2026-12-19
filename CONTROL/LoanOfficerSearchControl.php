
<?php

require_once __DIR__ . "/../MODEL/db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check Loan Officer Session
if (
    !isset($_SESSION["loan_officer_id"]) ||
    !isset($_SESSION["user_category"]) ||
    $_SESSION["user_category"] !== "LoanOfficer"
) {
    header("Location: ../LoanOfficer/LoginPage.html");
    exit;
}

$searchTerm = "";
$searchResults = [];
$searchError = "";
$searchMessage = "";

$db = null;
$conn = null;

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["searchLoanOfficer"])) {

    $searchTerm = trim($_POST["searchTerm"] ?? "");

    if ($searchTerm === "") {

        $searchError = "Please enter a Name or Employee ID.";

    } else {

        try {

            $db = new mydb();
            $conn = $db->openConn();

            $searchResults = $db->searchLoanOfficers(
                $conn,
                $searchTerm
            );

            if (count($searchResults) === 0) {
                $searchMessage = "No Loan Officer Found.";
            }

        } catch (Throwable $e) {

            error_log("Loan Officer Search Error: " . $e->getMessage());

            $searchError = "Search failed. Please try again.";

        } finally {

            if ($conn !== null && $db !== null) {
                $db->closeConn($conn);
            }
        }
    }
}

?>


<?php

require_once __DIR__ . "/../MODEL/db.php";

// JSON Response
header("Content-Type: application/json; charset=UTF-8");

// Start Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check Loan Officer Login Session
if (
    !isset($_SESSION["loan_officer_id"]) ||
    !isset($_SESSION["user_category"]) ||
    $_SESSION["user_category"] !== "LoanOfficer"
) {
    http_response_code(401);

    echo json_encode([
        "success" => false,
        "message" => "Unauthorized access."
    ]);

    exit;
}

// Only POST Request Allowed
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Invalid request method."
    ]);

    exit;
}

// Get Search Term
$searchTerm = trim($_POST["searchTerm"] ?? "");

if ($searchTerm === "") {
    echo json_encode([
        "success" => false,
        "message" => "Please enter a search term.",
        "data" => []
    ]);

    exit;
}

$conn = null;

try {

    $db = new mydb();

    // Database Connection
    $conn = $db->openConn();

    // Search Loan Officers
    $officers = $db->searchLoanOfficers($conn, $searchTerm);

    // Return JSON Response
    echo json_encode([
        "success" => true,
        "message" => count($officers) > 0
            ? "Search completed successfully."
            : "No Loan Officer found.",
        "data" => $officers
    ]);

} catch (Throwable $e) {

    http_response_code(500);

    error_log("Loan Officer AJAX Search Error: " . $e->getMessage());

    echo json_encode([
        "success" => false,
        "message" => "Something went wrong. Please try again.",
        "data" => []
    ]);

} finally {

    if ($conn !== null) {
        $db->closeConn($conn);
    }

}

?>

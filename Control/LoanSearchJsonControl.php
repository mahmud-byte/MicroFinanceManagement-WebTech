<?php

session_start();
header("Content-Type: application/json; charset=utf-8");
header("Cache-Control: no-store");

if (
    empty($_SESSION["borrower_id"]) ||
    ($_SESSION["user_category"] ?? "") !== "Borrower"
) {
    http_response_code(401);
    echo json_encode(["error" => "Login required."]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    header("Allow: GET");
    http_response_code(405);
    echo json_encode(["error" => "Method not allowed."]);
    exit;
}

$search = trim((string)($_GET["q"] ?? ""));
if (strlen($search) > 100) {
    http_response_code(422);
    echo json_encode(["error" => "Search must be 100 characters or fewer."]);
    exit;
}

require_once __DIR__ . "/../Model/Database.php";
require_once __DIR__ . "/../Model/LoanApplication.php";

try {
    $applications = LoanApplicationModel::searchForBorrower(
        $pdo,
        (int)$_SESSION["borrower_id"],
        $search
    );
    echo json_encode(["applications" => $applications], JSON_THROW_ON_ERROR);
} catch (PDOException $e) {
    error_log("Loan application search failed: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(["error" => "Loan applications could not be searched."]);
}

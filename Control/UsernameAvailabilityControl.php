<?php

header("Content-Type: application/json; charset=utf-8");

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    header("Allow: GET");
    http_response_code(405);
    echo json_encode(["error" => "Method not allowed."]);
    exit;
}

$username = trim($_GET["username"] ?? "");

if (!preg_match("/^[A-Za-z][A-Za-z0-9_]{2,49}$/", $username)) {
    http_response_code(422);
    echo json_encode([
        "available" => false,
        "message" => "Use 3–50 characters: start with a letter, then letters, numbers, or underscore.",
    ]);
    exit;
}

require_once __DIR__ . "/../Model/Database.php";
require_once __DIR__ . "/../Model/Borrower.php";

try {
    $available = !BorrowerModel::usernameExists($pdo, $username);
    echo json_encode([
        "available" => $available,
        "message" => $available
            ? "Username is available."
            : "This username is already taken.",
    ], JSON_THROW_ON_ERROR);
} catch (PDOException $e) {
    error_log("Username availability check failed: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(["error" => "Username availability could not be checked."]);
}

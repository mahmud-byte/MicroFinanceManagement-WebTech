<?php

session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");

if (
    empty($_SESSION["borrower_id"]) ||
    ($_SESSION["user_category"] ?? "") !== "Borrower"
) {
    header("Location: ../View/LoginPageView.php");
    exit;
}

if (empty($_SESSION["form_token"])) {
    $_SESSION["form_token"] = bin2hex(random_bytes(32));
}
if (empty($_SESSION["logout_token"])) {
    $_SESSION["logout_token"] = bin2hex(random_bytes(32));
}

require_once __DIR__ . "/../Model/Database.php";
require_once __DIR__ . "/../Model/LoanApplication.php";

$borrowerId = (int)$_SESSION["borrower_id"];
$errors = [];
$formError = "";
$message = $_SESSION["loan_message"] ?? "";
unset($_SESSION["loan_message"]);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $submittedToken = $_POST["form_token"] ?? "";
    if (!is_string($submittedToken) || !hash_equals($_SESSION["form_token"], $submittedToken)) {
        http_response_code(403);
        exit("Invalid form submission.");
    }

    $action = $_POST["action"] ?? "";
    $applicationId = filter_var($_POST["application_id"] ?? null, FILTER_VALIDATE_INT);

    if ($action === "delete") {
        if (!$applicationId || $applicationId < 1) {
            $formError = "Select a valid application.";
        } elseif (!LoanApplicationModel::deletePending($pdo, $applicationId, $borrowerId)) {
            $formError = "Only your pending applications can be deleted.";
        } else {
            $_SESSION["loan_message"] = "Loan application deleted.";
            header("Location: LoanApplicationsControl.php");
            exit;
        }
    } elseif (in_array($action, ["create", "update"], true)) {
        $amountInput = trim((string)($_POST["amount"] ?? ""));
        $amount = filter_var($amountInput, FILTER_VALIDATE_FLOAT);
        $purpose = trim((string)($_POST["purpose"] ?? ""));
        $termInput = trim((string)($_POST["term_months"] ?? ""));
        $termMonths = filter_var($termInput, FILTER_VALIDATE_INT);

        if ($amount === false || $amount <= 0 || $amount > 9999999999.99) {
            $errors["amount"] = "Enter an amount greater than 0 and within the allowed limit.";
        }
        if ($purpose === "" || strlen($purpose) > 500) {
            $errors["purpose"] = "Purpose is required and must be 500 characters or fewer.";
        }
        if ($termMonths === false || $termMonths < 1 || $termMonths > 120) {
            $errors["term_months"] = "Term must be between 1 and 120 months.";
        }
        if ($action === "update" && (!$applicationId || $applicationId < 1)) {
            $formError = "Select a valid application to update.";
        }

        if (!$formError && !$errors) {
            try {
                if ($action === "create") {
                    LoanApplicationModel::create(
                        $pdo,
                        $borrowerId,
                        (float)$amount,
                        $purpose,
                        (int)$termMonths
                    );
                    $_SESSION["loan_message"] = "Loan application submitted.";
                } elseif (!LoanApplicationModel::updatePending(
                    $pdo,
                    $applicationId,
                    $borrowerId,
                    (float)$amount,
                    $purpose,
                    (int)$termMonths
                )) {
                    $formError = "Only your pending applications can be updated.";
                } else {
                    $_SESSION["loan_message"] = "Loan application updated.";
                }

                if ($formError === "") {
                    header("Location: LoanApplicationsControl.php");
                    exit;
                }
            } catch (PDOException $e) {
                error_log("Loan application save failed: " . $e->getMessage());
                $formError = "Loan application could not be saved. Please try again.";
            }
        }
    } else {
        $formError = "Unknown loan application action.";
    }
}

$applications = LoanApplicationModel::listForBorrower($pdo, $borrowerId);
require __DIR__ . "/../View/LoanApplicationsView.php";

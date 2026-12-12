
<?php

// Borrower Registration Controller

$fields = [
    "firstname",
    "lastname",
    "dob",
    "nid",
    "phone",
    "email",
    "presentaddress",
    "permanentaddress",
    "username",
    "occupation",
    "income",
    "purpose",
    "nominee",
    "relationship",
    "nomineenid"
];

// All fields except email are required
$requiredFields = array_diff($fields, ["email"]);

// Store form values
$values = [];

// Store validation errors
$errors = [];

// Success message
$successMessage = "";

// Initialize values and errors
foreach ($fields as $field) {
    $values[$field] = "";
    $errors[$field] = "";
}

// Check form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get submitted values
    foreach ($fields as $field) {
        $values[$field] = trim($_POST[$field] ?? "");
    }

    // Required field validation
    foreach ($requiredFields as $field) {
        if ($values[$field] === "") {
            $errors[$field] = "This field is required.";
        }
    }

    // First name validation
    if ($values["firstname"] !== "" && preg_match("/[0-9]/", $values["firstname"])) {
        $errors["firstname"] = "First name cannot contain numbers.";
    }

    // Last name validation
    if ($values["lastname"] !== "" && preg_match("/[0-9]/", $values["lastname"])) {
        $errors["lastname"] = "Last name cannot contain numbers.";
    }

    // Nominee name validation
    if ($values["nominee"] !== "" && preg_match("/[0-9]/", $values["nominee"])) {
        $errors["nominee"] = "Nominee name cannot contain numbers.";
    }

    // Email validation (optional)
    if ($values["email"] !== "") {
        if (
            !filter_var($values["email"], FILTER_VALIDATE_EMAIL) ||
            strpos($values["email"], "..") !== false
        ) {
            $errors["email"] = "Please enter a valid email address.";
        }
    }

    // Phone number validation
    if ($values["phone"] !== "" && !preg_match("/^[0-9]{11}$/", $values["phone"])) {
        $errors["phone"] = "Phone number must contain exactly 11 digits.";
    }

    // NID validation
    if ($values["nid"] !== "" && !preg_match("/^[0-9]+$/", $values["nid"])) {
        $errors["nid"] = "NID must contain only numbers.";
    }

    // Nominee NID validation
    if ($values["nomineenid"] !== "" && !preg_match("/^[0-9]+$/", $values["nomineenid"])) {
        $errors["nomineenid"] = "NID must contain only numbers.";
    }

    // Address validation
    if (
        $values["presentaddress"] !== "" &&
        preg_match("/ {2,}/", $values["presentaddress"])
    ) {
        $errors["presentaddress"] = "Address cannot contain consecutive spaces.";
    }

    if (
        $values["permanentaddress"] !== "" &&
        preg_match("/ {2,}/", $values["permanentaddress"])
    ) {
        $errors["permanentaddress"] = "Address cannot contain consecutive spaces.";
    }

    // Username validation
    if (
        $values["username"] !== "" &&
        !preg_match("/^[A-Za-z][A-Za-z0-9_]*$/", $values["username"])
    ) {
        $errors["username"] = "Username must start with an English letter and contain only letters, numbers and underscore.";
    }

    // Income validation
    if ($values["income"] !== "") {
        if (
            !preg_match("/^[0-9]+$/", $values["income"]) ||
            (int)$values["income"] < 1000 ||
            (int)$values["income"] % 1000 !== 0
        ) {
            $errors["income"] = "Income must be at least 1000 and a multiple of 1000.";
        }
    }

    // Date of birth validation
    if ($values["dob"] !== "") {

        $date = DateTime::createFromFormat("!Y-m-d", $values["dob"]);
        $today = new DateTime("today");

        if (
            !$date ||
            $date->format("Y-m-d") !== $values["dob"] ||
            $date >= $today
        ) {
            $errors["dob"] = "Please enter a valid date of birth before today.";
        }
    }

    // Check whether there are any errors
    $hasErrors = false;

    foreach ($errors as $error) {
        if ($error !== "") {
            $hasErrors = true;
            break;
        }
    }

    // If validation is successful
    if (!$hasErrors) {

        $successMessage = "Registration Successful!";

        // Clear form values after successful validation
        foreach ($fields as $field) {
            $values[$field] = "";
        }
    }
}

// Load View
require __DIR__ . "/../View/BorrowerRegistrationView.php";

?>

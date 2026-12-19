
<?php

session_start();

if (empty($_SESSION["form_token"])) {
    $_SESSION["form_token"] = bin2hex(random_bytes(32));
}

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

// Password variables
$password = "";
$confirmPassword = "";

// Success message
$successMessage = "";
$formError = "";

// Initialize values and errors
foreach ($fields as $field) {
    $values[$field] = "";
    $errors[$field] = "";
}

$errors["password"] = "";
$errors["confirm_password"] = "";

// Check form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $submittedToken = $_POST["form_token"] ?? "";
    if (!is_string($submittedToken) || !hash_equals($_SESSION["form_token"], $submittedToken)) {
        http_response_code(403);
        exit("Invalid form submission.");
    }

    // Get submitted values
    foreach ($fields as $field) {
        $values[$field] = trim($_POST[$field] ?? "");
    }

    // Get password values
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    // Required field validation
    foreach ($requiredFields as $field) {
        if ($values[$field] === "") {
            $errors[$field] = "This field is required.";
        }
    }

    // Password validation
    if ($password === "") {
        $errors["password"] = "Password is required.";
    } elseif (strlen($password) < 8) {
        $errors["password"] = "Password must be at least 8 characters long.";
    }

    // Confirm password validation
    if ($confirmPassword === "") {
        $errors["confirm_password"] = "Please confirm your password.";
    } elseif ($password !== $confirmPassword) {
        $errors["confirm_password"] = "Passwords do not match.";
    }

    // First name validation
    if ($values["firstname"] !== "" && preg_match("/[0-9]/", $values["firstname"])) {
        $errors["firstname"] = "First name cannot contain numbers.";
    }
    if (strlen($values["firstname"]) > 100) {
        $errors["firstname"] = "First name must be 100 characters or fewer.";
    }

    // Last name validation
    if ($values["lastname"] !== "" && preg_match("/[0-9]/", $values["lastname"])) {
        $errors["lastname"] = "Last name cannot contain numbers.";
    }
    if (strlen($values["lastname"]) > 100) {
        $errors["lastname"] = "Last name must be 100 characters or fewer.";
    }

    // Nominee name validation
    if ($values["nominee"] !== "" && preg_match("/[0-9]/", $values["nominee"])) {
        $errors["nominee"] = "Nominee name cannot contain numbers.";
    }
    if (strlen($values["nominee"]) > 100) {
        $errors["nominee"] = "Nominee name must be 100 characters or fewer.";
    }

    // Email validation (optional)
    if ($values["email"] !== "") {
        if (
            !filter_var($values["email"], FILTER_VALIDATE_EMAIL) ||
            strpos($values["email"], "..") !== false ||
            strlen($values["email"]) > 150
        ) {
            $errors["email"] = "Please enter a valid email address.";
        }
    }

    // Phone number validation
    if ($values["phone"] !== "" && !preg_match("/^[0-9]{11}$/", $values["phone"])) {
        $errors["phone"] = "Phone number must contain exactly 11 digits.";
    }

    // NID validation
    if ($values["nid"] !== "" && !preg_match("/^[0-9]{1,20}$/", $values["nid"])) {
        $errors["nid"] = "NID must contain 1 to 20 digits.";
    }

    // Nominee NID validation
    if ($values["nomineenid"] !== "" && !preg_match("/^[0-9]{1,20}$/", $values["nomineenid"])) {
        $errors["nomineenid"] = "Nominee NID must contain 1 to 20 digits.";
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
        !preg_match("/^[A-Za-z][A-Za-z0-9_]{2,49}$/", $values["username"])
    ) {
        $errors["username"] = "Username must be 3 to 50 characters, start with an English letter, and contain only letters, numbers and underscore.";
    }

    if (strlen($values["occupation"]) > 100) {
        $errors["occupation"] = "Occupation must be 100 characters or fewer.";
    }
    if (strlen($values["relationship"]) > 50) {
        $errors["relationship"] = "Relationship must be 50 characters or fewer.";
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

    // Save data into MySQL if validation is successful
    if (!$hasErrors) {

        try {

            // Database connection from Model folder
            require_once __DIR__ . "/../Model/Database.php";
            require_once __DIR__ . "/../Model/Borrower.php";

            if (BorrowerModel::usernameExists($pdo, $values["username"])) {
                $errors["username"] = "This username already exists.";
            } else {
                BorrowerModel::create(
                    $pdo,
                    $values,
                    password_hash($password, PASSWORD_DEFAULT)
                );

                $successMessage = "Registration Successful!";

                foreach ($fields as $field) {
                    $values[$field] = "";
                }

                $password = "";
                $confirmPassword = "";
            }

        } catch (PDOException $e) {

            if ($e->getCode() === "23000") {
                $errors["username"] = "This username already exists.";
            } else {
                error_log("Borrower registration failed: " . $e->getMessage());
                $formError = "Registration could not be completed. Please try again.";
            }
        }
    }
}

// Load View
require __DIR__ . "/../View/BorrowerRegistrationView.php";

?>

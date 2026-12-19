
<?php

session_start();


// PREVIOUS ERROR MESSAGES

$flash = $_SESSION["login_flash"] ?? array();

unset($_SESSION["login_flash"]);


$usernameError = $flash["usernameError"] ?? "";
$passwordError = $flash["passwordError"] ?? "";
$categoryError = $flash["categoryError"] ?? "";

$successMessage = $flash["successMessage"] ?? "";

$hasError = 0;


// FORM SUBMISSION

if (isset($_POST["submit"])) {

    // RESET ERRORS

    $usernameError = "";
    $passwordError = "";
    $categoryError = "";
    $successMessage = "";

    $hasError = 0;


    // RECEIVE FORM DATA

    $username = trim($_POST["username"] ?? "");

    $password = $_POST["password"] ?? "";

    $category = $_POST["category"] ?? "";


    // USERNAME OR EMAIL VALIDATION

    if (empty($username)) {

        $usernameError = "Username or Email is required.";
        $hasError = 1;

    }

    elseif (strpos($username, " ") !== false) {

        $usernameError = "Username must not contain spaces.";
        $hasError = 1;

    }

    elseif (strpos($username, "@") !== false &&
            !filter_var($username, FILTER_VALIDATE_EMAIL)) {

        $usernameError = "Invalid email format.";
        $hasError = 1;

    }


    // PASSWORD VALIDATION

    if (empty($password)) {

        $passwordError = "Password is required.";
        $hasError = 1;

    }

    elseif (strlen($password) < 8) {

        $passwordError = "Password must contain at least 8 characters.";
        $hasError = 1;

    }


    // USER CATEGORY VALIDATION

    if (empty($category)) {

        $categoryError = "Please select User Category.";
        $hasError = 1;

    }

    elseif (!in_array($category, ["Admin", "LoanOfficer"], true)) {

        $categoryError = "Invalid User Category.";
        $hasError = 1;

    }


    // SUCCESS MESSAGE

    if ($hasError == 0) {

        $successMessage = "Login Form Validation Successful!";

    }


    // SAVE MESSAGES IN SESSION

    $_SESSION["login_flash"] = array(

        "usernameError" => $usernameError,

        "passwordError" => $passwordError,

        "categoryError" => $categoryError,

        "successMessage" => $successMessage

    );


    // REDIRECT TO VIEW PAGE

    header("Location: ../VIEW/LoginPageView.php");

    exit();

}

?>

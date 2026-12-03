
<?php

session_start();


// PREVIOUS ERROR MESSAGE

$flash = $_SESSION["registration_flash"] ?? array();

unset($_SESSION["registration_flash"]);


$firstnameError = $flash["firstnameError"] ?? "";
$lastnameError = $flash["lastnameError"] ?? "";
$phoneError = $flash["phoneError"] ?? "";
$emailError = $flash["emailError"] ?? "";
$usernameError = $flash["usernameError"] ?? "";
$passwordError = $flash["passwordError"] ?? "";
$confirmPasswordError = $flash["confirmPasswordError"] ?? "";
$fileError = $flash["fileError"] ?? "";

$successMessage = $flash["successMessage"] ?? "";

$hasError = 0;


// FORM SUBMISSION

if (isset($_POST["submit"])) {

    // Reset previous errors

    $firstnameError = "";
    $lastnameError = "";
    $phoneError = "";
    $emailError = "";
    $usernameError = "";
    $passwordError = "";
    $confirmPasswordError = "";
    $fileError = "";
    $successMessage = "";

    $hasError = 0;


    // RECEIVE FORM DATA

    $firstname = trim($_POST["firstname"] ?? "");
    $lastname = trim($_POST["lastname"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $username = trim($_POST["username"] ?? "");

    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";


    // FIRST NAME VALIDATION

    if (strlen($firstname) < 5) {

        $firstnameError = "First Name must contain at least 5 characters.";
        $hasError = 1;

    }


    // LAST NAME VALIDATION

    if (strlen($lastname) < 5) {

        $lastnameError = "Last Name must contain at least 5 characters.";
        $hasError = 1;

    }


    // PHONE VALIDATION

    if (!preg_match("/^01[0-9]{9}$/", $phone)) {

        $phoneError = "Phone must start with 01 and contain 11 digits.";
        $hasError = 1;

    }


    // EMAIL VALIDATION

    if (strpos($email, "@") === false) {

        $emailError = "Email must contain @.";
        $hasError = 1;

    }


    // USERNAME VALIDATION

    if (!preg_match("/[0-9]/", $username)) {

        $usernameError = "Username must contain at least one number.";
        $hasError = 1;

    }


    // PASSWORD VALIDATION

    if (empty($password)) {

        $passwordError = "Password is required.";
        $hasError = 1;

    }


    // CONFIRM PASSWORD VALIDATION

    if ($password != "" && $confirm_password == "") {

        $confirmPasswordError = "Passwords do not match.";
        $hasError = 1;

    }

    elseif ($confirm_password != "" &&
            strcmp($password, $confirm_password) != 0) {

        $confirmPasswordError = "Passwords do not match.";
        $hasError = 1;

    }


    // FILE VALIDATION

    if (!isset($_FILES["myfile"]) ||
        $_FILES["myfile"]["error"] == UPLOAD_ERR_NO_FILE) {

        $fileError = "Please choose a file.";
        $hasError = 1;

    }

    elseif ($_FILES["myfile"]["error"] != UPLOAD_ERR_OK) {

        $fileError = "File upload failed.";
        $hasError = 1;

    }

    else {

        $fileType = mime_content_type($_FILES["myfile"]["tmp_name"]);

        if ($fileType != "image/jpeg" &&
            $fileType != "image/png") {

            $fileError = "Only JPG, JPEG and PNG files are allowed.";
            $hasError = 1;

        }

        elseif ($_FILES["myfile"]["size"] > 2 * 1024 * 1024) {

            $fileError = "File size must not exceed 2 MB.";
            $hasError = 1;

        }

    }


    // FILE UPLOAD

    if (empty($hasError)) {

        $filename = time() . "_" . basename($_FILES["myfile"]["name"]);

        $destination = __DIR__ . "/../uploads/" . $filename;

        if (move_uploaded_file(
            $_FILES["myfile"]["tmp_name"],
            $destination
        )) {

            $successMessage = "Registration Validation Successful! File Uploaded Successfully.";

        }

        else {

            $fileError = "File upload failed.";
            $hasError = 1;

        }

    }


    // SAVE ERROR AND SUCCESS MESSAGES

    $_SESSION["registration_flash"] = array(

        "firstnameError" => $firstnameError,

        "lastnameError" => $lastnameError,

        "phoneError" => $phoneError,

        "emailError" => $emailError,

        "usernameError" => $usernameError,

        "passwordError" => $passwordError,

        "confirmPasswordError" => $confirmPasswordError,

        "fileError" => $fileError,

        "successMessage" => $successMessage

    );


    // REDIRECT AFTER FORM SUBMISSION

    header("Location: AdminRegistrationView.php");

    exit();

}

?>

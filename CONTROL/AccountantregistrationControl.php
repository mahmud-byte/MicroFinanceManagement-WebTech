
<?php

session_start();


// ==========================================
// 1. LOAD PREVIOUS SESSION DATA
// ==========================================

$errors = $_SESSION["accountant_errors"] ?? [];
$success = $_SESSION["accountant_success"] ?? "";
$old = $_SESSION["accountant_old"] ?? [];

unset(
    $_SESSION["accountant_errors"],
    $_SESSION["accountant_success"],
    $_SESSION["accountant_old"]
);


// ==========================================
// 2. FORM SUBMISSION
// ==========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $errors = [];
    $success = "";

    // Receive form values

    $firstname = (string)($_POST["firstname"] ?? "");
    $lastname = (string)($_POST["lastname"] ?? "");
    $employeeid = (string)($_POST["employeeid"] ?? "");
    $phone = (string)($_POST["phone"] ?? "");
    $email = (string)($_POST["email"] ?? "");
    $username = (string)($_POST["username"] ?? "");
    $password = (string)($_POST["password"] ?? "");


    // Keep previous values (except password)

    $old = [
        "firstname" => $firstname,
        "lastname" => $lastname,
        "employeeid" => $employeeid,
        "phone" => $phone,
        "email" => $email,
        "username" => $username
    ];


    // ==========================================
    // 3. EMPTY() - REQUIRED FIELD VALIDATION
    // ==========================================

    if (empty($firstname) || preg_match("/^\s*$/", $firstname)) {
        $errors["firstname"] = "First Name is required.";
    }

    if (empty($lastname) || preg_match("/^\s*$/", $lastname)) {
        $errors["lastname"] = "Last Name is required.";
    }

    if (empty($employeeid) || preg_match("/^\s*$/", $employeeid)) {
        $errors["employeeid"] = "Employee ID is required.";
    }

    if (empty($phone) || preg_match("/^\s*$/", $phone)) {
        $errors["phone"] = "Phone number is required.";
    }

    if (empty($email) || preg_match("/^\s*$/", $email)) {
        $errors["email"] = "Email is required.";
    }

    if (empty($username) || preg_match("/^\s*$/", $username)) {
        $errors["username"] = "Username is required.";
    }

    if (empty($password) || preg_match("/^\s*$/", $password)) {
        $errors["password"] = "Password is required.";
    }


    // ==========================================
    // 4. STRLEN() - NAME LENGTH VALIDATION
    // ==========================================

    if (
        !empty($firstname) &&
        !preg_match("/^\s*$/", $firstname) &&
        strlen($firstname) > 10
    ) {
        $errors["firstname"] = "First Name must contain 1 to 10 characters.";
    }

    if (
        !empty($lastname) &&
        !preg_match("/^\s*$/", $lastname) &&
        strlen($lastname) > 10
    ) {
        $errors["lastname"] = "Last Name must contain 1 to 10 characters.";
    }


    // ==========================================
    // 5. PREG_MATCH() - PHONE VALIDATION
    // ==========================================

    if (
        !empty($phone) &&
        !preg_match("/^\s*$/", $phone) &&
        !preg_match("/^[0-9]{11}$/", $phone)
    ) {
        $errors["phone"] = "Phone number must contain exactly 11 digits.";
    }


    // ==========================================
    // 6. FILTER_VAR() - EMAIL VALIDATION
    // ==========================================

    if (
        !empty($email) &&
        !preg_match("/^\s*$/", $email) &&
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {
        $errors["email"] = "Please enter a valid email address.";
    }


    // ==========================================
    // 7. PREG_MATCH() - USERNAME VALIDATION
    // ==========================================

    if (
        !empty($username) &&
        !preg_match("/^\s*$/", $username) &&
        preg_match("/\s/", $username)
    ) {
        $errors["username"] = "Username cannot contain spaces.";
    }


    // ==========================================
    // 8. FILE UPLOAD VALIDATION
    // ==========================================

    $filePath = "";

    if (
        !isset($_FILES["myfile"]) ||
        $_FILES["myfile"]["error"] === UPLOAD_ERR_NO_FILE
    ) {

        $errors["myfile"] = "Please select a file.";

    } elseif ($_FILES["myfile"]["error"] !== UPLOAD_ERR_OK) {

        $errors["myfile"] = "File upload failed.";

    } else {

        $allowedTypes = [
            "image/jpeg",
            "image/png"
        ];

        $fileType = mime_content_type($_FILES["myfile"]["tmp_name"]);

        if (!in_array($fileType, $allowedTypes, true)) {

            $errors["myfile"] = "Only JPG, JPEG and PNG files are allowed.";

        } else {

            $uploadDirectory = __DIR__ . "/../uploads/";

            if (!is_dir($uploadDirectory)) {
                mkdir($uploadDirectory, 0777, true);
            }

            $extension = strtolower(
                pathinfo($_FILES["myfile"]["name"], PATHINFO_EXTENSION)
            );

            $fileName = uniqid("accountant_", true) . "." . $extension;

            $filePath = $uploadDirectory . $fileName;

            if (!move_uploaded_file(
                $_FILES["myfile"]["tmp_name"],
                $filePath
            )) {
                $errors["myfile"] = "Unable to save uploaded file.";
            }
        }
    }


    // ==========================================
    // 9. SAVE ERRORS OR SUCCESS MESSAGE
    // ==========================================

    if (!empty($errors)) {

        $_SESSION["accountant_errors"] = $errors;
        $_SESSION["accountant_old"] = $old;

        // Remove uploaded file if another validation failed
        if (!empty($filePath) && file_exists($filePath)) {
            unlink($filePath);
        }

    } else {

        $_SESSION["accountant_success"] =
            "All fields passed server-side validation.";

    }


    header("Location: ../VIEW/AccountantregistrationView.php");
    exit();

}

?>

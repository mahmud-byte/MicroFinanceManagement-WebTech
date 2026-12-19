
<?php

// Database Connection
require_once __DIR__ . "/../MODEL/db.php";


// =====================================
// ERROR MESSAGES
// =====================================

$firstNameError = $lastNameError = $emailError = "";
$phoneError = $addressError = $usernameError = "";
$fatherNameError = $dobError = $genderError = "";
$employeeIdError = $branchError = $joiningDateError = "";
$passwordError = $confirmPasswordError = "";

$successMessage = "";


// =====================================
// FORM VALUES
// =====================================

$firstName = $lastName = $fatherName = $dob = "";
$gender = $phone = $email = $address = "";
$employeeId = $branch = $joiningDate = $username = "";


// Password values
$password = "";
$confirmPassword = "";


// =====================================
// FORM SUBMISSION
// =====================================

if (isset($_POST["submit"])) {

    // Collect Form Data
    $firstName = trim($_POST["firstName"] ?? "");
    $lastName = trim($_POST["lastName"] ?? "");
    $fatherName = trim($_POST["fatherName"] ?? "");
    $dob = trim($_POST["dob"] ?? "");
    $gender = trim($_POST["gender"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $employeeId = trim($_POST["employeeId"] ?? "");
    $branch = trim($_POST["branch"] ?? "");
    $joiningDate = trim($_POST["joiningDate"] ?? "");
    $username = trim($_POST["username"] ?? "");

    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";


    // =====================================
    // FIRST NAME VALIDATION
    // =====================================

    if (empty($firstName)) {
        $firstNameError = "First Name is required.";
    } elseif (preg_match("/[0-9]/", $firstName)) {
        $firstNameError = "First Name cannot contain numbers.";
    }


    // =====================================
    // LAST NAME VALIDATION
    // =====================================

    if (empty($lastName)) {
        $lastNameError = "Last Name is required.";
    } elseif (preg_match("/[0-9]/", $lastName)) {
        $lastNameError = "Last Name cannot contain numbers.";
    }


    // =====================================
    // EMAIL VALIDATION
    // =====================================

    if (empty($email)) {
        $emailError = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Please enter a valid email address.";
    }


    // =====================================
    // PHONE VALIDATION
    // =====================================

    if (empty($phone)) {
        $phoneError = "Phone number is required.";
    } elseif (strlen($phone) != 11 || !ctype_digit($phone)) {
        $phoneError = "Phone number must contain exactly 11 numeric digits.";
    }


    // =====================================
    // ADDRESS VALIDATION
    // =====================================

    if (empty($address)) {
        $addressError = "Address is required.";
    } elseif (ctype_digit($address)) {
        $addressError = "Address cannot contain only numbers.";
    }


    // =====================================
    // USERNAME VALIDATION
    // =====================================

    if (empty($username)) {
        $usernameError = "Username is required.";
    } elseif (strlen($username) > 10) {
        $usernameError = "Username cannot exceed 10 characters.";
    } elseif (!preg_match("/^[a-zA-Z0-9_]+$/", $username)) {
        $usernameError = "Username can contain only letters, numbers and underscore.";
    }


    // =====================================
    // DATE OF BIRTH VALIDATION
    // =====================================

    if ($dob != "") {

        $dateObject = DateTime::createFromFormat("!Y-m-d", $dob);

        if (
            !$dateObject ||
            $dateObject->format("Y-m-d") !== $dob ||
            $dateObject > new DateTime("today")
        ) {
            $dobError = "Please enter a valid date of birth.";
        }
    }


    // =====================================
    // JOINING DATE VALIDATION
    // =====================================

    if ($joiningDate != "") {

        $dateObject = DateTime::createFromFormat("!Y-m-d", $joiningDate);

        if (
            !$dateObject ||
            $dateObject->format("Y-m-d") !== $joiningDate
        ) {
            $joiningDateError = "Please enter a valid joining date.";
        }
    }


    // =====================================
    // PASSWORD VALIDATION
    // =====================================

    if (empty($password)) {
        $passwordError = "Password is required.";
    } elseif (strlen($password) < 8) {
        $passwordError = "Password must contain at least 8 characters.";
    }


    // =====================================
    // CONFIRM PASSWORD VALIDATION
    // =====================================

    if (empty($confirmPassword)) {
        $confirmPasswordError = "Please confirm your password.";
    } elseif ($password !== $confirmPassword) {
        $confirmPasswordError = "Passwords do not match.";
    }


    // =====================================
    // DATABASE INSERTION
    // =====================================

    if (
        $firstNameError == "" &&
        $lastNameError == "" &&
        $emailError == "" &&
        $phoneError == "" &&
        $addressError == "" &&
        $usernameError == "" &&
        $dobError == "" &&
        $joiningDateError == "" &&
        $passwordError == "" &&
        $confirmPasswordError == ""
    ) {

        try {

            // Create Database Object
            $db = new mydb();

            // Open Database Connection
            $conn = $db->openConn();


            // Check Duplicate Username or Email
            if ($db->checkLoanOfficerExists($conn, $username, $email)) {

                $usernameError = "Username or Email already exists.";

            } else {

                // Hash Password
                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );


                // Insert Loan Officer Information
                $result = $db->insertLoanOfficer(
                    $conn,
                    $firstName,
                    $lastName,
                    $fatherName,
                    $dob !== "" ? $dob : null,
                    $gender,
                    $phone,
                    $email,
                    $address,
                    $employeeId,
                    $branch,
                    $joiningDate !== "" ? $joiningDate : null,
                    $username,
                    $hashedPassword
                );


                if ($result) {

                    $successMessage = "Loan Officer Registration Successful!";

                    // Clear Form Values After Successful Registration
                    $firstName = $lastName = $fatherName = $dob = "";
                    $gender = $phone = $email = $address = "";
                    $employeeId = $branch = $joiningDate = $username = "";

                    $password = "";
                    $confirmPassword = "";

                } else {

                    $successMessage = "Registration failed. Please try again.";

                }
            }


            // Close Database Connection
            $db->closeConn($conn);

        } catch (Exception $e) {

            $successMessage = "Database operation failed. Please check your database connection.";

        }
    }
}

?>

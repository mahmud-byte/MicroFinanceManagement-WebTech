
<?php
$firstNameError = $lastNameError = $emailError = "";
$phoneError = $addressError = $usernameError = "";
$successMessage = "";

$firstName = $lastName = $fatherName = $dob = "";
$gender = $phone = $email = $address = "";
$employeeId = $branch = $joiningDate = $username = "";

if (isset($_POST["submit"])) {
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

    if (empty($firstName)) {
        $firstNameError = "First Name is required.";
    } elseif (preg_match("/[0-9]/", $firstName)) {
        $firstNameError = "First Name cannot contain numbers.";
    }

    if (empty($lastName)) {
        $lastNameError = "Last Name is required.";
    } elseif (preg_match("/[0-9]/", $lastName)) {
        $lastNameError = "Last Name cannot contain numbers.";
    }

    if (empty($email)) {
        $emailError = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Please enter a valid email address.";
    }

    if (empty($phone)) {
        $phoneError = "Phone number is required.";
    } elseif (strlen($phone) != 11 || !ctype_digit($phone)) {
        $phoneError = "Phone number must contain exactly 11 numeric digits.";
    }

    if (empty($address)) {
        $addressError = "Address is required.";
    } elseif (ctype_digit($address)) {
        $addressError = "Address cannot contain only numbers.";
    }

    if (empty($username)) {
        $usernameError = "Username is required.";
    } elseif (strlen($username) > 10) {
        $usernameError = "Username cannot exceed 10 characters.";
    }

    if ($firstNameError == "" && $lastNameError == "" && $emailError == "" &&
        $phoneError == "" && $addressError == "" && $usernameError == "") {
        $successMessage = "Validation successful. Your information is ready for the next step.";
    }
}
?>

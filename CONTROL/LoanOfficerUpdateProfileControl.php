
<?php

require_once __DIR__ . "/../MODEL/db.php";


// =====================================
// SESSION CHECK
// =====================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION["loan_officer_id"]) ||
    !isset($_SESSION["user_category"]) ||
    $_SESSION["user_category"] !== "LoanOfficer"
) {
    header("Location: ../LoanOfficer/LoginPage.html");
    exit;
}


// =====================================
// VARIABLES
// =====================================

$profile = null;

$successMessage = "";
$errorMessage = "";

$firstNameError = "";
$lastNameError = "";
$emailError = "";
$phoneError = "";
$addressError = "";


// =====================================
// DATABASE CONNECTION AND PROFILE LOAD
// =====================================

$db = null;
$conn = null;

try {

    $db = new mydb();

    $conn = $db->openConn();

    $loanOfficerId = (int) $_SESSION["loan_officer_id"];


    // =====================================
    // FETCH CURRENT PROFILE
    // =====================================

    $sql = "SELECT
                id,
                first_name,
                last_name,
                father_name,
                dob,
                gender,
                phone,
                email,
                address,
                employee_id,
                branch,
                joining_date,
                username
            FROM loan_officers
            WHERE id = ?
            LIMIT 1";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        throw new Exception($conn->error);
    }

    $stmt->bind_param("i", $loanOfficerId);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $profile = $result->fetch_assoc();

    } else {

        throw new Exception("Loan Officer profile not found.");

    }

    $stmt->close();


    // =====================================
    // FORM SUBMISSION
    // =====================================

    if (isset($_POST["updateProfile"])) {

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


        // =====================================
        // FIRST NAME VALIDATION
        // =====================================

        if ($firstName === "") {

            $firstNameError = "First Name is required.";

        } elseif (preg_match("/[0-9]/", $firstName)) {

            $firstNameError = "First Name cannot contain numbers.";

        }


        // =====================================
        // LAST NAME VALIDATION
        // =====================================

        if ($lastName === "") {

            $lastNameError = "Last Name is required.";

        } elseif (preg_match("/[0-9]/", $lastName)) {

            $lastNameError = "Last Name cannot contain numbers.";

        }


        // =====================================
        // EMAIL VALIDATION
        // =====================================

        if ($email === "") {

            $emailError = "Email is required.";

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $emailError = "Please enter a valid email address.";

        }


        // =====================================
        // PHONE VALIDATION
        // =====================================

        if ($phone === "") {

            $phoneError = "Phone number is required.";

        } elseif (strlen($phone) !== 11 || !ctype_digit($phone)) {

            $phoneError = "Phone number must contain exactly 11 numeric digits.";

        }


        // =====================================
        // ADDRESS VALIDATION
        // =====================================

        if ($address === "") {

            $addressError = "Address is required.";

        } elseif (ctype_digit($address)) {

            $addressError = "Address cannot contain only numbers.";

        }


        // =====================================
        // DATE OF BIRTH VALIDATION
        // =====================================

        if ($dob !== "") {

            $dateObject = DateTime::createFromFormat("!Y-m-d", $dob);

            if (
                !$dateObject ||
                $dateObject->format("Y-m-d") !== $dob ||
                $dateObject > new DateTime("today")
            ) {

                $errorMessage = "Please enter a valid Date of Birth.";

            }

        }


        // =====================================
        // JOINING DATE VALIDATION
        // =====================================

        if ($joiningDate !== "") {

            $dateObject = DateTime::createFromFormat("!Y-m-d", $joiningDate);

            if (!$dateObject || $dateObject->format("Y-m-d") !== $joiningDate) {

                $errorMessage = "Please enter a valid Joining Date.";

            }

        }


        // =====================================
        // GENDER VALIDATION
        // =====================================

        if (!in_array($gender, ["Male", "Female", "Other"], true)) {

            $errorMessage = "Please select a valid gender.";

        }


        // =====================================
        // DUPLICATE EMAIL CHECK
        // =====================================

        if (
            $firstNameError === "" &&
            $lastNameError === "" &&
            $emailError === "" &&
            $phoneError === "" &&
            $addressError === "" &&
            $errorMessage === ""
        ) {

            $duplicateSQL = "SELECT id FROM loan_officers
                             WHERE email = ? AND id != ?
                             LIMIT 1";

            $duplicateStmt = $conn->prepare($duplicateSQL);

            if (!$duplicateStmt) {
                throw new Exception($conn->error);
            }

            $duplicateStmt->bind_param(
                "si",
                $email,
                $loanOfficerId
            );

            $duplicateStmt->execute();

            $duplicateResult = $duplicateStmt->get_result();

            if ($duplicateResult->num_rows > 0) {

                $emailError = "This Email is already used by another Loan Officer.";

            }

            $duplicateStmt->close();

        }


        // =====================================
        // UPDATE PROFILE
        // =====================================

        if (
            $firstNameError === "" &&
            $lastNameError === "" &&
            $emailError === "" &&
            $phoneError === "" &&
            $addressError === "" &&
            $errorMessage === ""
        ) {

            $result = $db->updateLoanOfficerProfile(
                $conn,
                $loanOfficerId,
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
                $joiningDate !== "" ? $joiningDate : null
            );


            if ($result) {

                $successMessage = "Loan Officer Profile Updated Successfully!";

                // Refresh Profile Data

                $profile = [
                    "id" => $loanOfficerId,
                    "first_name" => $firstName,
                    "last_name" => $lastName,
                    "father_name" => $fatherName,
                    "dob" => $dob,
                    "gender" => $gender,
                    "phone" => $phone,
                    "email" => $email,
                    "address" => $address,
                    "employee_id" => $employeeId,
                    "branch" => $branch,
                    "joining_date" => $joiningDate,
                    "username" => $profile["username"]
                ];

                // Update Session Name

                $_SESSION["loan_officer_name"] =
                    $firstName . " " . $lastName;

            }

        } else {

            // Keep Submitted Values in Form

            $profile["first_name"] = $firstName;
            $profile["last_name"] = $lastName;
            $profile["father_name"] = $fatherName;
            $profile["dob"] = $dob;
            $profile["gender"] = $gender;
            $profile["phone"] = $phone;
            $profile["email"] = $email;
            $profile["address"] = $address;
            $profile["employee_id"] = $employeeId;
            $profile["branch"] = $branch;
            $profile["joining_date"] = $joiningDate;

        }

    }


} catch (Throwable $e) {

    $errorMessage = "Profile operation failed. Please try again.";

    error_log("Loan Officer Update Profile Error: " . $e->getMessage());

}


// =====================================
// CLOSE DATABASE CONNECTION
// =====================================

if ($conn !== null && $db !== null) {

    $db->closeConn($conn);

}

?>

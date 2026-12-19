
<?php

include "../MODEL/db.php";

$firstnameError = $lastnameError = $employeeidError = "";
$emailError = $passwordError = $phoneError = "";
$usernameError = $fileError = "";

$success = "";

$hasError = 0;


if (isset($_POST["submit"])) {


    $firstname = trim($_POST["firstname"] ?? "");
    $lastname = trim($_POST["lastname"] ?? "");
    $employeeid = trim($_POST["employeeid"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $phone = trim($_POST["phone"] ?? "");
    $username = trim($_POST["username"] ?? "");


    // First Name Validation

    if (empty($firstname)) {

        $firstnameError = "First Name is required.";
        $hasError = 1;

    }
    elseif (strlen($firstname) > 10) {

        $firstnameError = "First Name must contain 1 to 10 characters.";
        $hasError = 1;

    }
    elseif (!preg_match("/^[a-zA-Z ]+$/", $firstname)) {

        $firstnameError = "First Name must contain only letters and spaces.";
        $hasError = 1;

    }


    // Last Name Validation

    if (empty($lastname)) {

        $lastnameError = "Last Name is required.";
        $hasError = 1;

    }
    elseif (strlen($lastname) > 10) {

        $lastnameError = "Last Name must contain 1 to 10 characters.";
        $hasError = 1;

    }
    elseif (!preg_match("/^[a-zA-Z ]+$/", $lastname)) {

        $lastnameError = "Last Name must contain only letters and spaces.";
        $hasError = 1;

    }


    // Employee ID Validation

    if (empty($employeeid)) {

        $employeeidError = "Employee ID is required.";
        $hasError = 1;

    }


    // Email Validation

    if (empty($email)) {

        $emailError = "Email is required.";
        $hasError = 1;

    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $emailError = "Invalid email format.";
        $hasError = 1;

    }


    // Password Validation

    if (empty($password)) {

        $passwordError = "Password is required.";
        $hasError = 1;

    }
    elseif (strlen($password) < 8) {

        $passwordError = "Password must contain at least 8 characters.";
        $hasError = 1;

    }


    // Phone Validation

    if (empty($phone)) {

        $phoneError = "Phone number is required.";
        $hasError = 1;

    }
    elseif (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {

        $phoneError = "Phone number must contain exactly 11 digits.";
        $hasError = 1;

    }


    // Username Validation

    if (empty($username)) {

        $usernameError = "Username is required.";
        $hasError = 1;

    }


    // File Validation

    if (
        !isset($_FILES["myfile"]) ||
        $_FILES["myfile"]["error"] == UPLOAD_ERR_NO_FILE
    ) {

        $fileError = "Please upload a photo.";
        $hasError = 1;

    }
    elseif ($_FILES["myfile"]["error"] != UPLOAD_ERR_OK) {

        $fileError = "File upload failed.";
        $hasError = 1;

    }
    else {

        $fileType = mime_content_type(
            $_FILES["myfile"]["tmp_name"]
        );

        if (
            $fileType != "image/jpeg" &&
            $fileType != "image/png"
        ) {

            $fileError = "Only JPG and PNG files are allowed.";
            $hasError = 1;

        }

        if ($_FILES["myfile"]["size"] > 2 * 1024 * 1024) {

            $fileError = "File size must not exceed 2 MB.";
            $hasError = 1;

        }

    }


    // Database Operations

    if (empty($hasError)) {

        $mydb = new mydb();

        $connobj = $mydb->openConn();


        // Check Existing Accountant

        if ($mydb->checkAccountantExists(
            $connobj,
            $employeeid,
            $email,
            $username
        )) {

            $usernameError = "Employee ID, Email or Username already exists.";

        }
        else {

            // Upload File

            $uploadDir = __DIR__ . "/../uploads/";

            if (!is_dir($uploadDir)) {

                mkdir($uploadDir, 0777, true);

            }

            $extension = ($fileType == "image/png") ? "png" : "jpg";

            $fileName = "accountant_" . time() . "_" .
                        uniqid() . "." . $extension;

            $uploadPath = $uploadDir . $fileName;


            if (move_uploaded_file(
                $_FILES["myfile"]["tmp_name"],
                $uploadPath
            )) {


                // Password Hash

                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );


                // Insert Accountant

                if ($mydb->insertAccountant(
                    $connobj,
                    $firstname,
                    $lastname,
                    $employeeid,
                    $phone,
                    $email,
                    $fileName,
                    $username,
                    $hashedPassword
                )) {

                    $success = "Accountant Registration Successful!";

                }
                else {

                    unlink($uploadPath);

                    $success = "Registration Failed: " .
                               $connobj->error;

                }

            }
            else {

                $fileError = "File upload failed.";

            }

        }

        $mydb->closeConn($connobj);

    }

}

?>

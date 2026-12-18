
<?php

include "../MODEL/db.php";

$firstnameError = $lastnameError = $genderError = "";
$phoneError = $emailError = $usernameError = "";
$passwordError = $fileError = "";
$successMessage = "";

$hasError = 0;

if (isset($_POST["submit"])) {

    $firstname = trim($_POST["firstname"] ?? "");
    $lastname = trim($_POST["lastname"] ?? "");
    $gender = $_POST["gender"] ?? "";
    $phone = trim($_POST["phone"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";


    // First Name Validation

    if (empty($firstname)) {
        $firstnameError = "First Name is required.";
        $hasError = 1;
    }
    elseif (!preg_match("/^[a-zA-Z ]+$/", $firstname)) {
        $firstnameError = "Only letters and spaces are allowed.";
        $hasError = 1;
    }


    // Last Name Validation

    if (empty($lastname)) {
        $lastnameError = "Last Name is required.";
        $hasError = 1;
    }
    elseif (!preg_match("/^[a-zA-Z ]+$/", $lastname)) {
        $lastnameError = "Only letters and spaces are allowed.";
        $hasError = 1;
    }


    // Gender Validation

    if (empty($gender)) {
        $genderError = "Please select your gender.";
        $hasError = 1;
    }
    elseif (!in_array($gender, ["Male", "Female"], true)) {
        $genderError = "Invalid gender selection.";
        $hasError = 1;
    }


    // Phone Validation

    if (empty($phone)) {
        $phoneError = "Phone number is required.";
        $hasError = 1;
    }
    elseif (!preg_match("/^01[0-9]{9}$/", $phone)) {
        $phoneError = "Phone must contain 11 digits and start with 01.";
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


    // Username Validation

    if (empty($username)) {
        $usernameError = "Username is required.";
        $hasError = 1;
    }
    elseif (!preg_match("/[0-9]/", $username)) {
        $usernameError = "Username must contain at least one number.";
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


    // File Validation

    if (empty($_FILES["myfile"]["name"])) {
        $fileError = "Please select a file.";
        $hasError = 1;
    }
    elseif ($_FILES["myfile"]["error"] != 0) {
        $fileError = "File upload failed.";
        $hasError = 1;
    }
    else {

        $type = mime_content_type($_FILES["myfile"]["tmp_name"]);

        if ($type != "image/jpeg" && $type != "image/png") {
            $fileError = "Only JPG and PNG files are allowed.";
            $hasError = 1;
        }
        elseif ($_FILES["myfile"]["size"] > 2 * 1024 * 1024) {
            $fileError = "Maximum file size is 2 MB.";
            $hasError = 1;
        }

    }


    // Database Operations

    if (empty($hasError)) {

        $mydb = new mydb();

        $connobj = $mydb->openConn();


        // Check Existing Username or Email

        if ($mydb->checkAdminExists($connobj, $username, $email)) {

            $usernameError = "Username or Email already exists.";

        }
        else {

            // File Upload

            $uploadDir = __DIR__ . "/../uploads/";

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $extension = ($type == "image/png") ? "png" : "jpg";

            $newName = "admin_" . time() . "_" . uniqid() . "." . $extension;

            $filename = $uploadDir . $newName;


            if (move_uploaded_file($_FILES["myfile"]["tmp_name"], $filename)) {

                // Password Hash

                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);


                // Insert Admin

                if ($mydb->insertAdmin(
                    $connobj,
                    $firstname,
                    $lastname,
                    $gender,
                    $phone,
                    $email,
                    $username,
                    $hashedPassword,
                    $newName
                )) {

                    $mydb->closeConn($connobj);

                    header("Location: ../VIEW/LoginPageView.php");
                    exit();

                }
                else {

                    unlink($filename);

                    $successMessage = "Registration Failed: " . $connobj->error;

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

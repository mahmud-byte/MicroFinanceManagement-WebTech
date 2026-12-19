
<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include "../MODEL/db.php";

$usernameError = $passwordError = "";
$successMessage = "";

$rememberedUsername = $_COOKIE["remember_username"] ?? "";


if (isset($_POST["submit"])) {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $hasError = 0;


    // Username Validation

    if (empty($username)) {

        $usernameError = "Username or Email is required.";
        $hasError = 1;

    }
    elseif (strpos($username, " ") !== false) {

        $usernameError = "Username must not contain spaces.";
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


    // Database Login

    if (empty($hasError)) {

        $mydb = new mydb();

        $connobj = $mydb->openConn();

        $result = $mydb->checkLogin(
            $connobj,
            $username,
            $password
        );


        if ($result) {

            // Create Session

            session_regenerate_id(true);

            $_SESSION["accountant_id"] = $result["id"];

            $_SESSION["accountant_username"] = $result["username"];


            // Remember Username Cookie

            if (isset($_POST["remember"])) {

                setcookie(
                    "remember_username",
                    $username,
                    time() + (30 * 24 * 60 * 60),
                    "/WTF2/",
                    "",
                    false,
                    true
                );

                $rememberedUsername = $username;

            }
            else {

                setcookie(
                    "remember_username",
                    "",
                    time() - 3600,
                    "/WTF2/"
                );

                $rememberedUsername = "";

            }


            $successMessage = "Login Successful!";

        }
        else {

            $successMessage = "Invalid Username or Password.";

        }


        $mydb->closeConn($connobj);

    }

}

?>

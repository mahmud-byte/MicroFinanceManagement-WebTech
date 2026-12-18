
<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include "../MODEL/db.php";

$usernameError = $passwordError = $loginError = "";

if (isset($_POST["login"])) {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    // Validation
    if (empty($username)) {
        $usernameError = "Username or Email is required.";
    }

    if (empty($password)) {
        $passwordError = "Password is required.";
    }

    // Login
    if (empty($usernameError) && empty($passwordError)) {

        $mydb = new mydb();
        $connobj = $mydb->openConn();

        $result = $mydb->checkLogin($connobj, $username, $password);

        if ($result) {

            // Session
            session_regenerate_id(true);
            $_SESSION["admin_id"] = $result["id"];
            $_SESSION["admin_username"] = $result["username"];

            // Cookie
            if (isset($_POST["remember"])) {
                setcookie("remember_username", $username, time() + (30 * 24 * 60 * 60), "/wtf/", "", false, true);
            } else {
                setcookie("remember_username", "", time() - 3600, "/wtf/");
            }

            $loginError = "Login Successful!";

        } else {
            $loginError = "Invalid Username or Password.";
        }

        $mydb->closeConn($connobj);
    }
}

?>


<?php

session_start();

$usernameError = "";
$passwordError = "";
$categoryError = "";
$successMessage = "";

$username = "";
$category = "";

if (isset($_COOKIE["remembered_username"])) {
    $scriptDirectory = dirname($_SERVER["SCRIPT_NAME"] ?? "/");
    $cookiePath = dirname($scriptDirectory);
    if ($cookiePath === "." || $cookiePath === DIRECTORY_SEPARATOR) {
        $cookiePath = "/";
    }

    setcookie("remembered_username", "", [
        "expires" => time() - 3600,
        "path" => $cookiePath,
        "secure" => !empty($_SERVER["HTTPS"]) && strtolower((string)$_SERVER["HTTPS"]) !== "off",
        "httponly" => true,
        "samesite" => "Lax",
    ]);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // RECEIVE FORM DATA
    $username = trim($_POST["borrower_username"] ?? "");
    $password = $_POST["password"] ?? "";
    $category = trim($_POST["category"] ?? "");

    // VALIDATION
    if (empty($username)) {
        $usernameError = "Please enter your username or email.";
    }

    if (empty($password)) {
        $passwordError = "Please enter your password.";
    }

    if (empty($category)) {
        $categoryError = "Please select your category.";
    }

    // BORROWER LOGIN
    if (
        empty($usernameError) &&
        empty($passwordError) &&
        empty($categoryError)
    ) {

        if (strtolower($category) !== "borrower") {

            $categoryError = "Only Borrower login is available.";
            $username = "";

        } else {

            require_once __DIR__ . "/../Model/Database.php";

            require_once __DIR__ . "/../Model/Borrower.php";
            $borrower = BorrowerModel::findByLogin($pdo, $username);

            if ($borrower && password_verify(
                $password,
                $borrower["password_hash"]
            )) {

                // LOGIN SUCCESSFUL
                session_regenerate_id(true);

                $_SESSION["borrower_id"] = $borrower["id"];
                $_SESSION["borrower_username"] = $borrower["username"];
                $_SESSION["user_category"] = "Borrower";

                header("Location: Dashboard.php");
                exit();

            } else {

                $passwordError = "Invalid username/email or password.";
                $username = "";

            }
        }
    }
}

?>


<?php

require_once __DIR__ . "/../MODEL/db.php";

$loginError = "";
$loginSuccess = "";

$username = "";
$password = "";

if (isset($_POST["submit"])) {

    // Collect login information
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    // Username validation
    if ($username === "") {

        $loginError = "Username is required.";

    } elseif ($password === "") {

        $loginError = "Password is required.";

    } else {

        $conn = null;
        $db = null;

        try {

            // Database connection
            $db = new mydb();
            $conn = $db->openConn();

            // Check Loan Officer Login
            $sql = "SELECT id, first_name, last_name, username, password
                    FROM loan_officers
                    WHERE username = ? OR email = ?
                    LIMIT 1";

            $stmt = $conn->prepare($sql);

            if (!$stmt) {
                throw new Exception($conn->error);
            }

            $stmt->bind_param("ss", $username, $username);
            $stmt->execute();

            $result = $stmt->get_result();

            if ($result->num_rows === 1) {

                $loanOfficer = $result->fetch_assoc();

                // Verify password
                if (password_verify($password, $loanOfficer["password"])) {

                    if (session_status() === PHP_SESSION_NONE) {
                        session_start();
                    }

                    // Regenerate Session ID
                    session_regenerate_id(true);

                    // Store Loan Officer Session
                    $_SESSION["loan_officer_id"] = $loanOfficer["id"];

                    $_SESSION["loan_officer_name"] =
                        $loanOfficer["first_name"] . " " .
                        $loanOfficer["last_name"];

                    $_SESSION["loan_officer_username"] =
                        $loanOfficer["username"];

                    $_SESSION["user_category"] = "LoanOfficer";


                    // Remember Me Cookie
                    if (isset($_POST["rememberMe"]) && $_POST["rememberMe"] === "1") {

                        // Save Username for 30 Days
                        setcookie(
                            "loan_officer_remember",
                            $loanOfficer["username"],
                            [
                                "expires" => time() + (30 * 24 * 60 * 60),
                                "path" => "/MicroFinanceManagement-WebTech-Final/",
                                "secure" => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
                                "httponly" => false,
                                "samesite" => "Lax"
                            ]
                        );

                    } else {

                        // Remove Existing Remember Me Cookie
                        setcookie(
                            "loan_officer_remember",
                            "",
                            [
                                "expires" => time() - 3600,
                                "path" => "/MicroFinanceManagement-WebTech-Final/",
                                "secure" => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
                                "httponly" => false,
                                "samesite" => "Lax"
                            ]
                        );
                    }


                    // Close database resources
                    $stmt->close();
                    $db->closeConn($conn);
                    $conn = null;

                    // Redirect to Loan Officer Home Page
                    header("Location: ../LoanOfficer/HomePage.php");
                    exit;

                } else {

                    $loginError = "Incorrect password.";

                }

            } else {

                $loginError = "Username or Email not found.";

            }

            $stmt->close();

        } catch (Throwable $e) {

            $loginError = "Login failed. Please try again.";

            error_log("Loan Officer Login Error: " . $e->getMessage());

        } finally {

            if ($conn !== null && $db !== null) {
                $db->closeConn($conn);
            }

        }
    }
}

?>

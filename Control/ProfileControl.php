<?php

session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

if (
    empty($_SESSION["borrower_id"]) ||
    ($_SESSION["user_category"] ?? "") !== "Borrower"
) {
    header("Location: ../View/LoginPageView.php");
    exit;
}

if (empty($_SESSION["form_token"])) {
    $_SESSION["form_token"] = bin2hex(random_bytes(32));
}
if (empty($_SESSION["logout_token"])) {
    $_SESSION["logout_token"] = bin2hex(random_bytes(32));
}

require_once __DIR__ . "/../Model/Database.php";
require_once __DIR__ . "/../Model/Borrower.php";

$borrowerId = (int)$_SESSION["borrower_id"];
$profile = BorrowerModel::findById($pdo, $borrowerId);

if (!$profile) {
    $_SESSION = [];
    session_destroy();
    header("Location: ../View/LoginPageView.php");
    exit;
}

$storedPasswordHash = (string)$profile["password_hash"];
$fields = [
    "firstname",
    "lastname",
    "dob",
    "nid",
    "phone",
    "email",
    "presentaddress",
    "permanentaddress",
    "username",
    "occupation",
    "income",
    "purpose",
    "nominee",
    "relationship",
    "nomineenid",
];
$requiredFields = array_diff($fields, ["email"]);
$values = array_intersect_key($profile, array_flip($fields));
$errors = array_fill_keys($fields, "");
$formError = "";
$action = "";
$message = $_SESSION["profile_message"] ?? "";
$isEditing = false;
unset($_SESSION["profile_message"]);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $submittedToken = $_POST["form_token"] ?? "";
    if (!is_string($submittedToken) || !hash_equals($_SESSION["form_token"], $submittedToken)) {
        http_response_code(403);
        exit("Invalid form submission.");
    }

    $action = $_POST["action"] ?? "";
    $isEditing = $action === "update_profile";

    if ($action === "update_profile") {
        foreach ($fields as $field) {
            $values[$field] = trim((string)($_POST[$field] ?? ""));
        }

        foreach ($requiredFields as $field) {
            if ($values[$field] === "") {
                $errors[$field] = "This field is required.";
            }
        }

        foreach (["firstname", "lastname", "nominee"] as $field) {
            if ($values[$field] !== "" && preg_match("/[0-9]/", $values[$field])) {
                $errors[$field] = "Names cannot contain numbers.";
            }
        }

        if (strlen($values["firstname"]) > 100) {
            $errors["firstname"] = "First name must be 100 characters or fewer.";
        }
        if (strlen($values["lastname"]) > 100) {
            $errors["lastname"] = "Last name must be 100 characters or fewer.";
        }
        if (strlen($values["nominee"]) > 100) {
            $errors["nominee"] = "Nominee name must be 100 characters or fewer.";
        }
        if ($values["phone"] !== "" && !preg_match("/^[0-9]{11}$/", $values["phone"])) {
            $errors["phone"] = "Phone number must contain exactly 11 digits.";
        }
        if ($values["nid"] !== "" && !preg_match("/^[0-9]{1,20}$/", $values["nid"])) {
            $errors["nid"] = "NID must contain 1 to 20 digits.";
        }
        if ($values["nomineenid"] !== "" && !preg_match("/^[0-9]{1,20}$/", $values["nomineenid"])) {
            $errors["nomineenid"] = "Nominee NID must contain 1 to 20 digits.";
        }
        if ($values["email"] !== "" && (
            !filter_var($values["email"], FILTER_VALIDATE_EMAIL) ||
            strlen($values["email"]) > 150
        )) {
            $errors["email"] = "Please enter a valid email address (maximum 150 characters).";
        }
        if (!preg_match("/^[A-Za-z][A-Za-z0-9_]{2,49}$/", $values["username"])) {
            $errors["username"] = "Username must be 3 to 50 characters and start with a letter.";
        } elseif (BorrowerModel::usernameExists($pdo, $values["username"], $borrowerId)) {
            $errors["username"] = "This username is already taken.";
        }
        if ($values["income"] !== "" && (
            !preg_match("/^[0-9]+$/", $values["income"]) ||
            (int)$values["income"] < 1000 ||
            (int)$values["income"] % 1000 !== 0
        )) {
            $errors["income"] = "Income must be at least 1000 and a multiple of 1000.";
        }
        if ($values["dob"] !== "") {
            $date = DateTime::createFromFormat("!Y-m-d", $values["dob"]);
            if (!$date || $date->format("Y-m-d") !== $values["dob"] || $date >= new DateTime("today")) {
                $errors["dob"] = "Please enter a valid date of birth before today.";
            }
        }
        foreach (["presentaddress", "permanentaddress"] as $field) {
            if (preg_match("/ {2,}/", $values[$field])) {
                $errors[$field] = "Address cannot contain consecutive spaces.";
            }
        }
        if (strlen($values["occupation"]) > 100) {
            $errors["occupation"] = "Occupation must be 100 characters or fewer.";
        }
        if (strlen($values["relationship"]) > 50) {
            $errors["relationship"] = "Relationship must be 50 characters or fewer.";
        }

        if (!array_filter($errors)) {
            try {
                BorrowerModel::updateProfile($pdo, $borrowerId, $values);
                $_SESSION["borrower_username"] = $values["username"];
                $_SESSION["profile_message"] = "Profile updated successfully.";
                header("Location: ProfileControl.php");
                exit;
            } catch (PDOException $e) {
                error_log("Borrower profile update failed: " . $e->getMessage());
                $formError = "Profile could not be updated. Please try again.";
            }
        }
    } elseif ($action === "change_password") {
        $currentPassword = $_POST["current_password"] ?? "";
        $newPassword = $_POST["new_password"] ?? "";
        $confirmPassword = $_POST["confirm_password"] ?? "";

        if (!password_verify($currentPassword, $storedPasswordHash)) {
            $formError = "Current password is incorrect.";
        } elseif (strlen($newPassword) < 8) {
            $formError = "New password must be at least 8 characters long.";
        } elseif ($newPassword !== $confirmPassword) {
            $formError = "New passwords do not match.";
        } elseif ($newPassword === $currentPassword) {
            $formError = "Choose a new password different from your current password.";
        } else {
            try {
                BorrowerModel::updatePassword(
                    $pdo,
                    $borrowerId,
                    password_hash($newPassword, PASSWORD_DEFAULT)
                );
                $_SESSION["profile_message"] = "Password changed successfully.";
                header("Location: ProfileControl.php");
                exit;
            } catch (PDOException $e) {
                error_log("Borrower password update failed: " . $e->getMessage());
                $formError = "Password could not be changed. Please try again.";
            }
        }
    } elseif ($action === "delete_account") {
        $currentPassword = $_POST["delete_password"] ?? "";
        if (($_POST["confirm_delete"] ?? "") !== "1") {
            $formError = "Confirm that you want to delete your account.";
        } elseif (!password_verify($currentPassword, $storedPasswordHash)) {
            $formError = "Password is incorrect; account was not deleted.";
        } else {
            try {
                if (!BorrowerModel::delete($pdo, $borrowerId)) {
                    $formError = "Account could not be found; it was not deleted.";
                } else {
                    $_SESSION = [];
                    if (ini_get("session.use_cookies")) {
                        $cookieParams = session_get_cookie_params();
                        setcookie(session_name(), "", [
                            "expires" => time() - 42000,
                            "path" => $cookieParams["path"],
                            "domain" => $cookieParams["domain"],
                            "secure" => $cookieParams["secure"],
                            "httponly" => $cookieParams["httponly"],
                            "samesite" => $cookieParams["samesite"] ?? "Lax",
                        ]);
                    }
                    $appPath = dirname(dirname($_SERVER["SCRIPT_NAME"] ?? "/"));
                    setcookie("remembered_username", "", [
                        "expires" => time() - 3600,
                        "path" => $appPath === "." ? "/" : $appPath,
                        "httponly" => true,
                        "samesite" => "Lax",
                    ]);
                    session_destroy();
                    header("Location: ../View/LoginPageView.php");
                    exit;
                }
            } catch (PDOException $e) {
                error_log("Borrower account deletion failed: " . $e->getMessage());
                $formError = "Account could not be deleted. Please try again.";
            }
        }
    } else {
        $formError = "Unknown profile action.";
    }
}

unset($profile["password_hash"]);
require __DIR__ . "/../View/ProfileView.php";

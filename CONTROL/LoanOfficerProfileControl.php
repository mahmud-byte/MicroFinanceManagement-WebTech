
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
// PROFILE VARIABLES
// =====================================

$profile = null;
$profileError = "";


// =====================================
// FETCH LOAN OFFICER PROFILE
// =====================================

try {

    $db = new mydb();

    $conn = $db->openConn();

    $loanOfficerId = $_SESSION["loan_officer_id"];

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

        $profileError = "Loan Officer Profile Not Found.";

    }

    $stmt->close();

    $db->closeConn($conn);

} catch (Throwable $e) {

    $profileError = "Unable to load profile information.";

    error_log("Loan Officer Profile Error: " . $e->getMessage());

    if (isset($conn) && $conn instanceof mysqli) {
        $db->closeConn($conn);
    }

}

?>

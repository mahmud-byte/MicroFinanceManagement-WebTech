
<?php

require_once __DIR__ . "/../MODEL/db.php";

try {

    $db = new mydb();
    $conn = $db->openConn();

    echo "Database Connection Successful!<br>";

    echo "Database: " . $conn->query("SELECT DATABASE()")
        ->fetch_row()[0] . "<br>";

    $result = $conn->query(
        "SELECT COUNT(*) AS total FROM loan_officers"
    );

    $row = $result->fetch_assoc();

    echo "Loan Officers: " . $row["total"];

    $db->closeConn($conn);

} catch (Throwable $e) {

    echo "Connection Failed: " . htmlspecialchars($e->getMessage());

}

?>

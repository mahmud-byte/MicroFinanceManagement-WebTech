
<?php

include "../MODEL/db.php";

session_start();

$id = $firstname = $lastname = $employeeid = "";
$email = $phone = $username = $filename = "";

$mydb = new mydb();

$connobj = $mydb->openConn();

if (isset($_SESSION["accountant_id"])) {

    $result = $mydb->getAccountantByID(
        $connobj,
        $_SESSION["accountant_id"]
    );

    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();

        $id = $row["id"];
        $firstname = $row["firstname"];
        $lastname = $row["lastname"];
        $employeeid = $row["employeeid"];
        $email = $row["email"];
        $phone = $row["phone"];
        $username = $row["username"];
        $filename = $row["filename"];

    } else {

        echo "No account found.";

    }

} else {

    header("Location: ../VIEW/loginView.php");
    exit();

}

$mydb->closeConn($connobj);

?>


<?php

include "../MODEL/db.php";

session_start();

if (!isset($_SESSION["accountant_id"])) {
    header("Location: ../VIEW/loginView.php");
    exit();
}

$mydb = new mydb();

$connobj = $mydb->openConn();

$result = $mydb->getAllAccountants($connobj);

$mydb->closeConn($connobj);

?>

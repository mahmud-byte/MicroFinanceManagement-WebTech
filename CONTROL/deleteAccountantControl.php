<?php

session_start();

include "../MODEL/db.php";

if (!isset($_SESSION["accountant_id"])) {
    header("Location: ../VIEW/loginView.php");
    exit();
}

if (isset($_POST["delete"]) && isset($_POST["id"])) {

    $id = intval($_POST["id"]);

    if ($id > 0) {

        $mydb = new mydb();
        $connobj = $mydb->openConn();

        $result = $mydb->deleteAccountantByID($connobj, $id);

        $mydb->closeConn($connobj);

        if ($result) {
            header("Location: ../VIEW/viewAllAccountants.php");
            exit();
        } else {
            echo "Delete Failed.";
        }

    } else {
        echo "Invalid Accountant ID.";
    }

} else {
    header("Location: ../VIEW/viewAllAccountants.php");
    exit();
}

?>
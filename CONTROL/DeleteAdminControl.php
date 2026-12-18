<?php
session_start();

include "../MODEL/db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../VIEW/LoginPageView.php");
    exit();
}

if (isset($_POST["delete"])) {

    $id = $_POST["admin_id"];

    if ($id == $_SESSION["admin_id"]) {
        header("Location: ../VIEW/SearchAdmin.php?message=You cannot delete your own account");
        exit();
    }

    $mydb = new mydb();
    $conobj = $mydb->openConn();

    if ($mydb->deleteAdminByID($conobj, $id)) {
        $message = "Admin Deleted Successfully";
    } else {
        $message = "Delete Failed";
    }

    $mydb->closeConn($conobj);

    header("Location: ../VIEW/SearchAdmin.php?message=" . urlencode($message));
    exit();
}

?>
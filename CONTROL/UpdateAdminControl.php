
<?php

session_start();

include "../MODEL/db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../VIEW/LoginPageView.php");
    exit();
}

$mydb = new mydb();
$conobj = $mydb->openConn();

$id = $_SESSION["admin_id"];
$message = "";

if (isset($_POST["update"])) {

    $firstname = trim($_POST["firstname"]);
    $lastname = trim($_POST["lastname"]);
    $phone = trim($_POST["phone"]);
    $email = trim($_POST["email"]);
    $gender = $_POST["gender"];

    if ($mydb->updateAdminByID(
        $conobj,
        $firstname,
        $lastname,
        $phone,
        $email,
        $gender,
        $id
    )) {
        $message = "Admin Information Updated Successfully.";
    } else {
        $message = "Update Failed.";
    }
}

$result = $mydb->getAdminByID($conobj, $id);
$row = $result->fetch_assoc();

$mydb->closeConn($conobj);

?>

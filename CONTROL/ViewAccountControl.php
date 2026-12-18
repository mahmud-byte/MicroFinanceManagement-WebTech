
<?php

session_start();

include "../MODEL/db.php";

$row = false;

if (isset($_SESSION["admin_id"])) {

    $mydb = new mydb();

    $conobj = $mydb->openConn();

    $id = $_SESSION["admin_id"];

    $result = $mydb->getAdminByID($conobj, $id);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    }

    $mydb->closeConn($conobj);

}

?>

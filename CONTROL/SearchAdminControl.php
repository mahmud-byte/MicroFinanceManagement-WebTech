
<?php

session_start();

include "../MODEL/db.php";

$mydb = new mydb();
$conobj = $mydb->openConn();

$result = false;
$username = "";

if (isset($_POST["search"])) {

    $username = trim($_POST["username"]);

    if (!empty($username)) {
        $result = $mydb->searchAdminByUsername(
            $conobj,
            $username
        );
    }
}

$mydb->closeConn($conobj);

?>

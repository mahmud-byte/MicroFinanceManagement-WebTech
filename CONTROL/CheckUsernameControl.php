
<?php

header("Content-Type: application/json");

include "../MODEL/db.php";

$response = array();

$username = trim($_GET["username"] ?? "");

if (empty($username)) {

    $response["status"] = "empty";

    $response["message"] = "Username is required.";

}
else {

    $mydb = new mydb();

    $connobj = $mydb->openConn();

    if ($mydb->checkUsernameOnly($connobj, $username)) {

        $response["status"] = "exists";

        $response["message"] = "Username already exists.";

    }
    else {

        $response["status"] = "available";

        $response["message"] = "Username is available.";

    }

    $mydb->closeConn($connobj);

}

echo json_encode($response);

?>

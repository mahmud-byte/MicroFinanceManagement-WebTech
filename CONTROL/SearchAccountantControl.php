<?php

header("Content-Type: application/json");

include "../MODEL/db.php";

$searchkey = trim($_POST["searchkey"] ?? "");

$mydb = new mydb();
$connobj = $mydb->openConn();

$result = $mydb->searchAccountantByName($connobj, $searchkey);

$data = array();

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

$mydb->closeConn($connobj);

echo json_encode($data);

?>
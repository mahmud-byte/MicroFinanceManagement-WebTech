
<?php

session_start();

include "../MODEL/db.php";

if (!isset($_SESSION["accountant_id"])) {
    header("Location: ../VIEW/loginView.php");
    exit();
}

if (isset($_POST["update"])) {

    $id = $_SESSION["accountant_id"];

    $firstname = trim($_POST["firstname"]);
    $lastname = trim($_POST["lastname"]);
    $employeeid = trim($_POST["employeeid"]);
    $phone = trim($_POST["phone"]);
    $email = trim($_POST["email"]);
    $username = trim($_POST["username"]);

    $mydb = new mydb();
    $connobj = $mydb->openConn();

    // Get current photo
    $current = $mydb->getAccountantByID($connobj, $id);
    $row = $current->fetch_assoc();

    $filename = $row["filename"];

    // Check new photo
    if (isset($_FILES["filename"]) &&
        $_FILES["filename"]["error"] == 0) {

        $tmpname = $_FILES["filename"]["tmp_name"];

        $mime = mime_content_type($tmpname);

        if ($mime == "image/jpeg" || $mime == "image/png") {

            if ($_FILES["filename"]["size"] <= 2 * 1024 * 1024) {

                $newfilename = uniqid("accountant_") .
                    "_" . basename($_FILES["filename"]["name"]);

                if (move_uploaded_file(
                    $tmpname,
                    "../uploads/" . $newfilename
                )) {
                    $filename = $newfilename;
                }
            }
        }
    }

    $result = $mydb->updateAccountantByID(
        $connobj,
        $firstname,
        $lastname,
        $employeeid,
        $phone,
        $email,
        $username,
        $id
    );

    if ($result) {

        // Update photo separately
        $sql = "UPDATE accountant SET filename = ? WHERE id = ?";
        $stmt = $connobj->prepare($sql);
        $stmt->bind_param("si", $filename, $id);
        $stmt->execute();

        $stmt->close();

    }

    $mydb->closeConn($connobj);

    if ($result) {
        header("Location: ../VIEW/viewaccount.php");
        exit();
    } else {
        echo "Account Update Failed.";
    }

} else {
    header("Location: ../VIEW/editAccountant.php");
    exit();
}

?>

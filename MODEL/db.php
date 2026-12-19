
<?php

class mydb
{

    // Database Connection

    function openConn()
    {
        $conn = new mysqli(
            "localhost",
            "root",
            "",
            "microfinance_db"
        );

        if ($conn->connect_error) {
            die("Connection Failed: " . $conn->connect_error);
        }

        $conn->set_charset("utf8mb4");

        return $conn;
    }


    // Check Existing Accountant

    function checkAccountantExists($conn, $employeeid, $email, $username)
    {
        $sql = "SELECT id FROM accountant
                WHERE employeeid = ? OR email = ? OR username = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "sss",
            $employeeid,
            $email,
            $username
        );

        $stmt->execute();

        $result = $stmt->get_result();

        return $result->num_rows > 0;
    }


    // Check Username for AJAX

    function checkUsernameOnly($conn, $username)
    {
        $sql = "SELECT id FROM accountant WHERE username = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param("s", $username);

        $stmt->execute();

        $result = $stmt->get_result();

        return $result->num_rows > 0;
    }


    // Insert Accountant

    function insertAccountant(
        $conn,
        $firstname,
        $lastname,
        $employeeid,
        $phone,
        $email,
        $filename,
        $username,
        $password
    ) {

        $sql = "INSERT INTO accountant
        (firstname, lastname, employeeid, phone, email,
        filename, username, password)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "ssssssss",
            $firstname,
            $lastname,
            $employeeid,
            $phone,
            $email,
            $filename,
            $username,
            $password
        );

        return $stmt->execute();
    }


    // Check Login

    function checkLogin($conn, $username, $password)
    {

        $sql = "SELECT * FROM accountant
                WHERE username = ? OR email = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "ss",
            $username,
            $username
        );

        $stmt->execute();

        $result = $stmt->get_result();

        if ($result && $result->num_rows == 1) {

            $row = $result->fetch_assoc();

            if (password_verify($password, $row["password"])) {

                return $row;

            }
        }

        return false;
    }


    function getAllAccountants($conn)
{
    $sql = "SELECT id, firstname, lastname, employeeid,
            phone, email, filename, username
            FROM accountant";

    return $conn->query($sql);
}


    // Get Accountant By ID

    function getAccountantByID($conn, $id)
    {
        $sql = "SELECT * FROM accountant WHERE id = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param("i", $id);

        $stmt->execute();

        return $stmt->get_result();
    }


    function searchAccountantByName($conn, $name)
{
    $sql = "SELECT id, firstname, lastname, employeeid,
                   phone, email, username
            FROM accountant
            WHERE firstname LIKE ? OR lastname LIKE ?";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        return false;
    }

    $search = "%" . $name . "%";

    $stmt->bind_param("ss", $search, $search);
    $stmt->execute();

    return $stmt->get_result();
}

    // Update Accountant By ID

    function updateAccountantByID(
        $conn,
        $firstname,
        $lastname,
        $employeeid,
        $phone,
        $email,
        $username,
        $id
    ) {

        $sql = "UPDATE accountant SET
                firstname = ?,
                lastname = ?,
                employeeid = ?,
                phone = ?,
                email = ?,
                username = ?
                WHERE id = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "ssssssi",
            $firstname,
            $lastname,
            $employeeid,
            $phone,
            $email,
            $username,
            $id
        );

        return $stmt->execute();
    }


    // Delete Accountant By ID

    function deleteAccountantByID($conn, $id)
    {
        $sql = "DELETE FROM accountant WHERE id = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }


    // Close Connection

    function closeConn($conn)
    {
        $conn->close();
    }

}

?>

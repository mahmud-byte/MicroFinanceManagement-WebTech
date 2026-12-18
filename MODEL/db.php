<?php
class mydb
{
    // Database Connection
    function openConn()
    {
        return new mysqli("localhost", "root", "", "microfinance_db");
    }

    // Check Existing Username or Email
    function checkAdminExists($conn, $username, $email)
    {
        $sql = "SELECT * FROM admins
                WHERE username='$username' OR email='$email'";

        $result = $conn->query($sql);

        return $result && $result->num_rows > 0;
    }

    // Check Username for AJAX
    function checkUsernameOnly($conn, $username)
    {
        $sql = "SELECT * FROM admins WHERE username='$username'";

        $result = $conn->query($sql);

        return $result && $result->num_rows > 0;
    }

    // Insert Admin
    function insertAdmin($conn, $firstname, $lastname, $gender, $phone, $email, $username, $password, $document)
    {
        $sql = "INSERT INTO admins
        (firstname, lastname, gender, phone, email, username, password, document)
        VALUES
        ('$firstname', '$lastname', '$gender', '$phone', '$email', '$username', '$password', '$document')";

        return $conn->query($sql);
    }

    // Check Login
    function checkLogin($conn, $username, $password)
    {
        $sql = "SELECT * FROM admins
                WHERE username='$username' OR email='$username'";

        $result = $conn->query($sql);

        if ($result && $result->num_rows == 1) {

            $row = $result->fetch_assoc();

            if (password_verify($password, $row["password"])) {
                return $row;
            }
        }

        return false;
    }

    // Get Admin By ID
    function getAdminByID($conn, $id)
    {
        $sql = "SELECT * FROM admins WHERE id='$id'";

        return $conn->query($sql);
    }

    // Get All Admins
    function getAllAdmins($conn)
    {
        $sql = "SELECT * FROM admins";

        return $conn->query($sql);
    }

    // Search Admin By Username
    function searchAdminByUsername($conn, $username)
    {
        $sql = "SELECT * FROM admins WHERE username='$username'";

        return $conn->query($sql);
    }

    // Update Admin
    function updateAdminByID($conn, $firstname, $lastname, $phone, $email, $gender, $id)
    {
        $sql = "UPDATE admins SET
                firstname='$firstname',
                lastname='$lastname',
                phone='$phone',
                email='$email',
                gender='$gender'
                WHERE id='$id'";

        return $conn->query($sql);
    }

    // Delete Admin
    function deleteAdminByID($conn, $id)
    {
        $sql = "DELETE FROM admins WHERE id='$id'";

        return $conn->query($sql);
    }

    // Close Connection
    function closeConn($conn)
    {
        $conn->close();
    }
}

?>
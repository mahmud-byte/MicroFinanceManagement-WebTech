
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
            throw new Exception(
                "Database Connection Failed: " . $conn->connect_error
            );
        }

        $conn->set_charset("utf8mb4");

        return $conn;
    }


    // Check Duplicate Username or Email
    function checkLoanOfficerExists($conn, $username, $email)
    {
        $sql = "SELECT id FROM loan_officers
                WHERE username = ? OR email = ?";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            throw new Exception($conn->error);
        }

        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();

        $result = $stmt->get_result();

        $exists = ($result->num_rows > 0);

        $stmt->close();

        return $exists;
    }


    // Insert Loan Officer
    function insertLoanOfficer(
        $conn,
        $firstName,
        $lastName,
        $fatherName,
        $dob,
        $gender,
        $phone,
        $email,
        $address,
        $employeeId,
        $branch,
        $joiningDate,
        $username,
        $password
    ) {

        $sql = "INSERT INTO loan_officers
        (
            first_name,
            last_name,
            father_name,
            dob,
            gender,
            phone,
            email,
            address,
            employee_id,
            branch,
            joining_date,
            username,
            password
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            throw new Exception($conn->error);
        }

        $stmt->bind_param(
            "sssssssssssss",
            $firstName,
            $lastName,
            $fatherName,
            $dob,
            $gender,
            $phone,
            $email,
            $address,
            $employeeId,
            $branch,
            $joiningDate,
            $username,
            $password
        );

        $success = $stmt->execute();

        if (!$success) {
            $error = $stmt->error;
            $stmt->close();
            throw new Exception($error);
        }

        $stmt->close();

        return true;
    }


    // Update Loan Officer Profile
    function updateLoanOfficerProfile(
        $conn,
        $id,
        $firstName,
        $lastName,
        $fatherName,
        $dob,
        $gender,
        $phone,
        $email,
        $address,
        $employeeId,
        $branch,
        $joiningDate
    ) {

        $sql = "UPDATE loan_officers SET
                first_name = ?,
                last_name = ?,
                father_name = ?,
                dob = ?,
                gender = ?,
                phone = ?,
                email = ?,
                address = ?,
                employee_id = ?,
                branch = ?,
                joining_date = ?
                WHERE id = ?";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            throw new Exception($conn->error);
        }

        $stmt->bind_param(
            "sssssssssssi",
            $firstName,
            $lastName,
            $fatherName,
            $dob,
            $gender,
            $phone,
            $email,
            $address,
            $employeeId,
            $branch,
            $joiningDate,
            $id
        );

        $success = $stmt->execute();

        if (!$success) {
            $error = $stmt->error;
            $stmt->close();
            throw new Exception($error);
        }

        $stmt->close();

        return true;
    }


    // Search Loan Officers by Name or Employee ID
    function searchLoanOfficers($conn, $searchTerm)
    {
        $sql = "SELECT id, first_name, last_name, father_name,
                       phone, email, employee_id, branch, username
                FROM loan_officers
                WHERE employee_id LIKE ?
                   OR first_name LIKE ?
                   OR last_name LIKE ?
                   OR CONCAT(first_name, ' ', last_name) LIKE ?
                ORDER BY id DESC";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            throw new Exception($conn->error);
        }

        $searchValue = "%" . $searchTerm . "%";

        $stmt->bind_param(
            "ssss",
            $searchValue,
            $searchValue,
            $searchValue,
            $searchValue
        );

        if (!$stmt->execute()) {
            $error = $stmt->error;
            $stmt->close();
            throw new Exception($error);
        }

        $result = $stmt->get_result();

        $officers = [];

        while ($row = $result->fetch_assoc()) {
            $officers[] = $row;
        }

        $stmt->close();

        return $officers;
    }


    // Get Current Password Hash by Loan Officer ID
    function getLoanOfficerPassword($conn, $id)
    {
        $sql = "SELECT password
                FROM loan_officers
                WHERE id = ?";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            throw new Exception($conn->error);
        }

        $stmt->bind_param("i", $id);

        if (!$stmt->execute()) {
            $error = $stmt->error;
            $stmt->close();
            throw new Exception($error);
        }

        $result = $stmt->get_result();

        $password = null;

        if ($row = $result->fetch_assoc()) {
            $password = $row["password"];
        }

        $stmt->close();

        return $password;
    }


    // Update Loan Officer Password
    function updateLoanOfficerPassword($conn, $id, $newPassword)
    {
        $sql = "UPDATE loan_officers
                SET password = ?
                WHERE id = ?";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            throw new Exception($conn->error);
        }

        $stmt->bind_param(
            "si",
            $newPassword,
            $id
        );

        $success = $stmt->execute();

        if (!$success) {
            $error = $stmt->error;
            $stmt->close();
            throw new Exception($error);
        }

        $stmt->close();

        return true;
    }


    // Close Database Connection
    function closeConn($conn)
    {
        if ($conn instanceof mysqli) {
            $conn->close();
        }
    }
}

?>


<!DOCTYPE html>
<html>

<head>
    <title>Search Accountant</title>
</head>

<body>

<center>

    <h1>MicroFinance Management</h1>

    <h3>Search Accountant</h3>

    <input
        type="text"
        id="searchkey"
        placeholder="Enter Accountant Name"
        onkeyup="searchAccountant()"
    >

    <br><br>

    <table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>SL</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Employee ID</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Username</th>
        </tr>
    </thead>

    <tbody id="searchResult"></tbody>

</table>

    <br>

    <a href="home.php">Back to Home</a>

</center>

<script src="../js/ajax.js"></script>

</body>
</html>

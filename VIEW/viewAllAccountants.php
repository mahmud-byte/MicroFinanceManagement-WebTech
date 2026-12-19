
<?php
include "../CONTROL/viewAllAccountantsControl.php";
?>

<!DOCTYPE html>
<html>

<head>
    <title>All Accountants</title>
</head>

<body>

<center>

    <h1>MicroFinance Management</h1>

    <h3>All Accountants</h3>

    <table border="1" cellpadding="8">

        <tr>
            <th>SL</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Employee ID</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Username</th>
            <th>Photo</th>
            <th>Action</th>
        </tr>

        <?php

        if ($result && $result->num_rows > 0) {

            $sl = 1;

            while ($row = $result->fetch_assoc()) {

        ?>

        <tr>

            <td><?php echo $sl++; ?></td>

            <td>
                <?php echo htmlspecialchars($row["firstname"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row["lastname"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row["employeeid"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row["phone"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row["email"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row["username"]); ?>
            </td>

            <td>
                <img
                    src="../uploads/<?php echo rawurlencode($row["filename"]); ?>"
                    width="70"
                >
            </td>

            <td>
    <form action="../CONTROL/deleteAccountantControl.php"
          method="POST"
          onsubmit="return confirm('Are you sure you want to delete this Accountant?');">

        <input type="hidden" name="id"
               value="<?php echo $row['id']; ?>">

        <input type="submit" name="delete" value="Delete">

    </form>
</td>

        </tr>

        <?php

            }

        } else {

            echo "<tr><td colspan='9'>No Accountant Found</td></tr>";

        }

        ?>

    </table>

    <br>

    <a href="home.php">Back to Home</a>

</center>

</body>
</html>

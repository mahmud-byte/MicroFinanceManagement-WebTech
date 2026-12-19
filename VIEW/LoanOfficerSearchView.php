
<?php
include __DIR__ . "/../CONTROL/LoanOfficerSearchControl.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Search Loan Officer</title>

    <style>
        body {
            margin: 0;
            padding: 30px 15px;
            font-family: 'Times New Roman', serif;
            background: #FFDBBB;
            color: #664930;
        }

        .container {
            max-width: 1000px;
            margin: 20px auto;
            padding: 30px;
            background: #fff4e9;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(54, 27, 3, 0.2);
        }

        h1, h2 {
            text-align: center;
            color: #633812;
        }

        .search-form {
            display: flex;
            gap: 10px;
            margin: 25px 0;
        }

        input {
            flex: 1;
            padding: 12px;
            border: 1px solid #a58567;
            border-radius: 6px;
            font-size: 16px;
        }

        button, .back-button {
            padding: 12px 20px;
            background: #633812;
            color: #FFDBBB;
            border: 2px solid #361b03;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
        }

        button:hover, .back-button:hover {
            background: #a58567;
            color: white;
        }

        button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .result-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .result-table th,
        .result-table td {
            border: 1px solid #a58567;
            padding: 10px;
            text-align: left;
        }

        .result-table th {
            background: #633812;
            color: #FFDBBB;
        }

        .result-table tr:nth-child(even) {
            background: #f1dfcd;
        }

        .message {
            text-align: center;
            font-weight: bold;
            margin: 15px 0;
        }

        .error {
            color: #b00020;
        }

        .success {
            color: #216b21;
        }

        .back-area {
            text-align: center;
            margin-top: 25px;
        }

        @media (max-width: 700px) {
            .container {
                padding: 15px;
                overflow-x: auto;
            }

            .search-form {
                flex-direction: column;
            }

            .result-table {
                min-width: 750px;
            }
        }
    </style>

</head>

<body>

    <div class="container">

        <h1>MicroFinance Management</h1>

        <h2>Search Loan Officer</h2>

        <form method="POST"
              action=""
              class="search-form"
              id="searchForm">

            <input
                type="text"
                id="searchTerm"
                name="searchTerm"
                placeholder="Enter Name or Employee ID"
                value="<?php echo htmlspecialchars($searchTerm); ?>"
                required
            >

            <button type="submit" id="searchButton">
                Search
            </button>

        </form>

        <!-- AJAX Message -->
        <p id="ajaxMessage" class="message"></p>

        <!-- Search Results -->
        <div id="resultArea">

            <?php if ($searchError !== ""): ?>

                <p class="message error">
                    <?php echo htmlspecialchars($searchError); ?>
                </p>

            <?php endif; ?>

            <?php if ($searchMessage !== ""): ?>

                <p class="message success">
                    <?php echo htmlspecialchars($searchMessage); ?>
                </p>

            <?php endif; ?>

            <?php if (count($searchResults) > 0): ?>

                <h2>Search Results</h2>

                <table class="result-table">

                    <tr>
                        <th>ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Father Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Employee ID</th>
                        <th>Branch</th>
                        <th>Username</th>
                    </tr>

                    <?php foreach ($searchResults as $officer): ?>

                        <tr>

                            <td><?php echo htmlspecialchars($officer["id"]); ?></td>

                            <td><?php echo htmlspecialchars($officer["first_name"]); ?></td>

                            <td><?php echo htmlspecialchars($officer["last_name"]); ?></td>

                            <td><?php echo htmlspecialchars($officer["father_name"] ?? ""); ?></td>

                            <td><?php echo htmlspecialchars($officer["phone"]); ?></td>

                            <td><?php echo htmlspecialchars($officer["email"]); ?></td>

                            <td><?php echo htmlspecialchars($officer["employee_id"] ?? ""); ?></td>

                            <td><?php echo htmlspecialchars($officer["branch"] ?? ""); ?></td>

                            <td><?php echo htmlspecialchars($officer["username"]); ?></td>

                        </tr>

                    <?php endforeach; ?>

                </table>

            <?php endif; ?>

        </div>

        <div class="back-area">

            <a href="../LoanOfficer/HomePage.php" class="back-button">
                Back to Dashboard
            </a>

        </div>

    </div>

    <script>

        // AJAX Search Function
        document.getElementById("searchForm").addEventListener("submit", function(event) {

            // Prevent Page Reload
            event.preventDefault();

            const searchTerm = document.getElementById("searchTerm").value.trim();
            const searchButton = document.getElementById("searchButton");
            const message = document.getElementById("ajaxMessage");
            const resultArea = document.getElementById("resultArea");

            message.textContent = "";
            message.className = "message";

            if (searchTerm === "") {
                message.textContent = "Please enter a search term.";
                message.classList.add("error");
                return;
            }

            searchButton.disabled = true;
            searchButton.textContent = "Searching...";

            const formData = new FormData();

            formData.append("searchTerm", searchTerm);

            // Send AJAX Request to PHP
            fetch("../CONTROL/LoanOfficerSearchAjax.php", {
                method: "POST",
                body: formData,
                credentials: "same-origin"
            })

            .then(function(response) {

                if (!response.ok) {
                    throw new Error("Server error: " + response.status);
                }

                return response.json();

            })

            .then(function(data) {

                resultArea.replaceChildren();

                if (!data.success) {

                    message.textContent = data.message;
                    message.classList.add("error");

                    return;
                }

                message.textContent = data.message;

                if (data.data.length === 0) {

                    message.classList.add("error");

                    return;
                }

                message.classList.add("success");

                // Create Result Heading
                const heading = document.createElement("h2");
                heading.textContent = "Search Results";

                resultArea.appendChild(heading);

                // Create Table
                const table = document.createElement("table");
                table.className = "result-table";

                const columns = [
                    "ID",
                    "First Name",
                    "Last Name",
                    "Father Name",
                    "Phone",
                    "Email",
                    "Employee ID",
                    "Branch",
                    "Username"
                ];

                const headerRow = document.createElement("tr");

                columns.forEach(function(column) {

                    const th = document.createElement("th");
                    th.textContent = column;

                    headerRow.appendChild(th);

                });

                table.appendChild(headerRow);

                // Display JSON Data
                data.data.forEach(function(officer) {

                    const row = document.createElement("tr");

                    const values = [
                        officer.id,
                        officer.first_name,
                        officer.last_name,
                        officer.father_name,
                        officer.phone,
                        officer.email,
                        officer.employee_id,
                        officer.branch,
                        officer.username
                    ];

                    values.forEach(function(value) {

                        const td = document.createElement("td");

                        td.textContent = value ?? "";

                        row.appendChild(td);

                    });

                    table.appendChild(row);

                });

                resultArea.appendChild(table);

            })

            .catch(function(error) {

                console.error("AJAX Search Error:", error);

                resultArea.replaceChildren();

                message.textContent =
                    "Search failed. Please check your connection and try again.";

                message.classList.add("error");

            })

            .finally(function() {

                searchButton.disabled = false;
                searchButton.textContent = "Search";

            });

        });

    </script>

</body>
</html>

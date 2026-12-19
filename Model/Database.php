
<?php

$localConfigFile = __DIR__ . "/Database.local.php";
$localConfig = is_file($localConfigFile) ? require $localConfigFile : [];

$host = getenv("MICROFINANCE_DB_HOST");
$dbname = getenv("MICROFINANCE_DB_NAME");
$dbUsername = getenv("MICROFINANCE_DB_USER");
$dbPassword = getenv("MICROFINANCE_DB_PASSWORD");

$host = $host !== false ? $host : ($localConfig["host"] ?? "localhost");
$dbname = $dbname !== false ? $dbname : ($localConfig["dbname"] ?? "microfinance_db");
$dbUsername = $dbUsername !== false ? $dbUsername : ($localConfig["username"] ?? "");
$dbPassword = $dbPassword !== false ? $dbPassword : ($localConfig["password"] ?? "");

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $dbUsername,
        $dbPassword
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    error_log("Database connection failed: " . $e->getMessage());
    http_response_code(500);
    die("Database connection failed. Check the local database configuration.");
}

?>

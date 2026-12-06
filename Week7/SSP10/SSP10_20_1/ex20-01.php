<?php
declare(strict_types=1);

class DatabaseException extends RuntimeException
{
    public function __construct(
        string $message,
        int $code = 0,
        ?Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }
}

$pdo = null;
$stmt = null;
$rows = [];
$data = "";
$count = 0;

$dbMessage = "";
$fileMessage = "";

$now = new DateTime("now", new DateTimeZone("America/Chicago"));

try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=testdb;charset=utf8mb4",
        "root",
        ""
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    error_log("DB connection failed: " . $e->getMessage());

    $pdo = null;

    try {
        throw new DatabaseException(
            "Database unavailable",
            503,
            $e
        );
    } catch (DatabaseException $e) {
        $dbMessage = "A database error occurred. Please try again.";
    }
}

if ($pdo !== null) {

    try {
        $stmt = $pdo->prepare(
            "SELECT id, name FROM users WHERE active = :active"
        );

        $stmt->execute(["active" => 1]);

        $rows = $stmt->fetchAll();

    } catch (PDOException $e) {

        error_log("Query error: " . $e->getMessage());

        $rows = [];
        $dbMessage = "A database error occurred. Please try again.";

    } finally {

        $stmt = null;
    }
}

$handle = false;

try {

    $filePath = __DIR__ . "/data.txt";

    $handle = fopen($filePath, "r");

    if ($handle === false) {
        throw new RuntimeException("Cannot open file");
    }

    $data = fread($handle, 4096);

    if ($data === false) {
        throw new RuntimeException("Cannot read file");
    }

} catch (PDOException | RuntimeException $e) {

    error_log("Resource error: " . $e->getMessage());

    $data = "";
    $fileMessage = "The requested resource is temporarily unavailable.";

} finally {

    if ($handle !== false) {
        fclose($handle);
    }
}

try {

    $result = $pdo?->query("SELECT COUNT(*) FROM users");

    $count = $result?->fetchColumn() ?? 0;

} catch (PDOException $e) {

    error_log("Count query error: " . $e->getMessage());

    $count = 0;
    $dbMessage = "A database error occurred. Please try again.";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercise 20-01 - Error Handling</title>

    <style>
        body {
            font-family: Calibri, Arial, sans-serif;
            background-color: #F5F5F5;
            margin: 0;
            color: #333333;
        }

        header {
            background-color: #1B2A6B;
            color: white;
            padding: 25px;
            text-align: center;
        }

        nav {
            background-color: #006B7D;
            padding: 12px;
            text-align: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
        }

        main {
            background-color: white;
            max-width: 900px;
            margin: 25px auto;
            padding: 25px;
            border-radius: 5px;
        }

        h2 {
            font-family: "Times New Roman", serif;
            color: #1B2A6B;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #CCCCCC;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #E8EEEE;
        }

        .error {
            color: #B00020;
            background-color: #FCE8E8;
            padding: 10px;
        }

        .success {
            color: #176B35;
        }

        .file-content {
            background-color: #F5F5F5;
            padding: 15px;
            white-space: pre-wrap;
        }

        footer {
            text-align: center;
            padding: 15px;
            color: #666666;
        }
    </style>
</head>

<body>

<header>
    <h1>Exercise 20-01</h1>
    <p>Error Handling and Exceptions</p>
</header>

<nav>
    <a href="../index.html">SSP10 Home</a>
</nav>

<main>

    <h2>Database Connection</h2>

    <?php if ($dbMessage !== ""): ?>

        <p class="error">
            <?= htmlspecialchars($dbMessage, ENT_QUOTES, "UTF-8") ?>
        </p>

    <?php else: ?>

        <p class="success">Database connection successful.</p>

        <p>
            Total active users:
            <?= htmlspecialchars((string) $count, ENT_QUOTES, "UTF-8") ?>
        </p>

        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
            </tr>

            <?php foreach ($rows as $row): ?>

                <tr>
                    <td>
                        <?= htmlspecialchars((string) $row["id"], ENT_QUOTES, "UTF-8") ?>
                    </td>

                    <td>
                        <?= htmlspecialchars((string) $row["name"], ENT_QUOTES, "UTF-8") ?>
                    </td>
                </tr>

            <?php endforeach; ?>
        </table>

    <?php endif; ?>

    <h2>File Reading</h2>

    <?php if ($fileMessage !== ""): ?>

        <p class="error">
            <?= htmlspecialchars($fileMessage, ENT_QUOTES, "UTF-8") ?>
        </p>

    <?php else: ?>

        <p class="success">File read successfully.</p>

        <div class="file-content">
            <?= htmlspecialchars($data, ENT_QUOTES, "UTF-8") ?>
        </div>

    <?php endif; ?>

    <h2>PHP Date and Time</h2>

    <p>
        Current date and time:
        <?= htmlspecialchars($now->format("Y-m-d H:i:s T"), ENT_QUOTES, "UTF-8") ?>
    </p>

</main>

<footer>
    CS-2623 - PHP and MySQL | Week 7
</footer>

</body>
</html>
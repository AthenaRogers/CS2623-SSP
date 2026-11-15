<?php
declare(strict_types=1);

$dataDir = __DIR__ . '/data/';
$logFile = $dataDir . 'log.txt';

$message = '';
$fileContent = '';

if (!is_dir($dataDir)) {
    mkdir($dataDir, 0755, true);
}

if (isset($_GET['download'])) {

    if (file_exists($logFile)) {

        header('Content-Type: text/plain');
        header('Content-Disposition: attachment; filename="log.txt"');

        readfile($logFile);
        exit;

    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['save'])) {

        $entry = trim(filter_input(INPUT_POST, 'entry', FILTER_UNSAFE_RAW) ?? '');

        if ($entry !== '') {

            $now = new DateTime('now', new DateTimeZone('America/Chicago'));

            $line = $now->format('Y-m-d H:i:s') . ' - ' . $entry . PHP_EOL;

            file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX);

            chmod($logFile, 0644);

            $message = 'Entry saved.';

        } else {

            $message = 'Entry cannot be empty.';

        }
    }


    if (isset($_POST['clear'])) {

        file_put_contents($logFile, '', LOCK_EX);

        chmod($logFile, 0644);

        $message = 'Log cleared.';

    }
}

if (file_exists($logFile)) {
    $fileContent = file_get_contents($logFile);
}


$files = array_filter(
    scandir($dataDir),
    fn($f) => is_file($dataDir . $f)
);


$fileSize = file_exists($logFile) ? filesize($logFile) : 0;

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ex 16-1 File I/O</title>

    <style>
        body {
            font-family: Calibri, Tahoma, Verdana, sans-serif;
            background-color: #F5F5F5;
            margin: 0;
        }

        header {
            background-color: #1B2A6B;
            color: white;
            text-align: center;
            padding: 20px;
        }

        h1, h2 {
            font-family: "Times New Roman", serif;
        }

        nav {
            background-color: #006B7D;
            text-align: center;
            padding: 12px;
        }

        nav a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            display: inline-block;
        }

        nav a:hover {
            background-color: #004C5A;
        }

        main {
            background-color: white;
            max-width: 900px;
            margin: 25px auto;
            padding: 25px;
        }

        input {
            padding: 5px;
            margin: 5px;
        }

        button {
            padding: 7px 15px;
            cursor: pointer;
            margin: 5px;
        }

        footer {
            background-color: #E0E0E0;
            text-align: center;
            padding: 15px;
        }
    </style>
</head>

<body>

<header>
    <h1>CS-2623 Server-Side Programming</h1>
    <p>Exercise 16-1 - File I/O</p>
</header>

<nav>
    <a href="../../index.html">Home</a>
    <a href="../index.html">SSP08</a>
    <a href="../../SSP09/index.html">SSP09</a>
</nav>

<main>

    <h2>File Log</h2>

    <?php if ($message !== ''): ?>
        <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="post">

        <label>
            New log entry:
            <input type="text" name="entry" maxlength="200">
        </label>

        <button type="submit" name="save">Save Entry</button>

    </form>

    <form method="post">
        <button type="submit" name="clear">Clear Log</button>
    </form>

    <h2>Log Contents</h2>

    <?php if ($fileContent !== ''): ?>
        <pre><?= htmlspecialchars($fileContent, ENT_QUOTES, 'UTF-8') ?></pre>
    <?php else: ?>
        <p>No entries yet.</p>
    <?php endif; ?>

    <h2>Download Log</h2>

    <?php if (file_exists($logFile)): ?>
        <p><a href="?download=1">Download Log</a></p>
    <?php else: ?>
        <p>No log file available to download.</p>
    <?php endif; ?>

    <h2>File Information</h2>

    <p>
        File size:
        <?= number_format((float) $fileSize) ?> bytes
    </p>

    <h2>Files in /data/</h2>

    <ul>
        <?php foreach ($files as $f): ?>
            <li>
                <?= htmlspecialchars(basename($f), ENT_QUOTES, 'UTF-8') ?>
            </li>
        <?php endforeach; ?>
    </ul>

</main>

<footer>
    <p>CS-2623 Server-Side Programming | Week 5</p>
</footer>

</body>
</html>
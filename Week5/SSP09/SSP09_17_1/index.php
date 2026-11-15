<?php
declare(strict_types=1);

$tz = new DateTimeZone('America/Chicago');

$inputText = filter_input(INPUT_POST, 'text', FILTER_UNSAFE_RAW) ?? '';
$inputNum = filter_input(INPUT_POST, 'amount', FILTER_VALIDATE_FLOAT);
$searchFor = filter_input(INPUT_POST, 'search', FILTER_UNSAFE_RAW) ?? '';

if ($inputNum === false || $inputNum === null) {
    $inputNum = 0.0;
}

$lower = strtolower($inputText);
$upper = strtoupper($inputText);
$trimmed = trim($inputText);
$length = strlen($trimmed);

$contains = $searchFor !== ''
    ? str_contains(strtolower($trimmed), strtolower($searchFor))
    : null;

$startsWith = $searchFor !== ''
    ? str_starts_with(strtolower($trimmed), strtolower($searchFor))
    : null;

$endsWith = $searchFor !== ''
    ? str_ends_with(strtolower($trimmed), strtolower($searchFor))
    : null;

$noVowels = str_replace(
    ['a', 'e', 'i', 'o', 'u', 'A', 'E', 'I', 'O', 'U'],
    '*',
    $inputText
);

$firstTen = substr($inputText, 0, 10);

$wordCount = $trimmed === ''
    ? 0
    : count(explode(' ', $trimmed));

$formatted = number_format((float) $inputNum, 2);
$currency = '$' . $formatted;

$randNum = random_int(1, 100);

$rounded = round((float) $inputNum, 0);
$ceiling = (int) ceil((float) $inputNum);

$paddedAmount = sprintf('%10.2f', (float) $inputNum);

$now = new DateTime('now', $tz);

$formatted_date = $now->format('l, F j, Y');
$formatted_time = $now->format('g:i:s A T');

$tomorrow = (new DateTime('tomorrow', $tz))->format('Y-m-d');

$christmas = new DateTime($now->format('Y') . '-12-25', $tz);

$daysUntilXmas = date_diff($now, $christmas)->days;

$yearStart = new DateTime($now->format('Y') . '-01-01', $tz);

$dateDifference = date_diff($yearStart, $now);

$daysPassed = $dateDifference->days;

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ex 17-1 Strings, Numbers and Dates</title>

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
    <p>Exercise 17-1 - Strings, Numbers and Dates</p>
</header>

<nav>
    <a href="../../index.html">Home</a>
    <a href="../../SSP08/index.html">SSP08</a>
    <a href="../index.html">SSP09</a>
</nav>

<main>

    <h2>String, Number and Date Functions</h2>

    <form method="post">

        <label>
            Enter text:
            <br>

            <input type="text" name="text" size="40"
                value="<?= htmlspecialchars($inputText, ENT_QUOTES, 'UTF-8') ?>">
        </label>

        <br>

        <label>
            Search within text:

            <input type="text" name="search" size="20"
                value="<?= htmlspecialchars($searchFor, ENT_QUOTES, 'UTF-8') ?>">
        </label>

        <br>

        <label>
            Dollar amount:

            <input type="number" step="0.01" name="amount"
                value="<?= htmlspecialchars((string) $inputNum, ENT_QUOTES, 'UTF-8') ?>">
        </label>

        <br>

        <button type="submit">Analyze</button>

    </form>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>

        <h2>String Results</h2>

        <ul>

            <li>
                Original:
                <?= htmlspecialchars($inputText, ENT_QUOTES, 'UTF-8') ?>
            </li>

            <li>
                Lowercase:
                <?= htmlspecialchars($lower, ENT_QUOTES, 'UTF-8') ?>
            </li>

            <li>
                Uppercase:
                <?= htmlspecialchars($upper, ENT_QUOTES, 'UTF-8') ?>
            </li>

            <li>
                Trimmed:
                <?= htmlspecialchars($trimmed, ENT_QUOTES, 'UTF-8') ?>
            </li>

            <li>
                Trimmed length:
                <?= (int) $length ?> characters
            </li>

            <li>
                Vowels replaced:
                <?= htmlspecialchars($noVowels, ENT_QUOTES, 'UTF-8') ?>
            </li>

            <li>
                First 10 characters:
                <?= htmlspecialchars($firstTen, ENT_QUOTES, 'UTF-8') ?>
            </li>

            <li>
                Word count:
                <?= (int) $wordCount ?>
            </li>

            <?php if ($contains !== null): ?>

                <li>
                    Contains "<?= htmlspecialchars($searchFor, ENT_QUOTES, 'UTF-8') ?>":
                    <?= $contains ? 'Yes' : 'No' ?>
                </li>

                <li>
                    Starts with it:
                    <?= $startsWith ? 'Yes' : 'No' ?>
                </li>

                <li>
                    Ends with it:
                    <?= $endsWith ? 'Yes' : 'No' ?>
                </li>

            <?php endif; ?>

        </ul>

        <h2>Number Results</h2>

        <ul>

            <li>
                Formatted:
                <?= htmlspecialchars($currency, ENT_QUOTES, 'UTF-8') ?>
            </li>

            <li>
                Rounded:
                <?= number_format((float) $rounded, 0) ?>
            </li>

            <li>
                Ceiling:
                <?= (int) $ceiling ?>
            </li>

            <li>
                Random (1-100):
                <?= (int) $randNum ?>
            </li>

            <li>
                Padded amount:
                <code><?= htmlspecialchars($paddedAmount, ENT_QUOTES, 'UTF-8') ?></code>
            </li>

        </ul>

    <?php endif; ?>

    <h2>Date and Time (US Central)</h2>

    <ul>

        <li>
            Today:
            <?= htmlspecialchars($formatted_date, ENT_QUOTES, 'UTF-8') ?>
        </li>

        <li>
            Time:
            <?= htmlspecialchars($formatted_time, ENT_QUOTES, 'UTF-8') ?>
        </li>

        <li>
            Tomorrow:
            <?= htmlspecialchars($tomorrow, ENT_QUOTES, 'UTF-8') ?>
        </li>

        <li>
            Days until Christmas:
            <?= (int) $daysUntilXmas ?>
        </li>

        <li>
            Days passed since January 1:
            <?= (int) $daysPassed ?>
        </li>

    </ul>

</main>

<footer>
    <p>CS-2623 Server-Side Programming | Week 5</p>
</footer>

</body>
</html>
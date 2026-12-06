<?php
declare(strict_types=1);

$username = filter_input(INPUT_POST, "username", FILTER_SANITIZE_SPECIAL_CHARS) ?? "";
$email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL) ?? "";
$phone = filter_input(INPUT_POST, "phone", FILTER_SANITIZE_SPECIAL_CHARS) ?? "";
$zip = filter_input(INPUT_POST, "zip", FILTER_SANITIZE_SPECIAL_CHARS) ?? "";
$url = filter_input(INPUT_POST, "url", FILTER_SANITIZE_URL) ?? "";

$errors = [];
if (
    strlen($username) > 20 ||
    !preg_match('/^[a-zA-Z0-9]{3,20}$/', $username)
) {
    $errors["username"] = "Username must contain 3-20 letters and numbers only.";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors["email"] = "Enter a valid email address.";
}

if (
    strlen($phone) > 20 ||
    !preg_match('/^(?:\(\d{3}\)|\d{3})[-.\s]?\d{3}[-.\s]?\d{4}$/', $phone)
) {
    $errors["phone"] = "Enter a valid US phone number.";
}

if (
    strlen($zip) > 10 ||
    !preg_match('/^\d{5}(-\d{4})?$/', $zip)
) {
    $errors["zip"] = "Enter a 5-digit or ZIP+4 code.";
}

if (!filter_var($url, FILTER_VALIDATE_URL)) {
    $errors["url"] = "Enter a valid URL (include https://).";
}

$submitted = ($_SERVER["REQUEST_METHOD"] === "POST");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercise 19-01 - Regular Expressions</title>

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

        label {
            display: block;
            margin-top: 12px;
        }

        input {
            width: 100%;
            max-width: 450px;
            padding: 9px;
            margin-top: 5px;
            box-sizing: border-box;
        }

        button {
            background-color: #006B7D;
            color: white;
            padding: 10px 20px;
            border: none;
            margin-top: 18px;
            cursor: pointer;
        }

        .error {
            color: #B00020;
            background-color: #FCE8E8;
            padding: 10px;
        }

        .success {
            color: #176B35;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #CCCCCC;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #E8EEEE;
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
    <h1>Exercise 19-01</h1>
    <p>Regular Expressions and Validation</p>
</header>

<nav>
    <a href="../index.html">SSP10 Home</a>
</nav>

<main>

    <h2>Validate Your Information</h2>

    <p>Enter the information below. All five fields are required.</p>

    <form method="post" action="">

        <label for="username">Username:</label>
        <input type="text" id="username" name="username"
            maxlength="20" required
            value="<?= htmlspecialchars($username, ENT_QUOTES, "UTF-8") ?>">

        <label for="email">Email Address:</label>
        <input type="text" id="email" name="email" required
            value="<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>">

        <label for="phone">US Phone Number:</label>
        <input type="text" id="phone" name="phone" required
            value="<?= htmlspecialchars($phone, ENT_QUOTES, "UTF-8") ?>">

        <label for="zip">ZIP Code:</label>
        <input type="text" id="zip" name="zip" required
            value="<?= htmlspecialchars($zip, ENT_QUOTES, "UTF-8") ?>">

        <label for="url">URL:</label>
        <input type="text" id="url" name="url" required
            value="<?= htmlspecialchars($url, ENT_QUOTES, "UTF-8") ?>">

        <button type="submit">Validate Information</button>

    </form>

    <?php if ($submitted): ?>

        <?php if (!empty($errors)): ?>

            <h2>Validation Errors</h2>

            <?php foreach ($errors as $field => $message): ?>
                <p class="error">
                    <?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?>
                </p>
            <?php endforeach; ?>

        <?php else: ?>

            <h2 class="success">All Information Is Valid!</h2>

            <table>
                <tr>
                    <th>Field</th>
                    <th>Validated Information</th>
                </tr>

                <tr>
                    <td>Username</td>
                    <td><?= htmlspecialchars($username, ENT_QUOTES, "UTF-8") ?></td>
                </tr>

                <tr>
                    <td>Email</td>
                    <td><?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?></td>
                </tr>

                <tr>
                    <td>Phone</td>
                    <td><?= htmlspecialchars($phone, ENT_QUOTES, "UTF-8") ?></td>
                </tr>

                <tr>
                    <td>ZIP Code</td>
                    <td><?= htmlspecialchars($zip, ENT_QUOTES, "UTF-8") ?></td>
                </tr>

                <tr>
                    <td>URL</td>
                    <td><?= htmlspecialchars($url, ENT_QUOTES, "UTF-8") ?></td>
                </tr>
            </table>

        <?php endif; ?>

    <?php endif; ?>

</main>

<footer>
    CS-2623 - PHP and MySQL | Week 7
</footer>

</body>
</html>
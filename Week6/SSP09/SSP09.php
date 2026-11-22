<?php
declare(strict_types=1);

session_start();
if (!isset($_SESSION["secretWord"])) {

    $_SESSION["secretWord"] = "BLIZZARD";
    $_SESSION["secretWord_hint"] = "Winter weather category";
    $_SESSION["secretWord_array"] = str_split(strtoupper($_SESSION["secretWord"]));
    $_SESSION["secretWord_len"] = strlen($_SESSION["secretWord"]);
    $_SESSION["guess_secretWord"] = str_repeat("_", $_SESSION["secretWord_len"]);
    $_SESSION["guess_count"] = 0;
    $_SESSION["guess_count_wrong"] = 0;
    $_SESSION["guess_tracked"] = "";
    $_SESSION["guess_image"] = 0;
    $_SESSION["guess_letter"] = "";
    $now = new DateTime("now", new DateTimeZone("America/Chicago"));

    $_SESSION["game_lastGuess"] = $now->format("Y-m-d H:i:s");
    $_SESSION["game_started"] = $now->format("Y-m-d H:i:s");
}

$secretWord = $_SESSION["secretWord"] ?? "BLIZZARD";
$secretWord_hint = $_SESSION["secretWord_hint"] ?? "";
$secretWord_array = $_SESSION["secretWord_array"] ?? [];
$secretWord_len = $_SESSION["secretWord_len"] ?? 0;
$guess_secretWord = $_SESSION["guess_secretWord"] ?? str_repeat("_", $secretWord_len);
$guess_count = $_SESSION["guess_count"] ?? 0;
$guess_count_wrong = $_SESSION["guess_count_wrong"] ?? 0;
$guess_tracked = $_SESSION["guess_tracked"] ?? "";
$guess_image = $_SESSION["guess_image"] ?? 0;
$guess_letter = $_SESSION["guess_letter"] ?? "";
$game_lastGuess = $_SESSION["game_lastGuess"] ?? "";
$game_started = $_SESSION["game_started"] ?? "";

$gameOutput = "";

if (filter_input(INPUT_SERVER, "REQUEST_METHOD") === "POST") {

    $raw = filter_input(
        INPUT_POST,
        "frosty_letter_guess",
        FILTER_SANITIZE_SPECIAL_CHARS
    ) ?? "";

    $guess_letter = strtoupper(trim($raw));

    if (ctype_alpha($guess_letter) && strlen($guess_letter) === 1) {

        require_once "functions/functions_SSP09.php";
        ob_start();

        frosty_guessing(
            $secretWord,
            $secretWord_hint,
            $guess_secretWord,
            $guess_letter,
            $guess_tracked,
            $guess_count,
            $guess_count_wrong,
            $game_started,
            $game_lastGuess,
            $secretWord_len,
            $secretWord_array,
            $guess_image
        );

        $gameOutput = ob_get_clean();

    } else {

        $gameOutput = "<p class='error'>Please enter one letter from A to Z.</p>";
    }

} else {

    require_once "functions/functions_SSP09.php";

    // Display the initial game
    ob_start();

    frosty_round(
        $game_started,
        $game_lastGuess,
        $secretWord_len,
        $secretWord_hint,
        $guess_count,
        $guess_count_wrong,
        $guess_tracked,
        $guess_image,
        $guess_secretWord
    );

    $gameOutput = ob_get_clean();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SSP09 - Frosty Word Guessing Game</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f2f5f8;
            color: #333;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #263b50;
            color: white;
            text-align: center;
            padding: 25px;
        }

        header h1 {
            margin: 0;
            font-size: 28px;
        }

        nav {
            background-color: #34495e;
            text-align: center;
            padding: 12px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            font-size: 15px;
        }

        nav a:hover {
            text-decoration: underline;
        }

        main {
            max-width: 850px;
            margin: 30px auto;
            padding: 20px;
        }

        .game-container {
            background-color: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .game-container h2 {
            color: #263b50;
        }

        .game-description {
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .game-form {
            margin: 25px 0;
        }

        input[type="text"] {
            padding: 10px;
            width: 65px;
            text-align: center;
            font-size: 20px;
            text-transform: uppercase;
            border: 1px solid #bbb;
            border-radius: 5px;
        }

        button {
            padding: 11px 22px;
            background-color: #2879a5;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            background-color: #1d5d80;
        }

        .game-status {
            margin-top: 25px;
            padding: 20px;
            background-color: #f5f9fc;
            border-radius: 6px;
            text-align: left;
        }

        .game-status p {
            line-height: 1.5;
        }

        .game-status hr {
            border: none;
            border-top: 1px solid #ddd;
            margin: 15px 0;
        }

        .game-status img {
            display: block;
            max-width: 100%;
            width: 220px;
            height: 220px;
            object-fit: contain;
            margin: 15px auto;
        }

        .error {
            color: #b00020;
            font-weight: bold;
        }

        .game-output {
            text-align: center;
        }

        footer {
            background-color: #263b50;
            color: white;
            text-align: center;
            padding: 15px;
            margin-top: 30px;
        }

        @media (max-width: 600px) {

            main {
                margin: 15px auto;
                padding: 12px;
            }

            nav a {
                margin: 0 7px;
            }

        }

    </style>

</head>

<body>

    <header>
        <h1>Frosty Word Guessing Game</h1>
        <p>CS2623 - Server-Side Programming</p>
    </header>

    <nav>
        <a href="SSP09.php">Home</a>
        <a href="#game">Play Game</a>
    </nav>

    <main>

        <section class="game-container" id="game">

            <h2>Welcome to Frosty!</h2>

            <p class="game-description">
                Guess the hidden winter word one letter at a time.
                Each incorrect guess brings Frosty closer to being completed.
                Try to reveal the entire word!
            </p>

            <form class="game-form" method="post" action="SSP09.php">

                <label for="frosty_letter_guess">
                    <strong>Guess a letter:</strong>
                </label>

                <br><br>

                <input
                    type="text"
                    id="frosty_letter_guess"
                    name="frosty_letter_guess"
                    maxlength="1"
                    required
                    autocomplete="off"
                >

                <button type="submit">Guess</button>

            </form>

            <div class="game-output">
                <?php

                echo $gameOutput;
                ?>
            </div>

        </section>

    </main>

    <footer>
        <p>CS2623 - Week 6 | SSP09 Frosty Word Guessing Game</p>
    </footer>

</body>

</html>
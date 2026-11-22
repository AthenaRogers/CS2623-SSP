## ACCEPTED

- str_split() to create the secret word array.
- str_repeat() to initialize the hidden word.
- str_contains() to check guessed letters.
- strlen() to count revealed letters.
- str_replace() to remove underscores.
- substr() to reveal correct letters.
- session_start() at the top of the PHP file.
- isset() to initialize session variables.
- Type declarations for function parameters.

## IMPROVED

- date() changed to new DateTime("now", new DateTimeZone("America/Chicago")) for Apollo.
- Added strtoupper(trim()) to normalize letter guesses.
- Added ctype_alpha() to validate single-letter guesses.
- Added htmlspecialchars() to protect displayed session data.
- Added output buffering to keep game output inside the HTML layout.
- Limited the image stage to the available Frosty images.

## REJECTED

- Direct $_POST access was rejected in favor of filter_input().
- strpos() without !== false was rejected in favor of str_contains().
- rand() was rejected in favor of random_int() if random numbers were needed.
- match expressions were rejected because the assignment requires if/elseif/else.
- Unescaped session data was rejected because of XSS security concerns.
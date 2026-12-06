
# COPILOT_NOTES.md — SSP10 Week 7

## Ex 19-01 — Regular Expressions

### Accepted
- filter_var($email, FILTER_VALIDATE_EMAIL) — built-in email validation.
- filter_var($url, FILTER_VALIDATE_URL) — built-in URL validation.

### Rejected
- ereg() — removed in PHP 7; use preg_match().
- User input as a regex pattern — security risk.

### Improved
- Added strlen() checks before preg_match() to help prevent ReDoS.
- Added ^ and $ anchors to regex patterns.

## Ex 20-01 — Error Handling

### Accepted
- try/catch (PDOException) — handles database errors.
- catch (PDOException | RuntimeException $e) — PHP 8 union catch.
- finally { fclose($handle); } — closes the file.

### Rejected
- die($e->getMessage()) — exposes error details.
- echo $e — exposes exception information.

### Improved
- Used error_log() and safe error messages instead of displaying exceptions.
- Added the nullsafe operator $pdo?->query().

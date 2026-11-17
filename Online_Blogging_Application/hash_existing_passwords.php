<?php
/*
 * One-time migration: replace the plain-text passwords still stored in `user.password`
 * with password_hash() values.
 *
 *     php Online_Blogging_Application/hash_existing_passwords.php
 *
 * - Command line only (refuses to run from a web server).
 * - Safe to run more than once: values that already are hashes are skipped.
 * - Optional: users with a plain-text password are also upgraded automatically the next time
 *   they log in, so this script only matters for accounts that never log in again.
 * - The database is selected like everywhere else (require/config.php, BLOG_DB_* env vars).
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("This script can only be run from the command line.\n");
}

require_once __DIR__ . '/../require/connection.php';

$result = db_query($connection, "SELECT user_id, password FROM user");
if (!$result) {
    exit("Could not read the user table.\n");
}

$converted = 0;
$skipped = 0;
while ($row = mysqli_fetch_assoc($result)) {
    if ($row['password'] === '' || password_is_hashed($row['password'])) {
        $skipped++;
        continue;
    }
    $ok = db_query($connection, "UPDATE user SET password = ? WHERE user_id = ?", "si", [hash_password($row['password']), $row['user_id']]);
    if ($ok) {
        $converted++;
    } else {
        echo "Could not update user " . $row['user_id'] . "\n";
    }
}

echo "Hashed $converted password(s); $skipped already hashed or empty.\n";

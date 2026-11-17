<?php
/*
 * Access control.
 *
 *   require_once("../require/auth.php");
 *   require_login(ROLE_ADMIN);     // Admin pages
 *   require_login(ROLE_USER);      // Users pages
 *
 * Must run before any output. Starts the session itself.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!defined('ROLE_ADMIN')) {
    define('ROLE_ADMIN', 1);
    define('ROLE_USER', 2);
}

/** "../" repeated so that it points from the running script to the application root. */
function app_root_prefix()
{
    $root   = realpath(__DIR__ . '/..');
    $script = isset($_SERVER['SCRIPT_FILENAME']) ? realpath($_SERVER['SCRIPT_FILENAME']) : false;
    if ($root === false || $script === false) {
        return '';
    }
    $root   = str_replace('\\', '/', $root);
    $script = str_replace('\\', '/', $script);
    if (strpos($script, $root . '/') !== 0) {
        return '';
    }
    $relative = substr($script, strlen($root) + 1);
    return str_repeat('../', substr_count($relative, '/'));
}

/**
 * Make sure a user is logged in (and, optionally, has the given role).
 * Guests go to the login page, users of the wrong role go to their own home page.
 * Returns the session user row.
 */
function require_login($role = null)
{
    $user = isset($_SESSION['user_info']) ? $_SESSION['user_info'] : null;
    $logged_in = is_array($user) && !empty($user['user_id']);

    if (!$logged_in) {
        header('Location: ' . app_root_prefix() . 'login.php?msg=' . rawurlencode('Please Login First'));
        exit;
    }

    if ($role !== null && (int)$user['role_id'] !== (int)$role) {
        $home = ((int)$user['role_id'] === ROLE_ADMIN) ? 'Admin/index.php' : 'Users/index.php';
        header('Location: ' . app_root_prefix() . $home);
        exit;
    }
    return $user;
}

/** Reload the logged-in user's row into the session (e.g. after a profile edit). The password hash is never kept in the session. */
function refresh_session_user($connection)
{
    if (empty($_SESSION['user_info']['user_id'])) {
        return;
    }
    $result = db_query($connection, "SELECT * FROM user WHERE user_id = ?", "i", [$_SESSION['user_info']['user_id']]);
    if ($result && $result->num_rows > 0) {
        $fresh = mysqli_fetch_assoc($result);
        unset($fresh['password']);
        $_SESSION['user_info'] = $fresh;
    }
}

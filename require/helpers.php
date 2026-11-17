<?php
/*
 * Small shared helpers: output escaping, input access, password hashing,
 * safe image uploads, redirects.
 */

/** HTML-escape a value for output (safe for text nodes and quoted attributes). */
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Encode a value as a JavaScript string literal that is safe inside HTML (onclick="f(<?= js_str($x) ?>)"). */
function js_str($value)
{
    return json_encode((string)$value, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
}

/** Read a scalar request value ($_POST first, then $_GET). Arrays are ignored. */
function input($key, $default = '')
{
    if (isset($_POST[$key]) && !is_array($_POST[$key])) {
        return (string)$_POST[$key];
    }
    if (isset($_GET[$key]) && !is_array($_GET[$key])) {
        return (string)$_GET[$key];
    }
    return $default;
}

/** Read a request value as an integer (0 when missing or not numeric). */
function input_int($key, $default = 0)
{
    $value = input($key, null);
    return ($value !== null && preg_match('/^-?\d+$/', trim($value))) ? (int)$value : $default;
}

/** Redirect and stop. */
function redirect($url)
{
    header('Location: ' . $url);
    exit;
}

/** Redirect to a page with a ?msg=... notice (message is URL-encoded). */
function redirect_msg($page, $message, $extra = '')
{
    $sep = (strpos($page, '?') === false) ? '?' : '&';
    redirect($page . $sep . ($extra !== '' ? $extra . '&' : '') . 'msg=' . rawurlencode($message));
}

/* ------------------------------------------------------------------ */
/* Passwords                                                          */
/* ------------------------------------------------------------------ */

function hash_password($plain)
{
    return password_hash((string)$plain, PASSWORD_DEFAULT);
}

/** True when $stored already is a password_hash() value (false for legacy plain text). */
function password_is_hashed($stored)
{
    $info = password_get_info((string)$stored);
    return $info['algoName'] !== 'unknown';
}

/**
 * Verify a password against the stored value.
 * Hashed values are checked with password_verify(). Legacy plain-text values (from
 * before hashing was introduced) are still accepted once, and $needs_rehash is set
 * so the caller can replace them with a real hash.
 */
function check_password($plain, $stored, &$needs_rehash = false)
{
    $needs_rehash = false;
    $plain  = (string)$plain;
    $stored = (string)$stored;

    if (password_is_hashed($stored)) {
        if (!password_verify($plain, $stored)) {
            return false;
        }
        $needs_rehash = password_needs_rehash($stored, PASSWORD_DEFAULT);
        return true;
    }

    if ($stored !== '' && hash_equals($stored, $plain)) {
        $needs_rehash = true;
        return true;
    }
    return false;
}

/* ------------------------------------------------------------------ */
/* Uploads                                                            */
/* ------------------------------------------------------------------ */

/**
 * Validate an uploaded image and move it into $dir under a random server-chosen name.
 *
 * - the type is detected from the file CONTENT (not the browser supplied MIME type / name)
 * - only JPEG and PNG are accepted
 * - the extension is derived from the detected type, never from the client file name
 *
 * Returns the stored file name, or false (and sets $error) on failure.
 * Call this BEFORE writing the row to the database.
 */
function save_uploaded_image($file, $dir, &$error = null, $max_bytes = 5242880)
{
    $error = null;
    if (!is_array($file) || !isset($file['error']) || is_array($file['error'])) {
        $error = 'Invalid image upload';
        return false;
    }
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        $error = 'Image is required';
        return false;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'Image upload failed';
        return false;
    }
    if ($file['size'] > $max_bytes) {
        $error = 'Image is too large (maximum ' . round($max_bytes / 1048576) . ' MB)';
        return false;
    }
    if (!is_uploaded_file($file['tmp_name'])) {
        $error = 'Invalid image upload';
        return false;
    }

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
    $mime = false;
    if (class_exists('finfo')) {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
    }
    $size_info = @getimagesize($file['tmp_name']);
    if ($mime === false && $size_info !== false) {
        $mime = $size_info['mime'];
    }
    if ($size_info === false || !isset($allowed[$mime])) {
        $error = 'Wrong image type. Allowed types are: jpeg png jpg';
        return false;
    }

    if (!is_dir($dir) && !@mkdir($dir, 0755, true)) {
        $error = 'Image folder could not be created';
        return false;
    }

    $name = time() . bin2hex(random_bytes(6)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], rtrim($dir, '/\\') . DIRECTORY_SEPARATOR . $name)) {
        $error = 'Image could not be saved';
        return false;
    }
    return $name;
}

/** True when a file was actually chosen in an <input type="file">. */
function upload_present($file)
{
    return is_array($file) && isset($file['error']) && !is_array($file['error']) && $file['error'] !== UPLOAD_ERR_NO_FILE;
}

/* ------------------------------------------------------------------ */
/* Theme settings (stored serialized in setting.setting_value)         */
/* ------------------------------------------------------------------ */

/**
 * Reduce a theme array to known-safe values. Anything else becomes the default, so a
 * stored/posted theme can never inject CSS or HTML.
 */
function sanitize_theme($theme)
{
    $theme = is_array($theme) ? $theme : [];
    $pick = function ($key, $allowed, $default) use ($theme) {
        $value = isset($theme[$key]) && is_string($theme[$key]) ? $theme[$key] : '';
        return in_array($value, $allowed, true) ? $value : $default;
    };
    $color = function ($key, $default) use ($theme) {
        $value = isset($theme[$key]) && is_string($theme[$key]) ? $theme[$key] : '';
        return preg_match('/^#[0-9a-fA-F]{6}$/', $value) ? $value : $default;
    };
    return [
        'title_color'      => $color('title_color', '#000000'),
        'background_color' => $color('background_color', '#ffffff'),
        'title_weight'     => $pick('title_weight', ['light', 'normal', 'bold', 'bolder'], 'normal'),
        'title_size'       => $pick('title_size', ['x-small', 'small', 'smaller', 'medium', 'large', 'larger', 'x-large'], 'medium'),
        'font_style'       => $pick('font_style', ['normal', 'italic', 'oblique'], 'normal'),
        'font_family'      => $pick('font_family', ['Arial', 'Arial Black', 'Georgia', 'cursive', 'fantasy', 'serif', 'Impact', 'Lucida Console'], 'Arial'),
    ];
}

/**
 * Compact JSON for storing a theme. setting.setting_value is only varchar(100), which the old
 * PHP-serialize() format (~200 characters) did not fit into when MySQL runs in strict mode.
 */
function theme_encode($theme)
{
    $t = sanitize_theme($theme);
    return json_encode([
        'c'  => $t['title_color'],
        'b'  => $t['background_color'],
        'w'  => $t['title_weight'],
        's'  => $t['title_size'],
        'f'  => $t['font_style'],
        'ff' => $t['font_family'],
    ]);
}

/**
 * Read a stored theme and return sanitized values. Understands the compact JSON format and
 * the legacy serialize() format (read with allowed_classes=false, so no objects are created).
 */
function load_theme($stored)
{
    $stored = (string)$stored;
    $data = json_decode($stored, true);
    if (is_array($data) && isset($data['c'])) {
        return sanitize_theme([
            'title_color'      => isset($data['c'])  ? $data['c']  : '',
            'background_color' => isset($data['b'])  ? $data['b']  : '',
            'title_weight'     => isset($data['w'])  ? $data['w']  : '',
            'title_size'       => isset($data['s'])  ? $data['s']  : '',
            'font_style'       => isset($data['f'])  ? $data['f']  : '',
            'font_family'      => isset($data['ff']) ? $data['ff'] : '',
        ]);
    }
    return sanitize_theme(@unserialize($stored, ['allowed_classes' => false]));
}

/** Theme values from a submitted form (validated against the same whitelists). */
function theme_from_request()
{
    return sanitize_theme([
        'title_color'      => input('title_color'),
        'background_color' => input('background_color'),
        'title_weight'     => input('title_weight'),
        'title_size'       => input('title_size'),
        'font_style'       => input('font_style'),
        'font_family'      => input('font_family'),
    ]);
}

/** Escaped ?msg=... notice as a Bootstrap alert (empty string when there is no message). */
function flash_msg()
{
    $message = trim(input('msg'));
    return $message === '' ? '' : '<div class="alert alert-info text-center fw-bold">' . e($message) . '</div>';
}

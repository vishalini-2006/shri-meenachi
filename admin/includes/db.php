<?php
/**
 * ============================================================
 *  Shri Kamachi Catering & Call Taxi - Admin Panel
 *  Database Connection (PDO)
 *  Update the credentials below to match your server.
 * ============================================================
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'shrikamachi_db');
define('DB_USER', 'shrikamachi_user');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

/**
 * PHP 5 compatibility polyfills (safe to define on PHP 5.3+).
 */
if (!function_exists('hash_equals')) {
    function hash_equals($knownString, $userString)
    {
        if (!is_string($knownString) || !is_string($userString)) {
            return false;
        }
        $len = strlen($knownString);
        if ($len !== strlen($userString)) {
            return false;
        }
        $diff = 0;
        for ($i = 0; $i < $len; $i++) {
            $diff |= ord($knownString[$i]) ^ ord($userString[$i]);
        }
        return $diff === 0;
    }
}

if (!function_exists('random_bytes')) {
    function random_bytes($length)
    {
        $length = (int)$length;
        if ($length < 1) {
            return '';
        }
        if (function_exists('openssl_random_pseudo_bytes')) {
            $bytes = openssl_random_pseudo_bytes($length, $strong);
            if ($strong && strlen($bytes) === $length) {
                return $bytes;
            }
        }
        $bytes = '';
        for ($i = 0; $i < $length; $i++) {
            $bytes .= chr(mt_rand(0, 255));
        }
        return $bytes;
    }
}

try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    http_response_code(500);
    die(
        '<div style="font-family:Segoe UI,sans-serif;background:#F8FAFC;display:flex;align-items:center;justify-content:center;height:100vh;margin:0">'
        . '<div style="background:#fff;padding:40px;border-radius:16px;box-shadow:0 10px 30px rgba(0,0,0,.08);max-width:420px;text-align:center">'
        . '<div style="font-size:42px">🔌</div>'
        . '<h2 style="color:#0F172A;margin:12px 0 6px">Database Connection Failed</h2>'
        . '<p style="color:#64748B;font-size:14px">Please check the credentials in <code>admin/includes/db.php</code> and make sure the database <code>' . htmlspecialchars(DB_NAME) . '</code> was imported from <code>database.sql</code>.</p>'
        . '<p style="color:#B91C1C;font-size:12px;word-break:break-word">' . htmlspecialchars($e->getMessage()) . '</p>'
        . '</div></div>'
    );
}

/**
 * Small helper for safe values inside SQL strings (used only in a few
 * non-query places). Everything user-driven uses prepared statements.
 */
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/**
 * Fetch a single setting value from the settings table.
 * Settings are cached per-request to avoid repeated queries.
 */
function get_setting($key, $fallback = '')
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        try {
            $rows = $GLOBALS['pdo']->query('SELECT setting_key, setting_value FROM settings')->fetchAll();
            foreach ($rows as $row) {
                $cache[$row['setting_key']] = $row['setting_value'];
            }
        } catch (Exception $e) {
            // Settings table missing? Return fallbacks.
        }
    }
    return isset($cache[$key]) && $cache[$key] !== '' ? $cache[$key] : $fallback;
}

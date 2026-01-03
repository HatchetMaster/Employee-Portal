<?php
// 1) Configure session before starting it
session_set_cookie_params(array(
    'secure' => true,
    'httponly' => true,
    'samesite' => 'Lax'
));
error_reporting(E_ALL);
ini_set('session.use_only_cookies', '1');

// 2) Start the session
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// 3) Enforce HTTPS and HSTS (skip for CLI)
if (php_sapi_name() !== 'cli') {
    if (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === 'off') {
        header(
            'Location: https://'
            . $_SERVER['HTTP_HOST']
            . $_SERVER['REQUEST_URI'],
            true,
            301
        );
        exit;
    }
    header(
        'Strict-Transport-Security: max-age=15768000; '
        . 'includeSubDomains; preload'
    );
}

// 4) Error and exception handling
set_error_handler(function ($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});
set_exception_handler(function ($e) {
    error_log(
        sprintf(
            "[%s] %s in %s on line %d\n",
            date('c'),
            $e->getMessage(),
            $e->getFile(),
            $e->getLine()
        ),
        3,
        __DIR__ . '/logs/app-errors.log'
    );
    http_response_code(500);
    echo '<p class="error-message">'
        . 'Sorry, an unexpected error occurred.'
        . '</p>';
    exit;
});

// 4) Database configuration constants (one source of truth)
define('DB_HOST', '127.0.0.1');
define('DB_PORT', 3306);       
define('DB_USER', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'EmployeePortal');

// 5) Autoload core classes
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/UserRepository.php';

// 6) Encryption and hashing helpers
define('DATA_ENC_KEY', hex2bin(
    '00112233445566778899aabbccddeeff' .
    '00112233445566778899aabbccddeeff'
));
define('DATA_ENC_CIPHER', 'AES-256-CBC');
if (!function_exists('encryptField')) {
    function encryptField($plaintext)
    {
        $ivLen = openssl_cipher_iv_length(DATA_ENC_CIPHER);
        $iv = random_bytes($ivLen);
        $ct = openssl_encrypt(
            $plaintext,
            DATA_ENC_CIPHER,
            DATA_ENC_KEY,
            OPENSSL_RAW_DATA,
            $iv
        );
        return base64_encode($iv . $ct);
    }
    function decryptField($b64)
    {
        $raw = base64_decode($b64, true);
        if ($raw === false) {
            throw new RuntimeException('Invalid base64 string');
        }
        $ivLen = openssl_cipher_iv_length(DATA_ENC_CIPHER);
        if (strlen($raw) < $ivLen) {
            throw new RuntimeException('Decryption error: IV too short');
        }
        $iv = substr($raw, 0, $ivLen);
        $ciphertext = substr($raw, $ivLen);
        $plaintext = openssl_decrypt(
            $ciphertext,
            DATA_ENC_CIPHER,
            DATA_ENC_KEY,
            OPENSSL_RAW_DATA,
            $iv
        );
        if ($plaintext === false) {
            throw new RuntimeException('Decryption failed');
        }
        return $plaintext;
    }
}

if (!defined('DATA_HASH_KEY')) {
    define(
        'DATA_HASH_KEY',
        hex2bin(
            getenv('DATA_HASH_KEY_HEX')
            ?: '00112233445566778899aabbccddeeff00112233445566778899aabbccddeeff'
        )
    );
}
if (!function_exists('hashEmail')) {
    /**
     * Compute HMAC-SHA256 of normalized email
     */
    function hashEmail($email)
    {
        return hash_hmac('sha256', strtolower(trim($email)), DATA_HASH_KEY);
    }
}

// 7) Load handlers
require_once __DIR__ . '/RegistrationHandler.php';
require_once __DIR__ . '/LoginHandler.php';
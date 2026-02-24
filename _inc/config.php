<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| PRODUCTION SECURITY SETTINGS
|--------------------------------------------------------------------------
*/

ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

/*
|--------------------------------------------------------------------------
| SESSION HARDENING
|--------------------------------------------------------------------------
*/

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_secure', isset($_SERVER['HTTPS']) ? '1' : '0');
    ini_set('session.cookie_samesite', 'Strict');
    session_start();
}
/*
|--------------------------------------------------------------------------
| CSRF TOKEN
|--------------------------------------------------------------------------
*/

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

/**
 * Overí CSRF token a v prípade chyby zastaví skript.
 */
function validate_csrf(): void {
    // Ak ide o POST požiadavku, musíme overiť token
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf'] ?? '';
        
        if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
            http_response_code(403);
            
            // Zistíme, či ide o AJAX (JSON) alebo klasický formulár
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
                strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                echo json_encode(['error' => 'CSRF token invalid']);
            } else {
                die("Chyba: Neplatný CSRF token.");
            }
            exit;
        }
    }
}


libxml_use_internal_errors(true);


/*
|--------------------------------------------------------------------------
| SECURITY HEADERS
|--------------------------------------------------------------------------
*/

header("X-Frame-Options: SAMEORIGIN");
header("X-Content-Type-Options: nosniff");


$site_url = $_ENV['APP_URL'] ?? 'http://localhost:8080';
/**
 * REQUIRE CLASS
 */
require "Employee.php";
require "Employees.php";


$employees = new Employees();

/**
 * LOAD XML
 */

$xml = new DomDocument("1.0", "UTF-8");
$xml->load(__DIR__ . "/employees.xml");

$rootTag = $xml->getElementsByTagName("employees")->item(0);




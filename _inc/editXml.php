<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/session_check.php';

header('Content-Type: application/json');

// 1️ CSRF ochrana
validate_csrf();

// 2️ Validácia vstupov
$id         = trim($_POST['id'] ?? '');
$first_name = trim($_POST['first'] ?? '');
$last_name  = trim($_POST['last'] ?? '');
$gender     = trim($_POST['gender'] ?? '');
$age        = filter_input(INPUT_POST, 'date', FILTER_VALIDATE_INT);
$email      = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

if (!$id || !$first_name || !$last_name || !$email || !$age) {
    http_response_code(400);
    echo json_encode(['error' => 'Neplatné dáta']);
    exit;
}


// 3️ Overenie existencie
$xpath   = new DOMXPath($xml);
$safeId = "'" . str_replace("'", "concat(\"'\", \"'\", \"'\")", $id) . "'";
$query   = "/employees/employee[id=$safeId]";


$nodes = $xpath->query($query);
$employeeNode = $nodes->item(0); // Zoberieme prvý nájdený výsledok

if (!$employeeNode || !($employeeNode instanceof DOMElement)) {
    http_response_code(404);
    echo json_encode(['error' => 'Zamestnanec s ID ' . $id . ' neexistuje']);
    exit;
}

// 4️ Bezpečné prepísanie dát
$employeeNode->getElementsByTagName("first_name")->item(0)->nodeValue = $first_name;
$employeeNode->getElementsByTagName("last_name")->item(0)->nodeValue  = $last_name;
$employeeNode->getElementsByTagName("email")->item(0)->nodeValue      = $email;
$employeeNode->getElementsByTagName("gender")->item(0)->nodeValue     = $gender;
$employeeNode->getElementsByTagName("age")->item(0)->nodeValue        = (string)$age;

// 5️ Uloženie
$xml->formatOutput = true;
if (!$xml->save(__DIR__ . '/employees.xml')) {
    http_response_code(500);
    echo json_encode(['error' => 'Nepodarilo sa uložiť XML']);
    exit;
}

// 6 JSON odpoveď pre AJAX
echo json_encode(['success' => true, 'data' => ['id' => $id]]);
exit;
<?php
require_once "config.php";

// 1️ CSRF ochrana
validate_csrf();
header('Content-Type: application/json');

$id = trim($_POST['id'] ?? '');

if (empty($id)) {
    echo json_encode(['success' => false, 'error' => 'No ID provided']);
    exit;
}

$xpath = new DOMXPath($xml);
$safeId = "'" . str_replace("'", "concat(\"'\", \"'\", \"'\")", $id) . "'";
$query = "//employee[id='$safeId']"; 
$entries = $xpath->query($query);

$deleted = false;

if ($entries->length > 0) {
    foreach ($entries as $entry) {
        $entry->parentNode->removeChild($entry);
    }
    $deleted = true;
} else {
    // BACKUP PLÁN: Ak XPath zlyhá, prejdeme to ručne
    $employeesList = $xml->getElementsByTagName('employee');
    foreach ($employeesList as $emp) {
        $idNode = $emp->getElementsByTagName('id')->item(0);
        if ($idNode && trim($idNode->nodeValue) === $id) {
            $emp->parentNode->removeChild($emp);
            $deleted = true;
        }
    }
}

if ($deleted) {
    $xml->formatOutput = true;
    $xml->save(__DIR__ . '/employees.xml');
}

echo json_encode([
    'success' => $deleted
]);
exit;
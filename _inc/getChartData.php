<?php
require_once 'config.php';
require_once 'session_check.php';
header('Content-Type: application/json');

$content = file_get_contents(__DIR__ . '/employees.xml');
if (!$content) {
    echo json_encode(['male' => [], 'female' => []]);
    exit;
}
$xml = simplexml_load_string($content);

$ageGroups = [
    '18-25' => ['Male' => 0, 'Female' => 0],
    '26-35' => ['Male' => 0, 'Female' => 0],
    '36-50' => ['Male' => 0, 'Female' => 0],
    '51+'   => ['Male' => 0, 'Female' => 0],
];

foreach ($xml as $item) {
    $age = (int) $item->age;
    $genderMap = ['male' => 'Male', 'female' => 'Female'];
    $g = $genderMap[strtolower((string)$item->gender)] ?? null;
    if (!$g) continue;

    $group = match(true) {
        $age >= 18 && $age <= 25 => '18-25',
        $age >= 26 && $age <= 35 => '26-35',
        $age >= 36 && $age <= 50 => '36-50',
        $age >= 51               => '51+',
        default                  => null
    };

    if ($group) $ageGroups[$group][$g]++;
}

$male = $female = [];
foreach ($ageGroups as $label => $counts) {
    $male[]   = ['label' => $label, 'y' => $counts['Male']];
    $female[] = ['label' => $label, 'y' => $counts['Female']];
}

echo json_encode(['male' => $male, 'female' => $female]);
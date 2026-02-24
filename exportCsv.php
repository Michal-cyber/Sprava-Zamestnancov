<?php
require_once "_inc/config.php";
require_once "_inc/session_check.php";

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=zamestnanci.csv');

// Otvoríme "stream" pre zápis do výstupu
$output = fopen('php://output', 'w');

// Pridáme BOM pre Excel, aby správne čítal slovenčinu (UTF-8)
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Hlavička tabuľky
fputcsv($output, ['ID', 'Meno', 'Priezvisko', 'Email', 'Pohlavie', 'Vek'], ';');

// Dáta z XML
foreach ($employees->getEmployyes() as $item) {
    fputcsv($output, [
        $item->getId(),
        $item->getFirst_name(),
        $item->getLast_name(),
        $item->getEmail(),
        $item->getGender(),
        $item->getAge()
    ], ';');
}

fclose($output);
exit;
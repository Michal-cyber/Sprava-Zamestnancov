<?php
// Vypočítaj štatistiky z XML
$ageGroups = [
    '18-25' => ['Male' => 0, 'Female' => 0],
    '26-35' => ['Male' => 0, 'Female' => 0],
    '36-50' => ['Male' => 0, 'Female' => 0],
    '51+'   => ['Male' => 0, 'Female' => 0],
];

foreach ($employees->getEmployyes() as $item) {
    $age    = (int) $item->getAge();
    $gender = $item->getGender();

// Normalizuj gender
$genderMap = ['male' => 'Male', 'female' => 'Female'];
$g = $genderMap[strtolower($gender)] ?? null;
if (!$g) continue;

if      ($age >= 18 && $age <= 25) $ageGroups['18-25'][$g]++;
elseif  ($age >= 26 && $age <= 35) $ageGroups['26-35'][$g]++;
elseif  ($age >= 36 && $age <= 50) $ageGroups['36-50'][$g]++;
elseif  ($age >= 51)               $ageGroups['51+'][$g]++;
}

// Priprav dáta pre JS
$maleData   = [];
$femaleData = [];
foreach ($ageGroups as $label => $counts) {
    $maleData[]   = ['label' => $label, 'y' => $counts['Male']];
    $femaleData[] = ['label' => $label, 'y' => $counts['Female']];
}
?>

<section class="wrapper">
    <div id="chartContainer" style="height:370px; width:100%;"></div>
</section>

<script>
window._chartData = {
    male:   <?= json_encode($maleData) ?>,
    female: <?= json_encode($femaleData) ?>
};
</script>
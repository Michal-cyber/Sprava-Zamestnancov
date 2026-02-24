<?php  include "_inc/config.php";

$content = file_get_contents(__DIR__ . '/../_inc/employees.xml');
$xml = simplexml_load_string($content) or die("can't load xml");

foreach($xml as $item) {
  $employees->addEmployee(new Employee(
      (string)$item->id,
      (string)$item->first_name, 
      (string)$item->last_name, 
      (string)$item->gender, 
      (int)$item->age, 
      (string)$item->email, 
      (int)$item->avatar
  ));
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= $_SESSION['csrf'] ?>">
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    <title>Employees</title>
</head>
<body>
<button id="theme-toggle" onclick="toggleTheme()">
  <span class="icon">☀️</span> Light mode
</button>
  


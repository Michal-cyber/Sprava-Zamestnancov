<?php 
require_once "config.php";
require_once 'session_check.php';

validate_csrf();

// generujeme unikatne ID
$id = time() . bin2hex(random_bytes(2)); 

// Sanitize všetky vstupy
$first_name = htmlspecialchars(strip_tags($_POST['c_first_name']));
$last_name  = htmlspecialchars(strip_tags($_POST['c_last_name']));
$gender     = htmlspecialchars(strip_tags($_POST['b_gender']));
$age        = filter_var($_POST['d_date'], FILTER_VALIDATE_INT);
$email      = filter_var($_POST['b_email'], FILTER_VALIDATE_EMAIL);

// Validácia
if (!$email) die("Neplatný email");
if (!$age || $age < 18 || $age > 64) die("Neplatný vek");



// create new employee
// ADD XML TAGS
$newEmployee = new Employee($id,$first_name, $last_name, $gender, $age, $email);
$parent = $xml->createElement("employee");

$parent->appendChild($xml->createElement("id", (string)$id)); 
$parent->appendChild($xml->createElement("first_name", $newEmployee->getFirst_name()));
$parent->appendChild($xml->createElement("last_name",  $newEmployee->getLast_name()));
$parent->appendChild($xml->createElement("email",      $newEmployee->getEmail()));
$parent->appendChild($xml->createElement("gender",     $newEmployee->getGender()));
$parent->appendChild($xml->createElement("age",        (string)$newEmployee->getAge()));

//append data
$rootTag->appendChild($parent);
$xml->formatOutput = true;

$xml->save(__DIR__ . '/employees.xml');
header('Location:'.$site_url);
exit;

    
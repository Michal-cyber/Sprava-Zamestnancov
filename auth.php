<?php
session_start();

// Načítaj .env súbor
function loadEnv(string $path): void {
    if (!file_exists($path)) return;
    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (str_starts_with(trim($line), '#')) continue;
        [$key, $value] = explode('=', $line, 2);
        $_ENV[trim($key)] = trim($value);
    }
}

loadEnv(__DIR__ . '/.env');

$adminUser = $_ENV['ADMIN_USER']     ?? 'admin';
$adminPass = $_ENV['ADMIN_PASSWORD'] ?? 'admin123';

// BRUTE FORCE OCHRANA
if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
    $_SESSION['last_attempt']   = time();
}

if (time() - $_SESSION['last_attempt'] > 900) {
    $_SESSION['login_attempts'] = 0;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($_SESSION['login_attempts'] >= 5) {
        $remaining = 900 - (time() - $_SESSION['last_attempt']);
        $error = "Príliš veľa pokusov. Skúste znova o " . ceil($remaining / 60) . " minút.";
    }
    elseif (empty($username)) {
        $error = "Zadajte používateľské meno.";
    }
    elseif (empty($password)) {
        $error = "Zadajte heslo.";
    }
    elseif ($username === $adminUser && $password === $adminPass) {
        session_regenerate_id(true);
        $_SESSION['logged_in']      = true;
        $_SESSION['username']       = $username;
        $_SESSION['login_attempts'] = 0;
        header('Location: index.php');
        exit;
    }
    else {
        $_SESSION['login_attempts']++;
        $_SESSION['last_attempt'] = time();
        $error = "Nesprávne meno alebo heslo. Pokus " . $_SESSION['login_attempts'] . "/5.";
    }
}

include 'login.php';
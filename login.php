<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/login.css">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <title>Login - Employee Manager</title>
    <script>
        // Aplikuj tému pred načítaním stránky (zabraňuje bliknutiu)
        if (localStorage.getItem('theme') === 'light') {
            document.documentElement.classList.add('light-mode');
        }
    </script>
</head>
<body>

<button id="theme-toggle" onclick="toggleTheme()">
    <span class="icon">☀️</span> Light mode
</button>

<div class="login-wrapper">
    <div class="login-card">

        <div class="login-logo">
            <span>👥</span>
        </div>
        <h1>Employee Manager</h1>
        <p class="login-subtitle">Prihláste sa pre pokračovanie</p>

        <?php if (!empty($error)) : ?>
            <div class="alert-error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form action="auth.php" method="POST" id="loginForm" novalidate>

            <div class="form-group">
                <label for="username">Používateľské meno</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="admin"
                    value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                    autocomplete="username"
                >
                <span class="field-error" id="err-username"></span>
            </div>

            <div class="form-group">
                <label for="password">Heslo</label>
                <div class="password-wrap">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="••••••••"
                        autocomplete="current-password"
                    >
                    <button type="button" class="toggle-pw" onclick="togglePassword()" title="Zobraziť heslo">👁</button>
                </div>
                <span class="field-error" id="err-password"></span>
            </div>

            <button type="submit" class="btn-login" id="loginBtn">
                Prihlásiť sa
            </button>

        </form>
    </div>
</div>

<script src="assets/js/login.js"></script>
</body>
</html>
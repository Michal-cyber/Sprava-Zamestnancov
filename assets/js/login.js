(function () {
    if (localStorage.getItem('theme') === 'light') {
        document.body.classList.add('light-mode');
        const btn = document.getElementById('theme-toggle');
        if (btn) btn.innerHTML = '<span class="icon">🌙</span> Dark mode';
    }
})();

function toggleTheme() {
    const isLight = document.body.classList.toggle('light-mode');
    localStorage.setItem('theme', isLight ? 'light' : 'dark');
    const btn = document.getElementById('theme-toggle');
    if (btn) btn.innerHTML = isLight
        ? '<span class="icon">🌙</span> Dark mode'
        : '<span class="icon">☀️</span> Light mode';
}

function togglePassword() {
    const pw = document.getElementById('password');
    pw.type = pw.type === 'password' ? 'text' : 'password';
}

// Validácia pri submite
document.getElementById('loginForm').addEventListener('submit', function (e) {
    let valid = true;

    const username = document.getElementById('username');
    const password = document.getElementById('password');
    const errUser  = document.getElementById('err-username');
    const errPass  = document.getElementById('err-password');

    // Reset
    clearError(username, errUser);
    clearError(password, errPass);

    // Validuj username
    if (!username.value.trim()) {
        showError(username, errUser, 'Zadajte používateľské meno');
        valid = false;
    }

    // Validuj password
    if (!password.value) {
        showError(password, errPass, 'Zadajte heslo');
        valid = false;
    } else if (password.value.length < 4) {
        showError(password, errPass, 'Heslo musí mať aspoň 4 znaky');
        valid = false;
    }

    if (!valid) {
        e.preventDefault();
        return;
    }

    // Loading stav
    const btn = document.getElementById('loginBtn');
    btn.textContent = '⏳ Prihlasujem...';
    btn.disabled = true;
});

document.getElementById('username').addEventListener('input', function () {
    const err = document.getElementById('err-username');
    if (this.value.trim()) {
        clearError(this, err);
    }
});

document.getElementById('password').addEventListener('input', function () {
    const err = document.getElementById('err-password');
    if (this.value.length >= 4) {
        clearError(this, err);
    }
});

function showError(input, errEl, message) {
    input.classList.add('input-error');
    errEl.textContent = message;
    errEl.style.display = 'block';
    input.classList.add('shake');
    setTimeout(() => input.classList.remove('shake'), 400);
}

function clearError(input, errEl) {
    input.classList.remove('input-error');
    errEl.textContent = '';
    errEl.style.display = 'none';
}
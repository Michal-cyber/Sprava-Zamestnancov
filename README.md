# Employee Manager – PHP & XML

A simple employee management web application built with PHP and XML as file-based storage.
This is **Version 1** of the project. Version 2 with MySQL database coming soon.

---

## Features

- Add / Edit / Delete employees
- Inline editing – edit directly in the card without page reload (AJAX)
- Search employees by name in real time
- Dark / Light mode toggle with localStorage persistence
- Login page with session protection and brute-force prevention
- Statistics chart – employees by age group and gender (CanvasJS)
- Responsive design – mobile, tablet and desktop

## Security Features

- **CSRF Protection:** All POST requests are validated with unique tokens to prevent cross-site request forgery.
- **XPath Injection Prevention:** User inputs are sanitized and escaped to prevent malicious XML queries.
- **Session Hardening:** Using `httpOnly`, `secure`, and `SameSite` flags for session cookies.
- **XSS Protection:** Input sanitization using `htmlspecialchars` and `strip_tags` before data persistence.
---

## Tech Stack

| Frontend         | Backend        | Storage |
|------------------|----------------|---------|
| HTML, CSS, SCSS  | PHP 8.2+       | XML     |
| JavaScript (ES6) | OOP (classes)  | –       |
| jQuery           | Sessions       | –       |
| CanvasJS         | –              | –       |

---

## Requirements

- Docker Desktop, XAMPP or WAMP
- PHP 8.0+

---

## Quick Start

### Docker

```bash
https://github.com/Michal-cyber/Sprava-Zamestnancov.git
cd Sprava-Zamestnancov
cp .env.example .env
docker-compose up -d --build
```

Open in browser: `http://localhost:8080`

Stop: `docker-compose down`

### XAMPP / WAMP

Move the project folder to:
- XAMPP: `C:/xampp/htdocs/`
- WAMP: `C:/wamp64/www/`

Copy `.env.example` to `.env`, then open:
`http://localhost/Sprava-Zamestnancov/`

---

## Login

```
Username: admin
Password: admin123
```

---

## Environment Variables

| Variable         | Default                | Description     |
|------------------|------------------------|-----------------|
| `APP_URL`        | http://localhost:8080/ | Application URL |
| `APP_PORT`       | 8080                   | Docker port     |
| `ADMIN_USER`     | admin                  | Admin username  |
| `ADMIN_PASSWORD` | admin123               | Admin password  |

Never commit your `.env` file to Git – it is already in `.gitignore`.

---

## Project Structure

```
/
├── index.php               # Main page – employee list + chart
├── auth.php                # Login handler + .env loader
├── login.php               # Login page
├── logout.php              # Logout
├── Dockerfile              # PHP 8.2 + Apache
├── docker-compose.yml      # Docker setup
├── .env.example            # Environment template
├── .gitignore
├── install.sh              # Auto install script (Mac/Linux)
├── install.bat             # Auto install script (Windows)
│
├── _inc/
│   ├── config.php          # Config, session, security headers
│   ├── addXml.php          # Add employee
│   ├── editXml.php         # Edit employee
│   ├── removeXml.php       # Remove employee
│   ├── getChartData.php    # Chart data endpoint
│   ├── session_check.php   # Auth guard
│   ├── Employee.php        # Employee class
│   ├── Employees.php       # Employees collection class
│   └── employees.xml       # Data storage
│
├── partials/
│   ├── header.php
│   ├── footer.php
│   ├── addForm.php
│   └── chart.php
│
└── assets/
    ├── css/
    │   ├── style.css
    │   └── login.css
    └── js/
        ├── app.js
        └── login.js
```


**Michal**
[GitHub](https://github.com/Michal-cyber) · [LinkedIn](https://www.linkedin.com/in/michal-l%C3%AD%C5%A1ka-b83097164/)

---

*Version 1 of 2 – XML storage*

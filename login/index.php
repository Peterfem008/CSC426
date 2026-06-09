<?php
session_start();

$feedback = '';
$username = '';
$validLogin = false;

$validUsers = [
    'user1' => 'Password123',
    'admin' => 'Admin@2026'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $action = $_POST['action'] ?? 'login';

    if ($action === 'reset') {
        $username = '';
        $feedback = 'Form cleared. Enter your credentials.';
    } elseif ($username === '' || $password === '') {
        $feedback = 'Please enter both username and password.';
    } elseif (!preg_match('/^[A-Za-z0-9_@.-]{3,30}$/', $username)) {
        $feedback = 'Username must be 3-30 characters and use letters, numbers, or @._- symbols.';
    } elseif (!preg_match('/^.{6,50}$/', $password)) {
        $feedback = 'Password must be at least 6 characters long.';
    } else {
        if (isset($validUsers[$username]) && $validUsers[$username] === $password) {
            $_SESSION['username'] = $username;
            $validLogin = true;
            $feedback = "Welcome back, {$username}! You have successfully logged in.";
        } else {
            $feedback = 'Invalid username or password. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Authentication</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #ccc;
            color: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            background: rgba(15, 23, 42, 0.95);
            border: 1px solid rgba(148, 163, 184, 0.18);
            border-radius: 24px;
            padding: 32px 28px;
            box-shadow: 0 20px 60px rgba(15, 23, 42, 0.45);
        }
        .login-card h1 {
            margin: 0 0 12px;
            font-size: 1.9rem;
            letter-spacing: 0.02em;
            text-align: center;
        }
        .login-card p.description {
            margin: 0 0 24px;
            color: #94a3b8;
            text-align: center;
        }
        .field-group {
            margin-bottom: 18px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.95rem;
            color: #cbd5e1;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 14px 16px;
            border-radius: 14px;
            border: 1px solid rgba(148, 163, 184, 0.18);
            background: #0f172a;
            color: #e2e8f0;
            font-size: 1rem;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #38bdf8;
            box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.12);
        }
        .message {
            padding: 14px 16px;
            border-radius: 14px;
            margin-bottom: 18px;
            font-size: 0.95rem;
        }
        .message.success {
            background: rgba(34, 197, 94, 0.16);
            color: #86efac;
            border: 1px solid rgba(34, 197, 94, 0.35);
        }
        .message.error {
            background: rgba(248, 113, 113, 0.16);
            color: #fecaca;
            border: 1px solid rgba(248, 113, 113, 0.35);
        }
        .button-row {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin-top: 6px;
        }
        button {
            width: 100%;
            padding: 14px 18px;
            border-radius: 14px;
            border: none;
            font-size: 1rem;
            cursor: pointer;
            transition: transform 0.16s ease, background-color 0.16s ease;
        }
        button:hover {
            transform: translateY(-1px);
        }
        button:active {
            transform: translateY(1px);
        }
        .login-btn {
            background: #38bdf8;
            color: #0f172a;
        }
        .reset-btn {
            background: #334155;
            color: #e2e8f0;
        }
        .info-note {
            margin-top: 22px;
            text-align: left;
            color: #94a3b8;
            font-size: 0.9rem;
        }
        @media (max-width: 480px) {
            .login-card {
                padding: 24px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h1>Login</h1>
        <p class="description">Enter your credentials to sign in securely.</p>

        <?php if ($feedback): ?>
            <div class="message <?= $validLogin ? 'success' : 'error' ?>">
                <?= htmlspecialchars($feedback) ?>
            </div>
        <?php endif; ?>

        <form id="loginForm" method="post" novalidate>
            <div class="field-group">
                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    value="<?= htmlspecialchars($username) ?>"
                    placeholder="Enter username"
                    autocomplete="username"
                    required
                >
            </div>

            <div class="field-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <div class="button-row">
                <button type="submit" name="action" value="login" class="login-btn">Log In</button>
                <button type="button" id="resetButton" class="reset-btn">Reset</button>
            </div>
        </form>

        <p class="info-note">Valid users: <strong>user1 - Password123</strong> or <strong>admin - Admin@2026</strong></p>
    </div>

    <script>
        const form = document.getElementById('loginForm');
        const usernameInput = document.getElementById('username');
        const passwordInput = document.getElementById('password');
        const resetButton = document.getElementById('resetButton');

        form.addEventListener('submit', function (event) {
            const username = usernameInput.value.trim();
            const password = passwordInput.value.trim();
            let errorMessage = '';

            if (!username || !password) {
                errorMessage = 'Please enter both username and password.';
            } else if (!/^[A-Za-z0-9_@.-]{3,30}$/.test(username)) {
                errorMessage = 'Username must be 3-30 characters and may contain letters, numbers, @ . _ -.';
            } else if (password.length < 6) {
                errorMessage = 'Password must be at least 6 characters long.';
            }

            if (errorMessage) {
                event.preventDefault();
                showMessage(errorMessage, false);
            }
        });

        resetButton.addEventListener('click', function () {
            usernameInput.value = '';
            passwordInput.value = '';
            showMessage('Form reset. Enter your credentials.', true);
        });

        function showMessage(message, success) {
            let existingMessage = document.querySelector('.message');
            if (!existingMessage) {
                existingMessage = document.createElement('div');
                existingMessage.className = 'message';
                form.parentNode.insertBefore(existingMessage, form);
            }
            existingMessage.textContent = message;
            existingMessage.className = 'message ' + (success ? 'success' : 'error');
        }
    </script>
</body>
</html>

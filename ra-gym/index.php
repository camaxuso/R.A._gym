<?php
session_start();
require 'includes/api_client.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['usuario'] ?? '';
    $password = $_POST['password'] ?? '';

    $res = apiRequest('/auth/login', 'POST', [
        'email' => $email,
        'password' => $password
    ]);

    if ($res['status'] === 200 && isset($res['data']['data']['token'])) {
        $_SESSION['token'] = $res['data']['data']['token'];
        $_SESSION['empleado'] = $email;

        //  Consultar el rol REAL desde la API (no confiar en el JWT)
        $me = apiRequest('/users/me', 'GET', [], $_SESSION['token']);
        if ($me['status'] === 200 && isset($me['data']['data'])) {
            $_SESSION['role']    = $me['data']['data']['role_gym'] ?? 'client';
            $_SESSION['user_id'] = $me['data']['data']['id_user'] ?? null;
            if (!empty($me['data']['data']['name'])) {
                $_SESSION['empleado'] = trim(
                    ($me['data']['data']['name'] ?? '') . ' ' .
                    ($me['data']['data']['LastnameP'] ?? '')
                );
            }
        } else {
            // Fallback: leer del JWT (compatibilidad)
            $tokenParts = explode('.', $_SESSION['token']);
            $payload = json_decode(base64_decode($tokenParts[1] ?? ''), true);
            $_SESSION['role'] = $payload['role'] ?? 'employee';
        }

        header('Location: dashboard.php');
        exit;
    } else {
        $error = $res['data']['error'] ?? 'Credenciales incorrectas';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - R.A. GYM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f3f4f6; color: #111827; min-height: 100vh; display: flex; justify-content: center; align-items: center; }
        .login-card {
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        .login-card img { width: 160px; margin-bottom: 20px; }
        .login-card h2 { margin-bottom: 20px; }
        .login-card input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 1rem;
        }
        .login-card button {
            width: 100%;
            padding: 12px;
            background: #22c55e;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
            transition: background 0.2s;
        }
        .login-card button:hover { background: #16a34a; }
        .error-msg {
            background: #fee2e2;
            color: #b91c1c;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 0.9rem;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-card">
            <img src="assets/img/logo.png" alt="Logo R.A. GYM">
            <h2>Iniciar Sesión</h2>

            <?php if ($error): ?>
                <div class="error-msg"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST">
                <input type="email" name="usuario" placeholder="Correo electrónico" required>
                <input type="password" name="password" placeholder="Contraseña" required>
                <button type="submit">Ingresar</button>
            </form>
        </div>
    </div>
</body>
</html>
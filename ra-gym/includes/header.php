<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>

<?php
// Refrescar el rol desde la API cada 5 minutos (para detectar cambios de rol)
if (isset($_SESSION['token'])) {
    $now = time();
    $lastCheck = $_SESSION['role_checked_at'] ?? 0;
    if ($now - $lastCheck > 300) { // 5 minutos
        require_once __DIR__ . '/api_client.php';
        $me = apiRequest('/users/me', 'GET', [], $_SESSION['token']);
        if (($me['status'] ?? 0) === 200 && isset($me['data']['data'])) {
            $_SESSION['role']    = $me['data']['data']['role_gym'] ?? $_SESSION['role'] ?? 'client';
            $_SESSION['user_id'] = $me['data']['data']['id_user'] ?? $_SESSION['user_id'] ?? null;
        } elseif (($me['status'] ?? 0) === 401) {
            // Token inválido o revocado: forzar logout
            session_destroy();
            header('Location: index.php');
            exit;
        }
        $_SESSION['role_checked_at'] = $now;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>R.A. GYM - Sistema</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <div class="bg-watermark"></div>

    <header class="topbar">
        <button id="btn-toggle-menu" class="menu-btn">☰ Menú</button>
        <div class="user-badge">
            <a href="perfil_empleado.php">👤 <?php echo htmlspecialchars($_SESSION['empleado'] ?? 'Admin R.A.'); ?></a>
        </div>
    </header>

    <aside id="sidebar" class="sidebar">
        <div class="sidebar-header">
            <img src="assets/img/logo.png" alt="R.A. GYM" class="sidebar-logo">
            <button id="btn-close-menu" class="close-btn">✕</button>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php"> Dashboard</a>
            <a href="checkin.php"> Control de Entrada</a>
            
                        <?php if (isset($_SESSION['role']) && ($_SESSION['role'] === 'employee' || $_SESSION['role'] === 'admin')): ?>
                <a href="clientes.php"> Clientes</a>
                <a href="maquinas.php"> Máquinas</a>
            <?php endif; ?>

            <!-- Solo el ADMINISTRADOR ve incidentes y empleados -->
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <a href="incidentes.php"> Incidentes</a>
                <a href="empleados.php"> Empleados</a>
            <?php endif; ?>
            
            <a href="logout.php"> Cerrar Sesión</a>
        </nav>
    </aside>

    <main class="main-content">
<?php
session_start();
require 'includes/api_client.php';

if (!isset($_SESSION['token'])) { header('Location: index.php'); exit; }

// ====== TRAER DATOS REALES DE LA API ======

// 1. Usuarios (Clientes y Empleados)
$resUsers = apiRequest('/users', 'GET', [], $_SESSION['token']);
$usuarios = $resUsers['data']['data'] ?? [];
$totalClientes = 0;
$totalEmpleados = 0;

foreach ($usuarios as $u) {
    if (($u['role_gym'] ?? '') === 'client') {
        $totalClientes++;
    } elseif (in_array(($u['role_gym'] ?? ''), ['employee', 'admin'], true)) {
        $totalEmpleados++;
    }
}

// 2. Máquinas (Fallas y en reparación)
$resMaquinas = apiRequest('/equipment', 'GET', [], $_SESSION['token']);
$maquinas = $resMaquinas['data']['data'] ?? [];
$maquinasFallas = 0;

foreach ($maquinas as $m) {
    $estado = $m['current_state'] ?? '';
    if ($estado === 'broken' || $estado === 'in repair') {
        $maquinasFallas++;
    }
}

// 3. Reportes de Conducta (Incidentes)
$resReports = apiRequest('/reports', 'GET', [], $_SESSION['token']);
$reportes = $resReports['data']['data'] ?? [];
$totalReportes = count($reportes);

// ====== CARGAR LA VISTA ======
include 'includes/header.php'; 
?>

<h1>Información Rápida</h1>
<p style="color: #6b7280; margin-bottom: 20px;">Resumen general del gimnasio en tiempo real</p>

<!-- TARJETAS DE ESTADÍSTICAS -->
<div class="dashboard-grid">
    
    <!-- Clientes -->
    <a href="clientes.php" class="card success" style="text-decoration: none; color: inherit;">
        <h3>Clientes Totales</h3>
        <div class="stat" style="color: #16a34a;"><?php echo $totalClientes; ?></div>
        <p style="font-size: 0.85rem; color: #6b7280; margin-top: 5px;">Ver directorio de clientes</p>
    </a>

    <!-- Empleados -->
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <a href="empleados.php" class="card" style="text-decoration: none; color: inherit; border-left-color: #3b82f6;">
            <h3>Empleados (Staff)</h3>
            <div class="stat" style="color: #3b82f6;"><?php echo $totalEmpleados; ?></div>
            <p style="font-size: 0.85rem; color: #6b7280; margin-top: 5px;">Gestionar personal</p>
        </a>
    <?php else: ?>
        <div class="card" style="border-left-color: #3b82f6;">
            <h3>Empleados (Staff)</h3>
            <div class="stat" style="color: #3b82f6;"><?php echo $totalEmpleados; ?></div>
        </div>
    <?php endif; ?>

    <!-- Máquinas Fallando -->
    <a href="maquinas.php" class="card alert" style="text-decoration: none; color: inherit;">
        <h3>Máquinas con Fallas</h3>
        <div class="stat" style="color: #dc2626;"><?php echo $maquinasFallas; ?></div>
        <p style="font-size: 0.85rem; color: #6b7280; margin-top: 5px;">Requieren reparación</p>
    </a>

    <!-- Reportes / Incidentes -->
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <a href="incidentes.php" class="card" style="text-decoration: none; color: inherit; border-left-color: #f59e0b;">
            <h3>Reportes de Conducta</h3>
            <div class="stat" style="color: #f59e0b;"><?php echo $totalReportes; ?></div>
            <p style="font-size: 0.85rem; color: #6b7280; margin-top: 5px;">Sanciones registradas</p>
        </a>
    <?php else: ?>
        <div class="card" style="border-left-color: #f59e0b;">
            <h3>Reportes de Conducta</h3>
            <div class="stat" style="color: #f59e0b;"><?php echo $totalReportes; ?></div>
        </div>
    <?php endif; ?>

</div>

<!-- ACCESOS DIRECTOS -->
<h2 style="margin-top: 40px;">Accesos Directos</h2>
<div class="dashboard-grid">
    <a href="checkin.php" class="card" style="text-decoration: none; color: inherit;">
        <h3> Control de Entrada</h3>
        <p>Validar acceso de clientes por ID</p>
    </a>
    <a href="clientes.php" class="card" style="text-decoration: none; color: inherit;">
        <h3> Clientes</h3>
        <p>Ver y editar clientes registrados</p>
    </a>
    <a href="maquinas.php" class="card" style="text-decoration: none; color: inherit;">
        <h3> Estado de Máquinas</h3>
        <p>Revisar equipos y reportar fallas</p>
    </a>
    
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
    <a href="empleados.php" class="card" style="text-decoration: none; color: inherit;">
        <h3> Empleados</h3>
        <p>Gestionar personal del gimnasio</p>
    </a>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
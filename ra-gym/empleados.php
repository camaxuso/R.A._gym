<?php
session_start();
require 'includes/api_client.php';

// 1. Validar sesión y rol
if (!isset($_SESSION['token'])) { header('Location: index.php'); exit; }
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("<div style='text-align:center; margin-top:50px; font-family:sans-serif;'><h2>⛔ Acceso denegado</h2><p>Solo los administradores pueden gestionar empleados.</p><a href='dashboard.php'>Volver al inicio</a></div>");
}

// 2. Pedir todos los usuarios a la API
$res = apiRequest('/users', 'GET', [], $_SESSION['token']);
$todos_los_usuarios = $res['data']['data'] ?? [];

// 3. Filtrar solo a los empleados (y admins, para que te veas a ti mismo)
$empleados = array_filter($todos_los_usuarios, function($u) {
    return ($u['role_gym'] === 'employee' || $u['role_gym'] === 'admin');
});

include 'includes/header.php';
?>

<h1>Gestión de Empleados</h1>
<p class="subtitle">Directorio del personal del gimnasio (<?php echo count($empleados); ?> registrados)</p>

<div class="toolbar">
    <input type="text" id="buscar-tabla" data-tabla="tabla-empleados" placeholder="🔍 Buscar empleado por nombre...">
    <a href="registro_empleado.php" class="btn-save" style="text-decoration:none; padding: 10px 15px;"> Registrar Nuevo Empleado</a>
</div>

<div class="panel table-wrap">
    <table class="data-table" id="tabla-empleados">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre Completo</th>
                <th>Email</th>
                <th>Sucursal</th>
                <th>Rol</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($empleados)): ?>
            <tr><td colspan="6" class="empty">No hay empleados registrados en la base de datos.</td></tr>
        <?php else: ?>
            <?php foreach ($empleados as $u):
                // Unimos el nombre para mostrarlo bonito
                $nombreCompleto = trim(($u['name'] ?? '') . ' ' . ($u['LastnameP'] ?? '') . ' ' . ($u['LastnameM'] ?? ''));
                // Color del badge según el rol
                $badgeColor = ($u['role_gym'] === 'admin') ? 'bad' : 'warn';
            ?>
                <tr>
                    <td><?php echo $u['id_user']; ?></td>
                    <td><?php echo htmlspecialchars($nombreCompleto); ?></td>
                    <td><?php echo htmlspecialchars($u['email']); ?></td>
                    <td><?php echo htmlspecialchars($u['location'] ?? 'N/A'); ?></td>
                    <td><span class="badge <?php echo $badgeColor; ?>"><?php echo strtoupper($u['role_gym']); ?></span></td>
                    <td>
                        <a href="editar_empleado.php?id=<?php echo $u['id_user']; ?>" class="btn-save" style="text-decoration:none; padding: 5px 10px; font-size: 0.9rem;"> Editar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
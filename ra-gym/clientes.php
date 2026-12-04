<?php
session_start();
require 'includes/api_client.php';
if (!isset($_SESSION['token'])) { header('Location: index.php'); exit; }

// Solo empleados y admins pueden ver a los clientes
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'employee' && $_SESSION['role'] !== 'admin')) {
    die("<h2 style='text-align:center; margin-top:50px;'>⛔ Acceso denegado.</h2>");
}

// Pedimos todos los usuarios a la API
$res = apiRequest('/users', 'GET', [], $_SESSION['token']);
$todos_los_usuarios = $res['data']['data'] ?? [];

// Filtramos solo los clientes
$clientes = array_filter($todos_los_usuarios, fn($u) => ($u['role_gym'] ?? '') === 'client');

include 'includes/header.php';
?>

<h1>Directorio de Clientes</h1>
<p class="subtitle">Gestión de clientes registrados en el gimnasio</p>

<div class="toolbar">
    <input type="text" id="buscar-tabla" data-tabla="tabla-clientes" placeholder="🔍 Buscar cliente por nombre...">
    <!-- Botón para ir al formulario de registro -->
    <a href="registro_cliente.php" class="btn-save" style="text-decoration:none; padding: 10px 15px;"> Registrar Nuevo Cliente</a>
</div>

<div class="panel table-wrap">
    <table class="data-table" id="tabla-clientes">
        <thead>
            <tr><th>ID</th><th>Nombre Completo</th><th>Email</th><th>Teléfono</th><th>Acciones</th></tr>
        </thead>
        <tbody>
        <?php if (empty($clientes)): ?>
            <tr><td colspan="5" class="empty">No hay clientes registrados.</td></tr>
        <?php else: ?>
            <?php foreach ($clientes as $u):
                $nombreCompleto = trim(($u['name'] ?? '') . ' ' . ($u['LastnameP'] ?? '') . ' ' . ($u['LastnameM'] ?? ''));
            ?>
                <tr>
                    <td><?php echo $u['id_user']; ?></td>
                    <td><?php echo htmlspecialchars($nombreCompleto); ?></td>
                    <td><?php echo htmlspecialchars($u['email']); ?></td>
                    <td><?php echo htmlspecialchars($u['phonenum'] ?? 'N/A'); ?></td>
                    <td>
                        <a href="editar_usuario.php?id=<?php echo $u['id_user']; ?>" class="btn-save" style="text-decoration:none; padding: 5px 10px; font-size: 0.9rem;"> Editar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
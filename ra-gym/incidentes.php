<?php
session_start();
require 'includes/api_client.php';

// 1. Bloqueo total: SOLO ADMIN
if (!isset($_SESSION['token']) || $_SESSION['role'] !== 'admin') {
    die("<div style='text-align:center; margin-top:50px; font-family:sans-serif;'><h2>⛔ Acceso denegado</h2><p>Solo los administradores pueden resolver incidentes.</p><a href='dashboard.php'>Volver al inicio</a></div>");
}

$okMsg = $_GET['ok'] ?? '';
$errMsg = $_GET['error'] ?? '';

$resReports = apiRequest('/reports', 'GET', [], $_SESSION['token']);
$reportes = $resReports['data']['data'] ?? [];

$resUsers = apiRequest('/users', 'GET', [], $_SESSION['token']);
$usuarios = $resUsers['data']['data'] ?? [];

$mapaUsuarios = [];
foreach ($usuarios as $u) {
    $mapaUsuarios[$u['id_user']] = trim(($u['name'] ?? '') . ' ' . ($u['LastnameP'] ?? '') . ' ' . ($u['LastnameM'] ?? ''));
}

include 'includes/header.php';
?>

<h1>Resolución de Incidentes</h1>
<p class="subtitle">Revisa, edita o elimina los reportes enviados por el personal</p>

<?php if ($okMsg): ?><div class="flash ok">✅ <?php echo htmlspecialchars($okMsg); ?></div><?php endif; ?>
<?php if ($errMsg): ?><div class="flash bad">❌ <?php echo htmlspecialchars($errMsg); ?></div><?php endif; ?>

<div class="panel table-wrap">
    <table class="data-table" id="tabla-incidentes">
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente Infractor</th>
                <th>Motivo</th>
                <th>Sentencia</th>
                <th>Fecha</th>
                <th>Duración</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($reportes)): ?>
            <tr><td colspan="7" class="empty">No hay reportes en el sistema.</td></tr>
        <?php else: ?>
            <?php foreach ($reportes as $r): 
                $nombreCliente = $mapaUsuarios[$r['id_user']] ?? 'Usuario #' . $r['id_user'];
                $badgeColor = $r['sentence'] === 'Banned' ? 'bad' : 'warn';
            ?>
                <tr>
                    <td><?php echo $r['id_report']; ?></td>
                    <td><?php echo htmlspecialchars($nombreCliente); ?></td>
                    <td><?php echo htmlspecialchars($r['reason']); ?></td>
                    <td><span class="badge <?php echo $badgeColor; ?>"><?php echo strtoupper($r['sentence']); ?></span></td>
                    <td><?php echo htmlspecialchars($r['time']); ?></td>
                    <td><?php echo htmlspecialchars($r['timeSanctioned'] ?? 'Indefinido'); ?></td>
                    <td>
                        <a href="editar_incidente.php?id=<?php echo $r['id_report']; ?>" class="btn-save" style="text-decoration:none; padding: 5px 10px; font-size: 0.9rem;"> Resolver / Editar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
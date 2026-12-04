<?php
session_start();
require 'includes/api_client.php';

if (!isset($_SESSION['token']) || $_SESSION['role'] !== 'admin') { header('Location: index.php'); exit; }

$error = '';
$exito = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = [
        'id_user' => (int) $_POST['id_user'],
        'reason' => trim($_POST['reason']),
        'sentence' => $_POST['sentence'],
        'time' => date('Y-m-d H:i:s'), // El backend exige el datetime actual
        'timeSanctioned' => trim($_POST['timeSanctioned'] ?? '') // Ej. "1 mes", "Permanente"
    ];

    $res = apiRequest('/reports', 'POST', $datos, $_SESSION['token']);

    if ($res['status'] === 201) {
        header('Location: incidentes.php?ok=' . urlencode('Reporte creado correctamente.'));
        exit;
    } else {
        $error = $res['data']['error'] ?? 'Error al crear el reporte.';
    }
}

// Obtener solo los clientes (para no reportar a empleados)
$resUsers = apiRequest('/users', 'GET', [], $_SESSION['token']);
$todos = $resUsers['data']['data'] ?? [];
$clientes = array_filter($todos, fn($u) => ($u['role_gym'] ?? '') === 'client');

include 'includes/header.php';
?>

<h1>Nuevo Reporte de Conducta</h1>
<p class="subtitle">Registrar una sanción o bloqueo para un cliente</p>

<?php if ($error): ?><div class="flash bad">❌ <?php echo htmlspecialchars($error); ?></div><?php endif; ?>

<div class="panel" style="max-width: 500px;">
    <form method="POST" class="stack-form">
        
        <label>Cliente Infractor</label>
        <select name="id_user" required>
            <option value="">-- Selecciona un cliente --</option>
            <?php foreach ($clientes as $c): 
                $nombre = trim(($c['name'] ?? '') . ' ' . ($c['LastnameP'] ?? '') . ' ' . ($c['LastnameM'] ?? ''));
            ?>
                <option value="<?php echo $c['id_user']; ?>">
                    #<?php echo $c['id_user']; ?> - <?php echo htmlspecialchars($nombre); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Motivo del Reporte</label>
        <textarea name="reason" rows="3" required placeholder="Ej. Agredió verbalmente al personal..."></textarea>

        <label>Sentencia</label>
        <select name="sentence" required>
            <option value="Sanction">Sanción (Temporal)</option>
            <option value="Banned">Baneado (Bloqueo total)</option>
        </select>

        <label>Duración de la Sanción (Texto)</label>
        <input type="text" name="timeSanctioned" placeholder="Ej. 15 días, 1 mes, Permanente" required>
        
        <div style="margin-top: 20px; display: flex; gap: 10px;">
            <button type="submit" class="btn-save"> Guardar Reporte</button>
            <a href="incidentes.php" class="btn-cancel" style="text-decoration:none; padding: 10px 18px; border-radius: 6px;"> Cancelar</a>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
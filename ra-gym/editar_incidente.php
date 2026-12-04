<?php
session_start();
require 'includes/api_client.php';

if (!isset($_SESSION['token']) || $_SESSION['role'] !== 'admin') { header('Location: index.php'); exit; }

$id = $_GET['id'] ?? '';
$error = '';
$exito = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion']) && $_POST['accion'] === 'borrar') {
        $res = apiRequest("/reports/$id", 'DELETE', [], $_SESSION['token']);
        if ($res['status'] === 200) { header('Location: incidentes.php?ok=' . urlencode('Reporte eliminado.')); exit; }
        else { $error = $res['data']['error'] ?? 'Error al borrar'; }
    } else {
        // La API exige que si actualizamos, enviemos los campos requeridos
        $datos = [
            'id_user' => (int) $_POST['id_user'],
            'reason' => trim($_POST['reason']),
            'sentence' => $_POST['sentence'],
            'time' => $_POST['time'], // Mantenemos la fecha original o la editamos
            'timeSanctioned' => trim($_POST['timeSanctioned'] ?? '')
        ];

        $res = apiRequest("/reports/$id", 'PUT', $datos, $_SESSION['token']);
        
        if (($res['status'] ?? 0) === 200) {
            header('Location: incidentes.php?ok=' . urlencode('Reporte actualizado.'));
            exit;
        } else {
            $error = $res['data']['error'] ?? 'Error al actualizar el reporte.';
        }
    }
}

// Obtener el reporte
$resRep = apiRequest("/reports/$id", 'GET', [], $_SESSION['token']);
$reporte = $resRep['data']['data'] ?? null;
if (!$reporte) { die("Reporte no encontrado."); }

// Obtener clientes
$resUsers = apiRequest('/users', 'GET', [], $_SESSION['token']);
$todos = $resUsers['data']['data'] ?? [];
$clientes = array_filter($todos, fn($u) => ($u['role_gym'] ?? '') === 'client');

include 'includes/header.php';
?>

<h1>Editar Reporte #<?php echo $id; ?></h1>

<?php if ($error): ?><div class="flash bad">❌ <?php echo htmlspecialchars($error); ?></div><?php endif; ?>

<div class="panel" style="max-width: 500px;">
    <form method="POST" class="stack-form">
        
        <label>Cliente Infractor</label>
        <select name="id_user" required>
            <?php foreach ($clientes as $c): 
                $nombre = trim(($c['name'] ?? '') . ' ' . ($c['LastnameP'] ?? '') . ' ' . ($c['LastnameM'] ?? ''));
                $sel = ($reporte['id_user'] == $c['id_user']) ? 'selected' : '';
            ?>
                <option value="<?php echo $c['id_user']; ?>" <?php echo $sel; ?>>
                    #<?php echo $c['id_user']; ?> - <?php echo htmlspecialchars($nombre); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Motivo del Reporte</label>
        <textarea name="reason" rows="3" required><?php echo htmlspecialchars($reporte['reason']); ?></textarea>

        <label>Sentencia</label>
        <select name="sentence" required>
            <option value="Sanction" <?php echo $reporte['sentence'] === 'Sanction' ? 'selected' : ''; ?>>Sanción (Temporal)</option>
            <option value="Banned" <?php echo $reporte['sentence'] === 'Banned' ? 'selected' : ''; ?>>Baneado (Bloqueo total)</option>
        </select>

        <label>Duración de la Sanción</label>
        <input type="text" name="timeSanctioned" value="<?php echo htmlspecialchars($reporte['timeSanctioned'] ?? ''); ?>" required>
        
        <!-- Campo oculto con la fecha original para no perderla en el PUT -->
        <input type="hidden" name="time" value="<?php echo htmlspecialchars($reporte['time']); ?>">
        
        <div style="margin-top: 20px; display: flex; gap: 10px;">
            <button type="submit" class="btn-save"> Guardar Cambios</button>
            <a href="incidentes.php" class="btn-cancel" style="text-decoration:none; padding: 10px 18px; border-radius: 6px;"> Cancelar</a>
        </div>
    </form>
    
    <hr style="margin: 30px 0; border: 0; border-top: 1px solid #e5e7eb;">
    
    <form method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este reporte?');">
        <input type="hidden" name="accion" value="borrar">
        <button type="submit" style="background: #ef4444; color: white; border: none; padding: 10px 18px; border-radius: 6px; cursor: pointer; font-weight: bold; width: 100%;">🗑️ Eliminar Reporte</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
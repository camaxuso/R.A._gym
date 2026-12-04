<?php
session_start();
require 'includes/api_client.php';
if (!isset($_SESSION['token'])) { header('Location: index.php'); exit; }

$id = $_GET['id'] ?? '';
$error = '';
$exito = '';

// 1. Obtener datos actuales de la máquina
$res = apiRequest('/equipment', 'GET', [], $_SESSION['token']);
$maquinas = $res['data']['data'] ?? [];
$maquina = null;
foreach ($maquinas as $m) {
    if ((string)$m['id_equipment'] === (string)$id) { $maquina = $m; break; }
}
if (!$maquina) { die("Máquina no encontrada."); }

// 2. Verificar si tiene una reparación activa
$resAsig = apiRequest('/repair-assignments', 'GET', [], $_SESSION['token']);
$asignaciones = $resAsig['data']['data'] ?? [];
$reparacionActiva = null;
foreach ($asignaciones as $a) {
    if ((string)$a['id_equipment'] === (string)$id && empty($a['date_end'])) {
        $reparacionActiva = $a;
        break;
    }
}

// 3. Procesar el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion']) && $_POST['accion'] === 'borrar') {
        $resDel = apiRequest("/equipment/$id", 'DELETE', [], $_SESSION['token']);
        if ($resDel['status'] === 200) { header('Location: maquinas.php'); exit; }
        else { $error = "Error al eliminar la máquina."; }
    } else {
        // Actualizamos la sucursal
        apiRequest("/equipment/$id", 'PUT', ['location' => $_POST['location']], $_SESSION['token']);

        // Si NO hay reparación activa, permitimos cambiar el estado
        if (!$reparacionActiva && isset($_POST['state'])) {
            $datosEstado = [
                'state' => $_POST['state'],
                'reason' => ($_POST['state'] === 'broken') ? ($_POST['reason'] ?? '') : null,
                'state_date' => date('Y-m-d H:i:s')
            ];
            $resEstado = apiRequest('/equipment-states', 'POST', $datosEstado, $_SESSION['token']);
            
            if ($resEstado['status'] === 201) {
                $nuevoEstadoId = $resEstado['data']['ID'];
                apiRequest("/equipment/$id", 'PUT', ['id_Equipmentstate' => $nuevoEstadoId], $_SESSION['token']);
            }
        }
        
        $exito = "Máquina actualizada correctamente.";
        
        // Recargar datos de la máquina para que se reflejen los cambios en el HTML
        $res = apiRequest('/equipment', 'GET', [], $_SESSION['token']);
        $maquinas = $res['data']['data'] ?? [];
        foreach ($maquinas as $m) {
            if ((string)$m['id_equipment'] === (string)$id) { $maquina = $m; break; }
        }
    }
}

include 'includes/header.php';
?>

<h1>Editar Máquina #<?php echo $id; ?></h1>
<p class="subtitle"><?php echo htmlspecialchars($maquina['model_name'] ?? 'Máquina'); ?></p>

<?php if ($exito): ?><div class="flash ok">✅ <?php echo htmlspecialchars($exito); ?></div><?php endif; ?>
<?php if ($error): ?><div class="flash bad">❌ <?php echo htmlspecialchars($error); ?></div><?php endif; ?>

<!-- 🚨 BLOQUE DE REPARACIÓN ACTIVA -->
<?php if ($reparacionActiva): ?>
    <div class="panel" style="max-width: 500px; background: #e0f2fe; border-left: 4px solid #0284c7;">
        <h3 style="color: #0369a1; margin-bottom: 10px;"> Reparación en Curso</h3>
        <p>Esta máquina tiene una reparación asignada a: <strong><?php echo htmlspecialchars($reparacionActiva['technician_name'] ?? 'Usuario #' . $reparacionActiva['id_user']); ?></strong></p>
        <p style="font-size: 0.9rem; color: #475569; margin-top: 5px;"><?php echo htmlspecialchars($reparacionActiva['description']); ?></p>
        <p style="font-size: 0.8rem; color: #64748b; margin-top: 10px;">Inicio: <?php echo htmlspecialchars($reparacionActiva['date_start']); ?></p>
        
        <form method="POST" action="marcar_reparada.php" style="margin-top: 15px;" onsubmit="return confirm('¿Marcar como reparada?');">
            <input type="hidden" name="id_repair_assignment" value="<?php echo (int)$reparacionActiva['id_repair_assignment']; ?>">
            <input type="hidden" name="id_equipment" value="<?php echo (int)$maquina['id_equipment']; ?>">
            <button type="submit" class="btn-save" style="width: 100%; background: var(--success);">✅ Marcar como Reparada</button>
        </form>
    </div>
<?php endif; ?>

<div class="panel" style="max-width: 500px;">
    <form method="POST" class="stack-form">
        
        <label>Sucursal</label>
        <select name="location" required>
            <option value="Otay" <?php echo $maquina['location'] === 'Otay' ? 'selected' : ''; ?>>OTAY</option>
            <option value="Fundadores" <?php echo $maquina['location'] === 'Fundadores' ? 'selected' : ''; ?>>FUNDADORES</option>
            <option value="Playas" <?php echo $maquina['location'] === 'Playas' ? 'selected' : ''; ?>>PLAYAS</option>
        </select>

        <label>Estado de la Máquina</label>
        <?php if ($reparacionActiva): ?>
            <!-- Si hay reparación, bloqueamos el select -->
            <select disabled style="background: #e5e7eb; cursor: not-allowed;">
                <option><?php echo htmlspecialchars($maquina['current_state']); ?> (Bloqueado por reparación)</option>
            </select>
            <small style="color: #b45309; display: block; margin-top: 5px;">⚠️ Debes marcar la reparación como terminada para poder cambiar el estado.</small>
        <?php else: ?>
            <select name="state" id="state_select" required onchange="toggleRazon()">
                <option value="in use" <?php echo $maquina['current_state'] === 'in use' ? 'selected' : ''; ?>>En uso (Operativa)</option>
                <option value="in repair" <?php echo $maquina['current_state'] === 'in repair' ? 'selected' : ''; ?>>En reparación</option>
                <option value="broken" <?php echo $maquina['current_state'] === 'broken' ? 'selected' : ''; ?>>Rota (Fuera de servicio)</option>
            </select>
        <?php endif; ?>

        <div id="razon_container" style="<?php echo ($maquina['current_state'] === 'broken') ? 'display: block;' : 'display: none;'; ?>">
            <label>Razón de la falla</label>
            <input type="text" name="reason" value="<?php echo htmlspecialchars($maquina['reason'] ?? ''); ?>" placeholder="Ej. Motor quemado, cable roto...">
        </div>
        
        <div style="margin-top: 20px; display: flex; gap: 10px;">
            <button type="submit" class="btn-save"> Guardar Cambios</button>
            <a href="maquinas.php" class="btn-cancel" style="text-decoration:none; padding: 10px 18px; border-radius: 6px;"> Cancelar</a>
        </div>
    </form>
    
    <hr style="margin: 30px 0; border: 0; border-top: 1px solid #e5e7eb;">
    
    <form method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar esta máquina?');">
        <input type="hidden" name="accion" value="borrar">
        <button type="submit" style="background: #ef4444; color: white; border: none; padding: 10px 18px; border-radius: 6px; cursor: pointer; font-weight: bold; width: 100%;"> Eliminar Máquina</button>
    </form>
</div>

<script>
    function toggleRazon() {
        const select = document.getElementById('state_select');
        if (!select) return;
        const estado = select.value;
        const container = document.getElementById('razon_container');
        
        if (estado === 'broken') {
            container.style.display = 'block';
        } else {
            container.style.display = 'none';
            document.querySelector('input[name="reason"]').value = '';
        }
    }
</script>

<?php include 'includes/footer.php'; ?>
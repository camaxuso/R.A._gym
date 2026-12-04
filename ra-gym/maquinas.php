<?php
session_start();
require 'includes/api_client.php';

// 1. Validar sesión
if (!isset($_SESSION['token'])) { header('Location: index.php'); exit; }

// 2. Pedimos las máquinas a la API
$res = apiRequest('/equipment', 'GET', [], $_SESSION['token']);
$maquinas = $res['data']['data'] ?? [];

// Validación de seguridad por si la API falla
if (!is_array($maquinas)) {
    $maquinas = [];
}

$fallas = count(array_filter($maquinas, fn($m) => ($m['current_state'] ?? '') !== 'in use'));

// 3. Pedimos los empleados (para el modal)
$resEmpleados = apiRequest('/users', 'GET', [], $_SESSION['token']);
$todos = $resEmpleados['data']['data'] ?? [];
if (!is_array($todos)) { $todos = []; }
$empleados = array_values(array_filter($todos, fn($u) => in_array($u['role_gym'] ?? '', ['employee', 'admin'], true)));

// 4. Pedimos las asignaciones de reparación
$resAsignaciones = apiRequest('/repair-assignments', 'GET', [], $_SESSION['token']);
$asignaciones = $resAsignaciones['data']['data'] ?? [];
if (!is_array($asignaciones)) { $asignaciones = []; }

// Indexamos las asignaciones que NO han terminado
$asignacionPorEquipo = [];
foreach ($asignaciones as $a) {
    if (empty($a['date_end'])) {
        $asignacionPorEquipo[$a['id_equipment']] = $a;
    }
}

// Mensajes de feedback
$okMsg    = $_GET['ok']    ?? '';
$errMsg   = $_GET['error'] ?? '';

include 'includes/header.php';
?>

<h1>Estado de Máquinas</h1>
<p class="subtitle"><?php echo count($maquinas); ?> equipos registrados · <?php echo $fallas; ?> requieren atención</p>

<!-- 🔍 DEBUG: Si hay un error, lo mostramos en pantalla -->
<?php if (isset($_GET['debug'])): ?>
    <div class="panel" style="background: #fef3c7; border-left: 4px solid #f59e0b; margin-bottom: 20px;">
        <h3 style="margin-bottom: 10px; color: #92400e;">🔍 Diagnóstico de API</h3>
        <p><strong>Status HTTP de /equipment:</strong> <?php echo $res['status'] ?? 'Error de conexión'; ?></p>
        <?php if (empty($maquinas)): ?>
            <p><strong>Respuesta cruda:</strong></p>
            <pre style="background: white; padding: 10px; border-radius: 6px; overflow-x: auto; font-size: 0.8rem;"><?php print_r($res['data'] ?? 'Sin datos'); ?></pre>
        <?php else: ?>
            <p>✅ Se cargaron <?php echo count($maquinas); ?> máquinas correctamente.</p>
            <pre style="background: white; padding: 10px; border-radius: 6px; overflow-x: auto; font-size: 0.8rem; max-height: 200px;"><?php print_r($maquinas[0]); ?></pre>
            <p style="font-size: 0.85rem; margin-top: 10px;">*(Se muestra solo la primera máquina para no saturar)*</p>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php if ($okMsg): ?>
    <div class="flash ok">✅ Operación realizada correctamente.</div>
<?php endif; ?>
<?php if ($errMsg): ?>
    <div class="flash bad">❌ <?php echo htmlspecialchars($errMsg); ?></div>
<?php endif; ?>

<div class="toolbar">
    <a href="registro_maquina.php" class="btn-save" style="text-decoration:none; padding: 10px 15px;"> Registrar Nueva Máquina</a>
    <a href="registro_modelo.php" class="btn-cancel" style="text-decoration:none; padding: 10px 15px; background: #6b7280; color: white; border-radius: 6px;"> Gestionar Modelos</a>
</div>

<div class="dashboard-grid">
<?php if (empty($maquinas)): ?>
    <div class="panel" style="grid-column: 1 / -1;">
        <p class="empty">No hay máquinas registradas o no se pudo conectar con la API.</p>
        <p style="margin-top: 10px;"><a href="maquinas.php?debug=1" style="color: var(--primary); font-weight: bold;">🔍 Ver diagnóstico de API</a></p>
    </div>
<?php else: ?>
    <?php foreach ($maquinas as $m): 
        $estado = $m['current_state'] ?? 'Desconocido';
        $color = 'ok';
        $cardClass = 'success';
        
        if ($estado === 'broken') { $color = 'bad'; $cardClass = 'alert'; }
        elseif ($estado === 'in repair') { $color = 'warn'; $cardClass = ''; }

        $asig = $asignacionPorEquipo[$m['id_equipment']] ?? null;
    ?>
        <div class="card <?php echo $cardClass; ?>">
            <h3><?php echo htmlspecialchars($m['location'] ?? 'N/A'); ?> · #<?php echo $m['id_equipment']; ?></h3>
            <div class="stat" style="font-size: 1.2rem;"><?php echo htmlspecialchars($m['model_name'] ?? 'Sin Modelo'); ?></div>
            
            <p style="margin-top: 10px;">
                <span class="badge <?php echo $color; ?>"><?php echo htmlspecialchars($estado); ?></span>
            </p>

            <?php if ($estado === 'broken' && !empty($m['reason'])): ?>
                <p style="font-size: 0.85rem; color: #b91c1c; margin-top: 8px; background: #fee2e2; padding: 8px; border-radius: 6px; border-left: 3px solid #ef4444;">
                    <strong>Razón:</strong> <?php echo htmlspecialchars($m['reason']); ?>
                </p>
            <?php endif; ?>

            <!-- BLOQUE AZUL: Reparación asignada -->
            <?php if ($asig): ?>
                <div style="margin-top: 10px; background: #e0f2fe; padding: 10px; border-radius: 6px; border-left: 3px solid #0284c7; font-size: 0.9rem;">
                    <strong>🔧 Reparación asignada a:</strong><br>
                    <span><?php echo htmlspecialchars($asig['technician_name'] ?? 'Usuario #' . $asig['id_user']); ?></span>
                    <?php if (!empty($asig['description'])): ?>
                        <div style="font-size: 0.85rem; color: #475569; margin-top: 4px;">
                            <?php echo htmlspecialchars($asig['description']); ?>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($asig['date_start'])): ?>
                        <div style="font-size: 0.8rem; color: #64748b; margin-top: 4px;">
                            Inicio: <?php echo htmlspecialchars($asig['date_start']); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="marcar_reparada.php" style="margin-top: 10px;" onsubmit="return confirm('¿Marcar esta máquina como reparada?');">
                        <input type="hidden" name="id_repair_assignment" value="<?php echo (int)$asig['id_repair_assignment']; ?>">
                        <input type="hidden" name="id_equipment" value="<?php echo (int)$m['id_equipment']; ?>">
                        <button type="submit" style="width: 100%; background: var(--success); color: white; border: none; padding: 8px 14px; border-radius: 6px; font-weight: bold; cursor: pointer;">
                            ✅ Marcar como Reparada
                        </button>
                    </form>
                </div>
            <?php endif; ?>

            <?php if ($estado !== 'in use'): ?>
                <button class="btn-link" onclick="abrirIncidenteCon('<?php echo addslashes($m['model_name'] ?? ''); ?> con falla')">Reportar incidente</button>
            <?php endif; ?>

            <!-- Botón asignar reparación -->
            <?php if ($estado === 'broken' && !$asig): ?>
                <button type="button"
                        class="btn-save"
                        style="margin-top: 12px; width: 100%; background: #dc2626;"
                        onclick="abrirModalReparacion(
                            <?php echo $m['id_equipment']; ?>,
                            '<?php echo addslashes($m['model_name'] ?? ''); ?>'
                        )">
                    🔧 Asignar Reparación
                </button>
            <?php endif; ?>

            <!-- Editar -->
            <div style="margin-top: 15px;">
                <a href="editar_maquina.php?id=<?php echo $m['id_equipment']; ?>" class="btn-save" style="text-decoration:none; padding: 6px 12px; font-size: 0.9rem; display: inline-block;"> Editar</a>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
</div>

<!-- MODAL ASIGNAR REPARACIÓN -->
<div id="modal-reparacion" class="modal-overlay hidden">
    <div class="modal-box">
        <h3>Asignar Reparación</h3>
        <p style="color: #6b7280; font-size: 0.9rem; margin-bottom: 10px;">
            Máquina: <strong id="rep_maquina_nombre"></strong>
        </p>
        <form id="form-reparacion" method="POST" action="asignar_reparacion.php">
            <input type="hidden" name="id_equipment" id="rep_id_equipment">
            
            <label>Empleado asignado</label>
            <select name="id_user" required>
                <option value="">-- Selecciona un empleado --</option>
                <?php foreach ($empleados as $e): 
                    $nombre = trim(($e['name'] ?? '') . ' ' . ($e['LastnameP'] ?? '') . ' ' . ($e['LastnameM'] ?? ''));
                ?>
                    <option value="<?php echo $e['id_user']; ?>">
                        <?php echo htmlspecialchars($nombre); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Descripción del trabajo</label>
            <textarea name="description" rows="3" required placeholder="Ej. Cambiar motor, revisar cableado..."></textarea>

            <label>Fecha de inicio</label>
            <input type="datetime-local" name="date_start" value="<?php echo date('Y-m-d\TH:i'); ?>" required>

            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="cerrarModal('modal-reparacion')">Cancelar</button>
                <button type="submit" class="btn-save">Asignar</button>
            </div>
        </form>
    </div>
</div>

<script>
    function abrirModalReparacion(idEquipment, modelName) {
        const form = document.getElementById('form-reparacion');
        form.reset();
        document.getElementById('rep_id_equipment').value = idEquipment;
        document.getElementById('rep_maquina_nombre').textContent = modelName + ' (#' + idEquipment + ')';
        abrirModal('modal-reparacion');
    }
</script>

<?php include 'includes/footer.php'; ?>
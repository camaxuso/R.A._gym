<?php
session_start();
require 'includes/api_client.php';
if (!isset($_SESSION['token'])) { header('Location: index.php'); exit; }

$error = '';
$exito = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_model = $_POST['id_model'] ?? '';
    $location = $_POST['location'] ?? 'Otay';
    $state = $_POST['state'] ?? 'in use';

    // 1. Crear el estado de la máquina
    $datosEstado = [
        'state' => $state,
        'reason' => ($state === 'broken') ? ($_POST['reason'] ?? '') : null,
        'state_date' => date('Y-m-d H:i:s')
    ];
    $resEstado = apiRequest('/equipment-states', 'POST', $datosEstado, $_SESSION['token']);

    if ($resEstado['status'] === 201) {
        $id_estado = $resEstado['data']['ID'];

        // 2. Crear la máquina
        $datosMaquina = [
            'id_model' => (int)$id_model,
            'id_Equipmentstate' => (int)$id_estado,
            'location' => $location
        ];
        $resMaquina = apiRequest('/equipment', 'POST', $datosMaquina, $_SESSION['token']);

        if ($resMaquina['status'] === 201) {
            $exito = "Máquina registrada correctamente.";
        } else {
            // ✅ Rollback: eliminar el estado huérfano
            apiRequest("/equipment-states/$id_estado", 'DELETE', [], $_SESSION['token']);
            $error = $resMaquina['data']['error'] ?? "Error al guardar la máquina.";
        }
    } else {
        $error = $resEstado['data']['error'] ?? "Error al guardar el estado de la máquina.";
    }
}

$resModelos = apiRequest('/equipment-models', 'GET', [], $_SESSION['token']);
$modelos = $resModelos['data']['data'] ?? [];

include 'includes/header.php';
?>

<h1>Registrar Nueva Máquina</h1>
<p class="subtitle">Añade un equipo al gimnasio</p>

<?php if ($exito): ?><div class="flash ok">✅ <?php echo htmlspecialchars($exito); ?></div><?php endif; ?>
<?php if ($error): ?><div class="flash bad">❌ <?php echo htmlspecialchars($error); ?></div><?php endif; ?>

<div class="panel" style="max-width: 500px;">
    <form method="POST" class="stack-form">
        <label>Modelo de la Máquina</label>
        <select name="id_model" required>
            <option value="">-- Selecciona un modelo --</option>
            <?php foreach ($modelos as $m): ?>
                <option value="<?php echo $m['id_model']; ?>"><?php echo htmlspecialchars($m['name']); ?></option>
            <?php endforeach; ?>
        </select>
        <small style="color: #6b7280; margin-bottom: 10px; display: block;">
            ¿No aparece tu modelo? <a href="registro_modelo.php" style="color: var(--primary); font-weight: bold;">Regístralo aquí</a>.
        </small>

        <label>Sucursal</label>
        <select name="location" required>
            <option value="Otay">OTAY</option>
            <option value="Fundadores">FUNDADORES</option>
            <option value="Playas">PLAYAS</option>
        </select>

        <label>Estado Inicial</label>
        <select name="state" id="state_select" required onchange="toggleRazon()">
            <option value="in use">En uso (Operativa)</option>
            <option value="in repair">En reparación</option>
            <option value="broken">Rota (Fuera de servicio)</option>
        </select>

        <div id="razon_container" style="display: none;">
            <label>Razón de la falla</label>
            <input type="text" name="reason" placeholder="Ej. Motor quemado, cable roto, etc.">
        </div>

        <div style="margin-top: 20px; display: flex; gap: 10px;">
            <button type="submit" class="btn-save"> Guardar Máquina</button>
            <a href="maquinas.php" class="btn-cancel" style="text-decoration:none; padding: 10px 18px; border-radius: 6px;"> Cancelar</a>
        </div>
    </form>
</div>

<script>
    function toggleRazon() {
        const estado = document.getElementById('state_select').value;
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
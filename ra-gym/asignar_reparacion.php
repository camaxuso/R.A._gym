<?php
session_start();
require 'includes/api_client.php';

if (!isset($_SESSION['token'])) { header('Location: index.php'); exit; }
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['employee', 'admin'], true)) {
    header('Location: dashboard.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: maquinas.php'); exit;
}

$id_equipment = (int) ($_POST['id_equipment'] ?? 0);
$id_user      = (int) ($_POST['id_user'] ?? 0);
$description  = trim($_POST['description'] ?? '');
$date_start   = $_POST['date_start'] ?? '';

if ($id_equipment <= 0 || $id_user <= 0) {
    header('Location: maquinas.php?error=' . urlencode('Datos inválidos: falta la máquina o el empleado.'));
    exit;
}

// Normalizar fecha (input datetime-local -> formato MySQL)
$date_start_mysql = str_replace('T', ' ', $date_start);
if (strlen($date_start_mysql) === 16) {
    $date_start_mysql .= ':00';
}

// ===== 1. Crear la asignación de reparación =====
$res = apiRequest('/repair-assignments', 'POST', [
    'id_equipment' => $id_equipment,
    'id_user'      => $id_user,
    'description'  => $description,
    'date_start'   => $date_start_mysql,
], $_SESSION['token']);

if ($res['status'] !== 201) {
    //  DIAGNÓSTICO: Si falla, imprimimos el error de la API en pantalla
    echo "<div style='font-family: sans-serif; padding: 20px; background: #fee2e2; color: #b91c1c; border-radius: 8px; max-width: 600px; margin: 50px auto;'>";
    echo "<h2>❌ Error al crear la asignación</h2>";
    echo "<p><strong>Status HTTP:</strong> " . $res['status'] . "</p>";
    echo "<p><strong>Respuesta de la API:</strong></p>";
    echo "<pre style='background: white; padding: 10px; border-radius: 6px;'>" . print_r($res['data'], true) . "</pre>";
    echo "<p>Revisa que el backend esté encendido y que el Empleado exista en la BD.</p>";
    echo "<a href='maquinas.php'>← Volver a máquinas</a>";
    echo "</div>";
    exit;
}

$id_repair_assignment = $res['data']['ID'];

// ===== 2. Cambiar estado de la máquina a "in repair" =====
$resEstado = apiRequest('/equipment-states', 'POST', [
    'state'      => 'in repair',
    'reason'     => null,
    'state_date' => date('Y-m-d H:i:s'),
], $_SESSION['token']);

if ($resEstado['status'] !== 201) {
    // Rollback: eliminar la asignación recién creada
    apiRequest("/repair-assignments/$id_repair_assignment", 'DELETE', [], $_SESSION['token']);
    
    echo "<div style='font-family: sans-serif; padding: 20px; background: #fee2e2; color: #b91c1c; border-radius: 8px; max-width: 600px; margin: 50px auto;'>";
    echo "<h2>❌ Error al crear el estado 'in repair'</h2>";
    echo "<pre style='background: white; padding: 10px;'>" . print_r($resEstado['data'], true) . "</pre>";
    echo "<a href='maquinas.php'>← Volver</a></div>";
    exit;
}

$nuevoEstadoId = (int) $resEstado['data']['ID'];

// Actualizamos la máquina con el nuevo estado
$resUpdate = apiRequest("/equipment/$id_equipment", 'PUT', [
    'id_Equipmentstate' => $nuevoEstadoId,
], $_SESSION['token']);

if (($resUpdate['status'] ?? 0) !== 200) {
    // Rollback
    apiRequest("/equipment-states/$nuevoEstadoId", 'DELETE', [], $_SESSION['token']);
    apiRequest("/repair-assignments/$id_repair_assignment", 'DELETE', [], $_SESSION['token']);
    
    echo "<div style='font-family: sans-serif; padding: 20px; background: #fee2e2; color: #b91c1c; border-radius: 8px; max-width: 600px; margin: 50px auto;'>";
    echo "<h2>❌ Error al actualizar el estado de la máquina</h2>";
    echo "<pre style='background: white; padding: 10px;'>" . print_r($resUpdate['data'], true) . "</pre>";
    echo "<a href='maquinas.php'>← Volver</a></div>";
    exit;
}

// ✅ Todo OK
header('Location: maquinas.php?ok=reparacion_asignada');
exit;
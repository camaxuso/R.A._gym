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

$id_repair_assignment = (int) ($_POST['id_repair_assignment'] ?? 0);
$id_equipment         = (int) ($_POST['id_equipment'] ?? 0);

if ($id_repair_assignment <= 0 || $id_equipment <= 0) {
    die("Faltan datos (IDs).");
}

// 1. Obtener los datos actuales de la asignación
$resGet = apiRequest("/repair-assignments/$id_repair_assignment", 'GET', [], $_SESSION['token']);
$asig = $resGet['data']['data'] ?? null;

if (!$asig) {
    die("No se encontró la asignación en la base de datos.");
}

// 2. Enviar TODOS los campos obligatorios + la nueva fecha de fin
$datosUpdate = [
    'id_equipment' => (int) $asig['id_equipment'],
    'id_user'      => (int) $asig['id_user'],
    'description'  => $asig['description'],
    'date_start'   => $asig['date_start'],
    'date_end'     => date('Y-m-d H:i:s') // <- Esto marca la reparación como terminada
];

$resAsig = apiRequest("/repair-assignments/$id_repair_assignment", 'PUT', $datosUpdate, $_SESSION['token']);

if (($resAsig['status'] ?? 0) !== 200) {
    $error = $resAsig['data']['error'] ?? 'Error al cerrar la asignación';
    header('Location: maquinas.php?error=' . urlencode($error));
    exit;
}

// 3. Cambiar el estado de la máquina a "in use"
$resEstado = apiRequest('/equipment-states', 'POST', [
    'state'      => 'in use',
    'reason'     => null,
    'state_date' => date('Y-m-d H:i:s'),
], $_SESSION['token']);

if ($resEstado['status'] === 201) {
    $nuevoEstadoId = $resEstado['data']['ID'];
    // Al actualizar la máquina, también enviamos todos sus datos para evitar el mismo error
    $resEq = apiRequest("/equipment/$id_equipment", 'GET', [], $_SESSION['token']);
    $eq = $resEq['data']['data'] ?? null;
    
    if ($eq) {
        // Como el GET /equipment devuelve el modelo y no el id_Equipmentstate, 
        // lo ideal es hacer el update solo con el estado.
        apiRequest("/equipment/$id_equipment", 'PUT', [
            'id_model' => (int) $eq['id_model'] ?? 1, 
            'id_Equipmentstate' => (int) $nuevoEstadoId,
            'location' => $eq['location']
        ], $_SESSION['token']);
    }
}

header('Location: maquinas.php?ok=reparacion_terminada');
exit;
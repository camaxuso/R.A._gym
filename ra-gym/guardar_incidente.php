<?php
session_start();
require 'includes/api_client.php';

header('Content-Type: application/json');

if (!isset($_SESSION['token']) || !in_array($_SESSION['role'], ['employee', 'admin'], true)) {
    echo json_encode(['status' => 'error', 'error' => 'Sesión inválida o sin permisos.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Validar que lleguen los datos mínimos
    if (empty($_POST['id_user']) || empty($_POST['reason']) || empty($_POST['sentence'])) {
        echo json_encode(['status' => 'error', 'error' => 'Faltan datos obligatorios en el formulario.']);
        exit;
    }

    $datos = [
        'id_user' => (int) $_POST['id_user'],
        'reason' => trim($_POST['reason']),
        'sentence' => $_POST['sentence'],
        'time' => date('Y-m-d H:i:s'),
        'timeSanctioned' => trim($_POST['timeSanctioned'] ?? '')
    ];

    $res = apiRequest('/reports', 'POST', $datos, $_SESSION['token']);

    if ($res['status'] === 201) {
        echo json_encode(['status' => 'ok']);
    } else {
        // Si la API falla, devolvemos el error exacto de la API
        $errorMsg = $res['data']['error'] ?? 'Error desconocido en la API (Status: ' . $res['status'] . ')';
        echo json_encode(['status' => 'error', 'error' => $errorMsg]);
    }
    exit;
}

echo json_encode(['status' => 'error', 'error' => 'Método no permitido']);
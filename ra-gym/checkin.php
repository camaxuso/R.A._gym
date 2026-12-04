<?php
session_start();
require 'includes/api_client.php';

if (!isset($_SESSION['token'])) { header('Location: index.php'); exit; }

// Solo empleados y admins pueden acceder al control de entrada
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['employee', 'admin'], true)) {
    header('Location: dashboard.php');
    exit;
}

$resultado = null;
$error_msg = '';
$idBuscado = '';
$autorizado = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion']) && $_POST['accion'] === 'autorizar') {
        $autorizado = true;
        $idBuscado = trim($_POST['id_cliente'] ?? '');
    } else {
        $idBuscado = trim($_POST['id_cliente'] ?? '');

        if ($idBuscado !== '') {
            $res = apiRequest("/users/$idBuscado/details", 'GET', [], $_SESSION['token']);

            if ($res['status'] === 200) {
                $usuario = $res['data']['data'];

                if (($usuario['role_gym'] ?? '') !== 'client') {
                    $error_msg = "El ID " . htmlspecialchars($idBuscado) . " pertenece a un " . strtoupper($usuario['role_gym']) . ". No es un cliente.";
                } elseif ($usuario['user_state'] !== 'Active' && $usuario['user_state'] !== 'Activo') {
                    $error_msg = "El cliente no tiene un estado activo en el sistema (Estado: " . htmlspecialchars($usuario['user_state'] ?? 'Sin estado') . ").";
                } else {
                    $resultado = $usuario;
                    $resPhoto = apiRequest("/users/$idBuscado/photo", 'GET', [], $_SESSION['token']);
                    if ($resPhoto['status'] === 200 && !empty($resPhoto['data']['data']['photo'])) {
                        $tipo = 'image/jpeg';
                        if (str_starts_with($resPhoto['data']['data']['photo'], 'iVBORw')) $tipo = 'image/png';
                        $resultado['foto'] = 'data:' . $tipo . ';base64,' . $resPhoto['data']['data']['photo'];
                    }
                }
            } else {
                $error_msg = "No se encontró ningún usuario con el ID " . htmlspecialchars($idBuscado) . ".";
            }
        }
    }
}

include 'includes/header.php';
?>

<h1>Control de Entrada</h1>
<p class="subtitle">Escribe el ID del cliente para validar su acceso</p>

<div class="panel">
    <form method="POST" class="inline-form">
        <input type="number" name="id_cliente" placeholder="ID del cliente (ej. 1001)" value="<?php echo htmlspecialchars($idBuscado); ?>" required autofocus>
        <button type="submit" class="btn-save">Validar acceso</button>
    </form>
</div>

<?php if ($autorizado): ?>
    <div class="result-box granted" style="text-align: center; background: var(--success); padding: 40px; border-radius: 12px; color: white;">
        <h2 style="font-size: 2rem; margin-bottom: 10px;">✅ Entrada Autorizada</h2>
        <p style="font-size: 1.2rem;">El cliente ha sido registrado y puede pasar al gimnasio.</p>
        <a href="checkin.php" style="display: inline-block; margin-top: 20px; background: white; color: var(--success); padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: bold;">Escanear otro cliente</a>
    </div>
<?php endif; ?>

<?php if ($resultado): ?>
    <div class="card" style="display: flex; align-items: center; gap: 30px; padding: 25px; border-left: 6px solid var(--success); border-radius: 16px; background: white; margin-top: 20px; box-shadow: 0 8px 20px rgba(0,0,0,0.08); flex-wrap: wrap;">
        <div style="flex-shrink: 0;">
            <?php if (isset($resultado['foto'])): ?>
                <img src="<?php echo $resultado['foto']; ?>" alt="Foto de <?php echo htmlspecialchars($resultado['name']); ?>" style="width: 140px; height: 140px; object-fit: cover; border-radius: 50%; border: 4px solid var(--success);">
            <?php else: ?>
                <div style="width: 140px; height: 140px; background: #e5e7eb; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 4px solid #d1d5db;">
                    <span style="font-size: 4rem; color: #9ca3af;">👤</span>
                </div>
            <?php endif; ?>
        </div>

        <div style="flex: 1; min-width: 250px;">
            <h2 style="margin-bottom: 10px; font-size: 1.5rem; color: var(--dark);"><?php echo htmlspecialchars($resultado['name'] . ' ' . $resultado['LastnameP'] . ' ' . ($resultado['LastnameM'] ?? '')); ?></h2>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 15px; font-size: 0.95rem;">
                <div><strong>ID:</strong> #<?php echo $resultado['id_user']; ?></div>
                <div><strong>Sucursal:</strong> <?php echo htmlspecialchars($resultado['location'] ?? 'N/A'); ?></div>
                <div><strong>Membresía:</strong> <span style="color: var(--primary); font-weight: bold;"><?php echo htmlspecialchars($resultado['current_membership'] ?? 'Sin membresía'); ?></span></div>
                <div><strong>Estado:</strong> <span style="color: var(--success); font-weight: bold;"><?php echo htmlspecialchars($resultado['user_state']); ?></span></div>
            </div>

            <form method="POST">
                <input type="hidden" name="id_cliente" value="<?php echo $resultado['id_user']; ?>">
                <input type="hidden" name="accion" value="autorizar">
                <button type="submit" class="btn-save" style="background: var(--success); font-size: 1.1rem; padding: 12px 25px; width: 100%; border-radius: 8px; display: flex; justify-content: center; align-items: center; gap: 10px;">
                    🎟️ Autorizar Entrada
                </button>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php if ($error_msg): ?>
    <div class="result-box denied" style="border-radius: 12px; padding: 30px; margin-top: 20px;">
        <h2 style="font-size: 1.5rem; margin-bottom: 10px;">⛔ Acceso Denegado</h2>
        <p style="font-size: 1.1rem;"><?php echo $error_msg; ?></p>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
<?php
session_start();
require 'includes/api_client.php';

if (!isset($_SESSION['token'])) { header('Location: index.php'); exit; }

$guardado = false;
$error = '';

// Obtener datos actuales del usuario desde la API
$me = apiRequest('/users/me', 'GET', [], $_SESSION['token']);
$perfil = $me['data']['data'] ?? [
    'name' => $_SESSION['empleado'] ?? 'Admin R.A.',
    'LastnameP' => '',
    'LastnameM' => '',
    'email' => '',
    'phonenum' => '',
    'location' => 'OTAY',
    'role_gym' => $_SESSION['role'] ?? 'employee',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = [
        'name' => trim($_POST['name'] ?? ''),
        'LastnameP' => trim($_POST['LastnameP'] ?? ''),
        'LastnameM' => trim($_POST['LastnameM'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'phonenum' => trim($_POST['phonenum'] ?? ''),
        'location' => $_POST['location'] ?? 'OTAY',
    ];

    $res = apiRequest('/users/' . ($_SESSION['user_id'] ?? 0), 'PUT', $datos, $_SESSION['token']);
    if (($res['status'] ?? 0) === 200) {
        $_SESSION['empleado'] = trim($datos['name'] . ' ' . $datos['LastnameP']);
        $guardado = true;
        // Refrescar datos
        $me = apiRequest('/users/me', 'GET', [], $_SESSION['token']);
        $perfil = $me['data']['data'] ?? $perfil;
    } else {
        $error = $res['data']['error'] ?? 'Error al guardar.';
    }
}

include 'includes/header.php';
?>

<h1>Mi Perfil</h1>
<p class="subtitle"><?php echo htmlspecialchars(strtoupper($perfil['role_gym'] ?? '')); ?></p>

<?php if ($guardado): ?><div class="flash ok">✅ Datos actualizados.</div><?php endif; ?>
<?php if ($error): ?><div class="flash bad">❌ <?php echo htmlspecialchars($error); ?></div><?php endif; ?>

<div class="panel" style="max-width: 500px;">
    <form method="POST" class="stack-form">
        <label>Nombre</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($perfil['name'] ?? ''); ?>" required>

        <label>Apellido Paterno</label>
        <input type="text" name="LastnameP" value="<?php echo htmlspecialchars($perfil['LastnameP'] ?? ''); ?>" required>

        <label>Apellido Materno</label>
        <input type="text" name="LastnameM" value="<?php echo htmlspecialchars($perfil['LastnameM'] ?? ''); ?>">

        <label>Correo</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($perfil['email'] ?? ''); ?>" required>

        <label>Teléfono</label>
        <input type="tel" name="phonenum" value="<?php echo htmlspecialchars($perfil['phonenum'] ?? ''); ?>">

        <label>Sucursal</label>
        <select name="location">
            <option value="OTAY" <?php echo ($perfil['location'] ?? '') === 'OTAY' ? 'selected' : ''; ?>>OTAY</option>
            <option value="FUNDADORES" <?php echo ($perfil['location'] ?? '') === 'FUNDADORES' ? 'selected' : ''; ?>>FUNDADORES</option>
            <option value="PLAYAS" <?php echo ($perfil['location'] ?? '') === 'PLAYAS' ? 'selected' : ''; ?>>PLAYAS</option>
        </select>

        <button type="submit" class="btn-save" style="margin-top: 15px;">Guardar cambios</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
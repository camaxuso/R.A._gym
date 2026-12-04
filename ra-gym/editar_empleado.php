<?php
session_start();
require 'includes/api_client.php';

if (!isset($_SESSION['token']) || $_SESSION['role'] !== 'admin') { header('Location: index.php'); exit; }

$id = $_GET['id'] ?? '';
$error = '';
$exito = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion']) && $_POST['accion'] === 'borrar') {
        $res = apiRequest("/users/$id", 'DELETE', [], $_SESSION['token']);
        if ($res['status'] === 200) { header('Location: empleados.php'); exit; }
        else { $error = $res['data']['error'] ?? 'Error al borrar'; }
    } else {
        $datos = [
            'name' => $_POST['name'],
            'LastnameP' => $_POST['LastnameP'],
            'LastnameM' => $_POST['LastnameM'],
            'email' => $_POST['email'],
            'phonenum' => $_POST['phonenum'],
            'location' => $_POST['location'],
            'role_gym' => $_POST['role_gym']
        ];

        if (!empty($_POST['new_password'])) {
            $datos['Password'] = $_POST['new_password'];
        }

        $res = apiRequest("/users/$id", 'PUT', $datos, $_SESSION['token']);

        if ($res['status'] === 200) {
            // ✅ Actualizar estado (ahora sí se envía a la API)
            if (!empty($_POST['id_state'])) {
                apiRequest("/users/$id/update-status", 'POST', [
                    'id_state' => (int) $_POST['id_state']
                ], $_SESSION['token']);
            }
            $exito = "Empleado actualizado correctamente.";
        } else {
            $error = $res['data']['error'] ?? 'Error al actualizar el empleado.';
        }
    }
}

$res = apiRequest("/users/$id/details", 'GET', [], $_SESSION['token']);
$usuario = $res['data']['data'] ?? null;
if (!$usuario) { die("Empleado no encontrado."); }

$resStates = apiRequest('/states', 'GET', [], $_SESSION['token']);
$estados = $resStates['data']['data'] ?? [];

include 'includes/header.php';
?>

<h1>Editar Empleado</h1>
<p class="subtitle">Modificar información del personal</p>

<?php if ($exito): ?><div class="flash ok">✅ <?php echo htmlspecialchars($exito); ?></div><?php endif; ?>
<?php if ($error): ?><div class="flash bad">❌ <?php echo htmlspecialchars($error); ?></div><?php endif; ?>

<div class="panel" style="max-width: 600px;">
    <form method="POST" class="stack-form">
        <label>Nombre</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($usuario['name']); ?>" required>

        <label>Apellido Paterno</label>
        <input type="text" name="LastnameP" value="<?php echo htmlspecialchars($usuario['LastnameP']); ?>" required>

        <label>Apellido Materno</label>
        <input type="text" name="LastnameM" value="<?php echo htmlspecialchars($usuario['LastnameM'] ?? ''); ?>">

        <label>Email</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($usuario['email']); ?>" required>

        <label>Teléfono</label>
        <input type="text" name="phonenum" value="<?php echo htmlspecialchars($usuario['phonenum'] ?? ''); ?>">

        <label>Sucursal</label>
        <select name="location">
            <option value="OTAY" <?php echo $usuario['location'] === 'OTAY' ? 'selected' : ''; ?>>OTAY</option>
            <option value="FUNDADORES" <?php echo $usuario['location'] === 'FUNDADORES' ? 'selected' : ''; ?>>FUNDADORES</option>
            <option value="PLAYAS" <?php echo $usuario['location'] === 'PLAYAS' ? 'selected' : ''; ?>>PLAYAS</option>
        </select>

        <label>Rol en el Sistema</label>
        <select name="role_gym">
            <option value="employee" <?php echo $usuario['role_gym'] === 'employee' ? 'selected' : ''; ?>>Empleado (Staff)</option>
            <option value="admin" <?php echo $usuario['role_gym'] === 'admin' ? 'selected' : ''; ?>>Administrador</option>
        </select>

        <label>Estado</label>
        <select name="id_state">
            <option value="">-- Sin estado --</option>
            <?php foreach ($estados as $e): ?>
                <option value="<?php echo $e['id_state']; ?>" <?php echo ($usuario['user_state'] === $e['state']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($e['state']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <hr style="margin: 20px 0; border: 0; border-top: 1px solid #e5e7eb;">

        <label>Cambiar Contraseña (Opcional)</label>
        <input type="password" name="new_password" placeholder="Dejar en blanco para no cambiarla">
        <small style="color: #6b7280; display: block; margin-bottom: 10px;">Solo llena este campo si deseas asignarle una nueva contraseña al empleado.</small>

        <div style="margin-top: 15px; display: flex; gap: 10px;">
            <button type="submit" class="btn-save"> Guardar Cambios</button>
            <a href="empleados.php" class="btn-cancel" style="text-decoration:none; padding: 10px 18px; border-radius: 6px;"> Cancelar</a>
        </div>
    </form>

    <hr style="margin: 30px 0; border: 0; border-top: 1px solid #e5e7eb;">

    <form method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar a este empleado?');">
        <input type="hidden" name="accion" value="borrar">
        <button type="submit" style="background: #ef4444; color: white; border: none; padding: 10px 18px; border-radius: 6px; cursor: pointer; font-weight: bold; width: 100%;"> Eliminar Empleado</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
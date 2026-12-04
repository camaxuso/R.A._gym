<?php
session_start();
require 'includes/api_client.php';

if (!isset($_SESSION['token'])) { header('Location: index.php'); exit; }

$error = '';
$exito = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['correo'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $sucursal = $_POST['location'] ?? 'OTAY';
    $id_membresia = $_POST['id_membership'] ?? '';

    $partes = explode(' ', $nombre);
    $primerNombre = $partes[0];
    $apellidoPaterno = $partes[1] ?? 'Sin Apellido';
    $apellidoMaterno = $partes[2] ?? '';

    $datosUsuario = [
        'name' => $primerNombre,
        'LastnameP' => $apellidoPaterno,
        'LastnameM' => $apellidoMaterno,
        'phonenum' => $telefono,
        'email' => $email,
        'role_gym' => 'client',
        'location' => $sucursal
    ];

    // ✅ Enviar SIEMPRE el token (el backend ahora exige auth para crear)
    $resUser = apiRequest('/users', 'POST', $datosUsuario, $_SESSION['token']);

    if ($resUser['status'] === 201) {
        $nuevoId = $resUser['data']['ID'];

        if (!empty($_POST['image_base64'])) {
            apiRequest("/users/$nuevoId/photo", 'POST', ['image_base64' => $_POST['image_base64']], $_SESSION['token']);
        }

        if (!empty($id_membresia)) {
            $datosMembresia = [
                'id_user' => $nuevoId,
                'id_membership' => (int)$id_membresia,
                'date_of_enrollment' => date('Y-m-d H:i:s')
            ];
            apiRequest('/user-memberships', 'POST', $datosMembresia, $_SESSION['token']);
        }

        $exito = "Cliente registrado con éxito.";
    } else {
        $error = $resUser['data']['error'] ?? 'Error al registrar cliente.';
    }
}

$resMembresias = apiRequest('/memberships', 'GET', [], $_SESSION['token']);
$membresias = $resMembresias['data']['data'] ?? [];

include 'includes/header.php';
?>

<h1>Registrar Nuevo Cliente</h1>
<p class="subtitle">Añade un cliente al gimnasio y asígnale una membresía</p>

<?php if ($exito): ?><div class="flash ok">✅ <?php echo htmlspecialchars($exito); ?></div><?php endif; ?>
<?php if ($error): ?><div class="flash bad">❌ <?php echo htmlspecialchars($error); ?></div><?php endif; ?>

<div class="panel" style="max-width: 500px;">
    <form method="POST" class="stack-form">
        <label>Nombre y Apellidos</label>
        <input type="text" name="nombre" placeholder="Ej. Carlos Ramirez Gomez" required>

        <label>Correo electrónico</label>
        <input type="email" name="correo" placeholder="correo@ejemplo.com" required>

        <label>Teléfono</label>
        <input type="tel" name="telefono" placeholder="6641234567" required>

        <label>Sucursal</label>
        <select name="location" required>
            <option value="OTAY">OTAY</option>
            <option value="FUNDADORES">FUNDADORES</option>
            <option value="PLAYAS">PLAYAS</option>
        </select>

        <label>Membresía (Opcional)</label>
        <select name="id_membership">
            <option value="">-- Sin membresía asignada aún --</option>
            <?php foreach ($membresias as $m): ?>
                <option value="<?php echo $m['id_membership']; ?>"><?php echo htmlspecialchars($m['membership']); ?></option>
            <?php endforeach; ?>
        </select>

        <label>Fotografía del Cliente (Opcional)</label>
        <input type="file" id="foto_input" accept="image/*">
        <input type="hidden" name="image_base64" id="image_base64">

        <div style="margin-top: 20px; display: flex; gap: 10px;">
            <button type="submit" class="btn-save"> Guardar Cliente</button>
            <a href="clientes.php" class="btn-cancel" style="text-decoration:none; padding: 10px 18px; border-radius: 6px;"> Cancelar</a>
        </div>
    </form>
</div>

<script>
    document.getElementById('foto_input').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('image_base64').value = event.target.result;
            };
            reader.readAsDataURL(file);
        }
    });
</script>

<?php include 'includes/footer.php'; ?>
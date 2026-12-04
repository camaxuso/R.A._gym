<?php
session_start();
require 'includes/api_client.php';

// Proteger la página: solo administradores pueden registrar empleados
if (!isset($_SESSION['token']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

$error = '';
$exito = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recibimos los datos del formulario
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['correo'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $pass = $_POST['password'] ?? '';
    $pass2 = $_POST['password2'] ?? '';
    $sucursal = $_POST['location'] ?? 'OTAY';

    if ($pass !== $pass2) {
        $error = 'Las contraseñas no coinciden.';
    } elseif (strlen($pass) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres.';
    } else {
        // Separamos el nombre y los apellidos (asumiendo que escriben "Nombre Apellido1 Apellido2")
        $partes = explode(' ', $nombre);
        $primerNombre = $partes[0];
        $apellidoPaterno = $partes[1] ?? 'Sin Apellido'; // Obligatorio en tu BD
        $apellidoMaterno = $partes[2] ?? '';

        // Preparamos los datos exactos que espera la API (Modelo User)
        $datosUsuario = [
            'name' => $primerNombre,
            'LastnameP' => $apellidoPaterno,
            'LastnameM' => $apellidoMaterno,
            'phonenum' => $telefono,
            'email' => $email,
            'Password' => $pass, // La API lo encriptará
            'role_gym' => 'employee', // Forzamos que sea empleado
            'location' => $sucursal // Sucursal elegida en el select
        ];

        // Hacemos la petición a la API (Ruta pública POST /users)
        $res = apiRequest('/users', 'POST', $datosUsuario);

        if ($res['status'] === 201) {
            $exito = "Empleado registrado con éxito.";
        } else {
            // Si la API devuelve error (ej. correo duplicado)
            $error = $res['data']['error'] ?? 'Error al registrar. Intenta con otro correo.';
        }
    }
}

// Incluimos el header CON el menú
include 'includes/header.php';
?>

<h1>Registrar Nuevo Empleado</h1>
<p class="subtitle">Añade personal al gimnasio</p>

<?php if ($exito): ?><div class="flash ok">✅ <?php echo htmlspecialchars($exito); ?></div><?php endif; ?>
<?php if ($error): ?><div class="flash bad">❌ <?php echo htmlspecialchars($error); ?></div><?php endif; ?>

<div class="panel" style="max-width: 500px;">
    <form method="POST" class="stack-form">
        <label>Nombre y Apellidos</label>
        <input type="text" name="nombre" placeholder="Ej. Juan Perez Gomez" required>
        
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

        <label>Contraseña</label>
        <input type="password" name="password" placeholder="Mínimo 6 caracteres" required>
        
        <label>Confirmar Contraseña</label>
        <input type="password" name="password2" placeholder="Repite la contraseña" required>
        
        <div style="margin-top: 20px; display: flex; gap: 10px;">
            <button type="submit" class="btn-save"> Guardar Empleado</button>
            <a href="empleados.php" class="btn-cancel" style="text-decoration:none; padding: 10px 18px; border-radius: 6px;"> Volver a la lista</a>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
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
        if ($res['status'] === 200) { header('Location: clientes.php'); exit; }
        else { $error = $res['data']['error'] ?? 'Error al borrar'; }
    } else {
        // 1. Actualizar datos básicos
        $datos = [
            'name' => $_POST['name'],
            'LastnameP' => $_POST['LastnameP'],
            'LastnameM' => $_POST['LastnameM'],
            'email' => $_POST['email'],
            'phonenum' => $_POST['phonenum'],
            'location' => $_POST['location'],
            'role_gym' => $_POST['role_gym'] ?? 'client' 
        ];
        
        $resUser = apiRequest("/users/$id", 'PUT', $datos, $_SESSION['token']);
        
        if ($resUser['status'] === 200) {
            // Convertimos "" a null para que el backend sepa si borrar o guardar
            $idMembership = $_POST['id_membership'] ?? null;
            if ($idMembership === '') {
                $idMembership = null;
            }

            $datosExtra = [
                'id_state' => !empty($_POST['id_state']) ? (int)$_POST['id_state'] : null,
                'id_membership' => $idMembership !== null ? (int)$idMembership : null
            ];
            
            // Enviamos siempre los campos
            $resStatus = apiRequest("/users/$id/update-status", 'POST', $datosExtra, $_SESSION['token']);
            
            if (($resStatus['status'] ?? 0) !== 200) {
                $error = "Error al guardar membresía/estado: " . ($resStatus['data']['error'] ?? 'Desconocido');
            }

            // Actualizar Foto
            if (!empty($_POST['image_base64'])) {
                $resFoto = apiRequest("/users/$id/photo", 'POST', ['image_base64' => $_POST['image_base64']], $_SESSION['token']);
                if ($resFoto['status'] !== 200) {
                    $error = "Datos guardados, pero la foto falló: " . ($resFoto['data']['error'] ?? 'Error desconocido');
                }
            }
            
            if (!$error) {
                $exito = "Usuario actualizado correctamente.";
            }
        } else {
            $error = $resUser['data']['error'] ?? 'Error al actualizar datos básicos.';
        }
    }
}

// Cargar datos actuales del usuario (siempre se ejecuta)
$res = apiRequest("/users/$id/details", 'GET', [], $_SESSION['token']);
$usuario = $res['data']['data'] ?? null;
if (!$usuario) { die("Usuario no encontrado."); }

// Obtener foto
$resPhoto = apiRequest("/users/$id/photo", 'GET', [], $_SESSION['token']);
$fotoBase64 = null;
if ($resPhoto['status'] === 200 && isset($resPhoto['data']['data']['photo'])) {
    $fotoBase64 = 'data:image/jpeg;base64,' . $resPhoto['data']['data']['photo'];
}

// Obtener estados y membresías
$resStates = apiRequest('/states', 'GET', [], $_SESSION['token']);
$estados = $resStates['data']['data'] ?? [];
$resMembresias = apiRequest('/memberships', 'GET', [], $_SESSION['token']);
$membresias = $resMembresias['data']['data'] ?? [];

include 'includes/header.php';
?>

<h1>Editar Usuario</h1>
<p class="subtitle">Modificar datos de #<?php echo $id; ?></p>

<?php if ($exito): ?><div class="flash ok">✅ <?php echo htmlspecialchars($exito); ?></div><?php endif; ?>
<?php if ($error): ?><div class="flash bad">❌ <?php echo htmlspecialchars($error); ?></div><?php endif; ?>

<div class="panel" style="max-width: 600px;">
    
    <div style="text-align: center; margin-bottom: 25px;">
        <?php if ($fotoBase64): ?>
            <img src="<?php echo $fotoBase64; ?>" alt="Foto del usuario" style="width: 150px; height: 150px; object-fit: cover; border-radius: 50%; border: 4px solid var(--primary); box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <?php else: ?>
            <div style="width: 150px; height: 150px; background: #e5e7eb; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; border: 4px solid #d1d5db;">
                <span style="font-size: 4rem; color: #9ca3af;">👤</span>
            </div>
        <?php endif; ?>
    </div>

    <form method="POST" class="stack-form">
        <!-- Campo oculto para que la API no marque error de rol -->
        <input type="hidden" name="role_gym" value="<?php echo htmlspecialchars($usuario['role_gym']); ?>">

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

        <label>Estado del Cliente</label>
        <select name="id_state">
            <option value="">-- Sin estado --</option>
            <?php foreach ($estados as $e): ?>
                <option value="<?php echo $e['id_state']; ?>" <?php echo ($usuario['user_state'] === $e['state']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($e['state']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Membresía</label>
        <select name="id_membership">
            <option value="">-- Sin membresía --</option>
            <?php foreach ($membresias as $m): ?>
                <option value="<?php echo $m['id_membership']; ?>" <?php echo ($usuario['current_membership'] === $m['membership']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($m['membership']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Actualizar Fotografía (Opcional)</label>
        <input type="file" id="foto_input" accept="image/*">
        <input type="hidden" name="image_base64" id="image_base64">
        <small style="color: #6b7280; margin-bottom: 15px; display: block;">Si no seleccionas una nueva imagen, se conservará la actual.</small>
        
        <div style="margin-top: 15px; display: flex; gap: 10px;">
            <button type="submit" class="btn-save"> Guardar Cambios</button>
            <a href="clientes.php" class="btn-cancel" style="text-decoration:none; padding: 10px 18px; border-radius: 6px;"> Cancelar</a>
        </div>
    </form>
    
    <hr style="margin: 30px 0; border: 0; border-top: 1px solid #e5e7eb;">
    
    <form method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar a este usuario?');">
        <input type="hidden" name="accion" value="borrar">
        <button type="submit" style="background: #ef4444; color: white; border: none; padding: 10px 18px; border-radius: 6px; cursor: pointer; font-weight: bold; width: 100%;"> Eliminar Usuario</button>
    </form>
</div>

<script>
    document.getElementById('foto_input').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                const img = new Image();
                img.onload = function() {
                    const canvas = document.createElement('canvas');
                    const MAX_WIDTH = 300;
                    const scaleSize = MAX_WIDTH / img.width;
                    canvas.width = MAX_WIDTH;
                    canvas.height = img.height * scaleSize;

                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                    
                    const dataUrl = canvas.toDataURL('image/jpeg', 0.7);
                    document.getElementById('image_base64').value = dataUrl;
                };
                img.src = event.target.result;
            };
            reader.readAsDataURL(file);
        }
    });
</script>

<?php include 'includes/footer.php'; ?>
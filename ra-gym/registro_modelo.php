<?php
session_start();
require 'includes/api_client.php';
if (!isset($_SESSION['token'])) { header('Location: index.php'); exit; }

$error = '';
$exito = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['name'] ?? '');
    
    if (empty($nombre)) {
        $error = "El nombre del modelo es obligatorio.";
    } else {
        // Petición a la API para crear el modelo
        $res = apiRequest('/equipment-models', 'POST', ['name' => $nombre], $_SESSION['token']);
        
        if ($res['status'] === 201) {
            $exito = "Modelo registrado correctamente.";
        } else {
            $error = $res['data']['error'] ?? "Error al registrar el modelo.";
        }
    }
}
include 'includes/header.php';
?>

<h1>Registrar Nuevo Modelo</h1>
<p class="subtitle">Añade un nuevo tipo de máquina al catálogo</p>

<?php if ($exito): ?><div class="flash ok">✅ <?php echo htmlspecialchars($exito); ?></div><?php endif; ?>
<?php if ($error): ?><div class="flash bad">❌ <?php echo htmlspecialchars($error); ?></div><?php endif; ?>

<div class="panel" style="max-width: 500px;">
    <form method="POST" class="stack-form">
        <label>Nombre del Modelo</label>
        <input type="text" name="name" placeholder="Ej. Caminadora Eléctrica, Bicicleta..." required autofocus>
        
        <div style="margin-top: 20px; display: flex; gap: 10px;">
            <button type="submit" class="btn-save"> Guardar Modelo</button>
            <a href="maquinas.php" class="btn-cancel" style="text-decoration:none; padding: 10px 18px; border-radius: 6px;"> Volver a Máquinas</a>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
<?php
// ============================================================================
// logeo.php - Validación de credenciales e inicio de sesión por rol (RF03)
// ============================================================================
session_start();
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$correo = trim($_POST['correo'] ?? '');
$contrasena = $_POST['contrasena'] ?? '';

if (empty($correo) || empty($contrasena)) {
    header("Location: login.php?error=" . urlencode("Por favor completa todos los campos."));
    exit;
}

$stmt = $pdo->prepare("SELECT ID_usuario, nombre, correo, contrasena_protegida, rol FROM Usuarios WHERE correo = :correo LIMIT 1");
$stmt->execute([':correo' => $correo]);
$usuario = $stmt->fetch();

if ($usuario && password_verify($contrasena, $usuario['contrasena_protegida'])) {
    $_SESSION['ID_usuario'] = $usuario['ID_usuario'];
    $_SESSION['nombre']     = $usuario['nombre'];
    $_SESSION['correo']     = $usuario['correo'];
    $_SESSION['rol']        = $usuario['rol'];

    if ($usuario['rol'] === 'prestador') {
        header("Location: panel_prestador.php");
    } else {
        header("Location: catalogo.php");
    }
    exit;
} else {
    header("Location: login.php?error=" . urlencode("Correo o contraseña incorrectos."));
    exit;
}
?>

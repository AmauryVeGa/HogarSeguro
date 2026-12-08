<?php
// ============================================================================
// procesar_registro.php - Inserción segura de usuarios (RF01, RF02, OWASP)
// ============================================================================
session_start();
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: registro.php");
    exit;
}

$nombre     = trim($_POST['nombre'] ?? '');
$correo     = trim($_POST['correo'] ?? '');
$telefono   = trim($_POST['telefono'] ?? '');
$rol        = $_POST['rol'] ?? '';
$contrasena = $_POST['contrasena'] ?? '';

if (empty($nombre) || empty($correo) || empty($telefono) || empty($contrasena) || !in_array($rol, ['cliente', 'prestador'])) {
    header("Location: registro.php?error=" . urlencode("Todos los campos son obligatorios."));
    exit;
}

if (strlen($contrasena) < 6) {
    header("Location: registro.php?error=" . urlencode("La contraseña debe tener al menos 6 caracteres."));
    exit;
}

// Verificar correo duplicado
$check = $pdo->prepare("SELECT ID_usuario FROM Usuarios WHERE correo = :correo");
$check->execute([':correo' => $correo]);
if ($check->fetch()) {
    header("Location: registro.php?error=" . urlencode("El correo electrónico ya está registrado."));
    exit;
}

// Hash seguro recomendado por OWASP (bcrypt)
$hash = password_hash($contrasena, PASSWORD_BCRYPT);

$stmt = $pdo->prepare("INSERT INTO Usuarios (nombre, correo, contrasena_protegida, rol, telefono) VALUES (:nombre, :correo, :pass, :rol, :tel)");
$stmt->execute([
    ':nombre' => $nombre,
    ':correo' => $correo,
    ':pass'   => $hash,
    ':rol'    => $rol,
    ':tel'    => $telefono
]);

$_SESSION['ID_usuario'] = $pdo->lastInsertId();
$_SESSION['nombre']     = $nombre;
$_SESSION['correo']     = $correo;
$_SESSION['rol']        = $rol;

header("Location: " . ($rol === 'prestador' ? 'panel_prestador.php' : 'catalogo.php'));
exit;
?>

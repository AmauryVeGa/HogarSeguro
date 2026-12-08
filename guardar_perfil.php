<?php
// ============================================================================
// guardar_perfil.php - Guarda o actualiza el perfil del prestador (RF04-RF07)
// ============================================================================
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['ID_usuario']) || $_SESSION['rol'] !== 'prestador' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$id_usuario     = $_SESSION['ID_usuario'];
$id_servicio    = (int)($_POST['ID_servicio'] ?? 0);
$especialidad   = trim($_POST['especialidad'] ?? '');
$experiencia    = trim($_POST['experiencia'] ?? '');
$tarifa         = (float)($_POST['tarifa'] ?? 0);
$tipo_tarifa    = $_POST['tipo_tarifa'] ?? 'por hora';
$disponibilidad = trim($_POST['disponibilidad'] ?? 'Lunes a Sábado');
$zonas          = $_POST['zonas'] ?? [];

if (empty($especialidad) || empty($experiencia) || $tarifa <= 0 || empty($zonas)) {
    header("Location: panel_prestador.php?msg=" . urlencode("Completa todos los campos y selecciona al menos una zona."));
    exit;
}

$zona_texto = implode(', ', $zonas);

$check = $pdo->prepare("SELECT ID_perfil FROM Perfiles_profesionales WHERE ID_usuario = :id");
$check->execute([':id' => $id_usuario]);

if ($check->fetch()) {
    $sql = "UPDATE Perfiles_profesionales
            SET ID_servicio = :serv, especialidad = :esp, experiencia = :exp,
                tarifa = :tar, tipo_tarifa = :tipo, zona_cobertura = :zona, disponibilidad = :disp
            WHERE ID_usuario = :uid";
} else {
    $sql = "INSERT INTO Perfiles_profesionales (ID_usuario, ID_servicio, especialidad, experiencia, tarifa, tipo_tarifa, zona_cobertura, disponibilidad)
            VALUES (:uid, :serv, :esp, :exp, :tar, :tipo, :zona, :disp)";
}

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':uid'  => $id_usuario,
    ':serv' => $id_servicio,
    ':esp'  => $especialidad,
    ':exp'  => $experiencia,
    ':tar'  => $tarifa,
    ':tipo' => $tipo_tarifa,
    ':zona' => $zona_texto,
    ':disp' => $disponibilidad
]);

header("Location: panel_prestador.php?msg=" . urlencode("Perfil profesional actualizado correctamente."));
exit;
?>

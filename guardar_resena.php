<?php
// ============================================================================
// guardar_resena.php - Registra calificación numérica (1-5) y reseña (RF11-RF12)
// ============================================================================
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['ID_usuario']) || $_SESSION['rol'] !== 'cliente' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: catalogo.php");
    exit;
}

$id_cliente   = $_SESSION['ID_usuario'];
$id_prestador = (int)($_POST['ID_prestador'] ?? 0);
$puntuacion   = (int)($_POST['puntuacion'] ?? 5);
$comentario   = trim($_POST['comentario'] ?? '');

if ($id_prestador > 0 && $puntuacion >= 1 && $puntuacion <= 5 && !empty($comentario)) {
    $stmt = $pdo->prepare("INSERT INTO Calificaciones (ID_cliente, ID_prestador, puntuacion, comentario)
                           VALUES (:cli, :pres, :punt, :com)");
    $stmt->execute([
        ':cli'  => $id_cliente,
        ':pres' => $id_prestador,
        ':punt' => $puntuacion,
        ':com'  => $comentario
    ]);
}

header("Location: perfil_prestador.php?id=" . $id_prestador);
exit;
?>

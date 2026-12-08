<?php
session_start();
require_once 'conexion.php';

$id_prestador = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT p.*, u.nombre AS nombre_prestador, u.telefono, s.nombre_servicio, s.icono
                       FROM Perfiles_profesionales p
                       INNER JOIN Usuarios u ON p.ID_usuario = u.ID_usuario
                       INNER JOIN Servicios s ON p.ID_servicio = s.ID_servicio
                       WHERE u.ID_usuario = :id LIMIT 1");
$stmt->execute([':id' => $id_prestador]);
$prestador = $stmt->fetch();

if (!$prestador) {
    header("Location: catalogo.php");
    exit;
}

$stmtRev = $pdo->prepare("SELECT c.*, u.nombre AS nombre_cliente
                          FROM Calificaciones c
                          INNER JOIN Usuarios u ON c.ID_cliente = u.ID_usuario
                          WHERE c.ID_prestador = :id
                          ORDER BY c.fecha DESC");
$stmtRev->execute([':id' => $id_prestador]);
$resenas = $stmtRev->fetchAll();

$promedio = count($resenas) > 0
    ? round(array_sum(array_column($resenas, 'puntuacion')) / count($resenas), 1)
    : 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($prestador['nombre_prestador']) ?> | HogarSeguro</title>
  <link rel="stylesheet" href="CSS/Estilos.css">
</head>
<body class="app-body">
  <header class="navbar">
    <div class="nav-inner">
      <a href="catalogo.php" class="brand">🏠 HogarSeguro</a>
      <nav class="nav-menu">
        <a href="catalogo.php" class="btn btn-outline">← Volver al Catálogo</a>
      </nav>
    </div>
  </header>

  <main class="container">
    <div class="panel-box">
      <div style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:1rem; margin-bottom:1rem;">
        <div>
          <span class="cat-tag"><?= $prestador['icono'] ?> <?= htmlspecialchars($prestador['nombre_servicio']) ?></span>
          <h2 style="margin-top:0.4rem;"><?= htmlspecialchars($prestador['nombre_prestador']) ?></h2>
          <p style="color:#0f4c81; font-weight:700;"><?= htmlspecialchars($prestador['especialidad']) ?></p>
        </div>
        <div style="text-align:right;">
          <span class="price">$<?= number_format($prestador['tarifa'], 2) ?> MXN</span>
          <small style="display:block; color:#64748b;"><?= htmlspecialchars($prestador['tipo_tarifa']) ?></small>
          <span class="star-tag" style="display:inline-block; margin-top:0.35rem;">⭐ <?= $promedio ?> (<?= count($resenas) ?> reseñas)</span>
        </div>
      </div>

      <p style="margin-bottom:0.85rem; color:#334155;"><?= htmlspecialchars($prestador['experiencia']) ?></p>
      <p style="font-size:0.9rem; margin-bottom:0.75rem;"><strong>🕒 Disponibilidad:</strong> <?= htmlspecialchars($prestador['disponibilidad']) ?></p>

      <div class="zone-list">
        <?php foreach (explode(',', $prestador['zona_cobertura']) as $z): ?>
          <span class="zone-pill">📍 <?= htmlspecialchars(trim($z)) ?></span>
        <?php endforeach; ?>
      </div>

      <div class="alert-mvp">
        <strong>Nota MVP:</strong> El pago y la cita se acuerdan directamente entre el cliente y el prestador. Las reseñas son referencias comunitarias.
      </div>

      <div style="display:flex; gap:0.75rem; flex-wrap:wrap; margin-bottom:1.5rem;">
        <a href="https://wa.me/52<?= htmlspecialchars($prestador['telefono']) ?>?text=Hola%20<?= urlencode($prestador['nombre_prestador']) ?>,%20vi%20tu%20perfil%20en%20HogarSeguro" target="_blank" class="btn btn-secondary">
          💬 Contactar por WhatsApp (<?= htmlspecialchars($prestador['telefono']) ?>)
        </a>
      </div>

      <hr style="border:none; border-top:1px solid #e2e8f0; margin:1.5rem 0;">

      <h3 style="margin-bottom:1rem;">⭐ Calificaciones y Reseñas Comunitarias</h3>

      <?php if (isset($_SESSION['ID_usuario']) && $_SESSION['rol'] === 'cliente'): ?>
        <form action="guardar_resena.php" method="POST" style="background:#e6f0fa; padding:1.1rem; border-radius:10px; margin-bottom:1.5rem;">
          <input type="hidden" name="ID_prestador" value="<?= $id_prestador ?>">
          <h4 style="color:#0f4c81; margin-bottom:0.65rem;">Dejar una valoración (RF11 – RF12)</h4>
          <div class="form-group">
            <label for="puntuacion">Puntuación (1 a 5 estrellas)</label>
            <select name="puntuacion" id="puntuacion" class="form-control" required>
              <option value="5">⭐⭐⭐⭐⭐ (5 - Excelente)</option>
              <option value="4">⭐⭐⭐⭐ (4 - Muy bueno)</option>
              <option value="3">⭐⭐⭐ (3 - Aceptable)</option>
              <option value="2">⭐⭐ (2 - Regular)</option>
              <option value="1">⭐ (1 - Deficiente)</option>
            </select>
          </div>
          <div class="form-group">
            <label for="comentario">Comentario sobre el servicio recibido</label>
            <textarea name="comentario" id="comentario" class="form-control" rows="2" placeholder="Describe puntualidad, trato y calidad..." required></textarea>
          </div>
          <button type="submit" class="btn btn-primary">Publicar Reseña</button>
        </form>
      <?php elseif (!isset($_SESSION['ID_usuario'])): ?>
        <p style="font-size:0.88rem; color:#64748b; margin-bottom:1rem;">
          <a href="login.php">Inicia sesión como Cliente</a> para calificar a este prestador.
        </p>
      <?php endif; ?>

      <?php if (empty($resenas)): ?>
        <p style="color:#64748b;">Aún no hay reseñas registradas para este prestador.</p>
      <?php else: ?>
        <?php foreach ($resenas as $r): ?>
          <div class="review-item">
            <div style="display:flex; justify-content:space-between; font-size:0.85rem; margin-bottom:0.3rem;">
              <strong><?= htmlspecialchars($r['nombre_cliente']) ?></strong>
              <span><?= str_repeat('⭐', (int)$r['puntuacion']) ?> • <?= date('d/m/Y', strtotime($r['fecha'])) ?></span>
            </div>
            <p style="font-size:0.9rem; color:#334155;"><?= htmlspecialchars($r['comentario']) ?></p>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>

<?php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['ID_usuario']) || $_SESSION['rol'] !== 'prestador') {
    header("Location: login.php?error=" . urlencode("Acceso exclusivo para prestadores de servicios."));
    exit;
}

$id_usuario = $_SESSION['ID_usuario'];
$mensaje = $_GET['msg'] ?? '';

$servicios = $pdo->query("SELECT * FROM Servicios ORDER BY nombre_servicio ASC")->fetchAll();
$stmt = $pdo->prepare("SELECT * FROM Perfiles_profesionales WHERE ID_usuario = :id LIMIT 1");
$stmt->execute([':id' => $id_usuario]);
$perfil = $stmt->fetch();

$zonas_guardadas = $perfil ? array_map('trim', explode(',', $perfil['zona_cobertura'])) : [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mi Perfil Profesional | HogarSeguro</title>
  <link rel="stylesheet" href="CSS/Estilos.css">
</head>
<body class="app-body">
  <header class="navbar">
    <div class="nav-inner">
      <a href="catalogo.php" class="brand">🏠 HogarSeguro</a>
      <nav class="nav-menu">
        <a href="catalogo.php" class="btn btn-outline">🔍 Ver Catálogo</a>
        <span class="badge-role">🛠️ <?= htmlspecialchars($_SESSION['nombre']) ?></span>
        <a href="cerrar_sesion.php" class="btn btn-danger">Salir</a>
      </nav>
    </div>
  </header>

  <main class="container">
    <div class="panel-box">
      <h2 style="color:#0f4c81; margin-bottom:0.35rem;">Administración de Perfil Profesional</h2>
      <p style="color:#64748b; margin-bottom:1.25rem; font-size:0.9rem;">
        Configura tu especialidad, experiencia, tarifas estimadas y zonas de cobertura (RF04 – RF07).
      </p>

      <?php if ($mensaje): ?>
        <div style="background:#dcfce7; color:#15803d; padding:0.85rem; border-radius:8px; margin-bottom:1rem;">
          ✅ <?= htmlspecialchars($mensaje) ?>
        </div>
      <?php endif; ?>

      <form action="guardar_perfil.php" method="POST">
        <div class="form-group">
          <label for="ID_servicio">Categoría del servicio (RF05)</label>
          <select id="ID_servicio" name="ID_servicio" class="form-control" required>
            <?php foreach ($servicios as $s): ?>
              <option value="<?= $s['ID_servicio'] ?>" <?= ($perfil && $perfil['ID_servicio'] == $s['ID_servicio']) ? 'selected' : '' ?>>
                <?= $s['icono'] ?> <?= htmlspecialchars($s['nombre_servicio']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="especialidad">Título de especialidad</label>
          <input type="text" id="especialidad" name="especialidad" class="form-control"
                 value="<?= htmlspecialchars($perfil['especialidad'] ?? '') ?>"
                 placeholder="Ej. Plomería Residencial e Instalación de Tinacos" required>
        </div>

        <div class="form-group">
          <label for="experiencia">Descripción de experiencia laboral</label>
          <textarea id="experiencia" name="experiencia" class="form-control" rows="3" required><?= htmlspecialchars($perfil['experiencia'] ?? '') ?></textarea>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
          <div class="form-group">
            <label for="tarifa">Tarifa estimada MXN (RF06)</label>
            <input type="number" id="tarifa" name="tarifa" class="form-control" min="50" step="10"
                   value="<?= htmlspecialchars($perfil['tarifa'] ?? '250') ?>" required>
          </div>

          <div class="form-group">
            <label for="tipo_tarifa">Modalidad</label>
            <select id="tipo_tarifa" name="tipo_tarifa" class="form-control">
              <option value="por hora" <?= ($perfil && $perfil['tipo_tarifa'] === 'por hora') ? 'selected' : '' ?>>Por hora</option>
              <option value="por servicio" <?= ($perfil && $perfil['tipo_tarifa'] === 'por servicio') ? 'selected' : '' ?>>Por servicio</option>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label for="disponibilidad">Horario de disponibilidad</label>
          <input type="text" id="disponibilidad" name="disponibilidad" class="form-control"
                 value="<?= htmlspecialchars($perfil['disponibilidad'] ?? 'Lunes a Sábado (8:00 AM - 6:00 PM)') ?>">
        </div>

        <div class="form-group">
          <label>Zonas de cobertura manuales (RF07)</label>
          <div class="checkbox-grid">
            <?php
            $zonas_disponibles = ['Villahermosa Centro', 'Tabasco 2000', 'Atasta', 'Tamulté', 'Gaviotas', 'La Venta / Espejo', 'Parrilla', 'Nacajuca', 'Cárdenas', 'Comalcalco', 'Macuspana'];
            foreach ($zonas_disponibles as $z):
              $checked = in_array($z, $zonas_guardadas) ? 'checked' : '';
            ?>
              <label style="display:flex; align-items:center; gap:0.4rem; font-weight:400; font-size:0.86rem;">
                <input type="checkbox" name="zonas[]" value="<?= $z ?>" <?= $checked ?>>
                <span><?= $z ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;">💾 Guardar Perfil Profesional</button>
      </form>
    </div>
  </main>
</body>
</html>

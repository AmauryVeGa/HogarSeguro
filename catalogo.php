<?php
session_start();
require_once 'conexion.php';

$categoria_id = $_GET['categoria'] ?? '';
$zona         = trim($_GET['zona'] ?? '');
$busqueda     = trim($_GET['q'] ?? '');

// Obtener categorías
$servicios = $pdo->query("SELECT * FROM Servicios ORDER BY nombre_servicio ASC")->fetchAll();

// Construir consulta filtrada (RF09)
$sql = "SELECT p.*, u.nombre AS nombre_prestador, u.telefono, s.nombre_servicio, s.icono,
        COALESCE(ROUND(AVG(c.puntuacion), 1), 0) AS promedio,
        COUNT(c.ID_calificacion) AS total_resenas
        FROM Perfiles_profesionales p
        INNER JOIN Usuarios u ON p.ID_usuario = u.ID_usuario
        INNER JOIN Servicios s ON p.ID_servicio = s.ID_servicio
        LEFT JOIN Calificaciones c ON c.ID_prestador = u.ID_usuario
        WHERE 1=1";

$params = [];

if (!empty($categoria_id)) {
    $sql .= " AND p.ID_servicio = :cat";
    $params[':cat'] = $categoria_id;
}
if (!empty($zona)) {
    $sql .= " AND p.zona_cobertura LIKE :zona";
    $params[':zona'] = "%$zona%";
}
if (!empty($busqueda)) {
    $sql .= " AND (u.nombre LIKE :q OR p.especialidad LIKE :q OR p.experiencia LIKE :q)";
    $params[':q'] = "%$busqueda%";
}

$sql .= " GROUP BY p.ID_perfil ORDER BY promedio DESC, p.ID_perfil DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$prestadores = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Catálogo de Servicios | HogarSeguro</title>
  <link rel="stylesheet" href="CSS/Estilos.css">
</head>
<body class="app-body">
  <header class="navbar">
    <div class="nav-inner">
      <a href="index.php" class="brand">🏠 HogarSeguro</a>
      <nav class="nav-menu">
        <a href="catalogo.php" class="btn btn-outline">🔍 Catálogo</a>
        <?php if (isset($_SESSION['ID_usuario'])): ?>
          <?php if ($_SESSION['rol'] === 'prestador'): ?>
            <a href="panel_prestador.php" class="btn btn-secondary">🛠️ Mi Perfil Profesional</a>
          <?php endif; ?>
          <span class="badge-role">👤 <?= htmlspecialchars($_SESSION['nombre']) ?> (<?= strtoupper($_SESSION['rol']) ?>)</span>
          <a href="cerrar_sesion.php" class="btn btn-danger">Salir</a>
        <?php else: ?>
          <a href="login.php" class="btn btn-outline">Iniciar Sesión</a>
          <a href="registro.php" class="btn btn-primary">Registrarse</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>

  <main class="container">
    <h2 style="margin-bottom:0.35rem;">Catálogo de Servicios Residenciales</h2>
    <p style="color:#64748b; margin-bottom:1.25rem;">Filtra por categoría, zona de cobertura o especialidad y consulta las reseñas comunitarias.</p>

    <form method="GET" action="catalogo.php" class="filter-box">
      <div class="filter-row">
        <input type="text" name="q" class="form-control" placeholder="🔎 Buscar especialidad o nombre..." value="<?= htmlspecialchars($busqueda) ?>">

        <select name="categoria" class="form-control">
          <option value="">Todas las categorías</option>
          <?php foreach ($servicios as $s): ?>
            <option value="<?= $s['ID_servicio'] ?>" <?= $categoria_id == $s['ID_servicio'] ? 'selected' : '' ?>>
              <?= $s['icono'] ?> <?= htmlspecialchars($s['nombre_servicio']) ?>
            </option>
          <?php endforeach; ?>
        </select>

        <select name="zona" class="form-control">
          <option value="">📍 Todas las zonas</option>
          <?php
          $zonas_tabasco = ['Villahermosa Centro', 'Tabasco 2000', 'Atasta', 'Tamulté', 'Gaviotas', 'Parrilla', 'Nacajuca', 'Cárdenas', 'Comalcalco', 'Macuspana'];
          foreach ($zonas_tabasco as $z):
          ?>
            <option value="<?= $z ?>" <?= $zona === $z ? 'selected' : '' ?>><?= $z ?></option>
          <?php endforeach; ?>
        </select>

        <button type="submit" class="btn btn-primary">Filtrar Resultados</button>
      </div>
    </form>

    <?php if (empty($prestadores)): ?>
      <div class="panel-box" style="text-align:center;">
        <h3>No se encontraron prestadores con esos filtros</h3>
        <p style="color:#64748b; margin-top:0.5rem;">Intenta limpiar los filtros para ver todos los servicios disponibles.</p>
        <a href="catalogo.php" class="btn btn-outline" style="margin-top:1rem;">Ver Todos</a>
      </div>
    <?php else: ?>
      <div class="grid-cards">
        <?php foreach ($prestadores as $p): ?>
          <article class="card">
            <div>
              <div class="card-header">
                <div>
                  <h3><?= htmlspecialchars($p['nombre_prestador']) ?></h3>
                  <span class="cat-tag"><?= $p['icono'] ?> <?= htmlspecialchars($p['nombre_servicio']) ?></span>
                </div>
                <span class="star-tag">
                  <?= $p['total_resenas'] > 0 ? "⭐ {$p['promedio']} ({$p['total_resenas']})" : "🆕 Nuevo" ?>
                </span>
              </div>

              <p style="font-weight:600; color:#0f4c81; font-size:0.93rem; margin-bottom:0.4rem;">
                <?= htmlspecialchars($p['especialidad']) ?>
              </p>
              <p style="font-size:0.88rem; color:#475569;">
                <?= htmlspecialchars($p['experiencia']) ?>
              </p>

              <div class="zone-list">
                <?php foreach (explode(',', $p['zona_cobertura']) as $z_item): ?>
                  <span class="zone-pill">📍 <?= htmlspecialchars(trim($z_item)) ?></span>
                <?php endforeach; ?>
              </div>
            </div>

            <div class="card-footer">
              <div>
                <span class="price">$<?= number_format($p['tarifa'], 2) ?> MXN</span>
                <small style="display:block; color:#64748b;"><?= htmlspecialchars($p['tipo_tarifa']) ?></small>
              </div>
              <a href="perfil_prestador.php?id=<?= $p['ID_usuario'] ?>" class="btn btn-primary">Ver Perfil</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </main>

  <footer class="footer">
    <strong>HogarSeguro (MVP)</strong> — Universidad Tecnológica de Tabasco (UTTAB) • Villahermosa, Tabasco.
  </footer>
</body>
</html>

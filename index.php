<?php
session_start();
if (isset($_SESSION['ID_usuario'])) {
    header("Location: " . ($_SESSION['rol'] === 'prestador' ? 'panel_prestador.php' : 'catalogo.php'));
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>HogarSeguro | Bienvenida - UTTAB</title>
  <link rel="stylesheet" href="CSS/Login.css">
</head>
<body class="auth-body">
  <main class="auth-container welcome-container">
    <div class="logo-box">
      <span class="logo-icon">🏠</span>
      <span>HogarSeguro</span>
    </div>
    <h1>Servicios domésticos confiables para tu hogar</h1>
    <p class="subtitle">
      Plataforma MVP de economía colaborativa local. Conecta directamente con prestadores independientes
      de limpieza, plomería, electricidad, reparaciones y cuidado de personas en Tabasco.
    </p>

    <div class="features-row">
      <div class="mini-card">
        <h4>👥 Registro por Roles</h4>
        <p>Acceso diferenciado para Clientes y Prestadores con contraseñas protegidas (OWASP).</p>
      </div>
      <div class="mini-card">
        <h4>📍 Cobertura Manual</h4>
        <p>Filtra trabajadores por municipio o colonia sin rastreo GPS invasivo.</p>
      </div>
      <div class="mini-card">
        <h4>⭐ Reseñas Reales</h4>
        <p>Consulta calificaciones de 1 a 5 estrellas antes de contactar directamente.</p>
      </div>
    </div>

    <div style="display:flex; gap:0.85rem; justify-content:center; flex-wrap:wrap; margin-top:1.25rem;">
      <a href="login.php" class="btn btn-secondary">Iniciar Sesión</a>
      <a href="registro.php" class="btn btn-outline">Crear Cuenta Nueva</a>
      <a href="catalogo.php" class="btn btn-outline">Explorar Catálogo</a>
    </div>

    <p class="auth-footer">
      Universidad Tecnológica de Tabasco (UTTAB) • División Académica de TIC
    </p>
  </main>
</body>
</html>

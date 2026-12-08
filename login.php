<?php
session_start();
$error = $_GET['error'] ?? '';
$success = $_GET['success'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar Sesión | HogarSeguro</title>
  <link rel="stylesheet" href="CSS/Login.css">
</head>
<body class="auth-body">
  <main class="auth-container">
    <div class="logo-box">
      <span class="logo-icon">🏠</span>
      <span>HogarSeguro</span>
    </div>
    <h2>Iniciar Sesión</h2>
    <p class="subtitle">Ingresa tus credenciales para acceder a tu cuenta.</p>

    <?php if ($error): ?>
      <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form action="logeo.php" method="POST" id="formLogin">
      <div class="form-group">
        <label for="correo">Correo electrónico</label>
        <input type="email" id="correo" name="correo" class="form-control" placeholder="ejemplo@hogarseguro.mx" required>
      </div>

      <div class="form-group">
        <label for="contrasena">Contraseña</label>
        <input type="password" id="contrasena" name="contrasena" class="form-control" placeholder="••••••••" required>
      </div>

      <button type="submit" class="btn btn-primary">Entrar</button>
    </form>

    <div style="margin-top:1rem; padding:0.75rem; background:#f8fafc; border-radius:8px; font-size:0.8rem; color:#475569; text-align:left;">
      <strong>Cuentas de prueba (Contraseña: <code>123456</code>):</strong><br>
      • Cliente: <code>maria.cliente@hogarseguro.mx</code><br>
      • Prestador: <code>carlos.plomeria@hogarseguro.mx</code>
    </div>

    <div class="auth-footer">
      ¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a><br>
      <a href="index.php" style="font-weight:400; font-size:0.82rem;">← Volver al inicio</a>
    </div>
  </main>
  <script src="JS/validaciones.js"></script>
</body>
</html>

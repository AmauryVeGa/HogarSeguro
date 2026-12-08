<?php
session_start();
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Crear Cuenta | HogarSeguro</title>
  <link rel="stylesheet" href="CSS/Login.css">
</head>
<body class="auth-body">
  <main class="auth-container">
    <div class="logo-box">
      <span class="logo-icon">🏠</span>
      <span>HogarSeguro</span>
    </div>
    <h2>Registro de Usuario</h2>
    <p class="subtitle">Selecciona tu rol para configurar tu experiencia en la plataforma.</p>

    <?php if ($error): ?>
      <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form action="procesar_registro.php" method="POST" id="formRegistro">
      <div class="form-group">
        <label for="rol">Tipo de cuenta (Rol)</label>
        <select id="rol" name="rol" class="form-control" required>
          <option value="cliente">🏠 Cliente (Busco servicios para mi hogar)</option>
          <option value="prestador">🛠️ Prestador de Servicios (Ofrezco mis habilidades)</option>
        </select>
      </div>

      <div class="form-group">
        <label for="nombre">Nombre completo</label>
        <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Ej. Emmanuel Hernández García" required>
      </div>

      <div class="form-group">
        <label for="correo">Correo electrónico</label>
        <input type="email" id="correo" name="correo" class="form-control" placeholder="correo@ejemplo.com" required>
      </div>

      <div class="form-group">
        <label for="telefono">Teléfono / WhatsApp (10 dígitos)</label>
        <input type="tel" id="telefono" name="telefono" class="form-control" placeholder="9931234567" required>
      </div>

      <div class="form-group">
        <label for="contrasena">Contraseña (mínimo 6 caracteres)</label>
        <input type="password" id="contrasena" name="contrasena" class="form-control" minlength="6" required>
      </div>

      <button type="submit" class="btn btn-primary">Crear Cuenta</button>
    </form>

    <div class="auth-footer">
      ¿Ya tienes una cuenta? <a href="login.php">Inicia sesión aquí</a>
    </div>
  </main>
  <script src="JS/validaciones.js"></script>
</body>
</html>

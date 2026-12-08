// ============================================================================
// JS/validaciones.js - Validación de formularios en el cliente (Sección 3.9)
// ============================================================================
document.addEventListener('DOMContentLoaded', () => {
  const formRegistro = document.getElementById('formRegistro');
  if (formRegistro) {
    formRegistro.addEventListener('submit', (e) => {
      const tel = document.getElementById('telefono').value.trim();
      const pass = document.getElementById('contrasena').value;

      if (!/^\d{10}$/.test(tel)) {
        e.preventDefault();
        alert('El teléfono debe contener exactamente 10 dígitos numéricos.');
        return;
      }
      if (pass.length < 6) {
        e.preventDefault();
        alert('La contraseña debe tener al menos 6 caracteres.');
      }
    });
  }
});

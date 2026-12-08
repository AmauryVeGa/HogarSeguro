-- ============================================================================
-- BASE DE DATOS: hogarseguro
-- Proyecto HogarSeguro - Universidad Tecnológica de Tabasco (UTTAB)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS hogarseguro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hogarseguro;

-- Tabla: Usuarios (RF01, RF02, RF03)
CREATE TABLE Usuarios (
    ID_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    correo VARCHAR(150) NOT NULL UNIQUE,
    contrasena_protegida VARCHAR(255) NOT NULL,
    rol ENUM('cliente', 'prestador') NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabla: Servicios (RF08 - Categorías)
CREATE TABLE Servicios (
    ID_servicio INT AUTO_INCREMENT PRIMARY KEY,
    nombre_servicio VARCHAR(80) NOT NULL UNIQUE,
    icono VARCHAR(10) DEFAULT '🛠️',
    descripcion TEXT NOT NULL
) ENGINE=InnoDB;

-- Tabla: Perfiles_profesionales (RF04, RF05, RF06, RF07)
CREATE TABLE Perfiles_profesionales (
    ID_perfil INT AUTO_INCREMENT PRIMARY KEY,
    ID_usuario INT NOT NULL UNIQUE,
    ID_servicio INT NOT NULL,
    especialidad VARCHAR(150) NOT NULL,
    experiencia TEXT NOT NULL,
    tarifa DECIMAL(10, 2) NOT NULL,
    tipo_tarifa ENUM('por hora', 'por servicio') NOT NULL DEFAULT 'por hora',
    zona_cobertura TEXT NOT NULL,
    disponibilidad VARCHAR(120) DEFAULT 'Lunes a Sábado',
    FOREIGN KEY (ID_usuario) REFERENCES Usuarios(ID_usuario) ON DELETE CASCADE,
    FOREIGN KEY (ID_servicio) REFERENCES Servicios(ID_servicio) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Tabla: Calificaciones (RF11, RF12)
CREATE TABLE Calificaciones (
    ID_calificacion INT AUTO_INCREMENT PRIMARY KEY,
    ID_cliente INT NOT NULL,
    ID_prestador INT NOT NULL,
    puntuacion TINYINT NOT NULL CHECK (puntuacion BETWEEN 1 AND 5),
    comentario TEXT NOT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ID_cliente) REFERENCES Usuarios(ID_usuario) ON DELETE CASCADE,
    FOREIGN KEY (ID_prestador) REFERENCES Usuarios(ID_usuario) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Datos iniciales de Categorías de Servicios
INSERT INTO Servicios (nombre_servicio, icono, descripcion) VALUES
('Limpieza General', '🧹', 'Limpieza profunda residencial, desinfección de áreas comunes y organización del hogar.'),
('Plomería', '🔧', 'Reparación de fugas, instalación de tuberías, mantenimiento de tinacos y bombas de agua.'),
('Electricidad', '⚡', 'Instalaciones eléctricas residenciales, centros de carga, luminarias y detección de cortos.'),
('Reparaciones del Hogar', '🛠️', 'Carpintería básica, pintura, impermeabilización, cerrajería y mantenimiento general.'),
('Niñera y Cuidado', '👶', 'Cuidado responsable de niños y acompañamiento a adultos mayores en domicilio.');

-- Usuarios de prueba (Contraseña para todos: 123456 en hash SHA-256 / password_hash)
INSERT INTO Usuarios (nombre, correo, contrasena_protegida, rol, telefono) VALUES
('María Elena Gómez Pérez', 'maria.cliente@hogarseguro.mx', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cliente', '9931122334'),
('Carlos Alberto Méndez Ruiz', 'carlos.plomeria@hogarseguro.mx', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'prestador', '9932456789'),
('Ana Laura Jiménez Torres', 'ana.limpieza@hogarseguro.mx', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'prestador', '9933987654'),
('Roberto Domínguez Chan', 'roberto.electrico@hogarseguro.mx', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'prestador', '9931876543'),
('Sofía del Carmen López', 'sofia.ninera@hogarseguro.mx', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'prestador', '9932345612');

-- Perfiles profesionales iniciales
INSERT INTO Perfiles_profesionales (ID_usuario, ID_servicio, especialidad, experiencia, tarifa, tipo_tarifa, zona_cobertura, disponibilidad) VALUES
(2, 2, 'Plomería Residencial e Hidroneumáticos', '7 años de experiencia en detección de fugas ocultas, instalación de calentadores y mantenimiento de bombas en Tabasco.', 250.00, 'por hora', 'Villahermosa Centro, Tabasco 2000, Atasta, Tamulté', 'Lunes a Sábado (8:00 AM - 6:00 PM)'),
(3, 1, 'Limpieza Profunda y Desinfección de Hogares', '5 años brindando limpieza residencial integral, sanitización de cocinas y baños con productos seguros.', 350.00, 'por servicio', 'Villahermosa Centro, Tabasco 2000, La Venta / Espejo, Nacajuca', 'Lunes a Viernes (7:30 AM - 4:00 PM)'),
(4, 3, 'Instalaciones Eléctricas y Aires Acondicionados', 'Técnico electricista con 9 años de trayectoria en centros de carga 110V/220V, cableado residencial y fallas.', 300.00, 'por hora', 'Villahermosa Centro, Gaviotas, Parrilla, Cárdenas', 'Lunes a Domingo (Urgencias y citas)'),
(5, 5, 'Niñera Certificada en Primeros Auxilios', 'Licenciada en Educación Preescolar con 4 años de experiencia cuidando menores de 1 a 10 años.', 180.00, 'por hora', 'Tabasco 2000, Villahermosa Centro, Nacajuca', 'Lunes a Sábado (Horarios flexibles)');

-- Calificaciones iniciales
INSERT INTO Calificaciones (ID_cliente, ID_prestador, puntuacion, comentario) VALUES
(1, 2, 5, 'Excelente puntualidad y limpieza al trabajar. Reparó una fuga en la tubería principal en menos de una hora.'),
(1, 3, 5, 'Muy amable, responsable y detallada en la limpieza de cocina y habitaciones. Totalmente recomendable.'),
(1, 4, 4, 'Resolvió un corto circuito en el centro de carga muy rápido y explicó con claridad.');

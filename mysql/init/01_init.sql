SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

CREATE DATABASE IF NOT EXISTS proyecto_web
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE proyecto_web;

CREATE TABLE IF NOT EXISTS productos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(120) NOT NULL,
  categoria VARCHAR(60) NOT NULL,
  descripcion TEXT NOT NULL,
  precio DECIMAL(10,2) NOT NULL,
  icono VARCHAR(20) DEFAULT '⚡',
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS chat_mensajes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario VARCHAR(80) NOT NULL,
  mensaje TEXT NOT NULL,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS contacto_mensajes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(120) NOT NULL,
  correo VARCHAR(150) NOT NULL,
  asunto VARCHAR(150) NOT NULL,
  mensaje TEXT NOT NULL,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO productos (nombre, categoria, descripcion, precio, icono) VALUES
('Desarrollo Web Responsivo', 'Desarrollo', 'Sitios y aplicaciones web modernas adaptadas a móviles, tabletas y escritorio con arquitectura en contenedores.', 8500.00, '🌐'),
('Infraestructura Cloud & Docker', 'Infraestructura', 'Despliegue seguro de servicios Linux, Docker Compose, balanceo de carga y respaldos automatizados.', 6200.00, '🐳'),
('Integración de Bases de Datos', 'Datos', 'Diseño, optimización y administración de bases de datos MySQL con paneles de control y alta disponibilidad.', 5400.00, '🗄️'),
('Sistemas Multilenguaje (PHP + Python)', 'Backend', 'Arquitecturas híbridas que combinan PHP para portales corporativos y Python para microservicios y automatización.', 9800.00, '⚙️'),
('Servidores de Archivos FTP / SFTP', 'Conectividad', 'Configuración de transferencia segura de archivos con control de usuarios y acceso cifrado para equipos.', 3900.00, '🔐'),
('Soporte Técnico y Monitoreo 24/7', 'Soporte', 'Supervisión continua de servidores, actualizaciones de seguridad y atención rápida ante incidencias.', 4200.00, '🛡️');

INSERT INTO chat_mensajes (usuario, mensaje) VALUES
('Soporte NovaTech', '¡Bienvenido al área de chat en vivo! Este chat funciona con Python (Flask) y guarda los mensajes en MySQL.'),
('Soporte NovaTech', 'Escribe tu nombre y tu consulta aquí abajo para probar la conexión en tiempo real.');

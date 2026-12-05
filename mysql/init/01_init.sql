SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

CREATE TABLE IF NOT EXISTS productos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(120) NOT NULL,
  categoria VARCHAR(60) NOT NULL,
  periodo VARCHAR(40) NOT NULL,
  descripcion TEXT NOT NULL,
  beneficios TEXT NOT NULL,
  precio DECIMAL(10,2) NOT NULL,
  destacado TINYINT(1) DEFAULT 0,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS horarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  dia VARCHAR(40) NOT NULL,
  hora VARCHAR(30) NOT NULL,
  clase VARCHAR(80) NOT NULL,
  entrenador VARCHAR(80) NOT NULL,
  nivel VARCHAR(40) NOT NULL,
  cupo INT NOT NULL DEFAULT 18
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS chat_mensajes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario VARCHAR(80) NOT NULL,
  mensaje TEXT NOT NULL,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS contacto_mensajes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(120) NOT NULL,
  correo VARCHAR(150) NOT NULL,
  telefono VARCHAR(30) DEFAULT '',
  interes VARCHAR(120) NOT NULL,
  mensaje TEXT NOT NULL,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO productos (nombre, categoria, periodo, descripcion, beneficios, precio, destacado) VALUES
('Membresía Mensual Iron', 'Membresías', 'Por mes', 'Acceso libre de lunes a sábado al piso de peso libre, máquinas biomecánicas, zona de cardio y vestidores con regaderas.', 'Sin plazo forzoso|Evaluación física inicial incluida|Acceso de 06:00 a 22:00 h', 790.00, 0),
('Membresía Anual Forge', 'Membresías', 'Pago anual', 'Nuestro plan completo para quienes entrenan todo el año: acceso total al gimnasio, clases grupales ilimitadas y seguimiento bimestral.', 'Ahorras 2 meses respecto al pago mensual|Todas las clases grupales incluidas|3 sesiones de ajuste nutricional al año', 7900.00, 1),
('Entrenamiento Personalizado', 'Personalizado', 'Paquete 12 sesiones', 'Programación 1 a 1 con un coach certificado según tus objetivos de hipertrofia, fuerza, recomposición corporal o rendimiento deportivo.', 'Rutina progresiva medida semana a semana|Corrección técnica en cada levantamiento|Control de cargas y marcas personales', 2400.00, 0),
('Clases Grupales: Funcional', 'Clases grupales', 'Mensualidad', 'Circuitos metabólicos con kettlebells, trineo, cuerdas de batalla y barras olímpicas enfocados en resistencia, potencia y movilidad.', 'Grupos reducidos de máximo 18 socios|Horarios matutinos y vespertinos|Adaptable a principiantes y avanzados', 650.00, 0),
('Clases Grupales: Spinning', 'Clases grupales', 'Mensualidad', 'Sesiones de ciclismo indoor de alta cadencia y resistencia progresiva con métricas de ritmo en cabina climatizada.', 'Bicicletas de ajuste micrométrico|Quema calórica y mejora cardiovascular|Sesiones de 50 minutos con calentamiento y vuelta a la calma', 600.00, 0),
('Clases Grupales: Box', 'Clases grupales', 'Mensualidad', 'Acondicionamiento de boxeo técnico con trabajo de costal, manoplas, desplazamientos y fortalecimiento de core.', 'Guantes de préstamo en tu primera clase|Técnica de golpeo y defensa sin contacto obligatorio|Alto gasto energético y control de estrés', 700.00, 0),
('Plan Nutricional Deportivo', 'Nutrición', 'Consulta + seguimiento', 'Menú práctico y personalizado por nuestra nutrióloga deportiva según tus horarios, presupuesto y fase de entrenamiento.', 'Medición antropométrica InBody|Lista de intercambios y recetas rápidas|Revisión de avances cada 21 días', 1100.00, 0);

INSERT INTO horarios (dia, hora, clase, entrenador, nivel, cupo) VALUES
('Lunes a Viernes', '07:00 - 07:50', 'Entrenamiento Funcional', 'Coach Diego Morales', 'Todos los niveles', 18),
('Lunes a Viernes', '08:00 - 08:50', 'Spinning Resistencia', 'Coach Valeria Soto', 'Intermedio', 20),
('Lunes, Miércoles y Viernes', '18:00 - 18:55', 'Box Acondicionamiento', 'Coach Raúl Quintero', 'Todos los niveles', 16),
('Martes y Jueves', '18:30 - 19:20', 'Spinning Intervalos', 'Coach Valeria Soto', 'Alta intensidad', 20),
('Lunes a Viernes', '19:30 - 20:25', 'Funcional Fuerza y Core', 'Coach Diego Morales', 'Intermedio / Avanzado', 18),
('Sábados', '09:00 - 10:00', 'Box Técnico + Circuito', 'Coach Raúl Quintero', 'Abierto a prueba', 20);

INSERT INTO chat_mensajes (usuario, mensaje) VALUES
('Recepción IronForge', '¡Bienvenido a IronForge Fitness! Pregunta aquí por clases de prueba, horarios disponibles o requisitos de inscripción.'),
('Coach Diego Morales', 'Hoy tenemos cupo disponible en Funcional de 19:30 h y Box de 18:00 h. Escríbenos si quieres apartar lugar.');

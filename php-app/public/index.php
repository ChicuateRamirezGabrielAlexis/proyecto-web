<?php
require_once __DIR__ . '/config/db.php';

$productos = [];
$horarios = [];
$categorias = [];
$dbStatus = 'Sin conexión';

try {
    $pdo = getDbConnection();
    $dbStatus = 'MySQL 8 activo';

    $stmtProd = $pdo->query(
        'SELECT id, nombre, categoria, periodo, descripcion, beneficios, precio, destacado
         FROM productos ORDER BY id ASC'
    );
    $productos = $stmtProd->fetchAll();

    foreach ($productos as $p) {
        if (!in_array($p['categoria'], $categorias, true)) {
            $categorias[] = $p['categoria'];
        }
    }

    $stmtHor = $pdo->query(
        'SELECT dia, hora, clase, entrenador, nivel, cupo FROM horarios ORDER BY id ASC'
    );
    $horarios = $stmtHor->fetchAll();
} catch (Throwable $e) {
    $dbStatus = 'Error MySQL';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>IronForge Fitness — Forja tu mejor versión, día tras día.</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@200;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/styles.css">
</head>
<body>
  <canvas id="ambientParticles" aria-hidden="true"></canvas>

  <div class="page-shell">
    <header class="site-header">
      <div class="container header-inner">
        <a href="#inicio" class="brand">
          <img src="/assets/logo.svg" alt="Logotipo IronForge Fitness">
          <span class="brand-wordmark">IronForge Fitness</span>
        </a>

        <button id="navToggle" class="nav-toggle" aria-label="Abrir menú" aria-expanded="false">☰</button>

        <nav id="navRight" class="nav-right" aria-label="Navegación principal">
          <ul class="nav-links">
            <li><a href="#acerca">Acerca de</a></li>
            <li><a href="#productos">Planes</a></li>
            <li><a href="#horarios">Horarios</a></li>
            <li><a href="#entrenadores">Equipo</a></li>
            <li><a href="#organigrama">Organigrama</a></li>
            <li><a href="#mision-vision-valores">Misión</a></li>
            <li><a href="#chat">Chat</a></li>
          </ul>
          <a href="#contacto" class="btn-iris">Clase de prueba</a>
        </nav>
      </div>
    </header>

    <main>
      <!-- Hero Section — Pure #000000 void + weight-400 display + animated particle constellation -->
      <section id="inicio" class="hero-section">
        <div class="container hero-grid">
          <div class="hero-copy">
            <span class="amber-label">IronForge Fitness — Gimnasio y acondicionamiento</span>
            <h1 class="t-display">Forja tu mejor versión.</h1>
            <p class="t-body">
              Día tras día. Entrenamiento de fuerza, clases grupales de funcional, spinning y box, asesoría personalizada y nutrición deportiva en un entorno diseñado para la constancia real.
            </p>
            <div class="hero-actions">
              <a href="#contacto" class="btn-iris">Solicitar clase de prueba</a>
              <a href="#productos" class="btn-ghost">Explorar membresías</a>
            </div>

            <div class="telemetry-row" aria-label="Estado del servidor Docker">
              <div class="telemetry-item">
                <span class="telemetry-label">Portal PHP</span>
                <span class="telemetry-val verdant">PHP <?= htmlspecialchars(PHP_VERSION) ?></span>
              </div>
              <div class="telemetry-item">
                <span class="telemetry-label">Chat Python</span>
                <span id="pythonStatus" class="telemetry-val accent">Comprobando...</span>
              </div>
              <div class="telemetry-item">
                <span class="telemetry-label">Base de datos</span>
                <span class="telemetry-val"><?= htmlspecialchars($dbStatus) ?></span>
              </div>
              <div class="telemetry-item">
                <span class="telemetry-label">Archivos</span>
                <span class="telemetry-val">FTP :21 / SFTP :2222</span>
              </div>
            </div>
          </div>

          <div class="constellation-stage" aria-hidden="true">
            <canvas id="heroConstellation"></canvas>
          </div>
        </div>
      </section>

      <!-- Acerca de — Zigzag: Photo Left / Typography Right -->
      <section id="acerca" class="void-section">
        <div class="container split-grid">
          <div class="split-media">
            <img
              src="/assets/images/gym-strength.jpg"
              alt="Zona de fuerza con barras olímpicas y discos calibrados en IronForge Fitness"
              class="editorial-photo"
              loading="lazy"
            >
          </div>

          <div class="split-text">
            <span class="amber-label">Acerca de nosotros</span>
            <h2 class="t-heading-lg">Entrenamiento sin ruido.</h2>
            <p class="t-body-silver">
              IronForge Fitness reúne equipamiento olímpico de precisión, programación progresiva y entrenadores presentes en piso. Cada socio inicia con una evaluación física completa para entrenar con dirección clara.
            </p>
            <ul class="void-list">
              <li>
                <strong>Piso de fuerza calibrado</strong>
                <span>Racks olímpicos, barras profesionales, mancuernas hasta 50 kg y poleas de carga libre.</span>
              </li>
              <li>
                <strong>Funcional, spinning y box</strong>
                <span>Áreas dedicadas con cupos controlados para garantizar técnica segura y ritmo constante.</span>
              </li>
              <li>
                <strong>Seguimiento nutricional InBody</strong>
                <span>Medición de composición corporal y planes de alimentación prácticos cada 21 días.</span>
              </li>
            </ul>
          </div>
        </div>
      </section>

      <!-- Productos y Servicios — Floating Editorial Grid loaded from MySQL via PHP -->
      <section id="productos" class="void-section">
        <div class="container">
          <div class="split-grid top-align">
            <div>
              <span class="amber-label">Productos y servicios</span>
              <h2 class="t-heading-lg">Planes hechos para avanzar.</h2>
            </div>
            <div>
              <p class="t-body-silver">
                Membresías mensuales y anuales, entrenamiento personalizado, clases grupales y planes nutricionales cargados en tiempo real desde nuestra base de datos MySQL mediante PHP.
              </p>
              <div class="filter-row" role="group" aria-label="Filtrar planes por categoría">
                <button type="button" class="filter-link active" data-filter="all">Todos</button>
                <?php foreach ($categorias as $cat): ?>
                  <button type="button" class="filter-link" data-filter="<?= htmlspecialchars($cat) ?>">
                    <?= htmlspecialchars($cat) ?>
                  </button>
                <?php endforeach; ?>
              </div>
            </div>
          </div>

          <div class="catalog-list">
            <?php if (empty($productos)): ?>
              <article class="plan-block">
                <span class="iris-label">Sin registros</span>
                <h3 class="t-subheading">Catálogo en inicialización</h3>
                <p class="t-body-silver">Verifica que el contenedor MySQL haya cargado el script inicial de IronForge Fitness.</p>
              </article>
            <?php else: ?>
              <?php foreach ($productos as $prod): ?>
                <?php
                  $isFeatured = ((int)$prod['destacado']) === 1;
                  $beneficios = array_filter(array_map('trim', explode('|', (string)$prod['beneficios'])));
                ?>
                <article class="plan-block" data-category="<?= htmlspecialchars($prod['categoria']) ?>">
                  <span class="iris-label"><?= htmlspecialchars($prod['categoria']) ?><?= $isFeatured ? ' — Recomendado' : '' ?></span>
                  <h3 class="t-subheading"><?= htmlspecialchars($prod['nombre']) ?></h3>
                  <div class="plan-price-row">
                    <span class="plan-price<?= $isFeatured ? ' highlighted' : '' ?>">$<?= number_format((float)$prod['precio'], 0) ?> MXN</span>
                    <span class="plan-period"><?= htmlspecialchars($prod['periodo']) ?></span>
                  </div>
                  <p class="t-body-silver"><?= htmlspecialchars($prod['descripcion']) ?></p>
                  <ul class="plan-benefits">
                    <?php foreach ($beneficios as $item): ?>
                      <li><?= htmlspecialchars($item) ?></li>
                    <?php endforeach; ?>
                  </ul>
                  <div>
                    <a
                      href="#contacto"
                      class="btn-ghost"
                      data-select-plan="<?= htmlspecialchars($prod['nombre']) ?>"
                    >Elegir este plan</a>
                  </div>
                </article>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
      </section>

      <!-- Horarios — Zigzag: Text Left / Photo Right -->
      <section id="horarios" class="void-section">
        <div class="container">
          <div class="split-grid">
            <div class="split-text">
              <span class="amber-label">Horarios de clases grupales</span>
              <h2 class="t-heading-lg">Ritmo semanal.</h2>
              <p class="t-body-silver">
                Sesiones matutinas, vespertinas y sabatinas de funcional, spinning y box sincronizadas desde MySQL. Lunes a viernes de 06:00 a 22:00 h y sábados de 07:00 a 16:00 h.
              </p>
              <a href="#chat" class="btn-ghost">Consultar cupo en el chat</a>
            </div>

            <div class="split-media">
              <img
                src="/assets/images/gym-conditioning.jpg"
                alt="Área de boxeo y acondicionamiento funcional en IronForge Fitness"
                class="editorial-photo"
                loading="lazy"
              >
            </div>
          </div>

          <div class="schedule-list" aria-label="Calendario semanal de clases">
            <?php if (empty($horarios)): ?>
              <p class="t-body-silver">No hay horarios cargados todavía en la base de datos.</p>
            <?php else: ?>
              <?php foreach ($horarios as $h): ?>
                <div class="schedule-row">
                  <span class="schedule-day"><?= htmlspecialchars($h['dia']) ?></span>
                  <span class="schedule-time"><?= htmlspecialchars($h['hora']) ?></span>
                  <span class="schedule-class"><?= htmlspecialchars($h['clase']) ?></span>
                  <span class="schedule-coach"><?= htmlspecialchars($h['entrenador']) ?></span>
                  <span class="schedule-spots"><?= (int)$h['cupo'] ?> lugares</span>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
      </section>

      <!-- Entrenadores — Exact Dala Team Member Cards (24px portrait, #8052ff role, 27px white name) -->
      <section id="entrenadores" class="void-section">
        <div class="container">
          <div class="split-grid top-align">
            <div>
              <span class="amber-label">Equipo de coaches</span>
              <h2 class="t-heading-lg">Quién guía tu proceso.</h2>
            </div>
            <div>
              <p class="t-body-silver">
                Entrenadores certificados en fuerza, ciclismo indoor, boxeo técnico y nutrición deportiva enfocados en tu progresión segura.
              </p>
            </div>
          </div>

          <div class="team-grid">
            <article class="team-card">
              <img src="/assets/images/coach-diego.jpg" alt="Retrato de Diego Morales, Head Coach" class="team-photo" loading="lazy">
              <span class="iris-label">Head Coach — Fuerza y Funcional</span>
              <h3 class="team-name">Diego Morales</h3>
              <p class="team-bio">Especialista en levantamiento olímpico, prevención de lesiones y periodización de fuerza.</p>
            </article>

            <article class="team-card">
              <img src="/assets/images/coach-valeria.jpg" alt="Retrato de Valeria Soto, Coach de Spinning" class="team-photo" loading="lazy">
              <span class="iris-label">Coach de Spinning</span>
              <h3 class="team-name">Valeria Soto</h3>
              <p class="team-bio">Certificada en ciclismo indoor por zonas cardiacas y entrenamiento de resistencia.</p>
            </article>

            <article class="team-card">
              <img src="/assets/images/coach-raul.jpg" alt="Retrato de Raúl Quintero, Coach de Box" class="team-photo" loading="lazy">
              <span class="iris-label">Coach de Box</span>
              <h3 class="team-name">Raúl Quintero</h3>
              <p class="team-bio">Acondicionamiento metabólico, técnica limpia de golpeo y trabajo de coordinación.</p>
            </article>

            <article class="team-card">
              <img src="/assets/images/coach-paola.jpg" alt="Retrato de Paola Cárdenas, Nutrióloga Deportiva" class="team-photo" loading="lazy">
              <span class="iris-label">Nutrióloga Deportiva</span>
              <h3 class="team-name">Paola Cárdenas</h3>
              <p class="team-bio">Planes nutricionales prácticos para recomposición corporal y alto rendimiento.</p>
            </article>
          </div>

          <div class="carousel-dots" role="tablist" aria-label="Destacar entrenador">
            <button type="button" class="carousel-dot active" aria-label="Diego Morales"></button>
            <button type="button" class="carousel-dot" aria-label="Valeria Soto"></button>
            <button type="button" class="carousel-dot" aria-label="Raúl Quintero"></button>
            <button type="button" class="carousel-dot" aria-label="Paola Cárdenas"></button>
          </div>
        </div>
      </section>

      <!-- Organigrama — Exact 4-tier hierarchy floating on void -->
      <section id="organigrama" class="void-section">
        <div class="container">
          <span class="amber-label">Estructura interna</span>
          <h2 class="t-heading-lg">Organigrama.</h2>

          <div class="org-flow">
            <div class="org-step">
              <span class="iris-label">Nivel 1 — Dirección</span>
              <div>
                <h3 class="org-title">Director General</h3>
                <p class="org-person">Lic. Ricardo Mendoza</p>
                <p class="t-body-silver">Visión estratégica, estándares del centro de acondicionamiento y desarrollo de alianzas.</p>
              </div>
            </div>

            <div class="org-step">
              <span class="iris-label">Nivel 2 — Operación</span>
              <div>
                <h3 class="org-title">Gerente de Operaciones</h3>
                <p class="org-person">Ing. Sofía Navarro</p>
                <p class="t-body-silver">Gestión de instalaciones, mantenimiento de equipo, coordinación de horarios y finanzas.</p>
              </div>
            </div>

            <div class="org-step">
              <span class="iris-label">Nivel 3 — Entrenamiento</span>
              <div>
                <h3 class="org-title">Head Coach / Entrenadores</h3>
                <p class="org-person">Diego Morales, Valeria Soto, Raúl Quintero y Paola Cárdenas</p>
                <p class="t-body-silver">Metodología deportiva, clases de funcional, spinning y box, entrenamiento personalizado y nutrición.</p>
              </div>
            </div>

            <div class="org-step">
              <span class="iris-label">Nivel 4 — Servicio</span>
              <div>
                <h3 class="org-title">Recepción y Atención a Socios</h3>
                <p class="org-person">Andrea López y equipo de mostrador</p>
                <p class="t-body-silver">Inscripciones, agenda de clases de prueba, control de acceso y atención en vivo mediante chat.</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Misión, Visión y Valores — Pure Typographic Void Composition -->
      <section id="mision-vision-valores" class="void-section">
        <div class="container">
          <span class="amber-label">Filosofía IronForge</span>
          <h2 class="t-heading-lg">Misión, visión y valores.</h2>

          <div class="mvv-stack">
            <article class="mvv-item">
              <span class="iris-label">Misión</span>
              <h3>Fuerza sostenible.</h3>
              <p class="t-body-silver">
                Ofrecer un centro de entrenamiento equipado, seguro y exigente donde cada persona desarrolle fuerza, salud y disciplina con guía profesional real en cada sesión.
              </p>
            </article>

            <article class="mvv-item">
              <span class="iris-label">Visión</span>
              <h3>Referente regional.</h3>
              <p class="t-body-silver">
                Consolidarnos como el gimnasio de mayor nivel técnico por la preparación de nuestros coaches, el cuidado de nuestra comunidad y el seguimiento medible de resultados.
              </p>
            </article>

            <article class="mvv-item">
              <span class="iris-label">Valores</span>
              <h3>Principios diarios.</h3>
              <ul class="mvv-values">
                <li><strong>Constancia:</strong> el progreso nace del esfuerzo diario bien dirigido.</li>
                <li><strong>Técnica:</strong> priorizamos la ejecución segura antes que la carga.</li>
                <li><strong>Respeto:</strong> cuidamos el equipo, el tiempo y a cada compañero.</li>
                <li><strong>Claridad:</strong> membresías transparentes sin letras pequeñas.</li>
              </ul>
            </article>
          </div>
        </div>
      </section>

      <!-- Área de Chat — Python (Flask) + MySQL -->
      <section id="chat" class="void-section">
        <div class="container split-grid top-align">
          <div class="split-text">
            <span class="amber-label">Área de chat — Python + MySQL</span>
            <h2 class="t-heading-lg">Pregunta en vivo.</h2>
            <p class="t-body-silver">
              Conversa con recepción y coaches sobre horarios, cupos o membresías. Este módulo corre en un contenedor <strong>Python (Flask)</strong> conectado a <strong>MySQL</strong> a través de la red privada <code>backend_db_net</code>.
            </p>
            <div class="quick-links">
              <button type="button" class="btn-ghost" data-quick-msg="¿Hay lugar disponible para la clase de Box de hoy a las 18:00?">Cupo en Box</button>
              <button type="button" class="btn-ghost" data-quick-msg="¿Qué necesito llevar para mi clase de prueba gratuita?">Clase de prueba</button>
              <button type="button" class="btn-ghost" data-quick-msg="¿La membresía anual incluye Spinning y Funcional?">Membresía Anual</button>
            </div>
            <p id="chatFeedback" class="feedback-line" role="status"></p>
          </div>

          <div>
            <div id="chatMessages" class="chat-stream" aria-live="polite">
              <div class="chat-entry"><p class="chat-text">Cargando conversación...</p></div>
            </div>

            <form id="chatForm" class="chat-input-row">
              <div class="field-group">
                <label for="chatUsuario">Nombre</label>
                <input type="text" id="chatUsuario" placeholder="Tu nombre" maxlength="80" required>
              </div>
              <div class="field-group">
                <label for="chatMensaje">Mensaje</label>
                <input type="text" id="chatMensaje" placeholder="Escribe tu consulta..." maxlength="1000" required>
              </div>
              <button type="submit" class="btn-iris">Enviar</button>
            </form>
          </div>
        </div>
      </section>

      <!-- Contacto e Inscripción / Clase de Prueba — PHP + MySQL -->
      <section id="contacto" class="void-section">
        <div class="container split-grid top-align">
          <div class="split-text">
            <span class="amber-label">Contacto e inscripción — PHP + MySQL</span>
            <h2 class="t-heading-lg">Empieza hoy.</h2>
            <p class="t-body-silver">
              Agenda tu clase de prueba gratuita o solicita inscripción a cualquier plan. Tu solicitud se procesa mediante <strong>PHP</strong> y se guarda en <strong>MySQL</strong>.
            </p>

            <ul class="void-list">
              <li>
                <strong>Blvd. Universitario #420</strong>
                <span>Zona Industrial Norte · Lunes a viernes 06:00 a 22:00 h, sábados 07:00 a 16:00 h.</span>
              </li>
              <li>
                <strong>Atención directa</strong>
                <span>(667) 555-0194 — recepcion@ironforgefitness.mx</span>
              </li>
              <li>
                <strong>Infraestructura Docker (192.168.1.90)</strong>
                <span>Web :80, phpMyAdmin :8080, FTP :21, SFTP :2222 — Redes separadas frontend_net / backend_db_net y credenciales protegidas en .env.</span>
              </li>
            </ul>
          </div>

          <form id="contactForm" class="void-form">
            <div class="form-grid-2">
              <div class="field-group">
                <label for="contactoNombre">Nombre completo</label>
                <input type="text" id="contactoNombre" placeholder="Ej. Carlos Ramírez" required>
              </div>
              <div class="field-group">
                <label for="contactoTelefono">Teléfono (opcional)</label>
                <input type="tel" id="contactoTelefono" placeholder="667 123 4567">
              </div>
            </div>

            <div class="form-grid-2">
              <div class="field-group">
                <label for="contactoCorreo">Correo electrónico</label>
                <input type="email" id="contactoCorreo" placeholder="correo@ejemplo.com" required>
              </div>
              <div class="field-group">
                <label for="contactoInteres">Plan o servicio</label>
                <select id="contactoInteres" required>
                  <option value="Clase de prueba gratuita">Clase de prueba gratuita</option>
                  <option value="Membresía Mensual Iron">Membresía Mensual Iron</option>
                  <option value="Membresía Anual Forge">Membresía Anual Forge</option>
                  <option value="Entrenamiento Personalizado">Entrenamiento Personalizado</option>
                  <option value="Clases Grupales: Funcional">Clases Grupales: Funcional</option>
                  <option value="Clases Grupales: Spinning">Clases Grupales: Spinning</option>
                  <option value="Clases Grupales: Box">Clases Grupales: Box</option>
                  <option value="Plan Nutricional Deportivo">Plan Nutricional Deportivo</option>
                  <option value="Inscripción / Información general">Inscripción / Información general</option>
                </select>
              </div>
            </div>

            <div class="field-group">
              <label for="contactoMensaje">Horario preferido o comentarios</label>
              <textarea id="contactoMensaje" rows="3" placeholder="Cuéntanos qué día y hora prefieres para tu visita o evaluación..." required></textarea>
            </div>

            <div>
              <button type="submit" class="btn-iris">Solicitar acceso</button>
            </div>
            <p id="contactFeedback" class="feedback-line" role="status"></p>
          </form>
        </div>
      </section>
    </main>

    <footer class="site-footer">
      <div class="container footer-inner">
        <a href="#inicio" class="brand">
          <img src="/assets/logo.svg" alt="IronForge Fitness">
          <span class="brand-wordmark">IronForge Fitness — Forja tu mejor versión, día tras día.</span>
        </a>
        <p class="footer-meta">&copy; <?= date('Y') ?> IronForge Fitness · PHP + Python + MySQL + FTP/SFTP sobre Docker</p>
      </div>
    </footer>
  </div>

  <script src="/assets/app.js"></script>
</body>
</html>

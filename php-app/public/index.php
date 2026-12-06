<?php
require_once __DIR__ . '/config/db.php';

$productos = [];
$horarios = [];
$categorias = [];
$dbStatus = 'Sin conexión';

try {
    $pdo = getDbConnection();
    $dbStatus = 'MySQL 8 Activo';

    $stmtProd = $pdo->query(
        'SELECT id, nombre, categoria, periodo, descripcion, beneficios, precio, destacado
         FROM productos ORDER BY destacado DESC, id ASC'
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
    $dbStatus = 'Revisar MySQL';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>IronForge Fitness | Forja tu mejor versión, día tras día.</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/styles.css">
</head>
<body>
  <!-- Floating Glass Navigation -->
  <div class="header-wrap">
    <header id="siteHeader" class="site-header">
      <div class="header-inner">
        <a href="#inicio" class="brand">
          <img src="/assets/logo.svg" alt="Logotipo IronForge Fitness">
          <div class="brand-text">
            <span class="brand-name">IronForge Fitness</span>
            <span class="brand-tag">Athletic Club</span>
          </div>
        </a>

        <button id="navToggle" class="nav-toggle" aria-label="Abrir menú" aria-expanded="false">☰</button>

        <nav id="navRight" class="nav-right" aria-label="Navegación principal">
          <ul class="nav-links">
            <li><a href="#acerca">Acerca de</a></li>
            <li><a href="#productos">Planes</a></li>
            <li><a href="#horarios">Horarios</a></li>
            <li><a href="#entrenadores">Coaches</a></li>
            <li><a href="#organigrama">Organigrama</a></li>
            <li><a href="#mision-vision-valores">Misión</a></li>
            <li><a href="#chat">Chat</a></li>
          </ul>
          <a href="#contacto" class="btn btn-primary btn-sm">Clase Gratis</a>
        </nav>
      </div>
    </header>
  </div>

  <main>
    <!-- Full-Bleed Cinematic Hero -->
    <section id="inicio" class="hero">
      <div class="hero-backdrop" aria-hidden="true">
        <img src="/assets/images/hero-gym.jpg" alt="">
        <div class="hero-scrim"></div>
      </div>
      <canvas id="heroParticles" aria-hidden="true"></canvas>

      <div class="container hero-content">
        <div class="hero-copy">
          <div class="hero-pill">
            <span class="hero-pill-dot"></span>
            <span>Pase de prueba gratuito disponible hoy · Lunes a Sábado</span>
          </div>
          <h1 class="hero-title">
            Forja tu mejor versión, <span>día tras día.</span>
          </h1>
          <p class="hero-sub">
            El centro de acondicionamiento físico diseñado para transformar tu fuerza y energía. Racks olímpicos, funcional, spinning, box, entrenamiento personalizado y nutrición deportiva en un solo club.
          </p>
          <div class="hero-ctas">
            <a href="#contacto" class="btn btn-primary">Reservar pase gratis</a>
            <a href="#productos" class="btn btn-glass">Ver planes desde $600 MXN</a>
          </div>
        </div>

        <div class="proof-bar">
          <div class="proof-cell">
            <span class="proof-value amber">+850</span>
            <span class="proof-label">Socios entrenando activamente</span>
          </div>
          <div class="proof-cell">
            <span class="proof-value">1,200 m²</span>
            <span class="proof-label">Fuerza, funcional, spinning y box</span>
          </div>
          <div class="proof-cell">
            <span class="proof-value">06:00 – 22:00</span>
            <span class="proof-label">Horario amplio sin filas ni esperas</span>
          </div>
          <div class="proof-cell">
            <span id="pythonStatus" class="proof-value live">Conectando servicios...</span>
            <span class="proof-label">PHP <?= htmlspecialchars(PHP_VERSION) ?> · Python · <?= htmlspecialchars($dbStatus) ?></span>
          </div>
        </div>
      </div>
    </section>

    <!-- Acerca de & Bento Facilities Showcase -->
    <section id="acerca" class="section section-aura">
      <div class="container">
        <div class="section-head reveal">
          <div>
            <span class="eyebrow">Acerca de IronForge Fitness</span>
            <h2 class="section-title">Instalaciones de nivel profesional</h2>
          </div>
          <p class="section-desc">
            Cada zona está equipada y separada para que entrenes con concentración, técnica segura y coaches presentes en piso desde el primer día.
          </p>
        </div>

        <div class="bento-grid reveal">
          <article class="bento-card tall">
            <img src="/assets/images/gym-strength.jpg" alt="Zona de fuerza con racks olímpicos y discos calibrados" loading="lazy">
            <div class="bento-overlay">
              <span class="bento-chip">Zona principal</span>
              <h3>Piso de Fuerza y Peso Libre</h3>
              <p>Barras olímpicas calibradas, racks de sentadilla, plataformas de peso muerto, mancuernas hasta 50 kg y poleas de carga libre.</p>
            </div>
          </article>

          <article class="bento-card">
            <img src="/assets/images/gym-conditioning.jpg" alt="Zona de boxeo y entrenamiento funcional con kettlebells" loading="lazy">
            <div class="bento-overlay">
              <span class="bento-chip amber">Alta intensidad</span>
              <h3>Boxeo y Acondicionamiento</h3>
              <p>Costales profesionales, kettlebells, trineos de empuje y circuitos metabólicos con cupo reducido.</p>
            </div>
          </article>

          <article class="bento-card">
            <img src="/assets/images/gym-spinning.jpg" alt="Cabina de spinning con iluminación profesional" loading="lazy">
            <div class="bento-overlay">
              <span class="bento-chip">Cardio inmersivo</span>
              <h3>Cabina de Spinning Pro</h3>
              <p>20 bicicletas de ajuste milimétrico, climatización dedicada y sesiones de resistencia por intervalos.</p>
            </div>
          </article>
        </div>

        <div class="highlights-strip reveal">
          <div class="highlight-box">
            <div class="icon-badge">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M2 12h20"/><circle cx="12" cy="12" r="9"/></svg>
            </div>
            <div>
              <h4>Evaluación física inicial</h4>
              <p>Medición de fuerza, postura y composición corporal InBody incluida al activar tu plan.</p>
            </div>
          </div>

          <div class="highlight-box">
            <div class="icon-badge amber">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
            </div>
            <div>
              <h4>Coaches activos en piso</h4>
              <p>Corrección técnica real y progresión de cargas sin importar si eres principiante o avanzado.</p>
            </div>
          </div>

          <div class="highlight-box">
            <div class="icon-badge emerald">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>
            </div>
            <div>
              <h4>Sin plazos forzosos</h4>
              <p>Membresías transparentes, sin cuotas ocultas y con cambio flexible entre programas.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Productos y Servicios (Dinámico desde MySQL vía PHP) -->
    <section id="productos" class="section">
      <div class="container">
        <div class="section-head reveal">
          <div>
            <span class="eyebrow">Membresías y servicios</span>
            <h2 class="section-title">Elige el plan que impulsa tu meta</h2>
          </div>

          <div class="filter-pills" role="group" aria-label="Filtrar planes por categoría">
            <button type="button" class="filter-pill active" data-filter="all">Todos</button>
            <?php foreach ($categorias as $cat): ?>
              <button type="button" class="filter-pill" data-filter="<?= htmlspecialchars($cat) ?>">
                <?= htmlspecialchars($cat) ?>
              </button>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="pricing-grid reveal">
          <?php if (empty($productos)): ?>
            <article class="price-card">
              <span class="price-cat">Base de datos</span>
              <h3>Catálogo en inicialización</h3>
              <p class="price-desc">Verifica que MySQL haya cargado el script inicial de IronForge Fitness.</p>
            </article>
          <?php else: ?>
            <?php foreach ($productos as $prod): ?>
              <?php
                $isFeatured = ((int)$prod['destacado']) === 1;
                $beneficios = array_filter(array_map('trim', explode('|', (string)$prod['beneficios'])));
              ?>
              <article class="price-card<?= $isFeatured ? ' featured' : '' ?>" data-category="<?= htmlspecialchars($prod['categoria']) ?>">
                <?php if ($isFeatured): ?>
                  <span class="featured-ribbon">Más popular · Ahorra 2 meses</span>
                <?php endif; ?>
                <span class="price-cat"><?= htmlspecialchars($prod['categoria']) ?></span>
                <h3><?= htmlspecialchars($prod['nombre']) ?></h3>
                <div class="price-amount">
                  <span class="price-num">$<?= number_format((float)$prod['precio'], 0) ?></span>
                  <span class="price-currency">MXN · <?= htmlspecialchars($prod['periodo']) ?></span>
                </div>
                <p class="price-desc"><?= htmlspecialchars($prod['descripcion']) ?></p>
                <ul class="price-features">
                  <?php foreach ($beneficios as $item): ?>
                    <li>
                      <span class="check-dot" aria-hidden="true">✓</span>
                      <span><?= htmlspecialchars($item) ?></span>
                    </li>
                  <?php endforeach; ?>
                </ul>
                <div class="price-cta">
                  <a
                    href="#contacto"
                    class="btn <?= $isFeatured ? 'btn-primary' : 'btn-glass' ?> btn-full"
                    data-select-plan="<?= htmlspecialchars($prod['nombre']) ?>"
                  >Elegir este plan</a>
                </div>
              </article>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <!-- Horarios de Clases (Dinámico desde MySQL vía PHP) -->
    <section id="horarios" class="section section-aura">
      <div class="container">
        <div class="section-head reveal">
          <div>
            <span class="eyebrow">Horarios grupales</span>
            <h2 class="section-title">Agenda semanal de clases</h2>
          </div>
          <p class="section-desc">
            Entrena en grupos reducidos con cupo controlado. Selecciona cualquier sesión para apartar tu lugar de prueba.
          </p>
        </div>

        <div class="schedule-panel reveal">
          <?php if (empty($horarios)): ?>
            <div class="schedule-row">
              <span class="sched-day">No hay horarios disponibles todavía.</span>
            </div>
          <?php else: ?>
            <?php foreach ($horarios as $h): ?>
              <div class="schedule-row">
                <span class="sched-day"><?= htmlspecialchars($h['dia']) ?></span>
                <span class="sched-time"><?= htmlspecialchars($h['hora']) ?></span>
                <div class="sched-class">
                  <strong><?= htmlspecialchars($h['clase']) ?></strong>
                  <span class="sched-level"><?= htmlspecialchars($h['nivel']) ?></span>
                </div>
                <span class="sched-coach"><?= htmlspecialchars($h['entrenador']) ?></span>
                <span class="spots-pill"><?= (int)$h['cupo'] ?> lugares</span>
                <a
                  href="#contacto"
                  class="btn btn-glass btn-sm"
                  data-select-class="<?= htmlspecialchars($h['clase'] . ' (' . $h['dia'] . ' ' . $h['hora'] . ')') ?>"
                >Apartar</a>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <!-- Equipo de Coaches -->
    <section id="entrenadores" class="section">
      <div class="container">
        <div class="section-head reveal">
          <div>
            <span class="eyebrow">Equipo certificado</span>
            <h2 class="section-title">Entrena con especialistas reales</h2>
          </div>
          <p class="section-desc">
            Coaches con trayectoria comprobada en fuerza, funcional, ciclismo indoor, boxeo y nutrición deportiva.
          </p>
        </div>

        <div class="coaches-grid reveal">
          <article class="coach-card">
            <div class="coach-media">
              <img src="/assets/images/coach-diego.jpg" alt="Diego Morales, Head Coach" loading="lazy">
              <div class="coach-fade"></div>
            </div>
            <div class="coach-body">
              <span class="coach-role">Head Coach · Fuerza y Funcional</span>
              <h3>Diego Morales</h3>
              <p>Especialista en levantamiento olímpico, periodización de fuerza y prevención de lesiones.</p>
            </div>
          </article>

          <article class="coach-card">
            <div class="coach-media">
              <img src="/assets/images/coach-valeria.jpg" alt="Valeria Soto, Coach de Spinning" loading="lazy">
              <div class="coach-fade"></div>
            </div>
            <div class="coach-body">
              <span class="coach-role">Coach de Spinning</span>
              <h3>Valeria Soto</h3>
              <p>Certificada en ciclismo indoor por zonas cardiacas, resistencia cardiovascular y cadencia.</p>
            </div>
          </article>

          <article class="coach-card">
            <div class="coach-media">
              <img src="/assets/images/coach-raul.jpg" alt="Raúl Quintero, Coach de Box" loading="lazy">
              <div class="coach-fade"></div>
            </div>
            <div class="coach-body">
              <span class="coach-role">Coach de Box</span>
              <h3>Raúl Quintero</h3>
              <p>Técnica de golpeo, acondicionamiento metabólico de alto impacto y control de desplazamientos.</p>
            </div>
          </article>

          <article class="coach-card">
            <div class="coach-media">
              <img src="/assets/images/coach-paola.jpg" alt="Paola Cárdenas, Nutrióloga Deportiva" loading="lazy">
              <div class="coach-fade"></div>
            </div>
            <div class="coach-body">
              <span class="coach-role">Nutrióloga Deportiva</span>
              <h3>Paola Cárdenas</h3>
              <p>Planes de alimentación sostenibles enfocados en recomposición corporal y alto rendimiento.</p>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- Organigrama -->
    <section id="organigrama" class="section section-aura">
      <div class="container">
        <div class="section-head centered reveal">
          <span class="eyebrow">Organización interna</span>
          <h2 class="section-title">Organigrama IronForge Fitness</h2>
          <p class="section-desc">
            Estructura clara orientada a la excelencia operativa y a la atención personalizada de cada socio.
          </p>
        </div>

        <div class="org-tree reveal">
          <div class="org-level">
            <div class="org-node ceo">
              <span class="org-badge">Nivel 1 · Dirección</span>
              <h3>Director General</h3>
              <div class="org-person">Lic. Ricardo Mendoza</div>
              <p>Estrategia del club, estándares de calidad, expansión y alianzas deportivas.</p>
            </div>
          </div>

          <div class="org-line" aria-hidden="true"></div>

          <div class="org-level">
            <div class="org-node">
              <span class="org-badge">Nivel 2 · Operaciones</span>
              <h3>Gerente de Operaciones</h3>
              <div class="org-person">Ing. Sofía Navarro</div>
              <p>Administración de instalaciones, mantenimiento de equipo, coordinación de horarios y finanzas.</p>
            </div>
          </div>

          <div class="org-line" aria-hidden="true"></div>

          <div class="org-level">
            <div class="org-node half">
              <span class="org-badge">Nivel 3 · Entrenamiento</span>
              <h3>Head Coach</h3>
              <div class="org-person">Diego Morales</div>
              <p>Metodología de entrenamiento, evaluaciones InBody y supervisión técnica de piso.</p>
            </div>
            <div class="org-node half">
              <span class="org-badge">Nivel 3 · Disciplinas</span>
              <h3>Entrenadores y Nutrición</h3>
              <div class="org-person">Valeria Soto, Raúl Quintero y Paola Cárdenas</div>
              <p>Clases grupales (funcional, spinning, box), sesiones 1 a 1 y consultas nutricionales.</p>
            </div>
          </div>

          <div class="org-line" aria-hidden="true"></div>

          <div class="org-level">
            <div class="org-node">
              <span class="org-badge">Nivel 4 · Atención directa</span>
              <h3>Recepción y Atención a Socios</h3>
              <div class="org-person">Andrea López y equipo de mostrador</div>
              <p>Inscripciones, clases de prueba, control de acceso diario y soporte en el chat en vivo.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Misión, Visión y Valores -->
    <section id="mision-vision-valores" class="section">
      <div class="container">
        <div class="section-head reveal">
          <div>
            <span class="eyebrow">Identidad y propósito</span>
            <h2 class="section-title">Misión, visión y valores</h2>
          </div>
          <p class="section-desc">
            Nuestra cultura de entrenamiento se sostiene en disciplina diaria, técnica segura y resultados honestos.
          </p>
        </div>

        <div class="mvv-grid reveal">
          <article class="mvv-card">
            <div class="icon-badge">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
            </div>
            <h3>Misión</h3>
            <p>
              Brindar un centro de acondicionamiento equipado, exigente y seguro donde cada persona desarrolle fuerza, salud y constancia con acompañamiento profesional real en cada sesión.
            </p>
          </article>

          <article class="mvv-card">
            <div class="icon-badge amber">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>
            </div>
            <h3>Visión</h3>
            <p>
              Ser el club atlético líder en la región, reconocido por la preparación de sus entrenadores, el cuidado de su comunidad y la evolución medible de cada socio.
            </p>
          </article>

          <article class="mvv-card">
            <div class="icon-badge emerald">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            <h3>Valores</h3>
            <ul class="mvv-list">
              <li><strong>Constancia:</strong> el resultado se construye sesión tras sesión.</li>
              <li><strong>Técnica primero:</strong> ejecución limpia antes que ego.</li>
              <li><strong>Comunidad:</strong> respeto total al espacio y a cada socio.</li>
              <li><strong>Transparencia:</strong> planes claros sin cargos sorpresa.</li>
            </ul>
          </article>
        </div>
      </div>
    </section>

    <!-- Área de Chat en Vivo (Python Flask + MySQL) -->
    <section id="chat" class="section section-aura">
      <div class="container">
        <div class="chat-grid reveal">
          <div>
            <span class="eyebrow">Atención inmediata</span>
            <h2 class="section-title">Habla con recepción y coaches en vivo</h2>
            <p class="section-desc" style="margin-top: 14px;">
              ¿Tienes dudas sobre horarios, cupos de hoy o promociones vigentes? Escríbenos aquí. Cada mensaje es procesado por nuestro microservicio en <strong>Python (Flask)</strong> y almacenado en <strong>MySQL</strong>.
            </p>
            <div class="quick-chips" aria-label="Preguntas frecuentes rápidas">
              <button type="button" class="quick-chip" data-quick-msg="¿Hay lugar disponible para la clase de Box de hoy a las 18:00?">Cupo en Box hoy</button>
              <button type="button" class="quick-chip" data-quick-msg="¿Qué debo llevar para mi clase de prueba gratuita?">Requisitos pase gratis</button>
              <button type="button" class="quick-chip" data-quick-msg="¿La Membresía Anual Forge incluye Spinning y Funcional?">Info Membresía Anual</button>
            </div>
            <p id="chatFeedback" class="feedback" role="status" style="margin-top: 16px;"></p>
          </div>

          <div class="messenger">
            <div class="messenger-head">
              <div class="messenger-title">
                <span class="pulse-online"></span>
                <span>Chat IronForge en Vivo</span>
              </div>
              <span class="tech-pill">Python Flask + MySQL</span>
            </div>

            <div id="chatMessages" class="chat-stream" aria-live="polite">
              <div class="chat-bubble staff">
                <p class="chat-bubble-text">Cargando conversación...</p>
              </div>
            </div>

            <form id="chatForm" class="chat-composer">
              <input type="text" id="chatUsuario" placeholder="Tu nombre" maxlength="80" required aria-label="Tu nombre">
              <input type="text" id="chatMensaje" placeholder="Escribe tu mensaje..." maxlength="1000" required aria-label="Escribe tu mensaje">
              <button type="submit" class="btn btn-primary btn-sm">Enviar</button>
            </form>
          </div>
        </div>
      </div>
    </section>

    <!-- Contacto e Inscripción / Pase VIP (PHP + MySQL) -->
    <section id="contacto" class="section">
      <div class="container">
        <div class="section-head reveal">
          <div>
            <span class="eyebrow">Empieza hoy</span>
            <h2 class="section-title">Activa tu clase de prueba o inscríbete</h2>
          </div>
          <p class="section-desc">
            Deja tus datos y nuestro equipo de recepción confirmará tu horario. Registro procesado con <strong>PHP</strong> y almacenado en <strong>MySQL</strong>.
          </p>
        </div>

        <div class="contact-grid reveal">
          <div class="vip-stack">
            <div class="vip-pass">
              <div class="vip-top">
                <span class="vip-tag">Pase VIP de Invitado</span>
                <span class="vip-code">#IF-2026-FREE</span>
              </div>
              <h3>Tu primera sesión va por nuestra cuenta</h3>
              <p>Conoce el piso de fuerza, prueba una clase grupal de funcional, spinning o box y recibe orientación inicial de nuestros coaches sin costo.</p>
              <ul class="vip-details">
                <li><strong>Dirección:</strong> Blvd. Universitario #420, Zona Industrial Norte</li>
                <li><strong>Horarios:</strong> Lun–Vie 06:00 a 22:00 h · Sáb 07:00 a 16:00 h</li>
                <li><strong>Teléfono / WhatsApp:</strong> (667) 555-0194</li>
                <li><strong>Correo:</strong> recepcion@ironforgefitness.mx</li>
              </ul>
            </div>

            <div class="infra-card">
              <strong>Infraestructura Docker desplegada en 192.168.1.90</strong>
              <span>Redes separadas (<code>frontend_net</code> / <code>backend_db_net</code>) y credenciales gestionadas en <code>.env</code>.</span>
              <div class="infra-tags">
                <span class="infra-tag">Web :80 (PHP 8.2)</span>
                <span class="infra-tag">API Chat (Python)</span>
                <span class="infra-tag">MySQL :3306</span>
                <span class="infra-tag">phpMyAdmin :8080</span>
                <span class="infra-tag">FTP :21</span>
                <span class="infra-tag">SFTP :2222</span>
              </div>
            </div>
          </div>

          <form id="contactForm" class="form-card">
            <div class="form-row">
              <div class="field">
                <label for="contactoNombre">Nombre completo</label>
                <input type="text" id="contactoNombre" placeholder="Ej. Carlos Ramírez" required>
              </div>
              <div class="field">
                <label for="contactoTelefono">Teléfono / WhatsApp</label>
                <input type="tel" id="contactoTelefono" placeholder="Ej. 667 123 4567">
              </div>
            </div>

            <div class="form-row">
              <div class="field">
                <label for="contactoCorreo">Correo electrónico</label>
                <input type="email" id="contactoCorreo" placeholder="correo@ejemplo.com" required>
              </div>
              <div class="field">
                <label for="contactoInteres">Plan o clase de interés</label>
                <select id="contactoInteres" required>
                  <option value="Clase de prueba gratuita">Clase de prueba gratuita</option>
                  <option value="Membresía Mensual Iron">Membresía Mensual Iron ($790 MXN)</option>
                  <option value="Membresía Anual Forge">Membresía Anual Forge ($7,900 MXN)</option>
                  <option value="Entrenamiento Personalizado">Entrenamiento Personalizado ($2,400 MXN)</option>
                  <option value="Clases Grupales: Funcional">Clases Grupales: Funcional ($650 MXN)</option>
                  <option value="Clases Grupales: Spinning">Clases Grupales: Spinning ($600 MXN)</option>
                  <option value="Clases Grupales: Box">Clases Grupales: Box ($700 MXN)</option>
                  <option value="Plan Nutricional Deportivo">Plan Nutricional Deportivo ($1,100 MXN)</option>
                  <option value="Inscripción / Información general">Inscripción / Información general</option>
                </select>
              </div>
            </div>

            <div class="field">
              <label for="contactoMensaje">Día y horario preferido o comentarios</label>
              <textarea id="contactoMensaje" rows="4" placeholder="Cuéntanos qué horario te conviene para visitarnos o qué meta quieres lograr..." required></textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-full">Activar mi pase gratis / Enviar solicitud</button>
            <p id="contactFeedback" class="feedback" role="status"></p>
          </form>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <a href="#inicio" class="brand">
        <img src="/assets/logo.svg" alt="IronForge Fitness">
        <div class="brand-text">
          <span class="brand-name">IronForge Fitness</span>
          <span class="brand-tag">Forja tu mejor versión, día tras día.</span>
        </div>
      </a>
      <p class="footer-copy">&copy; <?= date('Y') ?> IronForge Fitness · PHP + Python + MySQL + FTP/SFTP sobre Docker</p>
    </div>
  </footer>

  <script src="/assets/app.js"></script>
</body>
</html>

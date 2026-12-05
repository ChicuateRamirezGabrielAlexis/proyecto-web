<?php
require_once __DIR__ . '/config/db.php';

$productos = [];
$horarios = [];
$categorias = [];
$dbStatus = 'Sin conexión';

try {
    $pdo = getDbConnection();
    $dbStatus = 'Conectado (MySQL 8)';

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
    $dbStatus = 'Error de conexión';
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
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/styles.css">
</head>
<body>
  <header class="site-header">
    <div class="container header-inner">
      <a href="#inicio" class="brand">
        <img src="/assets/logo.svg" alt="Logotipo de IronForge Fitness">
        <div>
          <span class="brand-name">IronForge Fitness</span>
          <span class="brand-slogan">Forja tu mejor versión, día tras día.</span>
        </div>
      </a>

      <button id="navToggle" class="nav-toggle" aria-label="Abrir menú de navegación" aria-expanded="false">☰</button>

      <nav aria-label="Navegación principal">
        <ul id="navLinks" class="nav-links">
          <li><a href="#acerca">Acerca de</a></li>
          <li><a href="#productos">Planes y servicios</a></li>
          <li><a href="#horarios">Horarios</a></li>
          <li><a href="#organigrama">Organigrama</a></li>
          <li><a href="#mision-vision-valores">Misión y valores</a></li>
          <li><a href="#chat">Chat</a></li>
          <li><a href="#contacto" class="nav-cta">Contacto y prueba</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main>
    <section id="inicio" class="hero-band">
      <div class="container hero-grid">
        <div>
          <h1 class="hero-title">Forja tu mejor versión, día tras día.</h1>
          <p class="hero-lead">
            Gimnasio y centro de acondicionamiento físico diseñado para entrenar con técnica, constancia y acompañamiento profesional: peso libre, clases grupales de funcional, spinning y box, entrenamiento personalizado y nutrición deportiva.
          </p>
          <div class="hero-actions">
            <a href="#contacto" class="btn btn-forge">Solicitar clase de prueba</a>
            <a href="#productos" class="btn btn-ghost-dark">Ver planes y membresías</a>
          </div>

          <dl class="hero-hours">
            <div>
              <dt>Lunes a viernes</dt>
              <dd>06:00 a 22:00 h</dd>
            </div>
            <div>
              <dt>Sábados</dt>
              <dd>07:00 a 16:00 h</dd>
            </div>
            <div>
              <dt>Primera visita</dt>
              <dd>Evaluación física incluida</dd>
            </div>
          </dl>
        </div>

        <aside class="forge-panel" aria-label="Estado de servicios de plataforma">
          <div class="forge-panel-head">
            <h2>Plataforma IronForge</h2>
            <span class="live-dot">Operativo</span>
          </div>
          <ul class="system-ledger">
            <li>
              <span>Portal web (PHP)</span>
              <span class="status-ok">Activo (PHP <?= htmlspecialchars(PHP_VERSION) ?>)</span>
            </li>
            <li>
              <span>Servicio de chat (Python)</span>
              <span id="pythonStatus" class="status-pending">Comprobando...</span>
            </li>
            <li>
              <span>Base de datos</span>
              <span class="status-ok"><?= htmlspecialchars($dbStatus) ?></span>
            </li>
            <li>
              <span>Transferencia de archivos</span>
              <span class="status-ok">FTP :21 / SFTP :2222</span>
            </li>
          </ul>
          <p class="network-note">
            Desplegado en Docker sobre Debian 13 con redes separadas (<code>frontend_net</code> y <code>backend_db_net</code>) y credenciales gestionadas mediante archivo <code>.env</code>.
          </p>
        </aside>
      </div>
    </section>

    <section id="acerca" class="band band-white">
      <div class="container">
        <div class="section-header">
          <h2 class="section-title">Acerca de IronForge Fitness</h2>
          <p class="section-desc">
            Un centro de entrenamiento construido para quienes buscan resultados medibles, equipamiento sólido y entrenadores presentes en piso.
          </p>
        </div>

        <div class="about-grid">
          <div class="about-copy">
            <p>
              IronForge Fitness nace como un espacio de acondicionamiento integral donde convergen la fuerza clásica, el entrenamiento metabólico y el seguimiento nutricional. No creemos en rutinas genéricas: cada socio inicia con una valoración física y un plan adaptado a su nivel actual.
            </p>
            <p>
              Nuestras zonas están divididas para evitar saturación en horas pico, con racks olímpicos calibrados, cabina de ciclismo indoor con climatización independiente y un área dedicada a funcional y boxeo técnico.
            </p>
          </div>

          <div class="facility-ledger">
            <div class="facility-row">
              <strong>Piso de fuerza</strong>
              <span>Barras olímpicas, discos calibrados, racks de sentadilla, mancuernas hasta 50 kg y poleas de carga libre.</span>
            </div>
            <div class="facility-row">
              <strong>Zona funcional y box</strong>
              <span>Pasto sintético de 20 metros, trineos de empuje, kettlebells, costales profesionales y zona de manopleo.</span>
            </div>
            <div class="facility-row">
              <strong>Cabina de spinning</strong>
              <span>20 bicicletas de ajuste milimétrico con monitoreo de cadencia y sonido envolvente.</span>
            </div>
            <div class="facility-row">
              <strong>Consultorio nutricional</strong>
              <span>Análisis de composición corporal InBody y seguimiento alimentario práctico cada tres semanas.</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="productos" class="band band-concrete">
      <div class="container">
        <div class="section-header">
          <h2 class="section-title">Planes, membresías y servicios</h2>
          <p class="section-desc">
            Catálogo administrado desde MySQL mediante PHP. Filtra por categoría o elige un plan para apartar tu inscripción o clase de prueba.
          </p>
        </div>

        <div class="filter-bar" role="group" aria-label="Filtrar servicios por categoría">
          <button type="button" class="filter-btn active" data-filter="all">Todos</button>
          <?php foreach ($categorias as $cat): ?>
            <button type="button" class="filter-btn" data-filter="<?= htmlspecialchars($cat) ?>">
              <?= htmlspecialchars($cat) ?>
            </button>
          <?php endforeach; ?>
        </div>

        <div class="catalog-grid">
          <?php if (empty($productos)): ?>
            <article class="plan-item">
              <h3>Catálogo sin registros</h3>
              <p class="plan-desc">Verifica que el contenedor MySQL haya ejecutado el script inicial de IronForge Fitness.</p>
            </article>
          <?php else: ?>
            <?php foreach ($productos as $prod): ?>
              <?php
                $isFeatured = ((int)$prod['destacado']) === 1;
                $beneficios = array_filter(array_map('trim', explode('|', (string)$prod['beneficios'])));
              ?>
              <article class="plan-item<?= $isFeatured ? ' featured' : '' ?>" data-category="<?= htmlspecialchars($prod['categoria']) ?>">
                <div class="plan-meta">
                  <span class="plan-cat"><?= htmlspecialchars($prod['categoria']) ?></span>
                  <span class="plan-period"><?= htmlspecialchars($prod['periodo']) ?></span>
                </div>
                <h3><?= htmlspecialchars($prod['nombre']) ?></h3>
                <p class="plan-desc"><?= htmlspecialchars($prod['descripcion']) ?></p>
                <ul class="plan-benefits">
                  <?php foreach ($beneficios as $item): ?>
                    <li><?= htmlspecialchars($item) ?></li>
                  <?php endforeach; ?>
                </ul>
                <div class="plan-footer">
                  <div class="plan-price">
                    $<?= number_format((float)$prod['precio'], 0) ?> <small>MXN</small>
                  </div>
                  <a
                    href="#contacto"
                    class="btn <?= $isFeatured ? 'btn-forge' : 'btn-ink' ?>"
                    data-select-plan="<?= htmlspecialchars($prod['nombre']) ?>"
                  >Elegir plan</a>
                </div>
              </article>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <section id="horarios" class="band band-white">
      <div class="container">
        <div class="section-header">
          <h2 class="section-title">Horarios de clases y entrenadores</h2>
          <p class="section-desc">
            Sesiones grupales con cupo controlado para garantizar técnica segura y atención directa del coach.
          </p>
        </div>

        <div class="table-wrap">
          <table class="schedule-table">
            <thead>
              <tr>
                <th>Días</th>
                <th>Horario</th>
                <th>Clase grupal</th>
                <th>Entrenador</th>
                <th>Nivel</th>
                <th>Cupo</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($horarios)): ?>
                <tr>
                  <td colspan="6">No hay horarios cargados en la base de datos.</td>
                </tr>
              <?php else: ?>
                <?php foreach ($horarios as $h): ?>
                  <tr>
                    <td><?= htmlspecialchars($h['dia']) ?></td>
                    <td><?= htmlspecialchars($h['hora']) ?></td>
                    <td class="class-name"><?= htmlspecialchars($h['clase']) ?></td>
                    <td><?= htmlspecialchars($h['entrenador']) ?></td>
                    <td><?= htmlspecialchars($h['nivel']) ?></td>
                    <td><?= (int)$h['cupo'] ?> lugares</td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <div class="coaches-grid">
          <article class="coach-card">
            <div class="coach-head">
              <div class="coach-monogram" aria-hidden="true">DM</div>
              <div>
                <h3>Diego Morales</h3>
                <span class="coach-role">Head Coach de Fuerza y Funcional</span>
              </div>
            </div>
            <p>Especialista en levantamiento olímpico, prevención de lesiones y periodización de fuerza para atletas recreativos.</p>
          </article>

          <article class="coach-card">
            <div class="coach-head">
              <div class="coach-monogram" aria-hidden="true">VS</div>
              <div>
                <h3>Valeria Soto</h3>
                <span class="coach-role">Coach de Spinning</span>
              </div>
            </div>
            <p>Instructora certificada en ciclismo indoor por zonas de frecuencia cardiaca y entrenamientos de resistencia aeróbica.</p>
          </article>

          <article class="coach-card">
            <div class="coach-head">
              <div class="coach-monogram" aria-hidden="true">RQ</div>
              <div>
                <h3>Raúl Quintero</h3>
                <span class="coach-role">Coach de Box</span>
              </div>
            </div>
            <p>Excompetidor amateur enfocado en acondicionamiento metabólico, técnica limpia de golpeo y coordinación de pies.</p>
          </article>

          <article class="coach-card">
            <div class="coach-head">
              <div class="coach-monogram" aria-hidden="true">PC</div>
              <div>
                <h3>Lic. Paola Cárdenas</h3>
                <span class="coach-role">Nutrióloga Deportiva</span>
              </div>
            </div>
            <p>Diseño de planes nutricionales realistas para ganancia muscular, pérdida de grasa y rendimiento en entrenamientos intensos.</p>
          </article>
        </div>
      </div>
    </section>

    <section id="organigrama" class="band band-concrete">
      <div class="container">
        <div class="section-header">
          <h2 class="section-title">Organigrama</h2>
          <p class="section-desc">
            Estructura operativa de IronForge Fitness desde la dirección general hasta la atención diaria a socios.
          </p>
        </div>

        <div class="org-chain">
          <div class="org-tier">
            <div class="org-box top">
              <strong>Director General</strong>
              <span class="org-person">Lic. Ricardo Mendoza</span>
              <p>Estrategia comercial, estándares de calidad del centro y crecimiento de membresías.</p>
            </div>
          </div>

          <div class="org-connector" aria-hidden="true"></div>

          <div class="org-tier">
            <div class="org-box">
              <strong>Gerente de Operaciones</strong>
              <span class="org-person">Ing. Sofía Navarro</span>
              <p>Administración de instalaciones, mantenimiento de equipo, coordinación de horarios y control financiero.</p>
            </div>
          </div>

          <div class="org-connector" aria-hidden="true"></div>

          <div class="org-tier">
            <div class="org-box split">
              <strong>Head Coach</strong>
              <span class="org-person">Diego Morales</span>
              <p>Metodología de entrenamiento, evaluaciones físicas y programación de piso.</p>
            </div>
            <div class="org-box split">
              <strong>Entrenadores y Nutrición</strong>
              <span class="org-person">Valeria Soto, Raúl Quintero y Paola Cárdenas</span>
              <p>Clases grupales (funcional, spinning, box), sesiones personalizadas y planes nutricionales.</p>
            </div>
          </div>

          <div class="org-connector" aria-hidden="true"></div>

          <div class="org-tier">
            <div class="org-box">
              <strong>Recepción y Atención a Socios</strong>
              <span class="org-person">Andrea López y equipo de mostrador</span>
              <p>Registro de inscripciones, agenda de clases de prueba, control de acceso y soporte en el área de chat.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="mision-vision-valores" class="band band-dark">
      <div class="container">
        <div class="section-header">
          <h2 class="section-title">Misión, visión y valores</h2>
          <p class="section-desc">
            Los principios con los que acompañamos a cada socio en su proceso físico y mental.
          </p>
        </div>

        <div class="mvv-grid">
          <article class="mvv-col">
            <h3>Misión</h3>
            <p>
              Ofrecer un espacio de entrenamiento equipado, seguro y exigente donde cada persona desarrolle fuerza, salud y disciplina sostenible con guía profesional real en cada sesión.
            </p>
          </article>

          <article class="mvv-col">
            <h3>Visión</h3>
            <p>
              Consolidarnos como el centro de acondicionamiento físico de referencia en la región por la calidad técnica de nuestros entrenadores, la comunidad activa de socios y la innovación en el seguimiento deportivo.
            </p>
          </article>

          <article class="mvv-col">
            <h3>Valores</h3>
            <ul class="values-list">
              <li><strong>Constancia:</strong> el progreso real nace del esfuerzo diario bien dirigido.</li>
              <li><strong>Técnica y seguridad:</strong> priorizamos la correcta ejecución antes que el peso.</li>
              <li><strong>Respeto en comunidad:</strong> cuidamos el espacio, el equipo y a cada compañero.</li>
              <li><strong>Transparencia:</strong> planes claros sin letras pequeñas ni cobros ocultos.</li>
            </ul>
          </article>
        </div>
      </div>
    </section>

    <section id="chat" class="band band-white">
      <div class="container">
        <div class="section-header">
          <h2 class="section-title">Área de chat en vivo</h2>
          <p class="section-desc">
            Resuelve dudas sobre clases, disponibilidad o membresías. Este módulo corre en <strong>Python (Flask)</strong> y almacena cada conversación en <strong>MySQL</strong>.
          </p>
        </div>

        <div class="chat-layout">
          <div class="chat-info">
            <p>
              Nuestro equipo de recepción y entrenadores responde mensajes en horario operativo. Los mensajes se actualizan automáticamente cada 5 segundos y quedan guardados en la tabla <code>chat_mensajes</code>.
            </p>
            <div class="quick-prompts" aria-label="Mensajes rápidos de ejemplo">
              <button type="button" class="quick-btn" data-quick-msg="¿Hay lugar disponible para la clase de Box de hoy a las 18:00?">Preguntar por clase de Box</button>
              <button type="button" class="quick-btn" data-quick-msg="¿Qué necesito llevar para mi clase de prueba gratuita?">Requisitos clase de prueba</button>
              <button type="button" class="quick-btn" data-quick-msg="¿La membresía anual incluye Spinning y Funcional?">Duda sobre Membresía Anual</button>
            </div>
            <p id="chatFeedback" class="feedback" role="status"></p>
          </div>

          <div class="chat-console">
            <div class="chat-bar">
              <span>Recepción y coaches en línea</span>
              <span>Motor Python + MySQL</span>
            </div>
            <div id="chatMessages" class="chat-messages">
              <div class="chat-msg">Cargando conversación...</div>
            </div>
            <form id="chatForm" class="chat-form">
              <input type="text" id="chatUsuario" placeholder="Tu nombre" maxlength="80" required aria-label="Tu nombre">
              <input type="text" id="chatMensaje" placeholder="Escribe tu consulta..." maxlength="1000" required aria-label="Escribe tu consulta">
              <button type="submit" class="btn btn-forge">Enviar</button>
            </form>
          </div>
        </div>
      </div>
    </section>

    <section id="contacto" class="band band-concrete">
      <div class="container">
        <div class="section-header">
          <h2 class="section-title">Contacto e inscripción a clase de prueba</h2>
          <p class="section-desc">
            Agenda tu visita sin costo o solicita inscripción a cualquier membresía. El formulario es procesado por <strong>PHP</strong> y registrado en <strong>MySQL</strong>.
          </p>
        </div>

        <div class="contact-layout">
          <aside class="info-block">
            <h3>Visita IronForge Fitness</h3>
            <ul class="info-list">
              <li>
                <strong>Dirección</strong>
                <span>Blvd. Universitario #420, Zona Industrial Norte</span>
              </li>
              <li>
                <strong>Horario de recepción</strong>
                <span>Lunes a viernes 06:00 a 22:00 h / Sábados 07:00 a 16:00 h</span>
              </li>
              <li>
                <strong>Teléfono y WhatsApp</strong>
                <span>(667) 555-0194</span>
              </li>
              <li>
                <strong>Correo electrónico</strong>
                <span>recepcion@ironforgefitness.mx</span>
              </li>
            </ul>

            <div class="docker-endpoints">
              <strong>Accesos del servidor Docker (192.168.1.90)</strong>
              <span>Web: http://192.168.1.90 (Puerto 80)</span>
              <span>phpMyAdmin: http://192.168.1.90:8080 (Puerto 8080)</span>
              <span>FTP: 192.168.1.90 en puerto 21 (pasivos 30000-30009)</span>
              <span>SFTP: 192.168.1.90 en puerto 2222</span>
            </div>
          </aside>

          <form id="contactForm" class="form-panel">
            <div class="form-row-2">
              <div class="field">
                <label for="contactoNombre">Nombre completo</label>
                <input type="text" id="contactoNombre" placeholder="Ej. Carlos Ramírez" required>
              </div>
              <div class="field">
                <label for="contactoTelefono">Teléfono (opcional)</label>
                <input type="tel" id="contactoTelefono" placeholder="Ej. 667 123 4567">
              </div>
            </div>

            <div class="form-row-2">
              <div class="field">
                <label for="contactoCorreo">Correo electrónico</label>
                <input type="email" id="contactoCorreo" placeholder="correo@ejemplo.com" required>
              </div>
              <div class="field">
                <label for="contactoInteres">Plan o servicio de interés</label>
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

            <div class="field">
              <label for="contactoMensaje">Horario preferido o comentarios</label>
              <textarea id="contactoMensaje" rows="4" placeholder="Indica el día y horario en que te gustaría visitarnos o resolver tu duda..." required></textarea>
            </div>

            <div>
              <button type="submit" class="btn btn-forge">Registrar solicitud</button>
            </div>
            <p id="contactFeedback" class="feedback" role="status"></p>
          </form>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <p><strong>IronForge Fitness</strong> — Forja tu mejor versión, día tras día.</p>
      <p>&copy; <?= date('Y') ?> IronForge Fitness (PHP, Python, MySQL, FTP y SFTP en Docker)</p>
    </div>
  </footer>

  <script src="/assets/app.js"></script>
</body>
</html>

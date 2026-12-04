<?php
require_once __DIR__ . '/config/db.php';

$productos = [];
$dbStatus = 'Desconectado';

try {
    $pdo = getDbConnection();
    $dbStatus = 'Conectado (MySQL 8)';
    $stmt = $pdo->query('SELECT id, nombre, categoria, descripcion, precio, icono FROM productos ORDER BY id ASC');
    $productos = $stmt->fetchAll();
} catch (Throwable $e) {
    $dbStatus = 'Error: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NovaTech Soluciones | Innovación digital que impulsa tu futuro</title>
  <link rel="stylesheet" href="/assets/styles.css">
</head>
<body>
  <header class="site-header">
    <div class="container header-inner">
      <a href="#inicio" class="brand">
        <img src="/assets/logo.svg" alt="Logotipo NovaTech Soluciones">
        <div>
          <span class="brand-name">NovaTech Soluciones</span>
          <span class="brand-slogan">Innovación digital que impulsa tu futuro</span>
        </div>
      </a>

      <button id="navToggle" class="nav-toggle" aria-label="Abrir menú">☰</button>

      <nav>
        <ul id="navLinks" class="nav-links">
          <li><a href="#acerca">Acerca de</a></li>
          <li><a href="#organigrama">Organigrama</a></li>
          <li><a href="#mision-vision-valores">Misión, Visión y Valores</a></li>
          <li><a href="#productos">Productos y Servicios</a></li>
          <li><a href="#chat">Chat</a></li>
          <li><a href="#contacto">Contacto</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main>
    <section id="inicio" class="hero">
      <div class="container hero-grid">
        <div>
          <div class="badge-row">
            <span class="badge">Docker + Debian 13</span>
            <span class="badge">PHP 8.2 + Python 3.12</span>
            <span class="badge">MySQL + FTP/SFTP</span>
          </div>
          <h1>Soluciones tecnológicas escalables para tu organización</h1>
          <p>
            Diseñamos plataformas web responsivas, infraestructura en contenedores y sistemas
            multilenguaje con bases de datos seguras y transferencia de archivos FTP/SFTP.
          </p>
          <div class="btn-group">
            <a href="#productos" class="btn btn-primary">Ver Productos y Servicios</a>
            <a href="#chat" class="btn btn-outline">Abrir Área de Chat</a>
          </div>
        </div>

        <aside class="status-card">
          <h3>Estado de la Plataforma Multilenguaje</h3>
          <ul class="status-list">
            <li>
              <span>Motor Web (PHP)</span>
              <span class="pill-ok">Activo (PHP <?= htmlspecialchars(PHP_VERSION) ?>)</span>
            </li>
            <li>
              <span>Microservicio (Python)</span>
              <span id="pythonStatus" class="pill-wait">Verificando...</span>
            </li>
            <li>
              <span>Base de Datos</span>
              <span class="pill-ok"><?= htmlspecialchars($dbStatus) ?></span>
            </li>
            <li>
              <span>Transferencia</span>
              <span class="pill-ok">FTP :21 / SFTP :2222</span>
            </li>
          </ul>
        </aside>
      </div>
    </section>

    <section id="acerca">
      <div class="container">
        <h2 class="section-title">Acerca de Nosotros</h2>
        <p class="section-subtitle">
          Somos un equipo especializado en ingeniería de software, servidores Linux y arquitectura en la nube.
        </p>
        <div class="grid-3">
          <article class="card">
            <div class="card-icon">🚀</div>
            <h3>Enfoque Moderno</h3>
            <p>Implementamos soluciones limpias, rápidas y adaptables a cualquier dispositivo mediante estándares web actuales.</p>
          </article>
          <article class="card">
            <div class="card-icon">🧩</div>
            <h3>Arquitectura Multilenguaje</h3>
            <p>Integramos PHP y Python en paralelo dentro de Docker para aprovechar lo mejor de cada ecosistema.</p>
          </article>
          <article class="card">
            <div class="card-icon">🔒</div>
            <h3>Seguridad y Disponibilidad</h3>
            <p>Operamos con bases de datos relacionales MySQL, administración gráfica y acceso controlado por FTP y SFTP.</p>
          </article>
        </div>
      </div>
    </section>

    <section id="organigrama">
      <div class="container">
        <h2 class="section-title">Organigrama</h2>
        <p class="section-subtitle">
          Estructura organizacional diseñada para ofrecer atención ágil y excelencia técnica.
        </p>
        <div class="org-tree">
          <div class="org-level">
            <div class="org-node ceo">
              <strong>Dirección General</strong>
              <span>Estrategia y Gestión de Proyectos</span>
            </div>
          </div>
          <div class="org-level">
            <div class="org-node">
              <strong>Desarrollo Web</strong>
              <span>Frontend Responsivo &amp; PHP</span>
            </div>
            <div class="org-node">
              <strong>Backend &amp; Datos</strong>
              <span>Python API &amp; MySQL</span>
            </div>
            <div class="org-node">
              <strong>Infraestructura</strong>
              <span>Debian, Docker, FTP &amp; SFTP</span>
            </div>
            <div class="org-node">
              <strong>Atención al Cliente</strong>
              <span>Soporte y Chat en Vivo</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="mision-vision-valores">
      <div class="container">
        <h2 class="section-title">Misión, Visión y Valores</h2>
        <p class="section-subtitle">
          Los principios que guían cada proyecto tecnológico que entregamos.
        </p>
        <div class="grid-3">
          <article class="card">
            <span class="card-tag">Misión</span>
            <h3>Impulsar la transformación digital</h3>
            <p>Brindar soluciones web e infraestructura confiables, seguras y accesibles que optimicen los procesos de nuestros clientes.</p>
          </article>
          <article class="card">
            <span class="card-tag">Visión</span>
            <h3>Referentes en ingeniería de sistemas</h3>
            <p>Consolidarnos como una empresa líder en despliegues modernos sobre contenedores, combinando innovación y estabilidad operativa.</p>
          </article>
          <article class="card">
            <span class="card-tag">Valores</span>
            <h3>Calidad, ética y compromiso</h3>
            <p>Transparencia técnica, mejora continua, trabajo colaborativo y responsabilidad total con la seguridad de la información.</p>
          </article>
        </div>
      </div>
    </section>

    <section id="productos">
      <div class="container">
        <h2 class="section-title">Productos y Servicios</h2>
        <p class="section-subtitle">
          Catálogo cargado dinámicamente desde la base de datos MySQL mediante PHP.
        </p>
        <div class="grid-3">
          <?php if (empty($productos)): ?>
            <article class="card">
              <h3>Catálogo en inicialización</h3>
              <p>No se encontraron registros en MySQL todavía. Verifica la conexión a la base de datos.</p>
            </article>
          <?php else: ?>
            <?php foreach ($productos as $prod): ?>
              <article class="card">
                <div class="card-icon"><?= htmlspecialchars($prod['icono']) ?></div>
                <span class="card-tag"><?= htmlspecialchars($prod['categoria']) ?></span>
                <h3><?= htmlspecialchars($prod['nombre']) ?></h3>
                <p><?= htmlspecialchars($prod['descripcion']) ?></p>
                <div class="price">$<?= number_format((float)$prod['precio'], 2) ?> MXN</div>
              </article>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <section id="chat">
      <div class="container">
        <h2 class="section-title">Área de Chat</h2>
        <p class="section-subtitle">
          Mensajería en vivo operada por el microservicio en <strong>Python (Flask)</strong> y almacenada en <strong>MySQL</strong>.
        </p>
        <div class="chat-box">
          <div id="chatMessages" class="chat-messages">
            <div class="chat-msg">Cargando mensajes...</div>
          </div>
          <form id="chatForm" class="chat-form">
            <input type="text" id="chatUsuario" placeholder="Tu nombre" maxlength="80" required>
            <input type="text" id="chatMensaje" placeholder="Escribe un mensaje..." maxlength="1000" required>
            <button type="submit" class="btn btn-primary">Enviar</button>
          </form>
        </div>
        <p id="chatFeedback" class="feedback" style="margin-top: 0.6rem;"></p>
      </div>
    </section>

    <section id="contacto">
      <div class="container">
        <h2 class="section-title">Contacto</h2>
        <p class="section-subtitle">
          Envíanos un mensaje; se procesa con <strong>PHP</strong> y se almacena directamente en <strong>MySQL</strong>.
        </p>
        <div class="contact-grid">
          <div class="card">
            <h3>Información de Acceso</h3>
            <p><strong>Sitio Web:</strong> http://192.168.1.90</p>
            <p><strong>phpMyAdmin:</strong> http://192.168.1.90:8080</p>
            <p><strong>FTP:</strong> 192.168.1.90 (Puerto 21)</p>
            <p><strong>SFTP:</strong> 192.168.1.90 (Puerto 2222)</p>
          </div>
          <form id="contactForm" class="card form-stack">
            <input type="text" id="contactoNombre" placeholder="Nombre completo" required>
            <input type="email" id="contactoCorreo" placeholder="Correo electrónico" required>
            <input type="text" id="contactoAsunto" placeholder="Asunto" required>
            <textarea id="contactoMensaje" rows="4" placeholder="Escribe tu mensaje..." required></textarea>
            <button type="submit" class="btn btn-primary">Enviar mensaje</button>
            <p id="contactFeedback" class="feedback"></p>
          </form>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container">
      <p>&copy; <?= date('Y') ?> NovaTech Soluciones — Innovación digital que impulsa tu futuro.</p>
    </div>
  </footer>

  <script src="/assets/app.js"></script>
</body>
</html>

document.addEventListener('DOMContentLoaded', () => {
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // =========================================================================
  // 1. Ambient Triangular Particle Field (floating softly on pure #000000)
  // =========================================================================
  const ambientCanvas = document.getElementById('ambientParticles');
  if (ambientCanvas) {
    const actx = ambientCanvas.getContext('2d');
    const palette = ['#8052ff', '#ffb829', '#15846e', '#60a5fa', '#e879f9'];
    let ambientParticles = [];

    function resizeAmbient() {
      const dpr = Math.min(window.devicePixelRatio || 1, 2);
      ambientCanvas.width = window.innerWidth * dpr;
      ambientCanvas.height = window.innerHeight * dpr;
      actx.setTransform(dpr, 0, 0, dpr, 0, 0);
      const count = Math.min(60, Math.floor((window.innerWidth * window.innerHeight) / 28000));
      ambientParticles = Array.from({ length: count }, () => ({
        x: Math.random() * window.innerWidth,
        y: Math.random() * window.innerHeight,
        size: 3 + Math.random() * 5,
        rot: Math.random() * Math.PI * 2,
        vrot: (Math.random() - 0.5) * 0.004,
        vx: (Math.random() - 0.5) * 0.14,
        vy: -0.04 - Math.random() * 0.12,
        alpha: 0.16 + Math.random() * 0.32,
        color: palette[Math.floor(Math.random() * palette.length)],
      }));
    }

    function drawTriangle(ctx, x, y, size, rot, color, alpha, lineWidth) {
      ctx.save();
      ctx.translate(x, y);
      ctx.rotate(rot);
      ctx.beginPath();
      for (let i = 0; i < 3; i++) {
        const a = (i * Math.PI * 2) / 3 - Math.PI / 2;
        const px = Math.cos(a) * size;
        const py = Math.sin(a) * size;
        if (i === 0) ctx.moveTo(px, py);
        else ctx.lineTo(px, py);
      }
      ctx.closePath();
      ctx.globalAlpha = alpha;
      ctx.strokeStyle = color;
      ctx.lineWidth = lineWidth;
      ctx.stroke();
      ctx.restore();
    }

    function renderAmbient() {
      actx.clearRect(0, 0, window.innerWidth, window.innerHeight);
      for (const p of ambientParticles) {
        if (!prefersReducedMotion) {
          p.x += p.vx;
          p.y += p.vy;
          p.rot += p.vrot;
          if (p.y < -20) p.y = window.innerHeight + 20;
          if (p.x < -20) p.x = window.innerWidth + 20;
          if (p.x > window.innerWidth + 20) p.x = -20;
        }
        drawTriangle(actx, p.x, p.y, p.size, p.rot, p.color, p.alpha, 1);
      }
      if (!prefersReducedMotion) {
        requestAnimationFrame(renderAmbient);
      }
    }

    resizeAmbient();
    renderAmbient();
    window.addEventListener('resize', () => {
      resizeAmbient();
      if (prefersReducedMotion) renderAmbient();
    });
  }

  // =========================================================================
  // 2. Hero Constellation Visualization (Dala signature triangular cloud)
  // =========================================================================
  const heroCanvas = document.getElementById('heroConstellation');
  if (heroCanvas) {
    const hctx = heroCanvas.getContext('2d');
    const spectrum = [
      '#8052ff', '#8052ff', '#a78bfa',
      '#ffb829', '#fbbf24',
      '#15846e', '#2dd4bf',
      '#38bdf8', '#e879f9',
    ];

    let cw = 520;
    let ch = 480;
    let mouseX = 0;
    let mouseY = 0;
    const nodes = [];
    const NODE_COUNT = 680;

    // Build organic dual-hemisphere neural/kinetic constellation cloud
    for (let i = 0; i < NODE_COUNT; i++) {
      const lobe = i % 2 === 0 ? -1 : 1;
      const u = Math.random();
      const v = Math.random();
      const theta = u * Math.PI * 2;
      const phi = Math.acos(2 * v - 1);

      // Organic brain / kinetic cloud silhouette
      const rBase = 0.55 + Math.pow(Math.random(), 0.55) * 0.45;
      const fold = 1 + 0.14 * Math.sin(theta * 3) * Math.cos(phi * 2);
      const rx = 0.62 * rBase * fold;
      const ry = 0.72 * rBase * fold;
      const rz = 0.58 * rBase * fold;

      let x = rx * Math.sin(phi) * Math.cos(theta) + lobe * 0.34;
      let y = ry * Math.cos(phi) * (1 - 0.12 * Math.sin(theta));
      let z = rz * Math.sin(phi) * Math.sin(theta);

      // Scatter 12% as wider orbital sparks around the core
      if (i > NODE_COUNT * 0.88) {
        x *= 1.45;
        y *= 1.35;
        z *= 1.45;
      }

      nodes.push({
        bx: x,
        by: y,
        bz: z,
        size: 2.2 + Math.random() * 4.2,
        rot: Math.random() * Math.PI * 2,
        vrot: (Math.random() - 0.5) * 0.015,
        phase: Math.random() * Math.PI * 2,
        color: spectrum[Math.floor(Math.random() * spectrum.length)],
      });
    }

    function resizeHero() {
      const rect = heroCanvas.getBoundingClientRect();
      const dpr = Math.min(window.devicePixelRatio || 1, 2);
      cw = Math.max(280, rect.width);
      ch = Math.max(280, rect.height);
      heroCanvas.width = cw * dpr;
      heroCanvas.height = ch * dpr;
      hctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }

    heroCanvas.addEventListener('pointermove', (e) => {
      const rect = heroCanvas.getBoundingClientRect();
      mouseX = ((e.clientX - rect.left) / rect.width - 0.5) * 0.5;
      mouseY = ((e.clientY - rect.top) / rect.height - 0.5) * 0.5;
    });

    heroCanvas.addEventListener('pointerleave', () => {
      mouseX = 0;
      mouseY = 0;
    });

    let angleY = 0.35;
    let angleX = 0.15;

    function renderHero(time) {
      hctx.clearRect(0, 0, cw, ch);

      const t = (time || 0) * 0.00045;
      const targetY = prefersReducedMotion ? 0.35 : t + mouseX;
      const targetX = prefersReducedMotion ? 0.12 : Math.sin(t * 0.6) * 0.16 + mouseY;
      angleY += (targetY - angleY) * 0.08;
      angleX += (targetX - angleX) * 0.08;

      const cosY = Math.cos(angleY);
      const sinY = Math.sin(angleY);
      const cosX = Math.cos(angleX);
      const sinX = Math.sin(angleX);
      const scale = Math.min(cw, ch) * 0.36;
      const cx = cw * 0.5;
      const cy = ch * 0.5;

      const projected = [];

      for (const n of nodes) {
        const pulse = prefersReducedMotion ? 1 : 1 + 0.028 * Math.sin(t * 2.5 + n.phase);
        const px = n.bx * pulse;
        const py = n.by * pulse;
        const pz = n.bz * pulse;

        // Rotate Y then X
        const x1 = px * cosY - pz * sinY;
        const z1 = px * sinY + pz * cosY;
        const y2 = py * cosX - z1 * sinX;
        const z2 = py * sinX + z1 * cosX;

        const depth = 2.6 / (2.6 - z2 * 0.75);
        const sx = cx + x1 * scale * depth;
        const sy = cy + y2 * scale * depth;
        const alpha = Math.max(0.18, Math.min(0.95, 0.35 + (z2 + 1) * 0.34));

        if (!prefersReducedMotion) n.rot += n.vrot;

        projected.push({
          sx,
          sy,
          z2,
          size: n.size * depth,
          rot: n.rot,
          color: n.color,
          alpha,
        });
      }

      projected.sort((a, b) => a.z2 - b.z2);

      for (const p of projected) {
        hctx.save();
        hctx.translate(p.sx, p.sy);
        hctx.rotate(p.rot);
        hctx.beginPath();
        for (let k = 0; k < 3; k++) {
          const a = (k * Math.PI * 2) / 3 - Math.PI / 2;
          const vx = Math.cos(a) * p.size;
          const vy = Math.sin(a) * p.size;
          if (k === 0) hctx.moveTo(vx, vy);
          else hctx.lineTo(vx, vy);
        }
        hctx.closePath();
        hctx.globalAlpha = p.alpha;
        hctx.strokeStyle = p.color;
        hctx.lineWidth = p.z2 > 0.25 ? 1.45 : 1.05;
        hctx.stroke();
        hctx.restore();
      }

      if (!prefersReducedMotion) {
        requestAnimationFrame(renderHero);
      }
    }

    resizeHero();
    renderHero(0);
    window.addEventListener('resize', () => {
      resizeHero();
      if (prefersReducedMotion) renderHero(0);
    });
  }

  // =========================================================================
  // 3. Mobile Navigation Toggle
  // =========================================================================
  const navToggle = document.getElementById('navToggle');
  const navRight = document.getElementById('navRight');
  if (navToggle && navRight) {
    navToggle.addEventListener('click', () => {
      const open = navRight.classList.toggle('open');
      navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    navRight.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => {
        navRight.classList.remove('open');
        navToggle.setAttribute('aria-expanded', 'false');
      });
    });
  }

  // =========================================================================
  // 4. Category Filter in Planes y Servicios
  // =========================================================================
  const filterBtns = document.querySelectorAll('.filter-link');
  const planBlocks = document.querySelectorAll('.plan-block');
  filterBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      const cat = btn.dataset.filter;
      filterBtns.forEach((b) => b.classList.remove('active'));
      btn.classList.add('active');
      planBlocks.forEach((item) => {
        const match = cat === 'all' || item.dataset.category === cat;
        item.style.display = match ? 'flex' : 'none';
      });
    });
  });

  // Pre-select plan in contact form
  const interesSelect = document.getElementById('contactoInteres');
  const mensajeInput = document.getElementById('contactoMensaje');
  document.querySelectorAll('[data-select-plan]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const planName = btn.dataset.selectPlan;
      if (interesSelect) {
        const opt = Array.from(interesSelect.options).find(
          (o) => o.value.toLowerCase() === planName.toLowerCase()
        );
        interesSelect.value = opt ? opt.value : 'Inscripción / Información general';
      }
      if (mensajeInput && mensajeInput.value.trim() === '') {
        mensajeInput.value = `Me interesa recibir información e iniciar en: ${planName}.`;
      }
    });
  });

  // Team Carousel Dots Highlight
  const coachDots = document.querySelectorAll('.carousel-dot');
  const coachCards = document.querySelectorAll('.team-card');
  coachDots.forEach((dot, idx) => {
    dot.addEventListener('click', () => {
      coachDots.forEach((d) => d.classList.remove('active'));
      dot.classList.add('active');
      if (coachCards[idx]) {
        coachCards[idx].scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
      }
    });
  });

  // =========================================================================
  // 5. Live Python Service Status Check (/api/python/status)
  // =========================================================================
  const pythonStatusEl = document.getElementById('pythonStatus');
  async function checkPythonStatus() {
    if (!pythonStatusEl) return;
    try {
      const res = await fetch('/api/python/status');
      const data = await res.json();
      if (res.ok && data.status === 'online') {
        pythonStatusEl.textContent = 'Flask en línea';
        pythonStatusEl.className = 'telemetry-val verdant';
      } else {
        pythonStatusEl.textContent = 'Verificando BD';
      }
    } catch {
      pythonStatusEl.textContent = 'Sin conexión';
    }
  }
  checkPythonStatus();

  // =========================================================================
  // 6. Live Chat (Python Flask + MySQL via /api/python/chat)
  // =========================================================================
  const chatMessagesEl = document.getElementById('chatMessages');
  const chatForm = document.getElementById('chatForm');
  const chatFeedback = document.getElementById('chatFeedback');
  const chatMsgInput = document.getElementById('chatMensaje');

  document.querySelectorAll('[data-quick-msg]').forEach((btn) => {
    btn.addEventListener('click', () => {
      if (chatMsgInput) {
        chatMsgInput.value = btn.dataset.quickMsg;
        chatMsgInput.focus();
      }
    });
  });

  function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
  }

  async function loadChat() {
    if (!chatMessagesEl) return;
    try {
      const res = await fetch('/api/python/chat');
      const data = await res.json();
      if (!res.ok || !data.ok) return;

      if (data.mensajes.length === 0) {
        chatMessagesEl.innerHTML = '<div class="chat-entry"><p class="chat-text">Aún no hay mensajes. Inicia la conversación.</p></div>';
        return;
      }

      chatMessagesEl.innerHTML = data.mensajes.map((m) => `
        <div class="chat-entry">
          <div class="chat-entry-head">
            <span class="chat-author">${escapeHtml(m.usuario)}</span>
            <span class="chat-time">${escapeHtml(m.creado_en)}</span>
          </div>
          <p class="chat-text">${escapeHtml(m.mensaje)}</p>
        </div>
      `).join('');
      chatMessagesEl.scrollTop = chatMessagesEl.scrollHeight;
    } catch {
      // Silencioso en actualización periódica
    }
  }

  if (chatForm) {
    chatForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const usuario = document.getElementById('chatUsuario').value.trim();
      const mensaje = chatMsgInput.value.trim();
      if (!usuario || !mensaje) return;

      chatFeedback.textContent = 'Enviando mensaje...';
      chatFeedback.className = 'feedback-line';

      try {
        const res = await fetch('/api/python/chat', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ usuario, mensaje }),
        });
        const data = await res.json();
        if (res.ok && data.ok) {
          chatMsgInput.value = '';
          chatFeedback.textContent = 'Mensaje publicado y almacenado en MySQL mediante Python.';
          chatFeedback.className = 'feedback-line ok';
          await loadChat();
        } else {
          chatFeedback.textContent = data.error || 'No se pudo enviar el mensaje.';
          chatFeedback.className = 'feedback-line err';
        }
      } catch {
        chatFeedback.textContent = 'No se pudo conectar con el servicio Python.';
        chatFeedback.className = 'feedback-line err';
      }
    });

    loadChat();
    setInterval(loadChat, 5000);
  }

  // =========================================================================
  // 7. Enrollment & Contact Form (PHP + MySQL via /api/contacto.php)
  // =========================================================================
  const contactForm = document.getElementById('contactForm');
  const contactFeedback = document.getElementById('contactFeedback');

  if (contactForm) {
    contactForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      contactFeedback.textContent = 'Registrando solicitud...';
      contactFeedback.className = 'feedback-line';

      const payload = {
        nombre: document.getElementById('contactoNombre').value.trim(),
        correo: document.getElementById('contactoCorreo').value.trim(),
        telefono: document.getElementById('contactoTelefono').value.trim(),
        interes: document.getElementById('contactoInteres').value,
        mensaje: document.getElementById('contactoMensaje').value.trim(),
      };

      try {
        const res = await fetch('/api/contacto.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload),
        });
        const data = await res.json();
        if (res.ok && data.ok) {
          contactForm.reset();
          contactFeedback.textContent = data.mensaje;
          contactFeedback.className = 'feedback-line ok';
        } else {
          contactFeedback.textContent = data.error || 'No se pudo registrar la solicitud.';
          contactFeedback.className = 'feedback-line err';
        }
      } catch {
        contactFeedback.textContent = 'Error al conectar con el servidor PHP.';
        contactFeedback.className = 'feedback-line err';
      }
    });
  }
});

document.addEventListener('DOMContentLoaded', () => {
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // =========================================================================
  // 1. Floating Header Scroll State & Mobile Menu
  // =========================================================================
  const siteHeader = document.getElementById('siteHeader');
  const navToggle = document.getElementById('navToggle');
  const navRight = document.getElementById('navRight');

  window.addEventListener('scroll', () => {
    if (!siteHeader) return;
    siteHeader.classList.toggle('scrolled', window.scrollY > 36);
  }, { passive: true });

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
  // 2. Subtle Atmospheric Triangular Sparks over Hero Backdrop
  // =========================================================================
  const heroCanvas = document.getElementById('heroParticles');
  if (heroCanvas && !prefersReducedMotion) {
    const ctx = heroCanvas.getContext('2d');
    const colors = ['#8052ff', '#ffb829', '#15846e', '#a78bfa'];
    let particles = [];

    function resizeHeroParticles() {
      const rect = heroCanvas.getBoundingClientRect();
      const dpr = Math.min(window.devicePixelRatio || 1, 2);
      heroCanvas.width = rect.width * dpr;
      heroCanvas.height = rect.height * dpr;
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      particles = Array.from({ length: 42 }, () => ({
        x: Math.random() * rect.width,
        y: Math.random() * rect.height,
        size: 3 + Math.random() * 5.5,
        rot: Math.random() * Math.PI * 2,
        vrot: (Math.random() - 0.5) * 0.008,
        vx: (Math.random() - 0.5) * 0.25,
        vy: -0.12 - Math.random() * 0.25,
        alpha: 0.2 + Math.random() * 0.45,
        color: colors[Math.floor(Math.random() * colors.length)],
      }));
    }

    function animateParticles() {
      const rect = heroCanvas.getBoundingClientRect();
      ctx.clearRect(0, 0, rect.width, rect.height);
      for (const p of particles) {
        p.x += p.vx;
        p.y += p.vy;
        p.rot += p.vrot;
        if (p.y < -16) {
          p.y = rect.height + 16;
          p.x = Math.random() * rect.width;
        }
        ctx.save();
        ctx.translate(p.x, p.y);
        ctx.rotate(p.rot);
        ctx.beginPath();
        for (let i = 0; i < 3; i++) {
          const a = (i * Math.PI * 2) / 3 - Math.PI / 2;
          const vx = Math.cos(a) * p.size;
          const vy = Math.sin(a) * p.size;
          if (i === 0) ctx.moveTo(vx, vy);
          else ctx.lineTo(vx, vy);
        }
        ctx.closePath();
        ctx.globalAlpha = p.alpha;
        ctx.strokeStyle = p.color;
        ctx.lineWidth = 1.2;
        ctx.stroke();
        ctx.restore();
      }
      requestAnimationFrame(animateParticles);
    }

    resizeHeroParticles();
    animateParticles();
    window.addEventListener('resize', resizeHeroParticles);
  }

  // =========================================================================
  // 3. Smooth Scroll Reveal
  // =========================================================================
  const revealEls = document.querySelectorAll('.reveal');
  if (!prefersReducedMotion && 'IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.08 });
    revealEls.forEach((el) => io.observe(el));
  } else {
    revealEls.forEach((el) => el.classList.add('visible'));
  }

  // =========================================================================
  // 4. Category Filter & Plan / Class Pre-selection
  // =========================================================================
  const filterPills = document.querySelectorAll('.filter-pill');
  const priceCards = document.querySelectorAll('.price-card');
  filterPills.forEach((pill) => {
    pill.addEventListener('click', () => {
      const cat = pill.dataset.filter;
      filterPills.forEach((p) => p.classList.remove('active'));
      pill.classList.add('active');
      priceCards.forEach((card) => {
        const match = cat === 'all' || card.dataset.category === cat;
        card.style.display = match ? 'flex' : 'none';
      });
    });
  });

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
      if (mensajeInput) {
        mensajeInput.value = `Hola, quiero inscribirme y recibir más información sobre: ${planName}.`;
      }
    });
  });

  document.querySelectorAll('[data-select-class]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const cls = btn.dataset.selectClass;
      if (interesSelect) {
        interesSelect.value = 'Clase de prueba gratuita';
      }
      if (mensajeInput) {
        mensajeInput.value = `Me gustaría apartar lugar para probar la clase: ${cls}.`;
      }
    });
  });

  // =========================================================================
  // 5. Python Service Status Check (/api/python/status)
  // =========================================================================
  const pythonStatusEl = document.getElementById('pythonStatus');
  async function checkPythonStatus() {
    if (!pythonStatusEl) return;
    try {
      const res = await fetch('/api/python/status');
      const data = await res.json();
      if (res.ok && data.status === 'online') {
        pythonStatusEl.innerHTML = '<span class="pulse-online"></span> Sistemas en línea';
      } else {
        pythonStatusEl.textContent = 'Verificando BD';
      }
    } catch {
      pythonStatusEl.textContent = 'Sin conexión Python';
    }
  }
  checkPythonStatus();

  // =========================================================================
  // 6. Live Chat Messenger (Python Flask + MySQL via /api/python/chat)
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

  function isStaffAuthor(name) {
    const lower = String(name || '').toLowerCase();
    return lower.includes('coach') || lower.includes('recepción') || lower.includes('ironforge');
  }

  async function loadChat() {
    if (!chatMessagesEl) return;
    try {
      const res = await fetch('/api/python/chat');
      const data = await res.json();
      if (!res.ok || !data.ok) return;

      if (data.mensajes.length === 0) {
        chatMessagesEl.innerHTML = '<div class="chat-bubble staff"><p class="chat-bubble-text">¡Hola! Escribe tu nombre y consulta para iniciar el chat.</p></div>';
        return;
      }

      chatMessagesEl.innerHTML = data.mensajes.map((m) => `
        <div class="chat-bubble${isStaffAuthor(m.usuario) ? ' staff' : ''}">
          <div class="chat-bubble-meta">
            <span class="chat-bubble-author">${escapeHtml(m.usuario)}</span>
            <span class="chat-bubble-time">${escapeHtml(m.creado_en)}</span>
          </div>
          <p class="chat-bubble-text">${escapeHtml(m.mensaje)}</p>
        </div>
      `).join('');
      chatMessagesEl.scrollTop = chatMessagesEl.scrollHeight;
    } catch {
      // Silencioso en polling
    }
  }

  if (chatForm) {
    chatForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const usuario = document.getElementById('chatUsuario').value.trim();
      const mensaje = chatMsgInput.value.trim();
      if (!usuario || !mensaje) return;

      chatFeedback.textContent = 'Enviando mensaje...';
      chatFeedback.className = 'feedback';

      try {
        const res = await fetch('/api/python/chat', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ usuario, mensaje }),
        });
        const data = await res.json();
        if (res.ok && data.ok) {
          chatMsgInput.value = '';
          chatFeedback.textContent = 'Mensaje publicado y guardado en MySQL mediante Python.';
          chatFeedback.className = 'feedback ok';
          await loadChat();
        } else {
          chatFeedback.textContent = data.error || 'No se pudo enviar el mensaje.';
          chatFeedback.className = 'feedback err';
        }
      } catch {
        chatFeedback.textContent = 'Error de conexión con el servicio Python.';
        chatFeedback.className = 'feedback err';
      }
    });

    loadChat();
    setInterval(loadChat, 5000);
  }

  // =========================================================================
  // 7. Enrollment & Free Pass Form (PHP + MySQL via /api/contacto.php)
  // =========================================================================
  const contactForm = document.getElementById('contactForm');
  const contactFeedback = document.getElementById('contactFeedback');

  if (contactForm) {
    contactForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      contactFeedback.textContent = 'Registrando tu pase...';
      contactFeedback.className = 'feedback';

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
          contactFeedback.className = 'feedback ok';
        } else {
          contactFeedback.textContent = data.error || 'No se pudo registrar la solicitud.';
          contactFeedback.className = 'feedback err';
        }
      } catch {
        contactFeedback.textContent = 'Error al conectar con el servidor PHP.';
        contactFeedback.className = 'feedback err';
      }
    });
  }
});

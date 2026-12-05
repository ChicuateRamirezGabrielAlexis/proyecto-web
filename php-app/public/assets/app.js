document.addEventListener('DOMContentLoaded', () => {
  // Menú móvil
  const navToggle = document.getElementById('navToggle');
  const navLinks = document.getElementById('navLinks');
  if (navToggle && navLinks) {
    navToggle.addEventListener('click', () => {
      const open = navLinks.classList.toggle('open');
      navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    navLinks.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => {
        navLinks.classList.remove('open');
        navToggle.setAttribute('aria-expanded', 'false');
      });
    });
  }

  // Filtro por categoría en Planes y Servicios
  const filterBtns = document.querySelectorAll('.filter-btn');
  const planItems = document.querySelectorAll('.plan-item');
  filterBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      const cat = btn.dataset.filter;
      filterBtns.forEach((b) => b.classList.remove('active'));
      btn.classList.add('active');
      planItems.forEach((item) => {
        const match = cat === 'all' || item.dataset.category === cat;
        item.style.display = match ? 'flex' : 'none';
      });
    });
  });

  // Botones "Elegir plan" -> preseleccionan el plan en el formulario de inscripción
  const interesSelect = document.getElementById('contactoInteres');
  const mensajeInput = document.getElementById('contactoMensaje');
  document.querySelectorAll('[data-select-plan]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const planName = btn.dataset.selectPlan;
      if (interesSelect) {
        const matchOpt = Array.from(interesSelect.options).find(
          (o) => o.value.toLowerCase() === planName.toLowerCase()
        );
        if (matchOpt) {
          interesSelect.value = matchOpt.value;
        } else {
          interesSelect.value = 'Inscripción / Información general';
        }
      }
      if (mensajeInput && mensajeInput.value.trim() === '') {
        mensajeInput.value = `Me interesa recibir información e inscribirme en: ${planName}.`;
      }
    });
  });

  // Estado del microservicio Python (Flask)
  const pythonStatusEl = document.getElementById('pythonStatus');
  async function checkPythonStatus() {
    if (!pythonStatusEl) return;
    try {
      const res = await fetch('/api/python/status');
      const data = await res.json();
      if (res.ok && data.status === 'online') {
        pythonStatusEl.textContent = 'En línea (Flask + MySQL)';
        pythonStatusEl.className = 'status-ok';
      } else {
        pythonStatusEl.textContent = 'Revisar conexión DB';
      }
    } catch {
      pythonStatusEl.textContent = 'Sin respuesta';
    }
  }
  checkPythonStatus();

  // Área de chat en vivo (Python + MySQL)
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
        chatMessagesEl.innerHTML = '<div class="chat-msg">Aún no hay mensajes. Escribe el primero para iniciar la conversación.</div>';
        return;
      }

      chatMessagesEl.innerHTML = data.mensajes.map((m) => `
        <div class="chat-msg">
          <div class="chat-msg-head">
            <strong>${escapeHtml(m.usuario)}</strong>
            <span class="chat-msg-time">${escapeHtml(m.creado_en)}</span>
          </div>
          <div>${escapeHtml(m.mensaje)}</div>
        </div>
      `).join('');
      chatMessagesEl.scrollTop = chatMessagesEl.scrollHeight;
    } catch {
      // Reintento silencioso en el siguiente ciclo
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
        chatFeedback.textContent = 'No se pudo conectar con el servicio Python de chat.';
        chatFeedback.className = 'feedback err';
      }
    });

    loadChat();
    setInterval(loadChat, 5000);
  }

  // Formulario de inscripción / clase de prueba / contacto (PHP + MySQL)
  const contactForm = document.getElementById('contactForm');
  const contactFeedback = document.getElementById('contactFeedback');

  if (contactForm) {
    contactForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      contactFeedback.textContent = 'Registrando solicitud...';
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
        contactFeedback.textContent = 'No se pudo conectar con el servidor PHP.';
        contactFeedback.className = 'feedback err';
      }
    });
  }
});

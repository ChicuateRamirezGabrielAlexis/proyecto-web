document.addEventListener('DOMContentLoaded', () => {
  // Menú móvil
  const navToggle = document.getElementById('navToggle');
  const navLinks = document.getElementById('navLinks');
  if (navToggle && navLinks) {
    navToggle.addEventListener('click', () => {
      navLinks.classList.toggle('open');
    });
    navLinks.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => navLinks.classList.remove('open'));
    });
  }

  // Verificar estado del microservicio Python
  const pythonStatusEl = document.getElementById('pythonStatus');
  async function checkPythonStatus() {
    if (!pythonStatusEl) return;
    try {
      const res = await fetch('/api/python/status');
      const data = await res.json();
      if (res.ok && data.status === 'online') {
        pythonStatusEl.textContent = 'Activo (Flask + MySQL)';
        pythonStatusEl.className = 'pill-ok';
      } else {
        pythonStatusEl.textContent = 'Con advertencia';
      }
    } catch {
      pythonStatusEl.textContent = 'Sin conexión';
    }
  }
  checkPythonStatus();

  // Área de chat (Python + MySQL)
  const chatMessagesEl = document.getElementById('chatMessages');
  const chatForm = document.getElementById('chatForm');
  const chatFeedback = document.getElementById('chatFeedback');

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

      chatMessagesEl.innerHTML = data.mensajes.map((m) => `
        <div class="chat-msg">
          <div class="chat-msg-header">
            <strong>${escapeHtml(m.usuario)}</strong>
            <span class="chat-msg-time">${escapeHtml(m.creado_en)}</span>
          </div>
          <div>${escapeHtml(m.mensaje)}</div>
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
      const mensaje = document.getElementById('chatMensaje').value.trim();
      if (!usuario || !mensaje) return;

      chatFeedback.textContent = 'Enviando...';
      chatFeedback.className = 'feedback';

      try {
        const res = await fetch('/api/python/chat', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ usuario, mensaje }),
        });
        const data = await res.json();
        if (res.ok && data.ok) {
          document.getElementById('chatMensaje').value = '';
          chatFeedback.textContent = 'Mensaje guardado en MySQL vía Python.';
          chatFeedback.className = 'feedback ok';
          await loadChat();
        } else {
          chatFeedback.textContent = data.error || 'No se pudo enviar el mensaje.';
          chatFeedback.className = 'feedback err';
        }
      } catch {
        chatFeedback.textContent = 'Error de red al conectar con Python.';
        chatFeedback.className = 'feedback err';
      }
    });

    loadChat();
    setInterval(loadChat, 5000);
  }

  // Formulario de contacto (PHP + MySQL)
  const contactForm = document.getElementById('contactForm');
  const contactFeedback = document.getElementById('contactFeedback');

  if (contactForm) {
    contactForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      contactFeedback.textContent = 'Enviando...';
      contactFeedback.className = 'feedback';

      const payload = {
        nombre: document.getElementById('contactoNombre').value.trim(),
        correo: document.getElementById('contactoCorreo').value.trim(),
        asunto: document.getElementById('contactoAsunto').value.trim(),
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
          contactFeedback.textContent = data.error || 'No se pudo enviar el formulario.';
          contactFeedback.className = 'feedback err';
        }
      } catch {
        contactFeedback.textContent = 'Error de conexión con el servidor PHP.';
        contactFeedback.className = 'feedback err';
      }
    });
  }
});

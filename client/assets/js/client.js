/**
 * CLIENTE DESACOPLADO (NODO 1)
 *
 * Ejecuta peticiones HTTP (GET/POST) hacia el SERVIDOR (NODO 2) mediante Fetch API
 * con CORS, inyectando las respuestas HTML en el DOM y registrando cada intercambio.
 */

(function () {
  const cfg = window.GYM_CLIENT_CONFIG || { serverUrl: 'http://127.0.0.2:8082' };
  const SERVER_URL = (cfg.serverUrl || 'http://127.0.0.2:8082').replace(/\/+$/, '');

  const clientIpEl = document.getElementById('client-node-ip');
  const serverIpEl = document.getElementById('server-node-ip');
  const statusEl = document.getElementById('connection-status');
  const logEl = document.getElementById('network-log');
  const contentEl = document.getElementById('content');

  if (clientIpEl) {
    clientIpEl.textContent = window.location.host || window.location.hostname;
  }
  if (serverIpEl) {
    serverIpEl.textContent = SERVER_URL.replace(/^https?:\/\//, '');
  }

  function appendLog(method, targetUrl, statusText, elapsedMs) {
    if (!logEl) {
      return;
    }
    const li = document.createElement('li');
    const now = new Date().toLocaleTimeString('es-EC', { hour12: false });
    li.textContent = `[${now}] ${window.location.host} -> ${method} ${targetUrl} | ${statusText} (${elapsedMs} ms)`;
    logEl.prepend(li);
    while (logEl.children.length > 12) {
      logEl.removeChild(logEl.lastElementChild);
    }
  }

  function setActiveNav(controller) {
    document.querySelectorAll('.js-nav-module').forEach((link) => {
      if (link.dataset.controller === controller) {
        link.setAttribute('aria-current', 'page');
      } else {
        link.removeAttribute('aria-current');
      }
    });
  }

  function extractFragment(htmlText) {
    if (!htmlText.includes('<main')) {
      return htmlText;
    }
    const parser = new DOMParser();
    const doc = parser.parseFromString(htmlText, 'text/html');
    const main = doc.querySelector('main');
    return main ? main.innerHTML : htmlText;
  }

  async function sendToServer(queryString, method = 'GET', formData = null) {
    const params = new URLSearchParams(queryString);
    if (!params.has('partial')) {
      params.set('partial', '1');
    }
    const targetUrl = `${SERVER_URL}/index.php?${params.toString()}`;
    const controller = params.get('controller') || 'member';
    setActiveNav(controller);

    const options = {
      method: method,
      mode: 'cors',
      credentials: 'omit',
      headers: {
        'X-Client-Node': '1'
      }
    };

    if (method === 'POST' && formData) {
      options.headers['Content-Type'] = 'application/x-www-form-urlencoded';
      options.body = new URLSearchParams(formData).toString();
    }

    const t0 = performance.now();
    try {
      const response = await fetch(targetUrl, options);
      const elapsed = Math.round(performance.now() - t0);
      if (statusEl) {
        statusEl.textContent = `HTTP ${response.status} (${elapsed} ms)`;
      }
      appendLog(method, targetUrl, `HTTP ${response.status}`, elapsed);

      const html = await response.text();
      if (!response.ok) {
        contentEl.innerHTML = `<div class="alert alert-error">Error HTTP ${response.status} desde el servidor</div>`;
        return;
      }

      contentEl.innerHTML = extractFragment(html);
      bindFragmentEvents();
    } catch (err) {
      const elapsed = Math.round(performance.now() - t0);
      if (statusEl) {
        statusEl.textContent = 'Sin conexión al servidor';
      }
      appendLog(method, targetUrl, `ERROR: ${err.message}`, elapsed);
      contentEl.innerHTML = `<div class="alert alert-error">No se pudo conectar al Nodo Servidor (${SERVER_URL}). Verifica que esté ejecutándose.</div>`;
    }
  }

  function bindFragmentEvents() {
    if (typeof window.initGymClientInteractions === 'function') {
      window.initGymClientInteractions(contentEl);
    }

    contentEl.querySelectorAll('a[href*="controller="]').forEach((link) => {
      link.addEventListener('click', (e) => {
        if (link.classList.contains('js-confirm-delete')) {
          return;
        }
        e.preventDefault();
        const url = new URL(link.getAttribute('href'), SERVER_URL);
        sendToServer(url.searchParams.toString(), 'GET');
      });
    });

    contentEl.querySelectorAll('form').forEach((form) => {
      form.addEventListener('submit', (e) => {
        if (form.classList.contains('js-confirm-delete') && form.dataset.confirmed !== '1') {
          return;
        }
        e.preventDefault();
        const actionUrl = new URL(form.getAttribute('action') || '/index.php', SERVER_URL);
        const formData = new FormData(form);
        sendToServer(actionUrl.searchParams.toString(), (form.method || 'POST').toUpperCase(), formData);
      });
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.js-nav-module').forEach((link) => {
      link.addEventListener('click', (e) => {
        e.preventDefault();
        const controller = link.dataset.controller || 'member';
        sendToServer(`controller=${encodeURIComponent(controller)}&action=index`, 'GET');
      });
    });

    sendToServer('controller=member&action=index', 'GET');
  });
})();

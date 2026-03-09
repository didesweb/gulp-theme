(function() {
  const JSON_URL = `${window.location.origin}/cookies.json`;
  console.log(JSON_URL);
  const CACHE_KEY = "cookiesData:v1";
  const CACHE_TTL_MS = 1; /* 12 * 60 * 60 * 1000 */

  function getCache() {
    try {
      const raw = localStorage.getItem(CACHE_KEY);
      if (!raw) return null;
      const { t, data } = JSON.parse(raw);
      if (!t || !data) return null;
      if (Date.now() - t > CACHE_TTL_MS) return null;
      return data;
    } catch { return null; }
  }

  function setCache(data) {
    try { localStorage.setItem(CACHE_KEY, JSON.stringify({ t: Date.now(), data })); } catch {}
  }

  function renderFromData(data) {
    const currentDomain = window.location.hostname;

    document.querySelectorAll(".cookie-item[data-cookie]").forEach(item => {
      const name = item.getAttribute("data-cookie");
      const info = data && data[name];
      const descEl = item.querySelector(".cookie-description");
      const srcEl  = item.querySelector(".cookie-source");
      if (!descEl || !srcEl) return;

      if (info) {
        descEl.textContent = info.descripcion || "Datos no disponibles actualmente";
        if (info.origen) {
          const enlace = info.enlace ? String(info.enlace).replace("default_domain", currentDomain) : "#";
          const origen = String(info.origen).replace("default_domain", currentDomain);
          srcEl.innerHTML = `<a rel="nofollow" target="_blank" href="${enlace}" class="c-red-dark c-hv-dark transition-all td-u">${origen}<i class="icon-arrow-up-right-from-square d-ib ml-3"></i></a>`;
        } else {
          srcEl.textContent = "";
        }
      } else {
        descEl.textContent = "Datos no disponibles actualmente";
        srcEl.textContent = "";
      }
    });
  }

  function init() {
    const cached = getCache();
    if (cached) renderFromData(cached);

    fetch(JSON_URL, { credentials: "omit", cache: "no-store" })
      .then(r => r.json())
      .then(data => { setCache(data); renderFromData(data); })
      .catch(() => { /* dejamos los placeholders */ });
  }

  document.addEventListener("DOMContentLoaded", init);
})();
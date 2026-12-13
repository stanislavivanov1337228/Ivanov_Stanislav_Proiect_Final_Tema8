(() => {
  'use strict';

  const body = document.body;
  const themeToggle = document.getElementById('themeToggle');
  const savedTheme = localStorage.getItem('meteoclima-theme');
  if (savedTheme === 'dark') body.classList.add('dark');

  if (themeToggle) {
    themeToggle.setAttribute('aria-pressed', String(body.classList.contains('dark')));
    themeToggle.addEventListener('click', () => {
      const enabled = body.classList.toggle('dark');
      localStorage.setItem('meteoclima-theme', enabled ? 'dark' : 'light');
      themeToggle.setAttribute('aria-pressed', String(enabled));
      themeToggle.setAttribute('aria-label', enabled ? 'Activează tema luminoasă' : 'Activează tema întunecată');
    });
  }

  const copyTokenButton = document.querySelector('[data-copy-token]');
  copyTokenButton?.addEventListener('click', async () => {
    const tokenInput = document.getElementById('apiToken');
    if (!tokenInput) return;
    try {
      await navigator.clipboard.writeText(tokenInput.value);
      copyTokenButton.textContent = 'Copiat!';
    } catch (_) {
      tokenInput.select();
      const copied = document.execCommand('copy');
      copyTokenButton.textContent = copied ? 'Copiat!' : 'Selectează și copiază';
    }
  });

  const fetchPanel = document.querySelector('[data-fetch-panel]');
  if (fetchPanel) {
    const button = fetchPanel.querySelector('[data-fetch-button]');
    const status = fetchPanel.querySelector('[data-fetch-status]');
    const locationId = fetchPanel.dataset.locationId;

    button?.addEventListener('click', async () => {
      button.disabled = true;
      button.classList.add('is-loading');
      status.className = 'fetch-status is-loading';
      status.textContent = 'Se verifică datele...';

      try {
        const response = await fetch(`/dashboard/weather?location_id=${encodeURIComponent(locationId)}`, {
          method: 'GET',
          credentials: 'same-origin',
          headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        });
        const result = await response.json().catch(() => ({}));
        if (!response.ok) throw new Error(result.error || `Solicitarea a eșuat (HTTP ${response.status}).`);

        const item = result.data;
        status.className = 'fetch-status is-success';
        status.textContent = `${result.message} ${result.location}: ${Number(item.temperature).toFixed(1)}°C, umiditate ${item.humidity}%.`;
      } catch (error) {
        status.className = 'fetch-status is-error';
        status.textContent = error.message || 'Nu s-au putut prelua datele.';
      } finally {
        button.disabled = false;
        button.classList.remove('is-loading');
      }
    });
  }

  const chartData = document.getElementById('chartData');
  const canvas = document.getElementById('weatherChart');
  if (chartData && canvas) {
    let points = [];
    try { points = JSON.parse(chartData.textContent || '[]').slice().reverse(); } catch (_) {}
    const draw = () => {
      const width = canvas.clientWidth;
      const height = canvas.clientHeight || 180;
      const ratio = window.devicePixelRatio || 1;
      canvas.width = width * ratio;
      canvas.height = height * ratio;
      const context = canvas.getContext('2d');
      context.setTransform(ratio, 0, 0, ratio, 0, 0);
      context.clearRect(0, 0, width, height);
      if (!points.length || !width) return;

      const values = points.map(point => Number(point.temperature)).filter(Number.isFinite);
      if (!values.length) return;
      const low = Math.min(...values) - 2;
      const high = Math.max(...values) + 2;
      const pad = { top: 18, right: 16, bottom: 24, left: 30 };
      const plotWidth = width - pad.left - pad.right;
      const plotHeight = height - pad.top - pad.bottom;
      const x = index => pad.left + index * plotWidth / Math.max(1, values.length - 1);
      const y = value => pad.top + (high - value) * plotHeight / Math.max(1, high - low);

      context.strokeStyle = getComputedStyle(body).getPropertyValue('--line').trim() || '#e8edf5';
      context.lineWidth = 1;
      for (let i = 0; i < 4; i++) {
        const lineY = pad.top + i * plotHeight / 3;
        context.beginPath(); context.moveTo(pad.left, lineY); context.lineTo(width - pad.right, lineY); context.stroke();
      }
      const gradient = context.createLinearGradient(0, pad.top, 0, height);
      gradient.addColorStop(0, 'rgba(45, 112, 233, .22)');
      gradient.addColorStop(1, 'rgba(45, 112, 233, 0)');
      context.beginPath();
      values.forEach((value, index) => index ? context.lineTo(x(index), y(value)) : context.moveTo(x(index), y(value)));
      context.lineTo(x(values.length - 1), height - pad.bottom);
      context.lineTo(x(0), height - pad.bottom);
      context.closePath(); context.fillStyle = gradient; context.fill();

      context.beginPath();
      values.forEach((value, index) => index ? context.lineTo(x(index), y(value)) : context.moveTo(x(index), y(value)));
      context.strokeStyle = '#3478f6'; context.lineWidth = 2.5; context.lineJoin = 'round'; context.stroke();
      values.forEach((value, index) => {
        context.beginPath(); context.arc(x(index), y(value), 3.2, 0, Math.PI * 2);
        context.fillStyle = '#3478f6'; context.fill();
      });
    };
    draw();
    if ('ResizeObserver' in window) new ResizeObserver(draw).observe(canvas);
    else window.addEventListener('resize', draw);
  }
})();
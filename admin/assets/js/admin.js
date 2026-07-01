document.addEventListener('DOMContentLoaded', function () {
  // Language tab switching (EN/BN) in news form
  document.querySelectorAll('.lang-tab-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var group = btn.closest('.lang-tabs').dataset.group;
      document.querySelectorAll('.lang-tab-btn[data-group="' + group + '"]').forEach(function (b) { b.classList.remove('active'); });
      btn.classList.add('active');
      document.querySelectorAll('.lang-panel[data-group="' + group + '"]').forEach(function (p) { p.classList.remove('active'); });
      document.querySelector('.lang-panel[data-group="' + group + '"][data-lang="' + btn.dataset.lang + '"]').classList.add('active');
    });
  });

  // Image upload preview
  document.querySelectorAll('.image-input').forEach(function (input) {
    input.addEventListener('change', function (e) {
      var preview = document.querySelector(input.dataset.preview);
      if (e.target.files && e.target.files[0] && preview) {
        preview.src = URL.createObjectURL(e.target.files[0]);
        preview.style.display = 'block';
      }
    });
  });

  // Confirm before delete actions
  document.querySelectorAll('.confirm-delete').forEach(function (el) {
    el.addEventListener('click', function (e) {
      if (!confirm(el.dataset.confirm || 'Are you sure you want to delete this item? This cannot be undone.')) {
        e.preventDefault();
      }
    });
  });

  // Mobile sidebar toggle
  var sidebarToggle = document.querySelector('.sidebar-toggle');
  if (sidebarToggle) {
    sidebarToggle.addEventListener('click', function () {
      document.getElementById('sidebar').classList.toggle('open');
    });
  }

  // Auto-slugify title field
  var titleInput = document.querySelector('#title_en_input');
  var slugInput = document.querySelector('#slug_input');
  if (titleInput && slugInput) {
    titleInput.addEventListener('input', function () {
      if (!slugInput.dataset.manuallyEdited) {
        slugInput.value = titleInput.value
          .toLowerCase()
          .trim()
          .replace(/[^\w\s-]/g, '')
          .replace(/\s+/g, '-')
          .replace(/-+/g, '-');
      }
    });
    slugInput.addEventListener('input', function () {
      slugInput.dataset.manuallyEdited = '1';
    });
  }

  // Simple canvas line chart for analytics (no external dependency)
  document.querySelectorAll('canvas[data-chart]').forEach(function (canvas) {
    try {
      var data = JSON.parse(canvas.dataset.chart);
      drawLineChart(canvas, data);
    } catch (err) { console.warn('Chart render skipped', err); }
  });

  function drawLineChart(canvas, data) {
    var ctx = canvas.getContext('2d');
    var w = canvas.width = canvas.clientWidth * 2;
    var h = canvas.height = canvas.clientHeight * 2;
    ctx.scale(2, 2);
    var W = canvas.clientWidth, H = canvas.clientHeight;
    var values = data.values || [];
    var labels = data.labels || [];
    var max = Math.max.apply(null, values.concat([1])) * 1.15;
    var padding = 30;
    var stepX = (W - padding * 2) / Math.max(1, values.length - 1);

    ctx.clearRect(0, 0, W, H);
    ctx.strokeStyle = '#E4E7EC';
    ctx.lineWidth = 1;
    for (var g = 0; g <= 4; g++) {
      var y = padding + ((H - padding * 2) / 4) * g;
      ctx.beginPath();
      ctx.moveTo(padding, y);
      ctx.lineTo(W - padding, y);
      ctx.stroke();
    }

    ctx.beginPath();
    ctx.strokeStyle = '#8E1B2E';
    ctx.lineWidth = 2.5;
    values.forEach(function (v, i) {
      var x = padding + i * stepX;
      var y = H - padding - (v / max) * (H - padding * 2);
      if (i === 0) ctx.moveTo(x, y); else ctx.lineTo(x, y);
    });
    ctx.stroke();

    ctx.fillStyle = 'rgba(142,27,46,0.08)';
    ctx.lineTo(padding + (values.length - 1) * stepX, H - padding);
    ctx.lineTo(padding, H - padding);
    ctx.closePath();
    ctx.fill();

    ctx.fillStyle = '#8E1B2E';
    values.forEach(function (v, i) {
      var x = padding + i * stepX;
      var y = H - padding - (v / max) * (H - padding * 2);
      ctx.beginPath();
      ctx.arc(x, y, 3, 0, Math.PI * 2);
      ctx.fill();
    });

    ctx.fillStyle = '#5B6270';
    ctx.font = '11px Inter, sans-serif';
    ctx.textAlign = 'center';
    labels.forEach(function (l, i) {
      var x = padding + i * stepX;
      ctx.fillText(l, x, H - 8);
    });
  }
});

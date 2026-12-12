/* ============================================================
   TemuBarang - JavaScript utama
   - Konfirmasi sebelum membuka WhatsApp
   - Pratinjau foto sebelum diunggah
   - Batas jumlah karakter nama barang (klien; server tetap memvalidasi)
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {
  /* ---------- Mode gelap / terang ---------- */
  var themeToggle = document.getElementById('themeToggle');
  var themeIcon = document.getElementById('themeIcon');

  function perbaruiIkonTema(tema) {
    if (!themeIcon || !themeToggle) return;
    if (tema === 'dark') {
      themeIcon.className = 'bi bi-sun';
      themeToggle.title = 'Ganti ke mode terang';
      themeToggle.setAttribute('aria-pressed', 'true');
    } else {
      themeIcon.className = 'bi bi-moon-stars';
      themeToggle.title = 'Ganti ke mode gelap';
      themeToggle.setAttribute('aria-pressed', 'false');
    }
  }

  var temaSaatIni = document.documentElement.getAttribute('data-bs-theme') || 'light';
  perbaruiIkonTema(temaSaatIni);

  if (themeToggle) {
    themeToggle.addEventListener('click', function () {
      var sekarang = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'dark' : 'light';
      var berikutnya = sekarang === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-bs-theme', berikutnya);
      try {
        localStorage.setItem('temubarang-theme', berikutnya);
      } catch (e) {}
      perbaruiIkonTema(berikutnya);
    });
  }

  /* ---------- Konfirmasi sebelum membuka WhatsApp ---------- */
  document.querySelectorAll('a[data-confirm-wa]').forEach(function (link) {
    link.addEventListener('click', function (event) {
      if (!window.confirm('Buka WhatsApp untuk menghubungi pelapor?')) {
        event.preventDefault();
      }
    });
  });

  /* ---------- Pratinjau foto sebelum diunggah ---------- */
  var fotoInput = document.getElementById('foto');
  if (fotoInput) {
    fotoInput.addEventListener('change', function () {
      var file = fotoInput.files && fotoInput.files[0];
      var preview = document.getElementById('previewFoto');
      if (!preview) return;
      if (!file) {
        preview.src = 'assets/images/placeholder.svg';
        return;
      }
      if (file.size > 2 * 1024 * 1024) {
        preview.src = 'assets/images/placeholder.svg';
        return;
      }
      var reader = new FileReader();
      reader.onload = function (e) { preview.src = e.target.result; };
      reader.readAsDataURL(file);
    });
  }

  /* ---------- Batas jumlah karakter nama barang (klien) ---------- */
  var namaInput = document.getElementById('nama_barang');
  if (namaInput) {
    namaInput.addEventListener('input', function () {
      if (namaInput.value.length > 50) {
        namaInput.value = namaInput.value.slice(0, 50);
      }
    });
  }

  /* ---------- Pilihan jenis laporan pada form lapor ---------- */
  var jenisRadios = document.querySelectorAll('input[name="jenis_laporan"]');
  if (jenisRadios.length > 0) {
    var lokasiLabel = document.querySelector('label[for="lokasi"]');
    var tanggalLabel = document.querySelector('label[for="tanggal_kejadian"]');

    function sinkronJenisLaporan(radio) {
      document.querySelectorAll('.laporan-type .btn-type').forEach(function (label) {
        label.classList.remove('is-active');
      });
      var optionWrap = radio.closest('.type-option');
      var activeLabel = optionWrap ? optionWrap.querySelector('.btn-type') : radio.closest('.btn-type');
      if (activeLabel) {
        activeLabel.classList.add('is-active');
      }
      var isHilang = radio.value === 'hilang';
      if (lokasiLabel) {
        lokasiLabel.innerHTML = 'Lokasi ' + (isHilang ? 'kehilangan' : 'penemuan') + ' <span class="text-danger">*</span>';
      }
      if (tanggalLabel) {
        tanggalLabel.innerHTML = 'Tanggal ' + (isHilang ? 'kehilangan' : 'penemuan') + ' <span class="text-danger">*</span>';
      }
    }

    jenisRadios.forEach(function (radio) {
      radio.addEventListener('change', function () {
        sinkronJenisLaporan(radio);
      });
    });
  }

  /* ---------- Animasi Canvas Radar & Peta Digital pada Hero ---------- */
  var heroCanvas = document.getElementById('heroBgCanvas');
  if (heroCanvas && heroCanvas.getContext) {
    var heroSection = heroCanvas.closest('.hero');
    var ctx = heroCanvas.getContext('2d');
    var width = 0;
    var height = 0;
    var centerX = 0;
    var centerY = 0;
    var maxRadius = 0;
    var radarAngle = 0;
    var gridOffset = 0;
    var radarWaves = [];
    var particles = [];
    var locationPings = [];

    var CONFIG = {
      radarSpeed: 0.0045,
      gridSpeed: 0.18,
      particleCount: 55,
      maxPings: 6
    };

    function getThemePalette() {
      var isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
      if (isDark) {
        return {
          isDark: true,
          bgTop: '#040914',
          bgBottom: '#0a1628',
          primaryRGB: '0, 242, 254',
          secondaryRGB: '56, 189, 248',
          coreRGB: '255, 255, 255',
          alphaBoost: 1
        };
      }
      return {
        isDark: false,
        bgTop: '#eef4ff',
        bgBottom: '#f8fafc',
        primaryRGB: '37, 99, 235',
        secondaryRGB: '2, 132, 199',
        coreRGB: '29, 78, 216',
        alphaBoost: 2.2
      };
    }

    function resizeHeroCanvas() {
      var dpr = Math.min(window.devicePixelRatio || 1, 2);
      width = heroSection ? heroSection.clientWidth : window.innerWidth;
      height = heroSection ? heroSection.clientHeight : window.innerHeight;
      heroCanvas.width = width * dpr;
      heroCanvas.height = height * dpr;
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      centerX = width / 2;
      centerY = height / 2;
      maxRadius = Math.hypot(width, height) * 0.52;
    }

    function Particle() {
      this.reset(true);
    }
    Particle.prototype.reset = function (initial) {
      this.x = Math.random() * width;
      this.y = initial ? Math.random() * height : height + 10;
      this.size = Math.random() * 1.8 + 0.6;
      this.speedY = -(Math.random() * 0.25 + 0.08);
      this.speedX = (Math.random() - 0.5) * 0.18;
      this.baseAlpha = Math.random() * 0.45 + 0.15;
      this.pulsePhase = Math.random() * Math.PI * 2;
    };
    Particle.prototype.update = function () {
      this.x += this.speedX;
      this.y += this.speedY;
      this.pulsePhase += 0.02;
      if (this.y < -10 || this.x < -10 || this.x > width + 10) {
        this.reset(false);
      }
    };
    Particle.prototype.draw = function (pal) {
      var alpha = this.baseAlpha * pal.alphaBoost * (0.7 + 0.3 * Math.sin(this.pulsePhase));
      ctx.beginPath();
      ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
      ctx.fillStyle = 'rgba(' + pal.primaryRGB + ', ' + alpha + ')';
      ctx.fill();
    };

    function RadarWave(initialRadius) {
      this.radius = initialRadius || 0;
      this.speed = 0.55;
    }
    RadarWave.prototype.update = function () {
      this.radius += this.speed;
      if (this.radius > maxRadius) {
        this.radius = 0;
      }
    };
    RadarWave.prototype.draw = function (pal) {
      if (maxRadius <= 0) return;
      var progress = this.radius / maxRadius;
      var alpha = Math.sin(progress * Math.PI) * 0.18 * pal.alphaBoost;
      if (alpha <= 0.005) return;
      ctx.beginPath();
      ctx.arc(centerX, centerY, this.radius, 0, Math.PI * 2);
      ctx.strokeStyle = 'rgba(' + pal.primaryRGB + ', ' + alpha + ')';
      ctx.lineWidth = 1.2;
      ctx.stroke();
    };

    function LocationPing() {
      this.spawn();
    }
    LocationPing.prototype.spawn = function () {
      var marginX = width * 0.12;
      var marginY = height * 0.14;
      this.x = marginX + Math.random() * Math.max(10, width - marginX * 2);
      this.y = marginY + Math.random() * Math.max(10, height - marginY * 2);
      this.life = 0;
      this.maxLife = 240 + Math.random() * 180;
      this.rippleRadius = 0;
      this.maxRipple = 28 + Math.random() * 18;
      this.isFound = Math.random() > 0.35;
    };
    LocationPing.prototype.update = function () {
      this.life++;
      this.rippleRadius += 0.32;
      if (this.rippleRadius > this.maxRipple) {
        this.rippleRadius = 0;
      }
      if (this.life >= this.maxLife) {
        this.spawn();
      }
    };
    LocationPing.prototype.draw = function (pal) {
      var fade = 1;
      if (this.life < 45) {
        fade = this.life / 45;
      } else if (this.life > this.maxLife - 55) {
        fade = (this.maxLife - this.life) / 55;
      }
      fade *= pal.alphaBoost;
      var colorRGB = this.isFound ? pal.primaryRGB : pal.secondaryRGB;

      var rippleAlpha = (1 - this.rippleRadius / this.maxRipple) * 0.45 * fade;
      ctx.beginPath();
      ctx.arc(this.x, this.y, this.rippleRadius, 0, Math.PI * 2);
      ctx.strokeStyle = 'rgba(' + colorRGB + ', ' + rippleAlpha + ')';
      ctx.lineWidth = 1.2;
      ctx.stroke();

      var glow = ctx.createRadialGradient(this.x, this.y, 0, this.x, this.y, 12);
      glow.addColorStop(0, 'rgba(' + colorRGB + ', ' + (0.55 * fade) + ')');
      glow.addColorStop(1, 'rgba(' + colorRGB + ', 0)');
      ctx.fillStyle = glow;
      ctx.beginPath();
      ctx.arc(this.x, this.y, 12, 0, Math.PI * 2);
      ctx.fill();

      ctx.beginPath();
      ctx.arc(this.x, this.y, 3, 0, Math.PI * 2);
      ctx.fillStyle = 'rgba(' + pal.coreRGB + ', ' + (0.9 * fade) + ')';
      ctx.fill();
    };

    function drawDigitalGrid(pal) {
      ctx.save();
      var gridSize = 64;
      gridOffset = (gridOffset + CONFIG.gridSpeed) % gridSize;

      ctx.strokeStyle = 'rgba(' + pal.primaryRGB + ', ' + (0.045 * pal.alphaBoost) + ')';
      ctx.lineWidth = 1;

      var cols = Math.ceil(width / gridSize) + 4;
      for (var i = -cols; i <= cols; i++) {
        var xBottom = centerX + i * gridSize * 1.4;
        var xTop = centerX + i * gridSize * 0.55;
        ctx.beginPath();
        ctx.moveTo(xTop, 0);
        ctx.lineTo(xBottom, height);
        ctx.stroke();
      }

      for (var y = gridOffset; y < height; y += gridSize) {
        var progress = height > 0 ? y / height : 0;
        ctx.strokeStyle = 'rgba(' + pal.primaryRGB + ', ' + ((0.02 + progress * 0.045) * pal.alphaBoost) + ')';
        ctx.beginPath();
        ctx.moveTo(0, y);
        ctx.lineTo(width, y);
        ctx.stroke();
      }
      ctx.restore();
    }

    function drawRadarSystem(pal) {
      ctx.save();
      var ringCount = 4;
      for (var i = 1; i <= ringCount; i++) {
        var r = (maxRadius / ringCount) * i;
        ctx.beginPath();
        ctx.arc(centerX, centerY, r, 0, Math.PI * 2);
        ctx.strokeStyle = 'rgba(' + pal.primaryRGB + ', ' + (0.055 * pal.alphaBoost) + ')';
        ctx.lineWidth = 1;
        ctx.stroke();
      }

      ctx.strokeStyle = 'rgba(' + pal.primaryRGB + ', ' + (0.04 * pal.alphaBoost) + ')';
      ctx.beginPath();
      ctx.moveTo(centerX - maxRadius, centerY);
      ctx.lineTo(centerX + maxRadius, centerY);
      ctx.moveTo(centerX, centerY - maxRadius);
      ctx.lineTo(centerX, centerY + maxRadius);
      ctx.stroke();

      var sweepSpan = Math.PI * 0.28;
      var steps = 24;
      for (var s = 0; s < steps; s++) {
        var startA = radarAngle - (sweepSpan * (s + 1)) / steps;
        var endA = radarAngle - (sweepSpan * s) / steps;
        var alpha = (1 - s / steps) * 0.085 * pal.alphaBoost;

        ctx.beginPath();
        ctx.moveTo(centerX, centerY);
        ctx.arc(centerX, centerY, maxRadius, startA, endA);
        ctx.closePath();
        ctx.fillStyle = 'rgba(' + pal.primaryRGB + ', ' + alpha + ')';
        ctx.fill();
      }

      ctx.beginPath();
      ctx.moveTo(centerX, centerY);
      ctx.lineTo(
        centerX + Math.cos(radarAngle) * maxRadius,
        centerY + Math.sin(radarAngle) * maxRadius
      );
      ctx.strokeStyle = 'rgba(' + pal.primaryRGB + ', ' + (0.28 * pal.alphaBoost) + ')';
      ctx.lineWidth = 1.5;
      ctx.stroke();

      radarAngle += CONFIG.radarSpeed;
      ctx.restore();
    }

    function initHeroAnimation() {
      resizeHeroCanvas();
      radarWaves = [];
      for (var i = 0; i < 3; i++) {
        radarWaves.push(new RadarWave((maxRadius / 3) * i));
      }
      particles = [];
      for (var p = 0; p < CONFIG.particleCount; p++) {
        particles.push(new Particle());
      }
      locationPings = [];
      for (var k = 0; k < CONFIG.maxPings; k++) {
        var ping = new LocationPing();
        ping.life = Math.floor(Math.random() * ping.maxLife);
        locationPings.push(ping);
      }
    }

    function animateHero() {
      var pal = getThemePalette();
      var bgGrad = ctx.createLinearGradient(0, 0, 0, height);
      bgGrad.addColorStop(0, pal.bgTop);
      bgGrad.addColorStop(1, pal.bgBottom);
      ctx.fillStyle = bgGrad;
      ctx.fillRect(0, 0, width, height);

      drawDigitalGrid(pal);
      drawRadarSystem(pal);

      for (var i = 0; i < radarWaves.length; i++) {
        radarWaves[i].update();
        radarWaves[i].draw(pal);
      }
      for (var j = 0; j < locationPings.length; j++) {
        locationPings[j].update();
        locationPings[j].draw(pal);
      }
      for (var p = 0; p < particles.length; p++) {
        particles[p].update();
        particles[p].draw(pal);
      }

      window.requestAnimationFrame(animateHero);
    }

    window.addEventListener('resize', resizeHeroCanvas);
    if (typeof ResizeObserver === 'function' && heroSection) {
      new ResizeObserver(resizeHeroCanvas).observe(heroSection);
    }

    initHeroAnimation();
    animateHero();
  }
});

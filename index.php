<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="IPv4 subnetting calculator for learning and network planning.">
  <title>IP Subnetting Calculator</title>
  <link rel="icon" type="image/jpeg" href="assets/images/subnetlab-icon.jpg">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <canvas class="network-background" id="networkBackground" aria-hidden="true"></canvas>
  <header class="topbar">
    <a class="brand" href="index.php"><img class="brand-mark" src="assets/images/subnetlab-icon.jpg" alt="" aria-hidden="true"><span>Subnet<span class="brand-light">Lab</span></span></a>
    <span class="top-note">MADE BY DAWG</span>
  </header>

  <main class="container">
    <section class="hero">
      <div>
        <p class="eyebrow">NETWORKING TOOLKIT</p>
        <h1>IP Address &amp; Subnetting Calculator</h1>
        <p class="subtitle">Calculate IPv4 network details, understand subnetting, and learn subnetting.</p>
      </div>
      <div class="hero-icon matrix-icon" aria-hidden="true">
        <span class="matrix-column">01<br>10<br>11<br>00<br>10<br>01<br>11<br>00</span>
        <span class="matrix-column">10<br>01<br>00<br>11<br>01<br>10<br>00<br>11</span>
        <span class="matrix-column">11<br>00<br>10<br>01<br>11<br>01<br>00<br>10</span>
        <span class="matrix-column">00<br>11<br>01<br>10<br>00<br>10<br>11<br>01</span>
        <span class="matrix-column">10<br>11<br>00<br>01<br>10<br>00<br>01<br>11</span>
        <span class="matrix-label">IP</span>
      </div>
    </section>

    <section class="workspace">
      <div class="panel input-panel">
        <div class="panel-heading">
          <div><p class="eyebrow">CALCULATOR</p><h2>Enter network details</h2></div>
          <span class="live-dot">Ready</span>
        </div>
        <form id="calculatorForm">
          <label for="ipAddress">IPv4 address</label>
          <input id="ipAddress" name="ip" type="text" inputmode="decimal" placeholder="" value="" autocomplete="off" required>
          <p class="field-help ip-class-info" id="ipClassInfo" aria-live="polite">Enter a valid IPv4 address to identify its class.</p>

          <div class="form-row">
            <div>
              <label for="cidr">CIDR prefix</label>
              <select id="cidr" name="cidr">
                <?php for ($i = 0; $i <= 32; $i++): ?>
                  <option value="<?= $i ?>" <?= $i === 24 ? 'selected' : '' ?>>/<?= $i ?></option>
                <?php endfor; ?>
              </select>
            </div>
          </div>

          <button class="primary-btn" type="submit"><span>Calculate subnet</span><span aria-hidden="true">→</span></button>
          <div id="errorMessage" class="error-message" role="alert" aria-live="polite"></div>
        </form>
        <div class="example-box"><strong>Tip:</strong> CIDR prefixes from /0 through /32 are supported. /31 and /32 are handled as special IPv4 cases.</div>
      </div>

      <div class="panel results-panel" id="resultsPanel">
        <div class="panel-heading">
          <div><p class="eyebrow">CALCULATION OUTPUT</p><h2>Network overview</h2></div>
          <span class="result-tag" id="resultPrefix">/24</span>
        </div>
        <div id="emptyState" class="empty-state">
          <div class="empty-symbol">⌁</div>
          <h3>Your results will appear here</h3>
          <p>Enter an IPv4 address and prefix, then select Calculate subnet.</p>
        </div>
        <div id="resultsContent" hidden>
          <div class="network-highlight">
            <span>NETWORK ADDRESS</span>
            <strong id="networkAddress">—</strong>
            <small id="networkCidr">—</small>
            <small>Entered IP: <span id="resultIp">—</span></small>
          </div>
          <div class="stats-grid">
            <div class="stat-card"><span>Subnet mask</span><strong id="subnetMask">—</strong></div>
            <div class="stat-card"><span>Block size</span><strong id="blockSize">—</strong></div>
            <div class="stat-card"><span>Broadcast address</span><strong id="broadcastAddress">—</strong></div>
            <div class="stat-card"><span>Total addresses</span><strong id="totalAddresses">—</strong></div>
            <div class="stat-card"><span>Usable hosts</span><strong id="usableHosts">—</strong></div>
            <div class="stat-card"><span>Host range</span><strong id="hostRange">—</strong></div>
          </div>
          <div class="binary-card">
            <div class="binary-title"><strong>Binary representation</strong><span>Network bits / Host bits</span></div>
            <div class="binary-line"><span>IP address</span><code id="binaryIp">—</code></div>
            <div class="binary-line"><span>Subnet mask</span><code id="binaryMask">—</code></div>
          </div>
          <div class="result-actions">
            <button class="secondary-btn" id="copyResults" type="button">Copy results</button>
            <button class="secondary-btn" id="downloadResults" type="button">Download TXT</button>
          </div>
        </div>
      </div>
    </section>

    <section class="panel challenge-panel" id="challengePanel">
      <div class="panel-heading challenge-heading">
        <div><p class="eyebrow">SUBNETTING CHALLENGE</p><h2>Test your skills</h2></div>
        <div class="challenge-score" aria-label="Challenge score">
          <span>Score <strong id="challengeScore">0</strong></span>
          <span>Streak <strong id="challengeStreak">0</strong></span>
        </div>
      </div>

      <div class="challenge-layout">
        <div class="challenge-problem">
          <span>Given this IP address and prefix</span>
          <strong id="challengePrompt">Loading problem…</strong>
          <small id="challengeDifficulty">Random challenge</small>
        </div>

        <form id="challengeForm" class="challenge-form">
          <div class="challenge-fields">
            <div>
              <label for="challengeNetwork">Network ID</label>
              <input id="challengeNetwork" name="network" type="text" inputmode="decimal" placeholder="e.g. 192.168.1.0" autocomplete="off">
            </div>
            <div>
              <label for="challengeBroadcast">Broadcast address</label>
              <input id="challengeBroadcast" name="broadcast" type="text" inputmode="decimal" placeholder="e.g. 192.168.1.255" autocomplete="off">
            </div>
            <div>
              <label for="challengeHosts">Usable hosts</label>
              <input id="challengeHosts" name="hosts" type="text" inputmode="numeric" placeholder="e.g. 254" autocomplete="off">
            </div>
            <div>
              <label for="challengeMask">Subnet mask</label>
              <input id="challengeMask" name="mask" type="text" inputmode="decimal" placeholder="e.g. 255.255.255.0" autocomplete="off">
            </div>
          </div>
          <div id="challengeFeedback" class="challenge-feedback" role="status" aria-live="polite"></div>
          <div class="challenge-actions">
            <button class="primary-btn challenge-check" type="submit"><span>Check answers</span><span aria-hidden="true">✓</span></button>
            <button class="secondary-btn challenge-next" id="challengeNext" type="button">New problem</button>
          </div>
        </form>
      </div>
    </section>

    <section class="panel history-panel">
      <div class="panel-heading history-heading">
        <div><p class="eyebrow"><span class="storage-hourglass" aria-hidden="true">⏳</span> STORAGE</p><h2>Calculation history</h2><p class="section-description">Recent calculations saved on this server. Select an IP / Prefix to review its solution.</p></div>
        <div class="history-actions">
          <a class="secondary-btn review-latest-btn" id="reviewLatest" href="review.php" hidden>Review latest</a>
          <button class="text-btn" id="clearHistory" type="button">Clear history</button>
        </div>
      </div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>IP / Prefix</th><th>Network address</th><th>Subnet mask</th><th>Date calculated</th></tr></thead>
          <tbody id="historyBody"><tr><td colspan="4" class="table-empty">Loading history…</td></tr></tbody>
        </table>
      </div>
    </section>

    <footer><span>SubnetLab © 2026. All Rights Reserved. </span><span>Made By DAWG</span></footer>
  </main>
  <script>
    (() => {
      const canvas = document.getElementById('networkBackground');
      const context = canvas.getContext('2d');
      const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      let width = 0;
      let height = 0;
      let particles = [];
      const mouse = { x: -1000, y: -1000 };

      function resize() {
        const ratio = Math.min(window.devicePixelRatio || 1, 2);
        width = window.innerWidth;
        height = window.innerHeight;
        canvas.width = width * ratio;
        canvas.height = height * ratio;
        canvas.style.width = width + 'px';
        canvas.style.height = height + 'px';
        context.setTransform(ratio, 0, 0, ratio, 0, 0);

        const count = width < 700 ? 48 : 95;
        particles = Array.from({ length: count }, () => ({
          x: Math.random() * width,
          y: Math.random() * height,
          vx: (Math.random() - .5) * .65,
          vy: (Math.random() - .5) * .65,
          radius: Math.random() * 2.2 + 1,
          phase: Math.random() * Math.PI * 2
        }));
      }

      function draw() {
        context.clearRect(0, 0, width, height);

        for (let i = 0; i < particles.length; i++) {
          const particle = particles[i];

          if (!reduceMotion) {
            particle.x += particle.vx;
            particle.y += particle.vy;
            if (particle.x < -10) particle.x = width + 10;
            if (particle.x > width + 10) particle.x = -10;
            if (particle.y < -10) particle.y = height + 10;
            if (particle.y > height + 10) particle.y = -10;
          }

          context.beginPath();
          context.arc(particle.x, particle.y, particle.radius, 0, Math.PI * 2);
          context.shadowColor = 'rgba(40, 100, 232, .8)';
          context.shadowBlur = 9;
          context.fillStyle = 'rgba(40, 100, 232, .82)';
          context.fill();
          context.shadowBlur = 0;

          for (let j = i + 1; j < particles.length; j++) {
            const other = particles[j];
            const dx = particle.x - other.x;
            const dy = particle.y - other.y;
            const distance = Math.sqrt(dx * dx + dy * dy);
            if (distance < 145) {
              context.beginPath();
              context.moveTo(particle.x, particle.y);
              context.lineTo(other.x, other.y);
              context.strokeStyle = `rgba(40, 100, 232, ${.38 * (1 - distance / 145)})`;
              context.lineWidth = .9;
              context.stroke();
            }
          }

          const dxMouse = particle.x - mouse.x;
          const dyMouse = particle.y - mouse.y;
          if (Math.sqrt(dxMouse * dxMouse + dyMouse * dyMouse) < 150) {
            context.beginPath();
            context.moveTo(particle.x, particle.y);
            context.lineTo(mouse.x, mouse.y);
            context.strokeStyle = 'rgba(21, 155, 114, .18)';
            context.stroke();
          }
        }

        if (!reduceMotion) requestAnimationFrame(draw);
      }

      window.addEventListener('resize', resize);
      window.addEventListener('mousemove', event => {
        mouse.x = event.clientX;
        mouse.y = event.clientY;
      });
      window.addEventListener('mouseleave', () => {
        mouse.x = -1000;
        mouse.y = -1000;
      });

      resize();
      draw();
    })();
  </script>
  <script src="assets/js/app.js"></script>
</body>
</html>

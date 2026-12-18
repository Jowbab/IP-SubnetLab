<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Practice IPv4 subnet calculations with a random challenge.">
  <title>Subnetting Challenge</title>
  <link rel="icon" type="image/jpeg" href="assets/images/subnetlab-icon.jpg">
  <link rel="stylesheet" href="assets/css/style.css?v=20261217">
</head>
<body>
  <header class="topbar">
    <a class="brand" href="index.php"><img class="brand-mark" src="assets/images/subnetlab-icon.jpg" alt="" aria-hidden="true"><span>Subnet<span class="brand-light">Lab</span></span></a>
    <nav class="topbar-nav" aria-label="Primary navigation">
      <a href="index.php">Calculator</a>
      <a class="active" href="challenge.php">Challenge</a>
      <a href="history.php">History</a>
    </nav>
  </header>

  <main class="container review-page">
    <section class="review-hero">
      <div class="review-hero-text">
        <p class="eyebrow">SUBNETTING CHALLENGE</p>
        <h1>Test your skills</h1>
        <p class="subtitle">Solve a random IPv4 subnet problem and check every network result.</p>
      </div>
    </section>

    <section class="panel challenge-panel" id="challengePanel">
      <div class="panel-heading challenge-heading">
        <div><p class="eyebrow">RANDOM PROBLEM</p><h2>Subnet calculation</h2></div>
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

    <footer><span>SubnetLab © 2026. All Rights Reserved.</span><span>Made By DAWG</span></footer>
  </main>
  <script src="assets/js/challenge.js?v=20261217"></script>
</body>
</html>

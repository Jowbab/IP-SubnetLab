<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Review an IPv4 subnet calculation with a detailed step-by-step explanation.">
  <title>Subnet Calculation Review</title>
  <link rel="icon" type="image/jpeg" href="assets/images/subnetlab-icon.jpg">
  <link rel="stylesheet" href="assets/css/style.css?v=20261217">
</head>
<body>
  <header class="topbar">
    <a class="brand" href="index.php"><img class="brand-mark" src="assets/images/subnetlab-icon.jpg" alt="" aria-hidden="true"><span>Subnet<span class="brand-light">Lab</span></span></a>
    <nav class="topbar-nav" aria-label="Primary navigation">
      <a href="index.php">Calculator</a>
      <a href="challenge.php">Challenge</a>
      <a href="history.php">History</a>
    </nav>
  </header>

  <main class="container review-page">
    <section class="review-hero">
      <div class="review-hero-text">
        <p class="eyebrow">LEARN FROM YOUR CALCULATION</p>
        <h1>Subnet calculation review</h1>
        <p class="subtitle">Follow the steps to see how this IPv4 address, subnet mask, and CIDR prefix produce the network results.</p>
      </div>
      <a class="review-back-link" href="index.php">← Back to calculator and history</a>
    </section>

    <p class="review-status" id="reviewStatus" role="status" aria-live="polite">Loading saved calculation…</p>

    <div id="reviewContent" hidden>
      <section class="panel review-summary">
        <div class="panel-heading">
          <div>
            <p class="eyebrow">SAVED CALCULATION</p>
            <h2 id="reviewTitle">IPv4 subnet</h2>
            <p class="section-description" id="reviewSavedAt"></p>
          </div>
          <span class="result-tag" id="reviewPrefix"></span>
        </div>
        <div class="network-highlight">
          <span>NETWORK ADDRESS</span>
          <strong id="reviewNetwork">—</strong>
          <small id="reviewNetworkCidr">—</small>
        </div>
        <div class="stats-grid">
          <div class="stat-card"><span>Entered IP address</span><strong id="reviewIp">—</strong></div>
          <div class="stat-card"><span>Address class</span><strong id="reviewClass">—</strong></div>
          <div class="stat-card"><span>Subnet mask</span><strong id="reviewSubnetMask">—</strong></div>
          <div class="stat-card"><span>Block size</span><strong id="reviewBlockSize">—</strong></div>
          <div class="stat-card"><span>Last address in block</span><strong id="reviewLastAddress">—</strong></div>
          <div class="stat-card"><span>Total addresses</span><strong id="reviewTotalAddresses">—</strong></div>
          <div class="stat-card"><span>Usable hosts</span><strong id="reviewUsableHosts">—</strong></div>
          <div class="stat-card"><span>Usable host range</span><strong id="reviewHostRange">—</strong></div>
        </div>
        <p class="special-note" id="reviewSpecialNote" hidden></p>
      </section>

      <section class="panel review-lesson">
        <div class="panel-heading">
          <div><p class="eyebrow">THE CALCULATION, EXPLAINED</p><h2>How these results were solved</h2></div>
        </div>
        <ol class="review-steps">
          <li>
            <h3>Identify the address</h3>
            <p id="reviewClassExplanation"></p>
          </li>
          <li>
            <h3>Read the CIDR prefix</h3>
            <p id="reviewPrefixExplanation"></p>
          </li>
          <li>
            <h3>Build the subnet mask</h3>
            <p id="reviewMaskExplanation"></p>
          </li>
          <li>
            <h3>Find the network address</h3>
            <p id="reviewNetworkExplanation"></p>
            <div class="binary-card">
              <div class="binary-title"><strong>Bitwise AND: IP address and subnet mask</strong></div>
              <div class="binary-line"><span>IP address</span><code id="reviewBinaryIp">—</code></div>
              <div class="binary-line"><span>Subnet mask</span><code id="reviewBinaryMask">—</code></div>
              <div class="binary-line"><span>Network</span><code id="reviewBinaryNetwork">—</code></div>
            </div>
          </li>
          <li>
            <h3>Understand the block size</h3>
            <p id="reviewBlockExplanation"></p>
          </li>
          <li>
            <h3>Determine the last address and usable hosts</h3>
            <p id="reviewHostExplanation"></p>
          </li>
        </ol>
        <div class="review-learning-note">
          <strong>Key idea:</strong> CIDR determines the network boundary. Address classes are historical context; modern IPv4 networks use the prefix length, not the class, to define subnet size.
        </div>
      </section>
    </div>

    <footer><span>SubnetLab © 2026. All Rights Reserved.</span><span>Made By DAWG</span></footer>
  </main>
  <script src="assets/js/review.js?v=20261217"></script>
</body>
</html>

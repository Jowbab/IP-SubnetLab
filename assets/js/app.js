const form = document.getElementById('calculatorForm');
const errorMessage = document.getElementById('errorMessage');
const cidrSelect = document.getElementById('cidr');
const ipAddressInput = document.getElementById('ipAddress');
const ipClassInfo = document.getElementById('ipClassInfo');
const resultsContent = document.getElementById('resultsContent');
const emptyState = document.getElementById('emptyState');
const reviewLatest = document.getElementById('reviewLatest');
let latestResult = null;

function identifyIpv4Class(value) {
  const octets = value.trim().split('.');
  if (octets.length !== 4 || octets.some(octet => !/^\d+$/.test(octet) || Number(octet) > 255)) {
    return null;
  }

  const firstOctet = Number(octets[0]);
  if (firstOctet >= 1 && firstOctet <= 126) return { label: 'Class A (first octet 1–126)', name: 'Class A', minimumPrefix: 8 };
  if (firstOctet >= 128 && firstOctet <= 191) return { label: 'Class B (first octet 128–191)', name: 'Class B', minimumPrefix: 16 };
  if (firstOctet >= 192 && firstOctet <= 223) return { label: 'Class C (first octet 192–223)', name: 'Class C', minimumPrefix: 24 };
  if (firstOctet === 0 || firstOctet === 127) return { label: 'Reserved/loopback range (not Class A, B, or C)', minimumPrefix: null };
  if (firstOctet >= 224 && firstOctet <= 239) return { label: 'Class D (multicast)', minimumPrefix: null };
  return { label: 'Class E (reserved/experimental)', minimumPrefix: null };
}

function classPrefixError(ip, cidr) {
  const addressClass = identifyIpv4Class(ip);
  if (!addressClass || addressClass.minimumPrefix === null || cidr >= addressClass.minimumPrefix) return '';
  return `Invalid CIDR prefix for ${addressClass.name} addresses. Use /${addressClass.minimumPrefix} or longer.`;
}

ipAddressInput.addEventListener('input', () => {
  const addressClass = identifyIpv4Class(ipAddressInput.value);
  ipClassInfo.textContent = addressClass ? addressClass.label : 'Enter a valid IPv4 address to identify its class.';
  ipClassInfo.classList.toggle('is-identified', addressClass !== null);
  errorMessage.textContent = classPrefixError(ipAddressInput.value.trim(), Number(cidrSelect.value));
});

cidrSelect.addEventListener('change', () => {
  errorMessage.textContent = classPrefixError(ipAddressInput.value.trim(), Number(cidrSelect.value));
});

function setText(id, value) {
  document.getElementById(id).textContent = value ?? '—';
}

function renderResult(data) {
  latestResult = data;
  emptyState.hidden = true;
  resultsContent.hidden = false;
  setText('resultPrefix', `/${data.cidr}`);
  setText('resultIp', data.ip);
  setText('networkAddress', data.network);
  setText('networkCidr', data.networkCidr);
  setText('subnetMask', data.subnetMask);
  setText('blockSize', data.blockSize);
  setText('broadcastAddress', data.broadcast);
  setText('totalAddresses', data.totalAddresses);
  setText('usableHosts', data.usableHosts);
  setText('hostRange', data.hostRange);
  setText('binaryIp', data.binaryIp);
  setText('binaryMask', data.binaryMask);
  if (data.note) {
    const note = document.getElementById('specialNote') || document.createElement('p');
    note.id = 'specialNote';
    note.className = 'special-note';
    note.textContent = data.note;
    document.querySelector('.binary-card').appendChild(note);
  } else {
    document.getElementById('specialNote')?.remove();
  }
}

function reviewUrl(item) {
  return `review.php?ip=${encodeURIComponent(item.ip)}&cidr=${encodeURIComponent(item.cidr)}&createdAt=${encodeURIComponent(item.createdAt)}`;
}

async function loadHistory() {
  const body = document.getElementById('historyBody');
  reviewLatest.hidden = true;
  try {
    const response = await fetch('api/history.php');
    const data = await response.json();
    if (!response.ok || !data.success) throw new Error(data.message || 'Unable to load history.');
    if (!data.history.length) {
      body.innerHTML = '<tr><td colspan="4" class="table-empty">No calculations saved yet.</td></tr>';
      return;
    }
    reviewLatest.href = reviewUrl(data.history[0]);
    reviewLatest.hidden = false;
    body.replaceChildren();
    data.history.forEach(item => {
      const row = document.createElement('tr');
      const addressCell = document.createElement('td');
      const reviewLink = document.createElement('a');
      reviewLink.className = 'review-link';
      reviewLink.href = reviewUrl(item);
      reviewLink.textContent = `${item.ip}/${item.cidr}`;
      reviewLink.setAttribute('aria-label', `Review calculation for ${item.ip}/${item.cidr}`);
      addressCell.appendChild(reviewLink);
      row.appendChild(addressCell);
      [ item.network, item.subnetMask, item.createdAt ].forEach(value => {
        const cell = document.createElement('td');
        cell.textContent = value;
        row.appendChild(cell);
      });
      body.appendChild(row);
    });
  } catch (error) {
    body.innerHTML = '<tr><td colspan="4" class="table-empty">Could not load history. Make sure PHP is running.</td></tr>';
  }
}

form.addEventListener('submit', async event => {
  event.preventDefault();
  errorMessage.textContent = '';
  const ip = document.getElementById('ipAddress').value.trim();
  const cidr = Number(cidrSelect.value);
  const validationError = classPrefixError(ip, cidr);
  if (validationError) {
    errorMessage.textContent = validationError;
    return;
  }
  const button = form.querySelector('button[type="submit"]');
  button.disabled = true;
  button.querySelector('span:first-child').textContent = 'Calculating…';
  try {
    const response = await fetch('api/calculate.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ ip, cidr })
    });
    const data = await response.json();
    if (!response.ok || !data.success) throw new Error(data.message || 'Calculation failed.');
    renderResult(data);

    const saveResponse = await fetch('api/history.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(data)
    });
    const saved = await saveResponse.json();
    if (!saveResponse.ok || !saved.success) throw new Error(saved.message || 'Calculated, but history could not be saved.');
    await loadHistory();
  } catch (error) {
    errorMessage.textContent = error.message;
  } finally {
    button.disabled = false;
    button.querySelector('span:first-child').textContent = 'Calculate subnet';
  }
});

document.getElementById('copyResults').addEventListener('click', async () => {
  if (!latestResult) return;
  const text = formatResult(latestResult);
  try {
    await navigator.clipboard.writeText(text);
    showTemporaryButtonText('copyResults', 'Copied!');
  } catch {
    errorMessage.textContent = 'Clipboard access was blocked by the browser.';
  }
});

document.getElementById('downloadResults').addEventListener('click', () => {
  if (!latestResult) return;
  const blob = new Blob([formatResult(latestResult)], { type: 'text/plain;charset=utf-8' });
  const url = URL.createObjectURL(blob);
  const link = document.createElement('a');
  link.href = url;
  link.download = `subnet-${latestResult.ip}-${latestResult.cidr}.txt`;
  link.click();
  URL.revokeObjectURL(url);
});

function formatResult(data) {
  return [
    'IP ADDRESS & SUBNETTING CALCULATOR',
    `IP address: ${data.ip}`,
    `CIDR prefix: /${data.cidr}`,
    `Network address: ${data.network}`,
    `Subnet mask: ${data.subnetMask}`,
    `Block size: ${data.blockSize}`,
    `Broadcast address: ${data.broadcast}`,
    `Total addresses: ${data.totalAddresses}`,
    `Usable hosts: ${data.usableHosts}`,
    `Host range: ${data.hostRange}`,
    `Binary IP: ${data.binaryIp}`,
    `Binary mask: ${data.binaryMask}`,
    data.note ? `Note: ${data.note}` : ''
  ].filter(Boolean).join('\n');
}

function showTemporaryButtonText(id, text) {
  const button = document.getElementById(id);
  const original = button.textContent;
  button.textContent = text;
  setTimeout(() => button.textContent = original, 1400);
}

document.getElementById('clearHistory').addEventListener('click', async () => {
  if (!confirm('Clear all saved calculation history?')) return;
  try {
    const response = await fetch('api/history.php', { method: 'DELETE' });
    const data = await response.json();
    if (!response.ok || !data.success) throw new Error(data.message || 'Could not clear history.');
    await loadHistory();
  } catch (error) {
    errorMessage.textContent = error.message;
  }
});

loadHistory();

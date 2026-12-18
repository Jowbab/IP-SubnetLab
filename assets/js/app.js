const form = document.getElementById('calculatorForm');
const errorMessage = document.getElementById('errorMessage');
const cidrSelect = document.getElementById('cidr');
const ipAddressInput = document.getElementById('ipAddress');
const ipClassInfo = document.getElementById('ipClassInfo');
const resultsContent = document.getElementById('resultsContent');
const emptyState = document.getElementById('emptyState');
let latestResult = null;

function identifyIpv4Class(value) {
  const octets = value.trim().split('.');
  if (octets.length !== 4 || octets.some(octet => !/^\d+$/.test(octet) || Number(octet) > 255)) {
    return null;
  }

  const firstOctet = Number(octets[0]);
  if (firstOctet >= 1 && firstOctet <= 126) return { label: 'Class A (first octet 1–126)' };
  if (firstOctet >= 128 && firstOctet <= 191) return { label: 'Class B (first octet 128–191)' };
  if (firstOctet >= 192 && firstOctet <= 223) return { label: 'Class C (first octet 192–223)' };
  if (firstOctet === 0 || firstOctet === 127) return { label: 'Reserved/loopback range (not Class A, B, or C)' };
  if (firstOctet >= 224 && firstOctet <= 239) return { label: 'Class D (multicast)' };
  return { label: 'Class E (reserved/experimental)' };
}

ipAddressInput.addEventListener('input', () => {
  const addressClass = identifyIpv4Class(ipAddressInput.value);
  ipClassInfo.textContent = addressClass ? addressClass.label : 'Enter a valid IPv4 address to identify its class.';
  ipClassInfo.classList.toggle('is-identified', addressClass !== null);
});

function setText(id, value) {
  document.getElementById(id).textContent = value ?? '—';
}

function renderResult(data) {
  latestResult = data;
  if (emptyState) emptyState.hidden = true;
  if (resultsContent) resultsContent.hidden = false;
  Object.entries({
    resultPrefix: `/${data.cidr}`,
    resultIp: data.ip,
    networkAddress: data.network,
    networkCidr: data.networkCidr,
    subnetMask: data.subnetMask,
    blockSize: data.blockSize,
    broadcastAddress: data.broadcast,
    totalAddresses: data.totalAddresses,
    usableHosts: data.usableHosts,
    hostRange: data.hostRange,
    binaryIp: data.binaryIp,
    binaryMask: data.binaryMask
  }).forEach(([id, value]) => setText(id, value));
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

form.addEventListener('submit', async event => {
  event.preventDefault();
  errorMessage.textContent = '';
  const ip = ipAddressInput.value.trim();
  const cidr = Number(cidrSelect.value);
  const button = form.querySelector('button[type="submit"]');
  button.disabled = true;
  button.querySelector('span:first-child').textContent = 'Calculating…';
  try {
    const response = await fetch('backend/calculate.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ ip, cidr })
    });
    const data = await response.json();
    if (!response.ok || !data.success) throw new Error(data.message || 'Calculation failed.');
    renderResult(data);

    const saveResponse = await fetch('backend/history.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(data)
    });
    const saved = await saveResponse.json();
    if (!saveResponse.ok || !saved.success) throw new Error(saved.message || 'Calculated, but history could not be saved.');
  } catch (error) {
    errorMessage.textContent = error.message;
  } finally {
    button.disabled = false;
    button.querySelector('span:first-child').textContent = 'Calculate subnet';
  }
});

document.getElementById('copyResults').addEventListener('click', async () => {
  if (!latestResult) return;
  const text = formatCsvResult(latestResult);
  try {
    await saveCsvCopy(latestResult);
    await navigator.clipboard.writeText(text);
    showTemporaryButtonText('copyResults', 'Copied!');
  } catch {
    errorMessage.textContent = 'Could not save or copy the CSV results.';
  }
});

document.getElementById('downloadResults').addEventListener('click', async () => {
  if (!latestResult) return;
  try {
    await saveCsvCopy(latestResult);
  } catch {
    errorMessage.textContent = 'The CSV was downloaded, but could not be saved in the data folder.';
  }

  const blob = new Blob(['\ufeff' + formatCsvResult(latestResult)], { type: 'text/csv;charset=utf-8' });
  const url = URL.createObjectURL(blob);
  const link = document.createElement('a');
  link.href = url;
  link.download = `subnet-${latestResult.ip}-${latestResult.cidr}.csv`;
  link.click();
  URL.revokeObjectURL(url);
});

async function saveCsvCopy(data) {
  const response = await fetch('backend/export_csv.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(data)
  });
  const saved = await response.json();
  if (!response.ok || !saved.success) {
    throw new Error(saved.message || 'Could not save the CSV copy.');
  }
  return saved;
}

function formatCsvResult(data) {
  const rows = [
    ['Field', 'Value'],
    ['IP address', data.ip],
    ['CIDR prefix', `/${data.cidr}`],
    ['Network address', data.network],
    ['Network CIDR', data.networkCidr],
    ['Subnet mask', data.subnetMask],
    ['Block size', data.blockSize],
    ['Broadcast address', data.broadcast],
    ['Total addresses', data.totalAddresses],
    ['Usable hosts', data.usableHosts],
    ['Host range', data.hostRange],
    ['Binary IP', data.binaryIp],
    ['Binary mask', data.binaryMask]
  ];

  if (data.note) rows.push(['Note', data.note]);

  return rows.map(row => row.map(value => {
    const text = String(value ?? '');
    return /[",\r\n]/.test(text) ? `"${text.replace(/"/g, '""')}"` : text;
  }).join(',')).join('\r\n');
}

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


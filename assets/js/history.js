const body = document.getElementById('historyBody');
const clearButton = document.getElementById('clearHistory');
const reviewLatest = document.getElementById('reviewLatest');

function reviewUrl(item) {
  return `review.php?ip=${encodeURIComponent(item.ip)}&cidr=${encodeURIComponent(item.cidr)}&createdAt=${encodeURIComponent(item.createdAt)}`;
}

async function loadHistory() {
  if (reviewLatest) reviewLatest.hidden = true;
  try {
    const response = await fetch('backend/history.php');
    const data = await response.json();
    if (!response.ok || !data.success) {
      throw new Error(data.message || 'Unable to load history.');
    }
    if (!data.history.length) {
      body.innerHTML = '<tr><td colspan="4" class="table-empty">No calculations saved yet.</td></tr>';
      return;
    }

    if (reviewLatest) {
      reviewLatest.href = reviewUrl(data.history[0]);
      reviewLatest.hidden = false;
    }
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

      [item.network, item.subnetMask, item.createdAt].forEach(value => {
        const cell = document.createElement('td');
        cell.textContent = value;
        row.appendChild(cell);
      });
      body.appendChild(row);
    });
  } catch (error) {
    body.innerHTML = `<tr><td colspan="4" class="table-empty">${error.message}</td></tr>`;
  }
}

clearButton?.addEventListener('click', async () => {
  if (!confirm('Clear all saved calculation history?')) return;
  try {
    const response = await fetch('backend/history.php', { method: 'DELETE' });
    const data = await response.json();
    if (!response.ok || !data.success) {
      throw new Error(data.message || 'Could not clear history.');
    }
    await loadHistory();
  } catch (error) {
    body.innerHTML = `<tr><td colspan="4" class="table-empty">${error.message}</td></tr>`;
  }
});

loadHistory();

const reviewStatus = document.getElementById('reviewStatus');
const reviewContent = document.getElementById('reviewContent');

function setReviewText(id, value) {
  document.getElementById(id).textContent = value;
}

function describeAddressClass(ip) {
  const firstOctet = Number(ip.split('.')[0]);
  if (firstOctet >= 1 && firstOctet <= 126) return 'Class A (1–126)';
  if (firstOctet >= 128 && firstOctet <= 191) return 'Class B (128–191)';
  if (firstOctet >= 192 && firstOctet <= 223) return 'Class C (192–223)';
  if (firstOctet === 0) return 'Reserved (0.x.x.x)';
  if (firstOctet === 127) return 'Loopback (127.x.x.x)';
  if (firstOctet >= 224 && firstOctet <= 239) return 'Class D (multicast)';
  return 'Class E (reserved/experimental)';
}

function renderReview(data, createdAt) {
  const hostBits = 32 - data.cidr;
  const hostBitLabel = `${hostBits} host bit${hostBits === 1 ? '' : 's'}`;
  const ipOctets = data.ip.split('.').map(Number);
  const maskOctets = data.subnetMask.split('.').map(Number);
  const networkBinary = ipOctets
    .map((octet, index) => (octet & maskOctets[index]).toString(2).padStart(8, '0'))
    .join('.');

  setReviewText('reviewTitle', `${data.ip}/${data.cidr}`);
  setReviewText('reviewSavedAt', createdAt ? `Saved on ${createdAt}` : 'Calculation details');
  setReviewText('reviewPrefix', `/${data.cidr}`);
  setReviewText('reviewNetwork', data.network);
  setReviewText('reviewNetworkCidr', data.networkCidr);
  setReviewText('reviewIp', data.ip);
  setReviewText('reviewClass', describeAddressClass(data.ip));
  setReviewText('reviewSubnetMask', data.subnetMask);
  setReviewText('reviewBlockSize', data.blockSize);
  setReviewText('reviewLastAddress', data.broadcast);
  setReviewText('reviewTotalAddresses', data.totalAddresses);
  setReviewText('reviewUsableHosts', data.usableHosts);
  setReviewText('reviewHostRange', data.hostRange);

  setReviewText('reviewClassExplanation', `${data.ip} begins with ${ipOctets[0]}. Its historical address class is ${describeAddressClass(data.ip)}. Class labels describe old address ranges; the /${data.cidr} prefix is what defines this subnet's actual size.`);
  setReviewText('reviewPrefixExplanation', `The /${data.cidr} prefix assigns ${data.cidr} of the 32 IPv4 bits to the network. The remaining ${hostBitLabel} provide 2^${hostBits} = ${data.totalAddresses} total address${data.totalAddresses === '1' ? '' : 'es'} in the block.`);
  setReviewText('reviewMaskExplanation', `The /${data.cidr} mask encodes ${data.cidr} network bits and ${hostBits} host bits: its binary form has ${data.cidr} ones followed by ${hostBits} zeros. In dotted-decimal form that is ${data.subnetMask}; a 1 keeps the corresponding IP bit as part of the network, while a 0 leaves it as a host bit.`);
  setReviewText('reviewNetworkExplanation', `The network address is found by a bitwise AND: each IP bit is ANDed with the matching mask bit. This clears all host bits and produces ${data.network}.`);
  setReviewText('reviewBinaryIp', data.binaryIp);
  setReviewText('reviewBinaryMask', data.binaryMask);
  setReviewText('reviewBinaryNetwork', networkBinary);

  const partialOctetIndex = maskOctets.findIndex(octet => octet > 0 && octet < 255);
  if (partialOctetIndex === -1) {
    if (data.cidr === 32) {
      setReviewText('reviewBlockExplanation', 'A /32 uses all 32 bits for the network and identifies exactly one address. Its block size is 1 address.');
    } else if (data.cidr === 0) {
      setReviewText('reviewBlockExplanation', `A /0 has no network bits and covers the entire IPv4 address space in one block of ${data.totalAddresses} addresses. The displayed block-size value (256) is the octet increment from 256 − 0; it is not the total size of this /0 block.`);
    } else {
      const lastNetworkOctet = data.cidr / 8;
      setReviewText('reviewBlockExplanation', `This prefix ends on an octet boundary. The first host octet has a mask value of 0, so 256 − 0 = ${data.blockSize}, a full-octet block size. Adjacent subnet boundaries advance the last network octet (octet ${lastNetworkOctet}) by 1, while the host octets reset to 0.`);
    }
  } else {
    const maskOctet = maskOctets[partialOctetIndex];
    setReviewText('reviewBlockExplanation', `The first subnet-mask octet between 1 and 254 is octet ${partialOctetIndex + 1} (${maskOctet}). The subnet increment, or block size, is 256 − ${maskOctet} = ${data.blockSize}. Adjacent subnet boundaries advance by ${data.blockSize} in that octet.`);
  }

  if (data.cidr === 31) {
    setReviewText('reviewHostExplanation', `This /31 contains two addresses. For point-to-point links, both endpoints are usable under RFC 3021, so there is no separate traditional broadcast address. The last address shown is ${data.broadcast}; the usable range is ${data.hostRange}.`);
  } else if (data.cidr === 32) {
    setReviewText('reviewHostExplanation', `A /32 contains one individual address: ${data.ip}. It has no separate host range or broadcast address. The API's last-address value matches the single address, and it is usable as that endpoint.`);
  } else if (data.cidr === 0) {
    setReviewText('reviewHostExplanation', `The theoretical /0 range contains ${data.totalAddresses} addresses. Subnet arithmetic subtracts the all-zero network address and all-one broadcast address, leaving ${data.usableHosts}; however, this is not a practical assignment range because many IPv4 addresses are reserved or special-use.`);
  } else {
    const hostOffset = ((2 ** hostBits) - 1).toLocaleString('en-US');
    setReviewText('reviewHostExplanation', `The last address is found by setting every host bit to 1: the network address plus ${hostOffset} gives ${data.broadcast}. For prefixes through /30, the network and broadcast addresses are reserved, so ${data.totalAddresses} total addresses leave ${data.usableHosts} usable hosts (${data.totalAddresses} − 2), from ${data.hostRange}.`);
  }

  const note = document.getElementById('reviewSpecialNote');
  if (data.note) {
    note.textContent = data.note;
    note.hidden = false;
  }

  reviewStatus.hidden = true;
  reviewContent.hidden = false;
}

async function loadReview() {
  const params = new URLSearchParams(window.location.search);
  const ip = params.get('ip');
  const cidrValue = params.get('cidr');
  const createdAt = params.get('createdAt');

  if (!ip || !/^\d{1,2}$/.test(cidrValue || '') || Number(cidrValue) > 32) {
    throw new Error('This review link is missing a valid IPv4 address or CIDR prefix. Return to history and open a saved calculation.');
  }

  const response = await fetch('api/calculate.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ ip, cidr: Number(cidrValue) })
  });
  const data = await response.json();
  if (!response.ok || !data.success) {
    throw new Error(data.message || 'Could not load this subnet review.');
  }

  renderReview(data, createdAt);
}

loadReview().catch(error => {
  reviewStatus.textContent = error.message;
  reviewStatus.classList.add('review-status-error');
});

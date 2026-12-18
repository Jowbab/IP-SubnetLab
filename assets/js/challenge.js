const form = document.getElementById('challengeForm');
const prompt = document.getElementById('challengePrompt');
const difficulty = document.getElementById('challengeDifficulty');
const feedback = document.getElementById('challengeFeedback');
const score = document.getElementById('challengeScore');
const streak = document.getElementById('challengeStreak');
const networkInput = document.getElementById('challengeNetwork');
const broadcastInput = document.getElementById('challengeBroadcast');
const hostsInput = document.getElementById('challengeHosts');
const maskInput = document.getElementById('challengeMask');

let answer = null;
let scoreValue = 0;
let streakValue = 0;

function normalizedNumber(value) {
  return value.trim().replace(/,/g, '');
}

async function generateChallenge() {
  answer = null;
  prompt.textContent = 'Generating problem…';
  difficulty.textContent = 'Random challenge';
  feedback.textContent = '';
  feedback.className = 'challenge-feedback';
  form.querySelectorAll('input').forEach(input => {
    input.value = '';
  });

  try {
    const response = await fetch(`backend/challenge.php?problem=${Date.now()}-${Math.random()}`, {
      headers: { Accept: 'application/json' },
      cache: 'no-store'
    });
    const contentType = response.headers.get('content-type') || '';
    if (!contentType.includes('application/json')) {
      throw new Error('Challenge service returned an invalid response.');
    }
    const data = await response.json();
    if (!response.ok || !data.success) {
      throw new Error(data.message || 'Could not generate a challenge.');
    }
    answer = data;
    prompt.textContent = `${data.ip}/${data.cidr}`;
    difficulty.textContent = `${data.difficulty} · /${data.cidr}`;
  } catch (error) {
    prompt.textContent = 'Could not generate problem';
    feedback.textContent = error.message;
  }
}

form.addEventListener('submit', event => {
  event.preventDefault();
  if (!answer) {
    feedback.textContent = 'Generate a problem before checking answers.';
    feedback.className = 'challenge-feedback incorrect';
    return;
  }

  const answers = {
    'Network ID': networkInput.value.trim(),
    'Broadcast address': broadcastInput.value.trim(),
    'Usable hosts': normalizedNumber(hostsInput.value),
    'Subnet mask': maskInput.value.trim()
  };
  const expected = {
    'Network ID': answer.network,
    'Broadcast address': answer.broadcast,
    'Usable hosts': normalizedNumber(answer.usableHosts),
    'Subnet mask': answer.subnetMask
  };
  const missed = Object.keys(expected).filter(label => answers[label] !== expected[label]);

  if (missed.length === 0) {
    scoreValue += 1;
    streakValue += 1;
    feedback.textContent = 'Correct! You solved every part of this subnet.';
    feedback.className = 'challenge-feedback correct';
  } else {
    streakValue = 0;
    const corrections = missed.map(label => `${label}: ${expected[label]}`).join(' · ');
    feedback.textContent = `Not quite. ${corrections}`;
    feedback.className = 'challenge-feedback incorrect';
  }
  score.textContent = String(scoreValue);
  streak.textContent = String(streakValue);
});

const nextButton = document.getElementById('challengeNext');
if (nextButton) nextButton.addEventListener('click', generateChallenge);
generateChallenge();

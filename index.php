<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Discord Relay Chat</title>
<style>
  body { font-family: Arial, sans-serif; max-width: 600px; margin: 30px auto; background:#2b2d31; color:#eee; }
  #log { border: 1px solid #444; height: 400px; overflow-y: auto; padding: 10px; background:#1e1f22; border-radius:6px; }
  .msg { margin-bottom: 8px; }
  .user { font-weight: bold; }
  .web { color: #7ea6ff; }
  .discord { color: #7cf29a; }
  form { display: flex; margin-top: 10px; gap: 6px; }
  input[type=text] { flex: 1; padding: 8px; border-radius: 4px; border: 1px solid #444; background:#1e1f22; color:#eee; }
  input[type=submit] { padding: 8px 16px; border-radius: 4px; border: none; background:#5865F2; color:#fff; cursor:pointer; }
</style>
</head>
<body>
<h2>Chat with our Discord server</h2>
<div id="log"></div>
<form id="nameForm">
  <input type="text" id="username" placeholder="Your name" maxlength="32">
</form>
<form id="chatForm">
  <input type="text" id="message" placeholder="Type a message..." maxlength="500" autocomplete="off">
  <input type="submit" value="Send">
</form>

<script>
let lastId = 0;
const log = document.getElementById('log');
let username = localStorage.getItem('chat_username') || '';
document.getElementById('username').value = username;

document.getElementById('username').addEventListener('change', e => {
  username = e.target.value.trim() || 'Guest';
  localStorage.setItem('chat_username', username);
});

function addMessage(m) {
  const div = document.createElement('div');
  div.className = 'msg';
  div.innerHTML = `<span class="user ${m.source}">${escapeHtml(m.username)}${m.source === 'discord' ? ' (Discord)' : ''}:</span> ${escapeHtml(m.message)}`;
  log.appendChild(div);
  log.scrollTop = log.scrollHeight;
}

function escapeHtml(s) {
  return s.replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
}

async function poll() {
  try {
    const res = await fetch(`api.php?action=fetch&after=${lastId}`);
    const msgs = await res.json();
    for (const m of msgs) {
      addMessage(m);
      lastId = m.id;
    }
  } catch (e) { console.error(e); }
  setTimeout(poll, 2000);
}
poll();

document.getElementById('chatForm').addEventListener('submit', async e => {
  e.preventDefault();
  const input = document.getElementById('message');
  const text = input.value.trim();
  if (!text) return;
  input.value = '';
  await fetch('api.php?action=send', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: `username=${encodeURIComponent(username || 'Guest')}&message=${encodeURIComponent(text)}`
  });
});
</script>
</body>
</html>

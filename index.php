<?php
require_once 'config.php';
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Planner — Login</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root {
  --bg: #fdf6f0;
  --card: #ffffff;
  --coral: #d9614c;
  --coral-dk: #b84c39;
  --coral-lt: #f2917e;
  --peach: #f7ddd4;
  --peach-lt: #fdf0eb;
  --text: #2d1a14;
  --muted: #a87060;
  --border: #edd9d0;
  --success: #4caf82;
  --error: #c0392b;
}
* { box-sizing: border-box; margin: 0; padding: 0; }
body {
  font-family: 'DM Sans', sans-serif;
  background: var(--bg);
  min-height: 100vh;
  display: flex;
  align-items: stretch;
}
#loadingScreen {
  position: fixed; inset: 0;
  background: var(--coral);
  z-index: 9999;
  display: flex; flex-direction: column;
  align-items: center; justify-content: center;
  gap: 20px;
  opacity: 0; pointer-events: none;
  transition: opacity 0.3s ease;
}
#loadingScreen.visible { opacity: 1; pointer-events: all; }
.load-logo {
  font-family: 'DM Serif Display', serif;
  font-size: 48px; color: #fff;
  animation: pulse 1.4s ease-in-out infinite;
}
@keyframes pulse {
  0%,100% { opacity:1; transform:scale(1); }
  50% { opacity:.7; transform:scale(.97); }
}
.load-dots { display:flex; gap:8px; }
.load-dots span {
  width:8px; height:8px; border-radius:50%;
  background:rgba(255,255,255,.6);
  animation: bounce 1.2s ease-in-out infinite;
}
.load-dots span:nth-child(2) { animation-delay:.2s; }
.load-dots span:nth-child(3) { animation-delay:.4s; }
@keyframes bounce {
  0%,80%,100% { transform:scale(1); opacity:.5; }
  40% { transform:scale(1.4); opacity:1; }
}
.load-msg { font-size:14px; color:rgba(255,255,255,.75); font-weight:500; }
.wrap { display:grid; grid-template-columns:1fr 1fr; width:100%; min-height:100vh; }
.panel-left {
  background: var(--coral);
  position: relative;
  display: flex; flex-direction: column;
  align-items: flex-start; justify-content: flex-end;
  padding: 56px 52px; overflow: hidden;
}
.panel-left::before {
  content:''; position:absolute;
  width:420px; height:420px; border-radius:50%;
  background:rgba(255,255,255,.07);
  top:-140px; right:-120px;
}
.panel-left::after {
  content:''; position:absolute;
  width:260px; height:260px; border-radius:50%;
  background:rgba(255,255,255,.05);
  bottom:60px; right:-80px;
}
.pl-tag {
  position:absolute; top:48px; left:52px;
  font-size:11px; font-weight:600;
  letter-spacing:.14em; text-transform:uppercase;
  color:rgba(255,255,255,.6);
  border:1px solid rgba(255,255,255,.25);
  border-radius:20px; padding:5px 14px;
}
.pl-title {
  font-family:'DM Serif Display',serif;
  font-size:58px; line-height:1.05; color:#fff;
  margin-bottom:18px; position:relative; z-index:1;
}
.pl-title em { font-style:italic; color:var(--peach); }
.pl-desc {
  font-size:14px; color:rgba(255,255,255,.72);
  line-height:1.7; max-width:310px;
  position:relative; z-index:1; margin-bottom:40px;
}
.pl-features { display:flex; flex-direction:column; gap:10px; position:relative; z-index:1; }
.pl-feat { display:flex; align-items:center; gap:10px; font-size:13px; color:rgba(255,255,255,.8); font-weight:500; }
.pl-feat-dot { width:6px; height:6px; border-radius:50%; background:var(--peach); flex-shrink:0; }
.panel-right {
  background: var(--card);
  display: flex; align-items: center; justify-content: center;
  padding: 60px 52px;
}
.form-box { width:100%; max-width:360px; }
.tabs {
  display:flex; background:var(--peach-lt);
  border-radius:14px; padding:4px; margin-bottom:36px; gap:4px;
}
.tab-btn {
  flex:1; padding:10px; border:none; border-radius:10px;
  background:transparent; font-family:'DM Sans',sans-serif;
  font-size:13px; font-weight:600; color:var(--muted); cursor:pointer;
  transition:all .2s;
}
.tab-btn.active {
  background:var(--coral); color:#fff;
  box-shadow:0 2px 8px rgba(217,97,76,.35);
}
.form-section { display:none; }
.form-section.active { display:block; }
.form-title { font-family:'DM Serif Display',serif; font-size:30px; color:var(--text); margin-bottom:4px; }
.form-sub { font-size:13px; color:var(--muted); margin-bottom:28px; line-height:1.5; }
.field { margin-bottom:14px; }
.field label {
  display:block; font-size:11px; font-weight:600;
  letter-spacing:.08em; text-transform:uppercase;
  color:var(--muted); margin-bottom:6px;
}
.field input {
  width:100%; padding:12px 16px;
  border:1.5px solid var(--border); border-radius:12px;
  font-family:'DM Sans',sans-serif; font-size:14px;
  color:var(--text); background:var(--peach-lt); outline:none;
  transition:border-color .2s, background .2s, box-shadow .2s;
}
.field input:focus {
  border-color:var(--coral-lt); background:#fff;
  box-shadow:0 0 0 3px rgba(217,97,76,.1);
}
.submit-btn {
  width:100%; padding:14px; background:var(--coral);
  color:#fff; border:none; border-radius:12px;
  font-family:'DM Sans',sans-serif; font-size:15px; font-weight:600;
  cursor:pointer; margin-top:6px;
  transition:background .2s, transform .1s, opacity .2s;
}
.submit-btn:hover:not(:disabled) { background:var(--coral-dk); transform:translateY(-1px); }
.submit-btn:disabled { opacity:.65; cursor:not-allowed; }
.msg {
  font-size:12.5px; margin-top:10px; text-align:center;
  min-height:18px; line-height:1.5; border-radius:8px; padding:0;
}
.msg.error { color:var(--error); background:#fdf0ee; padding:8px 12px; }
.msg.success { color:var(--success); background:#edf8f2; padding:8px 12px; }
@media (max-width:780px) {
  .wrap { grid-template-columns:1fr; }
  .panel-left { display:none; }
  .panel-right { padding:40px 28px; }
}
</style>
</head>
<body>

<div id="loadingScreen">
  <div class="load-logo">My Planner</div>
  <div class="load-dots"><span></span><span></span><span></span></div>
  <div class="load-msg" id="loadMsg">Setting up your space…</div>
</div>

<div class="wrap">
  <div class="panel-left">
    <div class="pl-tag">Personal Planner</div>
    <h1 class="pl-title">Plan your<br><em>best</em><br>days.</h1>
    <p class="pl-desc">A calm, focused space to set daily challenges, track long-term goals, and reflect through notes — all in one place.</p>
    <div class="pl-features">
      <div class="pl-feat"><span class="pl-feat-dot"></span>Weekly challenge tracker</div>
      <div class="pl-feat"><span class="pl-feat-dot"></span>Long-term goal progress</div>
      <div class="pl-feat"><span class="pl-feat-dot"></span>Daily notes & reflections</div>
      <div class="pl-feat"><span class="pl-feat-dot"></span>Visual completion stats</div>
    </div>
  </div>

  <div class="panel-right">
    <div class="form-box">
      <div class="tabs">
        <button class="tab-btn active" id="tabLogin" onclick="switchTab('login')">Log in</button>
        <button class="tab-btn" id="tabSignup" onclick="switchTab('signup')">Sign up</button>
      </div>

      <div class="form-section active" id="loginForm">
        <div class="form-title">Welcome back</div>
        <div class="form-sub">Log in to continue your journey.</div>
        <div class="field"><label>Email</label><input type="email" id="loginEmail" placeholder="your@email.com" autocomplete="email"></div>
        <div class="field"><label>Password</label><input type="password" id="loginPass" placeholder="••••••••" autocomplete="current-password"></div>
        <button class="submit-btn" id="loginBtn" onclick="doLogin()">Log in</button>
        <div class="msg" id="loginMsg"></div>
      </div>

      <div class="form-section" id="signupForm">
        <div class="form-title">Create account</div>
        <div class="form-sub">Start planning your best days today.</div>
        <div class="field"><label>Your name</label><input type="text" id="signupName" placeholder="e.g. Sarah" autocomplete="name"></div>
        <div class="field"><label>Email</label><input type="email" id="signupEmail" placeholder="your@email.com" autocomplete="email"></div>
        <div class="field"><label>Password</label><input type="password" id="signupPass" placeholder="At least 6 characters" autocomplete="new-password"></div>
        <button class="submit-btn" id="signupBtn" onclick="doSignup()">Create account</button>
        <div class="msg" id="signupMsg"></div>
      </div>
    </div>
  </div>
</div>

<script>
function switchTab(tab) {
  ['login','signup'].forEach(t => {
    document.getElementById('tab' + t.charAt(0).toUpperCase() + t.slice(1)).classList.toggle('active', t === tab);
    document.getElementById(t + 'Form').classList.toggle('active', t === tab);
  });
  document.getElementById('loginMsg').className = 'msg';
  document.getElementById('signupMsg').className = 'msg';
  document.getElementById('loginMsg').textContent = '';
  document.getElementById('signupMsg').textContent = '';
}

function showLoading(msg) {
  document.getElementById('loadMsg').textContent = msg;
  document.getElementById('loadingScreen').classList.add('visible');
}

function setBusy(btnId, busy, text) {
  const btn = document.getElementById(btnId);
  btn.disabled = busy;
  btn.textContent = busy ? '…' : text;
}

function setMsg(id, text, type) {
  const el = document.getElementById(id);
  el.textContent = text;
  el.className = 'msg ' + type;
}

async function doLogin() {
  const email = document.getElementById('loginEmail').value.trim();
  const pass  = document.getElementById('loginPass').value;
  if (!email || !pass) { setMsg('loginMsg', 'Please fill in all fields.', 'error'); return; }
  setBusy('loginBtn', true, 'Log in');
  try {
    const fd = new FormData();
    fd.append('action', 'login'); fd.append('email', email); fd.append('password', pass);
    const data = await fetch('auth.php', { method: 'POST', body: fd }).then(r => r.json());
    if (data.success) {
      showLoading('Welcome back, ' + data.name + '! ✨');
      setTimeout(() => window.location.href = 'dashboard.php', 1400);
    } else {
      setMsg('loginMsg', data.message || 'Login failed.', 'error');
      setBusy('loginBtn', false, 'Log in');
    }
  } catch { setMsg('loginMsg', 'Network error — please try again.', 'error'); setBusy('loginBtn', false, 'Log in'); }
}

async function doSignup() {
  const name  = document.getElementById('signupName').value.trim();
  const email = document.getElementById('signupEmail').value.trim();
  const pass  = document.getElementById('signupPass').value;
  if (!name || !email || !pass) { setMsg('signupMsg', 'Please fill in all fields.', 'error'); return; }
  if (pass.length < 6) { setMsg('signupMsg', 'Password must be at least 6 characters.', 'error'); return; }
  setBusy('signupBtn', true, 'Create account');
  try {
    const fd = new FormData();
    fd.append('action', 'signup'); fd.append('name', name); fd.append('email', email); fd.append('password', pass);
    const data = await fetch('auth.php', { method: 'POST', body: fd }).then(r => r.json());
    if (data.success) {
      showLoading('Setting up your space, ' + data.name + '… ✨');
      setTimeout(() => window.location.href = 'dashboard.php', 1600);
    } else {
      setMsg('signupMsg', data.message || 'Signup failed.', 'error');
      setBusy('signupBtn', false, 'Create account');
    }
  } catch { setMsg('signupMsg', 'Network error — please try again.', 'error'); setBusy('signupBtn', false, 'Create account'); }
}

document.addEventListener('keydown', e => {
  if (e.key !== 'Enter') return;
  if (document.getElementById('loginForm').classList.contains('active')) doLogin();
  else doSignup();
});
</script>
</body>
</html>
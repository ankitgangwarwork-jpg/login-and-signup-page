// ===== TAB SWITCH =====
function switchTab(tab) {
  const loginForm  = document.getElementById('loginForm');
  const signupForm = document.getElementById('signupForm');
  const loginTab   = document.getElementById('loginTab');
  const signupTab  = document.getElementById('signupTab');
  const slider     = document.getElementById('tabSlider');

  if (tab === 'login') {
    loginForm.classList.add('active');
    signupForm.classList.remove('active');
    loginTab.classList.add('active');
    signupTab.classList.remove('active');
    slider.classList.remove('right');
  } else {
    signupForm.classList.add('active');
    loginForm.classList.remove('active');
    signupTab.classList.add('active');
    loginTab.classList.remove('active');
    slider.classList.add('right');
  }
}

// ===== SHOW MESSAGE =====
function showMsg(id, text, type) {
  const el = document.getElementById(id);
  el.textContent = text;
  el.className = `msg show ${type}`;
}

// ===== TOGGLE PASSWORD VISIBILITY =====
function togglePass(inputId, icon) {
  const input = document.getElementById(inputId);
  if (input.type === 'password') {
    input.type = 'text';
    icon.textContent = '🙈';
  } else {
    input.type = 'password';
    icon.textContent = '👁️';
  }
}

// ===== PASSWORD STRENGTH METER =====
document.getElementById('signupPassword').addEventListener('input', function () {
  const val    = this.value;
  const fill   = document.getElementById('strengthFill');
  const label  = document.getElementById('strengthLabel');
  let strength = 0;
  if (val.length >= 8)           strength++;
  if (/[A-Z]/.test(val))         strength++;
  if (/[0-9]/.test(val))         strength++;
  if (/[^A-Za-z0-9]/.test(val))  strength++;

  const levels = [
    { w: '0%',   bg: 'transparent', text: '' },
    { w: '25%',  bg: '#ef4444',     text: 'very weak' },
    { w: '50%',  bg: '#f97316',     text: 'weak' },
    { w: '75%',  bg: '#eab308',     text: 'strong' },
    { w: '100%', bg: '#22c55e',     text: 'very strong' },
  ];
  fill.style.width      = levels[strength].w;
  fill.style.background = levels[strength].bg;
  label.textContent     = levels[strength].text;
});

// ===== VALIDATE LOGIN =====
function validateLogin() {
  const email    = document.getElementById('loginEmail').value.trim();
  const password = document.getElementById('loginPassword').value;

  if (!email || !password) {
    showMsg('loginMsg', '❌ Email aur password both are required!', 'error');
    return false;
  }
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    showMsg('loginMsg', '❌ Please enter a valid email address!', 'error');
    return false;
  }
  return true; // PHP ko bhejega
}

// ===== VALIDATE SIGNUP =====
function validateSignup() {
  const name     = document.getElementById('signupName').value.trim();
  const email    = document.getElementById('signupEmail').value.trim();
  const password = document.getElementById('signupPassword').value;
  const confirm  = document.getElementById('confirmPassword').value;

  if (!name || !email || !password || !confirm) {
    showMsg('signupMsg', '❌ All fields are required!', 'error');
    return false;
  }
  if (name.length < 2) {
    showMsg('signupMsg', '❌ Name must be at least 2 characters long!', 'error');
    return false;
  }
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    showMsg('signupMsg', '❌ Please enter a valid email address!', 'error');
    return false;
  }
  if (password.length < 8) {
    showMsg('signupMsg', '❌ Password must be at least 8 characters long!', 'error');
    return false;
  }
  if (password !== confirm) {
    showMsg('signupMsg', '❌ Both passwords must match!', 'error');
    return false;
  }
  return true; // PHP ko bhejega
}

// ===== PHP SE AAYA MESSAGE DIKHAO (URL params) =====
window.addEventListener('DOMContentLoaded', () => {
  const params = new URLSearchParams(window.location.search);
  const status = params.get('status');
  const msg    = params.get('msg');
  const tab    = params.get('tab');

  if (tab) switchTab(tab);

  if (status && msg) {
    const type   = status === 'success' ? 'success' : 'error';
    const formId = tab === 'signup' ? 'signupMsg' : 'loginMsg';
    showMsg(formId, decodeURIComponent(msg), type);
  }
});

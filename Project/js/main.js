/* main.js - Common utilities for the site */
const apiBase = '/php';

function showToast(msg, type = 'info', timeout = 3000) {
  const t = document.createElement('div');
  t.className = `gb-toast gb-toast-${type}`;
  t.textContent = msg;
  Object.assign(t.style, {
    position: 'fixed', right: '20px', bottom: '20px', padding: '10px 14px',
    background: '#222', color: '#fff', borderRadius: '6px', zIndex: 9999
  });
  document.body.appendChild(t);
  setTimeout(() => t.style.opacity = '0', timeout - 300);
  setTimeout(() => t.remove(), timeout);
}

async function postJSON(url, data) {
  try {
    const res = await fetch(url, {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(data)
    });
    return await res.json();
  } catch (e) {
    return { success: false, error: 'Network error' };
  }
}

function isValidEmail(email) {
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

document.addEventListener('DOMContentLoaded', () => {
  // placeholder for common DOM actions
});

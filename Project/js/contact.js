/* contact.js - contact form handler */
document.addEventListener('DOMContentLoaded', () => {
  const form = document.querySelector('#contactForm');
  if (!form) return;
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const fd = new FormData(form);
    const payload = { name: fd.get('name'), email: fd.get('email'), message: fd.get('message') };
    if (!payload.name || !payload.email || !payload.message) { showToast('Please fill all fields','error'); return; }
    if (!isValidEmail(payload.email)) { showToast('Invalid email','error'); return; }
    const res = await postJSON('/php/contact.php', payload);
    if (res.success) { showToast('Message sent','success'); form.reset(); } else showToast(res.message || 'Error','error');
  });
});

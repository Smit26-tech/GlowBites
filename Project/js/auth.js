/* auth.js - Login and signup client logic */
async function submitFormJSON(form, endpoint) {
  const fd = new FormData(form);
  const obj = {};
  fd.forEach((v,k) => obj[k] = v);
  const res = await postJSON(endpoint, obj);
  return res;
}

document.addEventListener('DOMContentLoaded', () => {
  const loginForm = document.querySelector('#loginForm');
  if (loginForm) {
    loginForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const res = await submitFormJSON(loginForm, '/php/login.php');
      if (res.success) { showToast('Login successful','success'); window.location = res.redirect || 'dashboard.html'; }
      else showToast(res.message || 'Login failed','error');
    });
  }

  const signupForm = document.querySelector('#signupForm');
  if (signupForm) {
    signupForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const fd = new FormData(signupForm);
      if (fd.get('password') !== fd.get('password2')) { showToast('Passwords do not match','error'); return; }
      const res = await submitFormJSON(signupForm, '/php/signup.php');
      if (res.success) { showToast('Account created','success'); window.location = res.redirect || 'login.html'; }
      else showToast(res.message || 'Sign up failed','error');
    });
  }
});

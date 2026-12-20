document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.getElementById('nav-toggle');
  const nav = document.getElementById('main-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      const open = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', String(open));
    });
  }

  const registerForm = document.getElementById('register-form');
  if (registerForm) {
    registerForm.addEventListener('submit', (event) => {
      const username = document.getElementById('username').value.trim();
      const email = document.getElementById('email').value.trim();
      const password = document.getElementById('password').value;
      const role = document.getElementById('role').value;
      const code = document.getElementById('registration_code').value.trim();
      const errors = [];
      if (username.length < 3 || username.length > 30) errors.push('Το username πρέπει να έχει 3–30 χαρακτήρες.');
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) errors.push('Το email δεν είναι έγκυρο.');
      if (password.length < 8) errors.push('Ο κωδικός πρέπει να έχει τουλάχιστον 8 χαρακτήρες.');
      if (!role) errors.push('Επιλέξτε ρόλο.');
      if (!code) errors.push('Συμπληρώστε τον ειδικό κωδικό εγγραφής.');
      if (errors.length) {
        event.preventDefault();
        alert(errors.join('\n'));
      }
    });
  }
  const loginForm = document.getElementById('login-form');
  if (loginForm) {
    loginForm.addEventListener('submit', (event) => {
      const email = document.getElementById('email').value.trim();
      const password = document.getElementById('password').value;
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) || !password) {
        event.preventDefault();
        alert('Συμπληρώστε έγκυρο email και κωδικό πρόσβασης.');
      }
    });
  }
});

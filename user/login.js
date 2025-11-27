
document.addEventListener("DOMContentLoaded", () => {
  const authModal = document.getElementById('authModal');
  const openAuthBtns = document.querySelectorAll('.open-login');
  const viewbtn = document.querySelectorAll('.view-btn');
  const closeAuthBtn = document.getElementById('closeAuth');
  const loginForm = document.getElementById('loginForm');
  const signupForm = document.getElementById('signupForm');
  const showSignupLink = document.getElementById('showSignup');
  const showLoginLink = document.getElementById('showLogin');
  const passwordError = document.getElementById('passwordError');
  const loginError = document.getElementById('loginError'); 
  const loginErrorBtn = document.getElementById('loginErrorBtn');

  const closeModal = () => authModal.classList.remove('show');

  // === Modal Open/Close ===
  openAuthBtns.forEach(btn => {
    btn.addEventListener('click', e => {
      e.preventDefault();
      authModal.classList.add('show');
      loginForm.classList.add('active');
      signupForm.classList.remove('active');
      loginError.style.display = 'none';
      passwordError.style.display = 'none';
      
    });
  });

  //view details
  viewbtn.forEach(btn => {
    btn.addEventListener('click', e => {
      // Check login status (value set in PHP)
      if (!loggedIn) {
        e.preventDefault();
        authModal.classList.add('show');
        loginForm.classList.add('active');
        signupForm.classList.remove('active');
        loginError.style.display = 'none';
        passwordError.style.display = 'none';
      } else {
        // ✅ If logged in, go to detail page or do something
        //const targetUrl = btn.getAttribute('data-target'); // example attribute
        //if (targetUrl) window.location.href = targetUrl;
      }
    });
  });

  closeAuthBtn.addEventListener('click', closeModal);
  authModal.addEventListener('click', e => { if (e.target === authModal) closeModal(); });

  // === Switch Forms ===
  showSignupLink.addEventListener('click', e => {
    e.preventDefault();
    loginForm.classList.remove('active');
    signupForm.classList.add('active');
    loginError.style.display = 'none';
    passwordError.style.display = 'none';
  });

  showLoginLink.addEventListener('click', e => {
    e.preventDefault();
    signupForm.classList.remove('active');
    loginForm.classList.add('active');
    loginError.style.display = 'none';
    passwordError.style.display = 'none';
  });

  // === LOGIN (AJAX) ===
  loginForm.addEventListener('submit', function(e) {
      e.preventDefault();
      const formData = new FormData(loginForm);

      fetch('./login.php', {
          method: 'POST',
          body: formData
      })
      .then(res => res.json())
      .then(data => {
          if (data.success) {
              // Redirect based on role
              if (data.role === 'admin') {
                  window.location.href = '../admin/dashboard.php'; // ✅ admin path
              } else if (data.role === 'user') {
                  window.location.href = './dashboard.php';
              }
          } else {
              loginError.textContent = data.message;
              loginError.style.display = 'block';
          }
      })
      .catch(err => {
          loginError.textContent = 'Login failed. Please try again.';
          loginError.style.display = 'block';
          console.error(err);
      });
  });



  // === SIGNUP VALIDATION ===
  signupForm.addEventListener('submit', function(e) {
    const password = signupForm.elements['password'].value;
    const confirmPassword = signupForm.elements['confirm_password'].value;

    if (password !== confirmPassword) {
      e.preventDefault();
      passwordError.textContent = 'ERROR: The security keys do not match.';
      passwordError.style.display = 'block';
    } else {
      passwordError.style.display = 'none';
    }
  });
});

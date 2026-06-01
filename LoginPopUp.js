document.addEventListener('DOMContentLoaded', function() {
  const registerModal = document.getElementById('RegisterModal');
  const modalBody = document.getElementById('ModalBody');
  const closeBtn = document.getElementById('CloseModal');
  const loginLink = document.getElementById('LoginLink');

  let blockTimer = null;

  function openModal(html){
    if(!registerModal || !modalBody) return;
    modalBody.innerHTML = html;
    registerModal.style.display = 'block';
    document.body.style.overflow = 'hidden';
    // make ModalContent adopt compact layout for this popup
    const modalContent = registerModal.querySelector('.ModalContent');
    if(modalContent) modalContent.classList.add('ModalForCompact');
  }

  function closeModal(){
    if(!registerModal || !modalBody) return;
    registerModal.style.display = 'none';
    modalBody.innerHTML = '';
    document.body.style.overflow = '';
    const modalContent = registerModal.querySelector('.ModalContent');
    if(modalContent) modalContent.classList.remove('ModalForCompact');
    if(blockTimer) { clearInterval(blockTimer); blockTimer = null; }
  }

  function startBlockTimer(seconds) {
    const errorDiv = document.getElementById('loginError');
    if (!errorDiv) return;
    
    let remaining = seconds;
    function updateTimer() {
      if (remaining <= 0) {
        clearInterval(blockTimer);
        blockTimer = null;
        errorDiv.innerHTML = 'You can try again now.';
        errorDiv.classList.remove('blocked');
        return;
      }
      const mins = Math.floor(remaining / 60);
      const secs = remaining % 60;
      errorDiv.innerHTML = `<strong>Login is temporarily blocked!</strong><br>${String(mins).padStart(2,'0')}m ${String(secs).padStart(2,'0')}s`;
      remaining--;
    }
    updateTimer();
    blockTimer = setInterval(updateTimer, 1000);
  }

  if(closeBtn) closeBtn.addEventListener('click', closeModal);
  if(registerModal) registerModal.addEventListener('click', function(e){ if(e.target === registerModal) closeModal(); });
  document.addEventListener('keydown', function(e){ if(e.key === 'Escape') closeModal(); });

  if(loginLink){
    loginLink.addEventListener('click', function(e){
      e.preventDefault();
      const html = `
      <div class="Logindivcla">
       <h2>Login</h2>
       <div id="loginError" class="loginErrorMsg"></div>
       <form id="loginForm">
         <label for="txtEmail">Email</label>
         <input id="txtEmail" type="text" name="txtEmail" placeholder="example@gmail.com" autocomplete="off" required>

         <label for="txtPassword">Password</label>
         <input id="txtPassword" type="password" name="txtPassword" autocomplete="off" required>

         <p style="margin-top:6px">Don't have an account? <a href="UserRegister.php" class="AccAlreadyLink">Join Us here</a></p>

         <a href="ResetPassword.php" class="ForgotPW">Forgot Password?</a>

         <div class="actions">
           <button type="submit" class="btnPrimary">Login</button>
           <button type="button" class="btnSecondary" id="cancelLogin">Cancel</button>
         </div>
       </form>
      </div>
      `;
      openModal(html);

      // Attach cancel handler
      const cancel = document.getElementById('cancelLogin');
      if(cancel) cancel.addEventListener('click', closeModal);

      // Handle form submission via AJAX
      const form = document.getElementById('loginForm');
      const errorDiv = document.getElementById('loginError');
      
      if(form) {
        form.addEventListener('submit', function(ev) {
          ev.preventDefault();
          
          const formData = new FormData(form);
          
          fetch('LoginAjax.php', {
            method: 'POST',
            body: formData
          })
          .then(res => res.json())
          .then(data => {
            if (data.success) {
              errorDiv.textContent = data.message;
              errorDiv.classList.remove('error', 'blocked');
              errorDiv.classList.add('success');
              setTimeout(() => { window.location.href = data.redirect; }, 800);
            } else if (data.blocked) {
              errorDiv.classList.remove('success');
              errorDiv.classList.add('error', 'blocked');
              startBlockTimer(data.remainingTime);
            } else {
              errorDiv.textContent = data.message;
              errorDiv.classList.remove('success', 'blocked');
              errorDiv.classList.add('error');
            }
          })
          .catch(err => {
            errorDiv.textContent = 'An error occurred. Please try again.';
            errorDiv.classList.add('error');
          });
        });
      }
    });
  }
});

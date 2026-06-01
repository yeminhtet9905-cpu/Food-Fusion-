document.addEventListener('DOMContentLoaded', function() {
  const registerModal = document.getElementById('RegisterModal');
  const modalBody = document.getElementById('ModalBody');
  const closeBtn = document.getElementById('CloseModal');
  const joinLink = document.getElementById('JoinUsLink');

  function openModal(html){
    if(!registerModal || !modalBody) return;
    modalBody.innerHTML = html;
    registerModal.style.display = 'block';
    document.body.style.overflow = 'hidden';
  }

  function closeModal(){
    if(!registerModal || !modalBody) return;
    registerModal.style.display = 'none';
    modalBody.innerHTML = '';
    document.body.style.overflow = '';
  }

  if(closeBtn) closeBtn.addEventListener('click', closeModal);
  if(registerModal) registerModal.addEventListener('click', function(e){ if(e.target === registerModal) closeModal(); });
  document.addEventListener('keydown', function(e){ if(e.key === 'Escape') closeModal(); });

  if(joinLink){
    joinLink.addEventListener('click', function(e){
      e.preventDefault();
        const html = `
        <div class="RegisterForm" id="registerForm">
        <h2>Join Us</h2>
        <form action="UserRegisterProcess.php" method="POST" autocomplete="off">
            <div class="formRow">
                <div class="col">
                    <label for="txtFirstName">First Name</label>
                    <input id="txtFirstName" type="text" name="txtFirstName" placeholder="Enter first name" required>
                </div>
                <div class="col">
                    <label for="txtLastName">Last Name</label>
                    <input id="txtLastName" type="text" name="txtLastName" placeholder="Enter last name" required>
                </div>
            </div>

            <label for="txtEmail">Email</label>
            <input id="txtEmail" type="email" name="txtEmail" placeholder="you@example.com" required>

            <label for="txtPassword">Password</label>
            <input id="txtPassword" type="password" name="txtPassword" placeholder="Create a password" required>

            <div class="showPasswordWrap">
                <input id="showPass" type="checkbox" aria-label="Show password">
                <label for="showPass">Show password</label>
            </div>

            <div class="actions">
                <button type="submit" name="btnRegister" class="btnPrimary">Register</button>
                <button type="reset" class="btnSecondary">Clear</button>
            </div>
        </form>
    </div>
        `
        
        ;

        openModal(html);

        // after injecting, wire up behaviors for dynamically added elements
        const injectedShow = document.getElementById('showPass');
        const injectedPwd = document.getElementById('txtPassword');
        const firstInput = document.getElementById('txtFirstName');
        if (injectedShow && injectedPwd) {
        injectedShow.addEventListener('change', function () {
          injectedPwd.type = injectedShow.checked ? 'text' : 'password';
        });
        }
        if (firstInput) firstInput.focus();
    });
  }
});

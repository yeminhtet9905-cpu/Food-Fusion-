<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Register</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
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

<script>
  // Show/hide password toggle
  document.addEventListener('DOMContentLoaded', function () {
    const checkbox = document.getElementById('showPass');
    const pwd = document.getElementById('txtPassword');
    if (!checkbox || !pwd) return;
    checkbox.addEventListener('change', function () {
      pwd.type = checkbox.checked ? 'text' : 'password';
    });
  });
</script>



</body>
</html>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Login</title>
	<link rel="stylesheet" type="text/css" href="style.css?v=<?php echo time(); ?>">
</head>
<body>
	<div class="Logindivcla">
		<h2>Login</h2>
		<form action="UserLoginProcess.php" method="POST" autocomplete="off">
			<label for="txtEmail">Email</label>
			<input id="txtEmail" type="text" name="txtEmail" placeholder="example@gmail.com" required>

			<label for="txtPassword">Password</label>
			<input id="txtPassword" type="password" name="txtPassword" autocomplete="off" required>

			<div style="margin-top:8px;">
				<input id="showLoginPass" type="checkbox" aria-label="Show password">
				<label for="showLoginPass" style="color:#cfeff8;margin-left:6px;">Show password</label>
			</div>

			<p style="margin:12px 0 0;color:#cfeff8">Don't have an account? <a href="UserRegister.php" class="AccAlreadyLink">Join Us here</a></p>
			<a href="ResetPassword.php" class="ForgotPW">Forgot Password?</a>

			<div class="actions">
				<input type="submit" name="btnLogin" value="Login" class="btnPrimary">
				<a href="HomePage.php" class="btnSecondary" style="display:inline-block;padding:10px 12px;text-decoration:none;">Cancel</a>
			</div>
		</form>
	</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
  const ch = document.getElementById('showLoginPass');
  const pwd = document.getElementById('txtPassword');
  if (ch && pwd) ch.addEventListener('change', () => pwd.type = ch.checked ? 'text' : 'password');
});
</script>

</body>
</html>
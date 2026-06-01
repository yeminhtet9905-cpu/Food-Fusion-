<?php
	include('Connection.php');
	session_start();

	$successMsg = '';
	$errorMsg = '';
	$emailValue = '';

	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btnReset'])) {
		$email = filter_input(INPUT_POST, 'txtEmail', FILTER_SANITIZE_EMAIL);
		$newPassword = $_POST['txtNewPassword'] ?? '';
		$confirmPassword = $_POST['txtConfirmPassword'] ?? '';

		$emailValue = $email;

		if (!$email) {
			$errorMsg = 'Please enter a valid email address.';
		}
		elseif (strlen($newPassword) < 8) {
			$errorMsg = 'New password must be at least 8 characters long.';
		}
		elseif ($newPassword !== $confirmPassword) {
			$errorMsg = 'New password and confirmation do not match.';
		}
		else {
			$selectStmt = mysqli_prepare($connection, 'SELECT UserID FROM registertb WHERE Email = ? LIMIT 1');

			if ($selectStmt) {
				mysqli_stmt_bind_param($selectStmt, 's', $email);
				mysqli_stmt_execute($selectStmt);
				mysqli_stmt_store_result($selectStmt);

				if (mysqli_stmt_num_rows($selectStmt) === 1) {
					mysqli_stmt_free_result($selectStmt);
					mysqli_stmt_close($selectStmt);

					$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
					$updateStmt = mysqli_prepare($connection, 'UPDATE registertb SET Password = ? WHERE Email = ?');

					if ($updateStmt) {
						mysqli_stmt_bind_param($updateStmt, 'ss', $hashedPassword, $email);
						if (mysqli_stmt_execute($updateStmt)) {
							$successMsg = 'Password updated successfully! You can now log in with your new password.';
							$emailValue = '';
						}
						else {
							$errorMsg = 'Something went wrong while updating your password. Please try again.';
						}
						mysqli_stmt_close($updateStmt);
					}
					else {
						$errorMsg = 'Unable to prepare the update request. Please try again later.';
					}
				}
				else {
					$errorMsg = 'We could not find an account with that email. Please double-check and try again.';
					mysqli_stmt_free_result($selectStmt);
					mysqli_stmt_close($selectStmt);
				}
			}
			else {
				$errorMsg = 'Unable to process your request right now. Please refresh the page and try again.';
			}
		}
	}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Reset Password</title>
	<link rel="stylesheet" type="text/css" href="style.css?v=<?php echo time(); ?>">
</head>
<body>
	<div class="Logindivcla">
		<h2>Reset Password</h2>

		<?php if ($successMsg): ?>
			<p class="loginErrorMsg success"><?php echo htmlspecialchars($successMsg); ?></p>
		<?php elseif ($errorMsg): ?>
			<p class="loginErrorMsg error"><?php echo htmlspecialchars($errorMsg); ?></p>
		<?php endif; ?>

		<form action="" method="POST" autocomplete="off">
			<label for="txtEmail">Registered Email</label>
			<input id="txtEmail" type="email" name="txtEmail" value="<?php echo htmlspecialchars($emailValue); ?>" placeholder="example@gmail.com" required>

			<label for="txtNewPassword">New Password</label>
			<input id="txtNewPassword" type="password" name="txtNewPassword" minlength="8" required>

			<label for="txtConfirmPassword">Confirm Password</label>
			<input id="txtConfirmPassword" type="password" name="txtConfirmPassword" minlength="8" required>

			<div style="margin:12px 0;color:#cfeff8;display:flex;flex-direction:column;gap:4px;">
				<label style="display:flex;align-items:center;gap:6px;font-size:14px;">
					<input type="checkbox" id="toggleResetPassword">
					<span>Show passwords</span>
				</label>
				<small>Use at least 8 characters. Mixing uppercase letters, numbers, and symbols keeps your account safer.</small>
			</div>

			<div class="actions" style="justify-content:space-between;">
				<a href="UserLogin.php" class="btnSecondary" style="text-decoration:none;padding:10px 14px;">Back to Login</a>
				<input type="submit" name="btnReset" value="Update Password" class="btnPrimary">
			</div>
		</form>
	</div>

	<script>
		const toggleResetPassword = document.getElementById('toggleResetPassword');
		const newPasswordInput = document.getElementById('txtNewPassword');
		const confirmPasswordInput = document.getElementById('txtConfirmPassword');

		if (toggleResetPassword) {
			toggleResetPassword.addEventListener('change', () => {
				const newType = toggleResetPassword.checked ? 'text' : 'password';
				newPasswordInput.type = newType;
				confirmPasswordInput.type = newType;
			});
		}
	</script>
</body>
</html>

<?php	
	include('Connection.php');
	if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['btnRegister'])) {
		// code...
		$firstname = filter_input(INPUT_POST, "txtFirstName", FILTER_SANITIZE_SPECIAL_CHARS);
		$firstname = mysqli_real_escape_string($connection,$firstname);
		$lastname = filter_input(INPUT_POST, "txtLastName", FILTER_SANITIZE_SPECIAL_CHARS);
		$lastname = mysqli_real_escape_string($connection,$lastname);
		$email = filter_input(INPUT_POST, "txtEmail", FILTER_SANITIZE_EMAIL);
		$email = mysqli_real_escape_string($connection,$email);
		$password = $_POST['txtPassword'];

		$uniqueEmailSql = "SELECT * FROM registertb WHERE Email='$email'";
		$uniqueEmailSqlResult = mysqli_query($connection, $uniqueEmailSql);
		$array = mysqli_fetch_array($uniqueEmailSqlResult);

		$uniqueEmail = $array['Email'] ?? null;

		if ($email === $uniqueEmail) {
			// code...
			echo "<script> window.alert('This email is already registered!') </script>";
			echo "<script> window.location.href='HomePage.php'</script>";
		}
		elseif (strlen($password)>7) {
			// code...
			$password = mysqli_real_escape_string($connection, $password);
			$hashedpw = password_hash($password, PASSWORD_DEFAULT);

			$registerSql = "INSERT into registertb (Firstname, Lastname, Email, Password)
								Values ('$firstname', '$lastname', '$email', '$hashedpw')";
			$registerSqlResult = mysqli_query($connection, $registerSql);

				if ($registerSqlResult) {
					// code...
					echo "<script> alert('Registered Successfully'); </script>";
					echo "<script> window.location='HomePage.php' </script>";
					exit();
				}
				else{
					echo "<script> alert('Failed to register. Please, Try again.'); </script>";
					echo "<script> window.location='HomePage.php' </script>";
					exit();
				}
			}
		else{
			echo "<script> alert('Password must be at least 8 characters!'); </script>";
			echo "<script> window.location='HomePage.php' </script>";
			exit();
		}				
	}
?>












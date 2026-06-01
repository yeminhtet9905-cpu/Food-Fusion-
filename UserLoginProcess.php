<?php
	include('Connection.php');
	session_start();

	if (isset($_COOKIE['login_block'])) {
		// code...
		header("Location: LoginTimer.php");
    	exit();
	}
	
	if (isset($_SESSION['login_counter'])) {
		// code...
		$counter= $_SESSION['login_counter'];

	}
	else{
		$counter =0;
	}
	
	if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['btnLogin'])) {
		// code...
		$email = filter_input(INPUT_POST, "txtEmail", FILTER_SANITIZE_EMAIL);
		$email = mysqli_real_escape_string($connection, $email);
		$password = $_POST['txtPassword'];
		$password = mysqli_real_escape_string($connection, $password);

		$loginQuery = "SELECT * FROM registertb Where Email = '$email'";
		$loginResult = mysqli_query($connection, $loginQuery);
		$count = mysqli_num_rows($loginResult);

		if ($count == 1) {
			// code...
			$array = mysqli_fetch_assoc($loginResult);
			$hashedpw = $array['Password'];

			if (password_verify($password, $hashedpw)) {
				// code...
				$id = $array['UserID'];

				$_SESSION['user_id'] = $id;

				echo "<script> window.alert('Login Success!') </script>";
				echo "<script> window.location='HomePage.php' </script>";
			}

			else{
				$counter++;
				$_SESSION['login_counter'] = $counter;
				if ($counter==3) {
					// code...
					setcookie("login_block", "1", time() + 600); 
					echo "<script>
							window.location.href='LoginTimer.php';
				      	  </script>";
				}
				else{
					echo "<script> 
							alert('Invalid Password! Please try again! Attempt: $counter/3');
							window.location='HomePage.php';
						 </script>";
				}
			}
		
		}
		elseif($count == 0){
			$adminQuery = "SELECT * FROM admintb WHERE Email = '$email'";
		    $adminResult = mysqli_query($connection, $adminQuery);
		    $adminCount = mysqli_num_rows($adminResult);

		    if ($adminCount == 1) {
		    	// code...
		    	$adminArray = mysqli_fetch_assoc($adminResult);
		    	$storedPassword = $adminArray['Password'];

		    	if ($storedPassword === $password) {
		    		// code...
		    		$id = $adminArray['AdminID'];
					$_SESSION['Admin_ID'] = $id;

					echo "<script> window.alert('Login Success!') </script>";
					echo "<script> window.location='UserList.php' </script>";
		    	}
		    	else {
			        echo "<script> 
			        		window.alert('Incorrect password.')
			        		window.location.href='HomePage.php';
			         	</script>";
			    }
		    }


		    else {
			    echo "<script> 
			    		window.alert('Admin not found.') 
			    		window.location.href='HomePage.php';
			    	</script>";
			}
		}

		else{
			echo "<script> 
						alert('Invalid Email! Please try again!');
						window.location.href='HomePage.php';
				  </script>";
		}
	}
?>
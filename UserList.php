<?php
	include('Connection.php');
	session_start();
	if (!isset($_SESSION['Admin_ID'])) {
		// code...
		echo "<script> window.alert('Please Login First!')  </script>";
		echo "<script> window.location='Homepage.php' </script>";
	}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>User List</title>
	<link rel="stylesheet" type="text/css" href="style.css?v=<?php echo time(); ?>">
</head>

<body class="ContactListBody">
	<?php 
		include('AdminNavBar.php');
	?>
	<div class="ContactList">
		<h1>User List</h1>

		<table border="1px" cellpadding="2px" class="tblContactList">
			<tr>
				<th>First Name</th>
				<th>Last Name</th>
				<th>Email</th>
			</tr>

			<?php
				$userListQuery = "SELECT * FROM registertb WHERE status='active' ORDER BY UserID DESC";
				$userListResult = mysqli_query($connection, $userListQuery);
				$rows = mysqli_num_rows($userListResult);

				for ($i=0; $i < $rows; $i++) { 
					// code...
					$userArray = mysqli_fetch_array($userListResult);
					$firstname = $userArray['Firstname'];
					$lastname = $userArray['Lastname'];
					$email = $userArray['Email'];

					echo	"<tr>
								<td data-label='First Name'>$firstname</td>
								<td data-label='Last Name'>$lastname</td>
								<td data-label='Email'>$email</td>
							</tr>";
				}
			?>
		</table>
	</div>
	<?php
		include('Footer.php');
	?>
</body>
</html>
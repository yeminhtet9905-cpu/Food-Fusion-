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
	<title>Contact List</title>
	<link rel="stylesheet" type="text/css" href="style.css?v=<?php echo time(); ?>">
</head>
<?php 
	include('AdminNavBar.php');
?>
<body class="ContactListBody">
	<div class="ContactList">
		<h1>Contact List</h1>

		<table border="1px" cellpadding="2px" class="tblContactList">
			<tr>
				<th>Username</th>
				<th>Email</th>
				<th>Message</th>
			</tr>

			<?php
				$contactListQuery = "SELECT * FROM contacttb ORDER BY ContactId DESC";
				$contactListResult = mysqli_query($connection, $contactListQuery);
				$rows = mysqli_num_rows($contactListResult);

				for ($i=0; $i < $rows; $i++) { 
					// code...
					$contactArray = mysqli_fetch_array($contactListResult);
					$username = $contactArray['Username'];
					$userEmail = $contactArray['UserEmail'];
					$message = $contactArray['Message'];

					echo	"<tr>
								<td>$username</td>
								<td>$userEmail</td>
								<td>$message</td>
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
<?php
	include('Connection.php');
	session_start();
	$posterID = $_SESSION['user_id'];

	if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['btnSubmitCC'])){
		$title = filter_input(INPUT_POST, "txtShareTitle", FILTER_SANITIZE_SPECIAL_CHARS);
		$sharedPost = filter_input(INPUT_POST, "txtSharePost", FILTER_SANITIZE_SPECIAL_CHARS);
		$type = $_POST['selShareType'];

		if (!isset($_FILES['shareImage'])) {
			echo "<script>window.alert('Please select an image.')</script>";
			echo "<script>window.location='CommunityCookBook.php'</script>";
			exit();
		}

		$imageFile = $_FILES['shareImage'];
		$imageTmpPath = $imageFile['tmp_name'];
		$imageError = $imageFile['error'];
		$imageSize = $imageFile['size'];

		if ($imageError !== UPLOAD_ERR_OK) {
			echo "<script>window.alert('Image upload failed, please try again.')</script>";
			echo "<script>window.location='CommunityCookBook.php'</script>";
			exit();
		}

		$maxSizeBytes = 5 * 1024 * 1024;
		if ($imageSize > $maxSizeBytes) {
			echo "<script>window.alert('Image is too large. Max size is 5MB.')</script>";
			echo "<script>window.location='CommunityCookBook.php'</script>";
			exit();
		}

		$imageInfo = @getimagesize($imageTmpPath);
		if ($imageInfo === false) {
			echo "<script>window.alert('Only image files are allowed.')</script>";
			echo "<script>window.location='CommunityCookBook.php'</script>";
			exit();
		}

		$allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif'];
		$imageExt = strtolower(pathinfo($imageFile['name'], PATHINFO_EXTENSION));
		if (!in_array($imageExt, $allowedExtensions)) {
			echo "<script>window.alert('Unsupported image format.')</script>";
			echo "<script>window.location='CommunityCookBook.php'</script>";
			exit();
		}

		$uploadDir = 'RecipeImages/';
		if (!is_dir($uploadDir)) {
			mkdir($uploadDir, 0775, true);
		}

		$imageName = uniqid('cc_', true) . '.' . $imageExt;
		$destinationPath = $uploadDir . $imageName;

		if (!move_uploaded_file($imageTmpPath, $destinationPath)) {
			echo "<script>window.alert('Could not save the image, please try again.')</script>";
			echo "<script>window.location='CommunityCookBook.php'</script>";
			exit();
		}
		$prepareSQL = mysqli_prepare($connection, "INSERT into communitycookbooktb (Title, Post, Type, Image, UserID) Values (?, ?, ?, ?, ?)");
		$bindSQL = mysqli_stmt_bind_param($prepareSQL, "ssssi", $title, $sharedPost, $type, $destinationPath, $posterID);
		$result = mysqli_stmt_execute($prepareSQL);
		if ($result) {
			echo "<script>window.alert('Successfully posted!')</script>";
			echo "<script>window.location='CommunityCookBook.php'</script>";
		}
		else{
			@unlink($destinationPath);
			echo "<script>window.alert('Failed to share, please try again!')</script>";
			echo "<script>window.location='CommunityCookBook.php'</script>";
		}
	}
?>





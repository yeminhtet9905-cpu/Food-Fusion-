<?php
	include('Connection.php');
	session_start();
	$currentAdmin = $_SESSION['Admin_ID'];

	if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['btnAddRecipe'])) {
		// code...
		$title = filter_input(INPUT_POST, "txtTitle", FILTER_SANITIZE_SPECIAL_CHARS);
		$description = filter_input(INPUT_POST, "txtDescription", FILTER_SANITIZE_SPECIAL_CHARS);
		$difficulty = filter_input(INPUT_POST, "txtDifficulty", FILTER_SANITIZE_SPECIAL_CHARS);
		$cuisineType = filter_input(INPUT_POST, "txtCuisineType", FILTER_SANITIZE_SPECIAL_CHARS);
		$dietary = filter_input(INPUT_POST, "txtDietary", FILTER_SANITIZE_SPECIAL_CHARS);
		$recipe = $_POST['txtRecipe'];
		$timeReq = filter_input(INPUT_POST, "txtTimeRequired", FILTER_SANITIZE_SPECIAL_CHARS);
		$image = $_FILES['txtImage']['name'];
		$path = "RecipeImages/";
		$imagePath = $path.$image;
		$imageCopy = copy($_FILES['txtImage']['tmp_name'], $imagePath);

		$prepareSQL = mysqli_prepare($connection, "INSERT into recipecollectiontb (Title, Description, Image, Difficulty, CuisineType, DietaryPreference, Recipe, TimeRequired, AdminID)
			Values (?, ?, ?, ?, ?, ?, ?, ?, ?)");
		$bindSQL = mysqli_stmt_bind_param($prepareSQL, "sssissssi", $title, $description, $imagePath, $difficulty, $cuisineType, $dietary, $recipe, $timeReq, $currentAdmin);
		$result = mysqli_stmt_execute($prepareSQL);

		if ($result) {
			// code...
			echo "<script>window.alert('Recipe successfully added!')</script>";
			echo "<script>window.location='AddRecipe.php'</script>";
		}
		else{
			echo "<script>window.alert('Failed to add recipe, please try again!')</script>";
			echo "<script>window.location='AddRecipe.php'</script>";
		}
	}
?>
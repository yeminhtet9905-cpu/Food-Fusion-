<?php
	include ('Connection.php');
	session_start();
	if (!isset($_SESSION['Admin_ID'])) {
		// code...
		echo "<script> window.alert('Please Login First!')  </script>";
		echo "<script> window.location='Homepage.php' </script>";
	}

	$recipeID = '';
	$foodTitle = '';
	$foodDescription = '';
	$foodImage = '';
	$difficulty = '';
	$cuisineType = '';
	$dietaryPreference = '';
	$recipe = '';
	$timeRequired = '';

	if (isset($_POST['btnEditRecipe'])) {
		// code...
		$id = (int) $_POST['btnEditRecipe'];
		$editQuery= "SELECT * FROM recipecollectiontb WHERE RecipeID=$id";
		$editResult= mysqli_query($connection, $editQuery);
		$array = mysqli_fetch_array($editResult);

		$recipeID = $array['RecipeID'];
		$foodTitle = $array['Title'];
		$foodDescription = $array['Description'];
		$foodImage = $array['Image'];
		$difficulty = $array['Difficulty'];
		$cuisineType = $array['CuisineType'];
		$dietaryPreference = $array['DietaryPreference'];
		$recipe = $array['Recipe'];
		$timeRequired = $array['TimeRequired'];
	}
	if (isset($_POST['btnUpdate'])) {
		// code...
		$id= $_POST['txtRecipeID'];
		$title = filter_input(INPUT_POST, "txtFoodTitle", FILTER_SANITIZE_SPECIAL_CHARS);
		$description = filter_input(INPUT_POST, "txtDescription", FILTER_SANITIZE_SPECIAL_CHARS);
		$difficulty = filter_input(INPUT_POST, "txtDifficulty", FILTER_SANITIZE_SPECIAL_CHARS);
		$cuisineType = filter_input(INPUT_POST, "txtCuisineType", FILTER_SANITIZE_SPECIAL_CHARS);
		$dietary = filter_input(INPUT_POST, "txtDietary", FILTER_SANITIZE_SPECIAL_CHARS);
		$editedrecipe = $_POST['txtRecipe'];
		$timeReq = filter_input(INPUT_POST, "txtTimeRequired", FILTER_SANITIZE_SPECIAL_CHARS);
		
		$OldImage = $_POST['txtOldPhoto'];

		$img = '';
		$img_path = $OldImage;

		if ($_FILES['txtImage']['error'] === UPLOAD_ERR_OK) {
			// code...
			$img = $_FILES['txtImage']['name'];
			$path = "RecipeImages/";
			$img_path = $path.$img;
			$copy = copy($_FILES['txtImage']['tmp_name'], $img_path);
			if (!$copy) {
				// code...
				echo "Error Uploading Image.";
				echo "<script> window.location='ViewRecipes.php' </script>";
				exit();
			}
		}

		$updateQuery = "Update recipecollectiontb
		SET Title='$title', Description='$description', Difficulty='$difficulty', CuisineType='$cuisineType', DietaryPreference='$dietary', Recipe='$editedrecipe', TimeRequired='$timeReq', Image='$img_path'
		Where RecipeID=$id";
		$updateResult = mysqli_query($connection, $updateQuery);
		if ($updateResult) {
			// code...
			echo "<script> alert('Updated Successfully!'); </script>";
			echo "<script> window.location= 'ViewRecipes.php' </script>";
		}
		else{
			echo "Something went wrong! Try Again!";
			echo "<script> window.location= 'ViewRecipes.php' </script>";
		}
	}
?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Edit Recipe</title>
	<link rel="stylesheet" type="text/css" href="style.css?v=<?php echo time(); ?>">

</head>
<body class="recipe-shell">

	<h2 class="recipe-heading">Edit Recipe</h2>

	<form action="EditRecipe.php" method="POST" enctype="multipart/form-data" class="recipe-form recipe-edit-form">
		<label>Food Title</label> <br>
		<input type="hidden" name="txtRecipeID" value="<?php echo $recipeID ?>">
		<input type="text" name="txtFoodTitle" value= "<?php echo $foodTitle ?>" placeholder="Enter Food Title" required>
		<br> <br>

		<label>Description</label> <br>
		<input type="text" name="txtDescription" value= "<?php echo $foodDescription ?>"placeholder="Enter Description" required>
		<br><br>

		<label>Difficulty</label> <br>
		<input type="text" name="txtDifficulty" value= "<?php echo $difficulty ?>"placeholder="Enter Difficulty" required>
		<br> <br>

		<label>Cuisine Type</label> <br>
		<input type="text" name="txtCuisineType" value= "<?php echo $cuisineType ?>" placeholder="Enter Cuisine Type" required>
		<br> <br>

		<label>Dietary Preference</label> <br>
		<input type="text" name="txtDietary" value= "<?php echo $dietaryPreference ?>" placeholder="Enter Dietary Preference" required>
		<br> <br>

		<label>Recipe</label> <br>
		<textarea name="txtRecipe" placeholder="Enter Recipe" required><?php echo $recipe ?></textarea>
		<br> <br>

		<label>Time Required</label> <br>
		<input type="text" name="txtTimeRequired" value= "<?php echo $timeRequired ?>" placeholder="Enter Time Required" required>
		<br> <br>

		<input type="hidden" name="txtOldPhoto" value="<?php echo $foodImage; ?>">

		<label>Photo: </label>
			<input type="file" name="txtImage" accept="image/*" onchange="loadFile(event)">
			<img src="<?php echo $foodImage; ?>" id="imgpreview" width="200" >

					<script>
						var loadFile = function(event){
							var image = document.getElementById('imgpreview');
							image.src = URL.createObjectURL(event.target.files[0]);
						};
					</script>
			<br> <br>

		<input type="submit" name="btnUpdate" value="Update" class="recipe-primary-btn">
		<input type="reset" name="btnClear" value="Restore to Default" class="recipe-secondary-btn">
	</form>

</body>
</html>

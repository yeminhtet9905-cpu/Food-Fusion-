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
	<title>Add Recipe</title>
	<link rel="stylesheet" type="text/css" href="style.css?v=<?php echo time(); ?>">

</head>

<body>
	<?php 
		include('AdminNavBar.php');
	?>
	<div  class="recipe-shell">
	<h2 class="recipe-heading">Add New Recipe</h2>
	<form class="recipe-form" action="AddRecipeProcess.php" method="POST" enctype="multipart/form-data">

		<label for="txtTitle">Title</label> <br>
		<input type="text" name="txtTitle" id="txtTitle" required> <br> <br>

		<label for="txtDescription">Description</label> <br>
		<textarea name="txtDescription" id="txtDescription" required></textarea> <br> <br>

		<label for="txtImage">Image</label> <br>
		<input type="file" name="txtImage" accept="image/*" onchange="loadFile(event)" required>
		<img id="imgpreview" width="200" >

			<script>
				var loadFile = function(event){
					var image = document.getElementById('imgpreview');
					image.src = URL.createObjectURL(event.target.files[0]);
				};
			</script>
			<br> <br>

		<label for="txtDifficulty">Difficulty</label> <br>
		<input type="text" name="txtDifficulty" id="txtDifficulty" required> <br> <br>

		<label for="txtCuisineType">Cuisine Type</label> <br>
		<input type="text" name="txtCuisineType" id="txtCuisineType" required> <br> <br>

		<label for="txtDietary">Dietary Preference</label> <br>
		<input type="text" name="txtDietary" id="txtDietary" required> <br> <br>

		<label for="txtRecipe">Recipe</label> <br>
		<textarea name="txtRecipe" id="txtRecipe" required></textarea> <br> <br>

		<label for="txtTimeRequired">Time Required</label> <br>
		<input type="text" name="txtTimeRequired" id="txtTimeRequired" required> <br> <br>

		<input type="submit" name="btnAddRecipe" value="Add Recipe" class="recipe-primary-btn">
	</form>
	</div>

	<?php
		include('Footer.php');
	?>
</body>
</html>
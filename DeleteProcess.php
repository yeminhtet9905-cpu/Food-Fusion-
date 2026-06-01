<?php
	session_start();
	if (!isset($_SESSION['user_id']) OR !isset($_SESSION['user_id'])) {
		// code...
		echo "<script> window.alert('Deleted!')  </script>";
		echo "<script> window.location='Homepage.php' </script>";
	}
	include('Connection.php');

	if (isset($_POST['btnDelete'])) {
		// code...
		$postID = $_POST['btnDelete'];
		$deletePostQuery = "UPDATE communitycookbooktb SET status = 'inactive' WHERE ID = $postID";
		$deleteResult = mysqli_query($connection, $deletePostQuery);

		if ($deleteResult) {
			// code...
			echo "<script> alert('Post Deleted!'); </script>";
			echo "<script> window.location='CommunityCookbook.php' </script>";
		}
		else{
			echo "<script> alert('Something went wrong! Try again!'); </script>";
			echo "<script> window.location='CommunityCookbook.php' </script>";
		}
	}

	if (isset($_POST['btnDeleteRecipe'])) {
		// code...
		$recipeID = $_POST['btnDeleteRecipe'];
		$deleteRecipeQuery = "UPDATE recipecollectiontb SET status = 'inactive' WHERE RecipeID = $recipeID";
		$deleteResult = mysqli_query($connection, $deleteRecipeQuery);

		if ($deleteResult) {
			// code...
			echo "<script> alert('Post Deleted!'); </script>";
			echo "<script> window.location='ViewRecipes.php' </script>";
		}
		else{
			echo "<script> alert('Something went wrong! Try again!'); </script>";
			echo "<script> window.location='ViewRecipes.php' </script>";
		}
	}
?>
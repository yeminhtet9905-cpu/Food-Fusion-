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
	<title>View Recipe</title>
	<link rel="stylesheet" type="text/css" href="style.css?v=<?php echo time(); ?>">
    
</head>

<body>
	<?php 
		include('AdminNavBar.php');
	?>
     <div class="RecipeCollectionBody ViewRecipeBody">

	<div id="RecipeModal" class="RecipeModalPopUp">
		  <div class="RecipeModalContent">
		    <span id="CloseRecipeModal" class="RecipeCloseButton">&times;</span>
		    <div id="RecipeModalBody"></div>
		  </div>
	</div>

	<section class="ViewRecipeSection">

	
	
<?php

		$recipeQuery = "SELECT * From recipecollectiontb WHERE status = 'active' ORDER BY RecipeID DESC";
		$recipeResult = mysqli_query($connection, $recipeQuery);
		$rows = mysqli_num_rows($recipeResult);

		for ($i=0; $i < $rows; $i++) { 
			// code...
			$recipeArray = mysqli_fetch_array($recipeResult);
			$recipeID = $recipeArray['RecipeID'];
			$foodTitle = $recipeArray['Title'];
			$foodDescription = $recipeArray['Description'];
			$foodImage = $recipeArray['Image'];
			// Check if image exists, use placeholder if not
			if (empty($foodImage) || !file_exists($foodImage)) {
				$foodImage = 'Background_Photos/RecipePage.jpg';
			}
			$difficulty = $recipeArray['Difficulty'];
			$cuisineType = $recipeArray['CuisineType'];
			$dietaryPreference = $recipeArray['DietaryPreference'];
			$recipe = $recipeArray['Recipe'];
			$timeRequired = $recipeArray['TimeRequired'];
			$adminID = $recipeArray['AdminID'];

			echo	'<div class="RecipesDiv">
						<div class="RecipeContainer">
							<div class="RecipeImg">
								<img src="' . $foodImage . '" alt="Recipe Image">
							</div>
							<div class="Recipe">
								<h2> ' . $foodTitle . ' <span>
								(' . $cuisineType . ', ' . $dietaryPreference . ')</span></h2>';
								if (isset($_SESSION['Admin_ID'])) {
									// code...
									$currentAdmin = $_SESSION['Admin_ID'] ?? 'Guest';
									if ($currentAdmin === $adminID) {

					    		echo "  <div class='recipe-action-row'>
						    				<form action='EditRecipe.php' method='POST'>
						    			<button title='Edit' class='action-edit-btn' name='btnEditRecipe' value='$recipeID'>&#9999;&#65039;</button>
							    			</form>
							    			<form action='DeleteProcess.php' method='POST'>
						            	<button title='Delete' class='action-delete-btn' name='btnDeleteRecipe' value='$recipeID'>&#128465;&#65039;</button>
						            		</form>
						            		</div>";
									}
								}
					echo'		<p>' . $foodDescription . ' </p>
								<p class="Difficulty">Difficulty: ' . str_repeat("&#9733;", $difficulty) . str_repeat("&#9734;", 5 - $difficulty) . '</p>
								<a href="#" class="btnViewRecipe" data-id="' . $recipeID . '">View Recipe</a>
							</div>
						</div>
					</div>';
		}
	// }
					
?>
	</section>
	<script>
	  if (window.location.search) {
	    window.history.replaceState({}, document.title, window.location.pathname);
	  }
	</script>

<script src="RecipePopUp.js"></script>
</div>
	<?php
		include('Footer.php');
	?>
	
</body>
</html>
<?php
	include('Connection.php');
	session_start();
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Recipe Collection</title>
	<link rel="stylesheet" type="text/css" href="style.css?v=<?php echo time(); ?>">
</head>

<body>
	<?php include('UserNavBar.php'); ?>
 <div class="RecipeCollectionBody">
	<div id="RecipeModal" class="RecipeModalPopUp">
		  <div class="RecipeModalContent">
		    <span id="CloseRecipeModal" class="RecipeCloseButton">&times;</span>
		    <div id="RecipeModalBody"></div>
		  </div>
	</div>

	<?php	
		$cuisineQuery = "SELECT DISTINCT CuisineType FROM recipecollectiontb WHERE CuisineType IS NOT NULL AND CuisineType != ''";
		$cuisineResult = mysqli_query($connection, $cuisineQuery);
		$numRowsCuisine = mysqli_num_rows($cuisineResult);
		 
		$dietaryQuery = "SELECT DISTINCT DietaryPreference FROM recipecollectiontb WHERE DietaryPreference IS NOT NULL AND DietaryPreference != ''";
		$dietaryResult = mysqli_query($connection, $dietaryQuery);
		$numRowsDiet = mysqli_num_rows($dietaryResult);
		$filteredCuisine = $_GET['selCuisine'] ?? '';
		$filteredDietary = $_GET['selDietary'] ?? '';
	?>
	<div class="SelectorsWrap">
		<select name="selCuisine" value="" class="SelectorRC">
		    <option value="" <?php if ($filteredCuisine == '') echo 'selected'; ?>>All Cuisines</option>
		    <?php
		    	if ($numRowsCuisine > 0) {
		        	while ($row = mysqli_fetch_assoc($cuisineResult)) {
		        	    $selected = ($row['CuisineType'] == $filteredCuisine) ? 'selected' : '';
						echo '<option value="' . $row['CuisineType'] . '" ' . $selected . '>' . $row['CuisineType'] . '</option>';

		        	}
		    	}
		    	
		?>
		</select>

		<select name="selDietary" value="" class="SelectorRC">
		    <option value="" <?php if ($filteredDietary == '') echo 'selected'; ?>>All Dietary Preferences</option>
		    <?php
		    	if ($numRowsDiet > 0) {
		        	while ($row = mysqli_fetch_assoc($dietaryResult)) {
		        	    $selected = ($row['DietaryPreference'] == $filteredDietary) ? 'selected' : '';
						echo '<option value="' . $row['DietaryPreference'] . '" ' . $selected . '>' . $row['DietaryPreference'] . '</option>';

		        	}
		    	}
		    		
		    ?>
		</select>
	</div>
	<?php
	$filteredCuisine = isset($_GET['selCuisine']) ? trim($_GET['selCuisine']) : '';
	$filteredDietary = isset($_GET['selDietary']) ? trim($_GET['selDietary']) : '';

	$query = "SELECT * FROM recipecollectiontb WHERE status='active'";

	if ($filteredCuisine !== '') {
		$cuisineEscaped = mysqli_real_escape_string($connection, $filteredCuisine);
		$query .= " AND CuisineType = '{$cuisineEscaped}'";
	}

	if ($filteredDietary !== '') {
		$dietaryEscaped = mysqli_real_escape_string($connection, $filteredDietary);
		$query .= " AND DietaryPreference = '{$dietaryEscaped}'";
	}

	$query .= " ORDER BY Difficulty ASC, Title ASC";
	$recipeResult = mysqli_query($connection, $query);
	$rows = $recipeResult ? mysqli_num_rows($recipeResult) : 0;

	echo '<div class="RecipesDiv">';

	if ($rows > 0) {
		while ($recipeArray = mysqli_fetch_assoc($recipeResult)) {
			$recipeID = $recipeArray['RecipeID'];
			$foodTitle = $recipeArray['Title'];
			$foodDescription = $recipeArray['Description'];
			$foodImage = $recipeArray['Image'];
			// Check if image exists, use placeholder if not
			if (empty($foodImage) || !file_exists($foodImage)) {
				$foodImage = 'Background_Photos/RecipePage.jpg';
			}
			$difficulty = (int) $recipeArray['Difficulty'];
			$cuisineType = $recipeArray['CuisineType'];
			$dietaryPreference = $recipeArray['DietaryPreference'];
			$recipe = $recipeArray['Recipe'];
			$timeRequired = $recipeArray['TimeRequired'];

			echo	'<div class="RecipeContainer">
					<div class="RecipeImg">
						<img src="' . $foodImage . '" alt="Recipe Image">
					</div>
					<div class="Recipe">
						<h2> ' . $foodTitle . ' <span>
						(' . $cuisineType . ', ' . $dietaryPreference . ')</span></h2>
						<p>' . $foodDescription . ' </p>
						<p class="Difficulty">Difficulty:
							<span class="RatingStars">
								<span class="StarsFilled">' . str_repeat("&#9733;", $difficulty) . '</span>
								<span class="StarsEmpty">' . str_repeat("&#9734;", max(0, 5 - $difficulty)) . '</span>
							</span>
						</p>
						<a href="#" class="btnViewRecipe" data-id="' . $recipeID . '">View Recipe</a>
					</div>
				</div>';
		}
	} else {
		echo '<p class="NoRecipesMsg">No recipes match your current filters. Please try another combination.</p>';
	}

	echo '</div>';
	?>
	</div>

	<script>
	  const cuisineSelect = document.querySelector('[name="selCuisine"]');
	  const dietarySelect = document.querySelector('[name="selDietary"]');

	  function applyFilters() {
	    const cuisine = cuisineSelect.value;
	    const dietary = dietarySelect.value;

	    let params = new URLSearchParams(window.location.search);

	    if (cuisine) {
	      params.set('selCuisine', cuisine);
	    } else {
	      params.delete('selCuisine');
	    }

	    if (dietary) {
	      params.set('selDietary', dietary);
	    } else {
	      params.delete('selDietary');
	    }

	    window.location.search = params.toString();
	  }

	  cuisineSelect.addEventListener('change', applyFilters);
	  dietarySelect.addEventListener('change', applyFilters);
	</script>

	<script>
	  if (window.location.search) {
	    window.history.replaceState({}, document.title, window.location.pathname);
	  }
	</script>

    <?php
        include('Footer.php');
    ?>


<script src="RecipePopUp.js"></script>


</body>
</html>
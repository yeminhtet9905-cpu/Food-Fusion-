<?php
	// session_start();
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<link rel="stylesheet" type="text/css" href="style.css?v=<?php echo time(); ?>">
	 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
	<nav class="UserNavWrapper">
		<div class="UserNavDiv" id="UserNavDivID">

			<input type="checkbox" id="NavToggle" class="MenuToggle">
			<label for="NavToggle" class="HamburgerMenu">&#9776;</label>

			<ul class="UserNav">
				<li class="NavHeader" id="FoodFusionTitle"><a href="HomePage.php">FoodFusion</a></li>
				  <li class="#">
					<a href="#" id="JoinUsLink">Join Us</a></li>
				<li>
					<?php
						if (isset($_SESSION['user_id']) OR isset($_SESSION['Admin_ID'])) {
							// echo "<a href='#' id='UserLoggedinIcon'>&#128100;</a>";
							echo "<a href='Logout.php' id='Logout'>Logout</a>";
						} else {
							echo "<a href='#' id='LoginLink'>Login</a>";
						}
					?>
				</li>
			
				<li class="#"><a href="HomePage.php">Homepage</a></li>
				<li><a href="RecipeCollection.php">Recipe Collection</a></li>
				<li><a href="CommunityCookbook.php">Community Cookbook</a></li>
				<li><a href="CulinaryResources.php">Culinary Resources</a></li>
				<li><a href="EducationalResources.php">Educational Resources</a></li>
				<li id="#"><a href="AboutUs.php">About Us</a></li>
				<li><a href="ContactUs.php" id="ContactUsLink">Contact Us</a></li>
			</ul>
		</div>
	</nav>
	
</body>
</html>
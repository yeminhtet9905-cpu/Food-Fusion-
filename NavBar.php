<?php 
session_start();
 ?>

 <!DOCTYPE html>
 <html>
 <head>
 	<meta charset="utf-8">
 	<meta name="viewport" content="width=device-width, initial-scale=1">
 	<title></title>
 </head>
 <body>
 	<nav> 
 		<div class="NavDivCls">
 			<ul>
 				<li class="NavHeader"><a href="HomePage.php">FoodFusion</a></li>
 				<li class="JoinUs"> 
 					<a href="#" id="JoinUsLink">Join Us</a>

 					<?php 
 					if (isset($_SESSION['user_id'])) {
 						// code...
 						echo "<a href'#' id='UserLoggedinIcon'>&#128100;</a>";
 						echo "<a href'Logout.php' id='Logout'>Logout</a>";
 						}
 						else{
 							echo "<a href'#' id='LoginLink'>Login</a>";
 						}
 					 ?>
 				</li>
 				<li class="DropDown">
 					<a href="HomePage.php">Homepage</a>
 					<ul class="DropDownContent">
 					<li><a href="RecipeCollection.php">Recipe Collection</a></li>
 					<li><a href="CommunityCookBook.php">Community Cookbook</a></li>
 					<li><a href="CulinaryResources.php">Culinary Resources</a></li>
 					<li><a href="#">Educational Resources</a></li>
 					<li class="RightFloater" id="AboutUsLink"><a href="AboutUs.php">About Us</a></li>
 					<li class="RightFloater"><a href="ContactUs.php" id="ContactUsLink">Contact Us</a></li>
                 </ul>
 				</li>
 			</ul>
 		</div>
 	</nav>
 
 </body>
 </html>
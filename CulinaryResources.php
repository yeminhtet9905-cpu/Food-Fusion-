<?php
	include('Connection.php');
	session_start();
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Culinary Resources</title>
	<link rel="stylesheet" type="text/css" href="style.css?v=<?php echo time(); ?>">
	
</head>
<body>
	<?php
		include('UserNavBar.php');
	?>
    <div class="CulinaryResourcesBody">
	<section class="RecipeCardsSection">
		<div id="google_translate_element"></div>
		<script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

		<script type="text/javascript">
		        function googleTranslateElementInit() {
		       new google.translate.TranslateElement({pageLanguage: 'en', 
		       	layout: google.translate.TranslateElement.InlineLayout.VERTICAL}, 'google_translate_element');
		    }
		</script>
		
		<h2>Kitchen Craft & Clever Hacks</h2>

		<div class="RecipeCardsContainer">
			

			<div class="RecipeCardCR">
				<h3>Creamy Mushroom Alfredo Penne</h3>
				<img src="CulinaryResources/Images/CR1.jpg" alt="Recipe Card Image">
				<div class="RecipeCardText">
					A comforting pasta made with sautéed mushrooms, garlic, and a smooth cream sauce. 
					Ideal for quick dinners and easy to customise with herbs or cheese.<br>
					Read the full recipe in the PDF!
				</div>
				<a href="CulinaryResources/PDF/CreamyMushroomAlfredoPenne.pdf" target="_blank" class="btnView">View Recipe PDF</a>
				<?php
					if (isset($_SESSION['user_id'])) {
						// code...
						echo '<a href="CulinaryResources/PDF/CreamyMushroomAlfredoPenne.pdf" 
						download="CreamyMushroomAlfredoPenne.pdf" class="btnDownload">Download PDF</a>';
					}
				?>
				
			</div>
			

			<div class="RecipeCardCR">
				<h3>Sweet Chili Garlic Chicken Bites</h3>
				<img src="CulinaryResources/Images/CR2.jpg" alt="Recipe Card Image">
				<div class="RecipeCardText">
					Juicy chicken pieces cooked in a sweet and mildly spicy chili garlic glaze. Perfect as a main dish or served with rice or noodles. <br>
					Read the full recipe in the PDF! 
				</div>
				<a href="CulinaryResources/PDF/SweetChiliGarlicChickenBites.pdf" target="_blank" class="btnView">View Recipe PDF</a>
				<?php
					if (isset($_SESSION['user_id'])) {
						// code...
						echo '<a href="CulinaryResources/PDF/SweetChiliGarlicChickenBites.pdf" download="SweetChiliGarlicChickenBites.pdf" class="btnDownload">Download PDF</a>';
					}
				?>
			
			</div>

			<div class="RecipeCardCR">
				<h3>Sheet-Pan Chicken Vegetables </h3>
				<img src="CulinaryResources/Images/CR3.jpg" alt="Recipe Card Image">
				<div class="RecipeCardText">
					A balanced meal featuring seasoned chicken and fresh vegetables roasted together on one tray. Simple preparation and minimal cleanup. <br>
					Read the full recipe in the PDF! 
				</div>
		
				<a href="CulinaryResources/PDF/Sheet_Plan.pdf" target="_blank" class="btnView">View Recipe PDF</a>
				
				<?php
					if (isset($_SESSION['user_id'])) {
						// code...
						echo '<a href="CulinaryResources/PDF/Sheet_Plan.pdf" download="Sheet_Plan.pdf" class="btnDownload">Download PDF</a>';
					}
				?>
				
				
			</div>

			<div class="RecipeCardCR">
				<h3>Peel Garlic Easily with a Jar </h3>
				<img src="CulinaryResources/Images/CR4.jpg" alt="Recipe Card Image">
				<div class="RecipeCardText">
					Place garlic cloves in a jar, shake well for a few seconds, and the skins come off quickly. This method saves time and keeps your hands clean. <br>
					Read the details in the PDF! 
				</div>

				<a href="CulinaryResources/PDF/Peel Garlic Easily with a Jar.pdf" target="_blank" class="btnView">View Recipe PDF</a>
				
				<?php
					if (isset($_SESSION['user_id'])) {
						// code...
						echo '<a href="CulinaryResources/PDF/Peel Garlic Easily with a Jar.pdf" download="Peel Garlic Easily with a Jar.pdf" class="btnDownload">Download PDF</a>';
					}
				?>
				
			</div>

			<div class="RecipeCardCR">
				<h3>Pasta from Sticking</h3>
				<img src="CulinaryResources/Images/CR5.webp" alt="Recipe Card Image">
				<div class="RecipeCardText">
					Stir pasta during the first two minutes of boiling and ensure there is enough water. This helps separate the noodles and prevents clumping without adding oil <br>
					Read the full recipe in the PDF!  
				</div>
				<a href="CulinaryResources/PDF/Pasta from Sticking.pdf" target="_blank" class="btnView">View Recipe PDF</a>
				<?php
					if (isset($_SESSION['user_id'])) {
						// code...
						echo '<a href="CulinaryResources/PDF/Pasta from Sticking.pdf" download="Pasta from Sticking.pdf" class="btnDownload">Download PDF</a>';
					}
				?>
				
			</div>

			<div class="RecipeCardCR">
				<h3>One-Pot Vegetable Stir-Fry</h3>
				<img src="CulinaryResources/Images/CR6.webp" alt="Recipe Card Image">
				<div class="RecipeCardText">
					A colourful mix of fresh vegetables cooked in a single pan with simple seasoning. Easy to customise and requires minimal cleanup. <br>
					Read the full recipe in the PDF! 
				</div>
				<a href="CulinaryResources/PDF/OnePot.pdf" target="_blank" class="btnView">View Recipe PDF</a>
				<?php
					if (isset($_SESSION['user_id'])) {
						// code...
						echo '<a href="CulinaryResources/PDF/OnePot.pdf" download="OnePot.pdf" class="btnDownload">Download PDF</a>';
					}
				?>
				
			</div>
		</div>
	</section>

	<section class="VideosCRSection">
		<h2>Recipe Videos</h2>

		<div class="VideosContainer">
			<div class="VideoDiv">
				<h3>How to Cook a Tender Steak</h3>
				<video controls muted loop>
				  <source src="CulinaryResources/Video/CRV1.mp4" type="video/mp4">
				  Your browser does not support the video tag.
				</video>
				<br>
				<?php
					if (isset($_SESSION['user_id'])) {
						// code...
						echo '<a href="CulinaryResources/Video/CRV1.mp4" download="CRV1.mp4" class="btnDownload">Download Video</a>';
					}
				?>
				
			</div>

			<div class="VideoDiv">
				<h3>Soft Garlic Flatbread</h3>
				<video controls muted loop>
				  <source src="CulinaryResources/Video/CRV2.mp4" type="video/mp4">
				  Your browser does not support the video tag.
				</video>
				<br>
				<?php
					if (isset($_SESSION['user_id'])) {
						// code...
						echo '<a href="CulinaryResources/Video/CRV2.mp4" download="CRV2.mp4" class="btnDownload">Download Video</a>';
					}
				?>
				
			</div>

			<div class="VideoDiv">
				<h3>Tropical Banana Mango Dessert</h3>
				<video controls muted loop>
				  <source src="CulinaryResources/Video/CRV3.mp4" type="video/mp4">
				  Your browser does not support the video tag.
				</video>
				<br>
				<?php
					if (isset($_SESSION['user_id'])) {
						// code...
						echo '<a href="CulinaryResources/Video/CRV3.mp4" download="CRV3.mp4" class="btnDownload">Download Video</a>';
					}
				?>
				
			</div>

			<div class="VideoDiv">
				<h3>Make Creamy Scrambled Eggs</h3>
				<video controls muted loop>
				  <source src="CulinaryResources/Video/CRV4.mp4" type="video/mp4">
				  Your browser does not support the video tag.
				</video>
				<br>
				<?php
					if (isset($_SESSION['user_id'])) {
						// code...
						echo '<a href="CulinaryResources/Video/CRV4.mp4" download="CRV4.mp4" class="btnDownload">Download Video</a>';
					}
				?>
				
			</div>

            <div class="VideoDiv">
				<h3>Honey Garlic Chicken Breast</h3>
				<video controls muted loop>
				  <source src="CulinaryResources/Video/CRV5.mp4" type="video/mp4">
				  Your browser does not support the video tag.
				</video>
				<br>
				<?php
					if (isset($_SESSION['user_id'])) {
						// code...
						echo '<a href="CulinaryResources/Video/CRV4.mp4" download="CRV4.mp4" class="btnDownload">Download Video</a>';
					}
				?>
				
			</div>

			<div class="VideoDiv">
				<h3>Make Olive Oil Garlic Pasta</h3>
				<video controls muted loop>
				  <source src="CulinaryResources/Video/CRV6.mp4" type="video/mp4">
				  Your browser does not support the video tag.
				</video>
				<br>
				<?php
					if (isset($_SESSION['user_id'])) {
						// code...
						echo '<a href="CulinaryResources/Video/CRV5.mp4" download="CRV5.mp4" class="btnDownload">Download Video</a>';
					}
				?>
			 </div>
			</div>
		</div>
	</section>

	<?php
		include('Footer.php');
	?>
	
</body>
</html>
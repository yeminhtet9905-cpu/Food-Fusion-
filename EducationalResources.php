<?php
	include('Connection.php');
	session_start();
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Educational Resources</title>
	<link rel="stylesheet" type="text/css" href="style.css?v=<?php echo time(); ?>">

</head>
<body>
	<body>
	<?php
		include('UserNavBar.php');
	?>
    <div class="CulinaryResourcesBody">
	<section class="EducationalCardSection">

		<div id="google_translate_element"></div>
		<script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

		<script type="text/javascript">
		        function googleTranslateElementInit() {
		       new google.translate.TranslateElement({pageLanguage: 'en', layout: google.translate.TranslateElement.InlineLayout.VERTICAL},
		        'google_translate_element');
		    }
		</script>	

		<h2>Benefits of Renewable Energy</h2>
		<div class="EducationCardContainer RecipeCardsContainer">
			<div class="RecipeCardCR EducationCardCR">
				<h3>Solar-Powered Kitchens</h3>
				<img src="EducationalResources/Image/solarkitchen.jpg" alt="Educational Resource Image">
				<div class="RecipeCardText">
					Discover how solar energy powers kitchen appliances—solar ovens, stoves, and more—providing a clean, 
					sustainable way to cook while cutting carbon emissions. <br>
					Learn more in the PDF!
				</div>
				<a href="EducationalResources/PDF/Solar.pdf" target="_blank" class="btnView">View PDF</a>
				<?php
					if (isset($_SESSION['user_id'])) {
						// code...
						echo '<a href="EducationalResources/PDF/Solar.pdf" download="Solar.pdf" class="btnDownload">Download PDF</a>';
					}
				?>				
			</div>

			<div class="RecipeCardCR EducationCardCR">
				<h3>Cooking with Wind</h3>
				<img src="EducationalResources/Image/windsystem.jpg" alt="Educational Resource Image">
				<div class="RecipeCardText">
					See how wind power supports kitchens and food processing, delivering a cleaner,
					 sustainable path for cooking and production across the globe. <br>
					Learn more in the PDF! 
				</div>
				<a href="EducationalResources/PDF/CookingwithWind.pdf" target="_blank" class="btnView">View PDF</a>
				<?php
					if (isset($_SESSION['user_id'])) {
						// code...
						echo '<a href="EducationalResources/PDF/CookingwithWind.pdf" download="CookingwithWind.pdf" class="btnDownload">Download PDF</a>';
					}
				?>
				
			</div>

			<div class="RecipeCardCR EducationCardCR">
				<h3>Biogas</h3>
				<img src="EducationalResources/Image/biogas.webp" alt="Educational Resource Image">
				<div class="RecipeCardText">
					Find out how food waste becomes biogas—a renewable cooking fuel that cuts waste and
					 carbon emissions, making everyday cooking more sustainable. <br>
					Learn more in the PDF! 
				</div>
				<a href="EducationalResources/PDF/Biogas.pdf" target="_blank" class="btnView">View PDF</a>
				<?php
					if (isset($_SESSION['user_id'])) {
						// code...
						echo '<a href="EducationalResources/PDF/Biogas.pdf" download="Biogas.pdf" class="btnDownload">Download PDF</a>';
					}
				?>
				
			</div>

			<div class="RecipeCardCR EducationCardCR InfographicER">
				<h3>Renewable Energy Types</h3>
				<img src="EducationalResources/Image/infoType.jpg" alt="Educational Resource Infographic Image">
				<?php
					if (isset($_SESSION['user_id'])) {
						// code...
						echo '<a href="EducationalResources/Image/infoType.jpg" download="infoType.jpg" 
						class="btnDownload">Download Image</a>';
					}
				?>
				
			</div>

            <div class="RecipeCardCR EducationCardCR InfographicER">
				<h3>About Renewable Energy</h3>
				<img src="EducationalResources/Image/aboutEnergy.jpg" alt="Educational Resource Infographic Image">
				<?php
					if (isset($_SESSION['user_id'])) {
						// code...
						echo '<a href="EducationalResources/Image/aboutEnergy.jpg" download="aboutEnergy.jpg" 
						class="btnDownload">Download Image</a>';
					}
				?>
				
			</div>

			<div class="RecipeCardCR EducationCardCR InfographicER">
				<h3>Pros & Cons of Solar</h3>
				<img src="EducationalResources/Image/Pros and Cons.webp" alt="Educational Resource Infographic Image">
				<?php
					if (isset($_SESSION['user_id'])) {
						// code...
						echo '<a href="EducationalResources/Image/Pros and Cons.webp" download="Pros and Cons.webp"
						 class="btnDownload">Download Image</a>';
					}
				?>
				
			</div>
		</div>
	</section>
	<section class="VideosCRSection VideosERSection">
		<h2>Videos on Renewable Energy</h2>

		<div class="VideosContainer">
			<div class="VideoDiv VideoDivER">
				<h3>Solar Power</h3>
				<video controls muted loop>
				  <source src="EducationalResources/Video/SolarSystem.mp4" type="video/mp4">
				  Your browser does not support the video tag.
				</video>
				<br>

				<?php
					if (isset($_SESSION['user_id'])) {
						// code...
						echo '<a href="EducationalResources/Video/SolarSystem.mp4" download="SolarSystem.mp4" class="btnDownload">Download Video</a>';
					}
				?>
				
			</div>

			<div class="VideoDiv VideoDivER">
				<h3>Wind Power</h3>
				<video controls muted loop>
				  <source src="EducationalResources/Video/windsystem.mp4" type="video/mp4">
				  Your browser does not support the video tag.
				</video>
				<br>
				<?php
					if (isset($_SESSION['user_id'])) {
						// code...
						echo '<a href="EducationalResources/Video/windsystem.mp4" download="windsystem.mp4" class="btnDownload">Download Video</a>';
					}
				?>
				
			</div>

			<div class="VideoDiv VideoDivER">
				<h3>Biomass Fuel</h3>
				<video controls muted loop>
				  <source src="EducationalResources/Video/biomass fuel.mp4" type="video/mp4">
				  Your browser does not support the video tag.
				</video>
				<br>
				<?php
					if (isset($_SESSION['user_id'])) {
						// code...
						echo '<a href="EducationalResources/Video/biomass fuel.mp4" download="biomass fuel.mp4" class="btnDownload">Download Video</a>';
					}
				?>
				
			</div>
		</div>
	</section>
    </div>

	<?php
		include('Footer.php');
	?>

</body>
</html>



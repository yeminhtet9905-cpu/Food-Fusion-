<?php
	include('Connection.php');
	session_start();
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>About Us</title>
	<link rel="stylesheet" type="text/css" href="style.css?v=<?php echo time(); ?>">
	 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
	<?php 
		include('UserNavBar.php');
	?>
	<main class="about-page">
		<section class="about-hero">
			<div class="about-hero__content">
				<p class="eyebrow">FoodFusion</p>
				<h1>Where home kitchens spark global flavors.</h1>
				<p>We are a community of curious cooks and storytellers who believe every dish has a tale waiting to be shared. From family recipes to inventive twists, FoodFusion keeps your table inspired all year round.</p>
			</div>
		</section>

		<section class="about-mission">
			<div class="about-section__media">
				<img src="Background_Photos/built_on.webp" alt="Fresh ingredients on a kitchen counter">
			</div>
			<div class="about-section__text">
				<h2>Our Mission</h2>
				<p>FoodFusion exists to empower every home cook — from the first-time experimenter to the seasoned host — with recipes, techniques, and stories that honor authenticity and exploration. We celebrate the cultures that shape cuisine and invite our members to experiment with confidence.</p>
				<ul>
					<li>Curated lessons and recipes that demystify complex dishes.</li>
					<li>Seasonal menus that highlight regional ingredients and traditions.</li>
					<li>A supportive space to share successes, learn from missteps, and grow.</li>
				</ul>
			</div>
		</section>
		<section class="about-values">
			<div class="section-heading">
				<p class="eyebrow">What drives us</p>
				<h2>Core Values</h2>
				<p>Every initiative we launch is rooted in these promises to our community.</p>
			</div>
			<div class="values-grid">
				<article class="value-card">
					<h3>Inclusivity</h3>
					<p>We amplify diverse voices and cuisines, ensuring every member sees their heritage reflected.</p>
				</article>
				<article class="value-card">
					<h3>Curiosity</h3>
					<p>We encourage fearless experimentation, blending traditions with new techniques.</p>
				</article>
				<article class="value-card">
					<h3>Generosity</h3>
					<p>We share knowledge openly so everyone grows, from prep tips to plating secrets.</p>
				</article>
			</div>
		</section>
		<section class="about-team">
			<div class="about-section__text">
				<p class="eyebrow">Our Team</p>
				<h2>Guided by creators who cook with heart.</h2>
				<p>Our collective blends culinary educators, digital storytellers, and community hosts. Together, we test every recipe, film step-by-step walkthroughs, and host live cook-alongs that bring members into our test kitchen.</p>
				<div class="team-grid">
					<div>
						<h3>Recipe Studio</h3>
						<p>Chef mentors develop approachable formats and troubleshoot your kitchen questions in real time.</p>
					</div>
					<div>
						<h3>Community Crew</h3>
						<p>Hosts moderate forums, highlight member creations, and connect cooks for regional meetups.</p>
					</div>
				</div>
			</div>
			<div class="about-section__media">
				<img src="Background_Photos/our_team.webp" alt="FoodFusion creative team collaborating in a studio">
			</div>
		</section>

		<section class="about-cta">
			<div class="about-cta__content">
				<h2>Come cook with us.</h2>
				<p>Join FoodFusion and get weekly recipes, technique deep-dives, and community events tailored to your interests.</p>
				<a href="UserRegister.php" class="btnPrimary">Join the community</a>
			</div>
		</section>
	</main>
	<?php
		include('Footer.php');
	?>
</body>
</html>













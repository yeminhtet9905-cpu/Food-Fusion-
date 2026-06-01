<?php
	include('Connection.php');
	session_start();
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Contact Us</title>
	<link rel="stylesheet" type="text/css" href="style.css">
	 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
	<?php include('UserNavBar.php'); ?>
	<div class="ContactUsPage">
		<div class="ContactLayout">
			<div class="ContactForm">
				<h2>Send Us A Message</h2>
				<form action="ContactUs.php" method="POST">
					<label for="contact-name">Name</label>
					<input id="contact-name" type="text" name="txtName" placeholder="Your name" required>
					<label for="contact-email">Email</label>
					<input id="contact-email" type="email" name="txtEmail" placeholder="Your email" required>
					<label for="contact-message">Message</label>
					<textarea id="contact-message" name="txtMessage" placeholder="Share your thoughts..." required></textarea>
					<input type="submit" name="btnSend" value="Send">
				</form>
			</div>
			<aside class="ContactInfo">
				<h3>Contact Info</h3>
				<ul class="ContactInfoList">
					<li>
						<span class="ContactIcon" aria-hidden="true">
							<svg viewBox="0 0 24 24" role="presentation" focusable="false">
								<path d="M12 2.5c-3.4 0-6.2 2.6-6.2 5.9 0 4.2 4.8 9.9 5.7 10.9.3.4.7.4 1 0 .9-1 5.7-6.7 5.7-10.9 0-3.3-2.8-5.9-6.2-5.9zm0 8.5c-1.4 0-2.5-1-2.5-2.3S10.6 6.4 12 6.4s2.5 1 2.5 2.3S13.4 11 12 11z"/>
							</svg>
						</span>
						<div>
							<p class="ContactLabel">Location</p>
							<p class="ContactValue">Yangon, Myanmar</p>
						</div>
					</li>
					<li>
						<span class="ContactIcon" aria-hidden="true">
							<svg viewBox="0 0 24 24" role="presentation" focusable="false">
								<path d="M3.8 5.5c0-1 1-1.8 2-1.5l3.1.9c.7.2 1.1.9 1 1.6l-.4 2.2c-.1.5.1 1 .5 1.3l2.3 1.6c.3.2.8.2 1.1 0l1.9-1.4c.6-.4 1.4-.3 1.9.2l2 2c.6.6.6 1.6 0 2.2l-1.8 1.8c-.5.5-1.2.7-1.9.5-2-.6-5.9-2-8.8-4.9-2.9-2.9-4.3-6.8-4.9-8.8-.2-.7 0-1.4.5-1.9l1.1-1.1z"/>
							</svg>
						</span>
						<div>
							<p class="ContactLabel">Phone</p>
							<p class="ContactValue">+95 780 688 226</p>
						</div>
					</li>
					<li>
						<span class="ContactIcon" aria-hidden="true">
							<svg viewBox="0 0 24 24" role="presentation" focusable="false">
								<path d="M3.5 6.8c0-.9.7-1.6 1.6-1.6h13.8c.9 0 1.6.7 1.6 1.6v10.5c0 .9-.7 1.6-1.6 1.6H5.1c-.9 0-1.6-.7-1.6-1.6V6.8zm3.2.1l5.3 3.5c.3.2.7.2 1 0l5.3-3.5H6.7zm11.8 1.7l-4.7 3.1c-.9.6-2.1.6-3 0L6 8.6v7.9h12.5V8.6z"/>
							</svg>
						</span>
						<div>
							<p class="ContactLabel">Email</p>
							<p class="ContactValue">Yeminhtet1@gmail.com</p>
						</div>
					</li>
				</ul>
				<div class="ContactSocial">
					<p class="ContactLabel">Follow Us</p>
					<div class="FooterSocialMediaDivcls">
				<a href="https://www.facebook.com" target="_blank"><img src="Icon/facebook.png" alt="facebook icon"></a>
				<a href="https://www.youtube.com" target="_blank"><img src="Icon/youtube.png" alt="youtube icon"></a>
				<a href="https://www.tiktok.com" target="_blank"><img src="Icon/tiktok.png" alt="tiktok icon"></a>
				<a href="https://www.instagram.com" target="_blank"><img src="Icon/social.png" alt="instagram icon"></a>
			</div>
						</a>
					</div>
				</div>
			</aside>
		</div>
	</div>
	<?php include('Footer.php'); ?>
</body>
</html>

<?php

	if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['btnSend'])) {
		// code...
		$username = filter_input(INPUT_POST, "txtName", FILTER_SANITIZE_SPECIAL_CHARS);
		$email = filter_input(INPUT_POST, "txtEmail", FILTER_SANITIZE_EMAIL);
		$message = filter_input(INPUT_POST, "txtMessage", 	FILTER_SANITIZE_SPECIAL_CHARS);

		$insertContactSql = "INSERT into contacttb (Username, UserEmail, Message)
										Values('$username', '$email', '$message')";
		$insertContactResult = mysqli_query($connection,$insertContactSql);

		if ($insertContactResult) {
			// code...
			echo "<script> alert('Message Sent!'); </script>";
			echo "<script> window.location='ContactUs.php' </script>";
			exit();
		}
		else{
			echo "<script> alert('Failed to send. Try again.'); </script>";
			echo "<script> window.location='ContactUs.php' </script>";
			exit();
		}


	}

?>
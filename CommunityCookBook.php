<?php
	include('Connection.php');
	session_start();
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Community Cookbook</title>
	<link rel="stylesheet" type="text/css" href="style.css?v=<?php echo time(); ?>">

</head>
<body>
	<?php
		include('UserNavBar.php');
	?>


	<section class="CookbookShareSection">
		<button type="button" class="CookbookOpenModalBtn" id="openShareModal">Share to Community</button>

		<div class="CookbookModal" id="shareModal">
			<div class="CookbookModal__backdrop"></div>
			<div class="CookbookModal__dialog">
				<div class="CookbookModal__header">
					<h3>Share to Community</h3>
					<button type="button" class="CookbookModal__close" id="closeShareModal" aria-label="Close">&#10005;</button>
				</div>
				<div class="CookbookPostForm">
					<form action="CookbookProcess.php" method="POST" enctype="multipart/form-data">
						<label class="lblContentType">Select Content Type To Post</label>
						<select name="selShareType">
							<option value="Recipe">Recipe</option>
							<option value="Tip">Tip</option>
							<option value="Experience">Experience</option>
						</select>
						<br><br>

						<label for="shareImage" class="lblPostImage">Upload Image</label>
						<input type="file" name="shareImage" id="shareImage" accept="image/*" required>
						<br><br>

						<label for="txtShareTitle" class="lblPostTitle">Title</label>
						<input type="text" name="txtShareTitle" id="txtShareTitle" autocomplete="off" required>
						<br><br>

						<textarea name="txtSharePost" class="CookbookTextArea" placeholder="Type your content here .." required></textarea>
						<br><br>
				
						<?php
							if (isset($_SESSION['user_id'])) {
								// code...
								echo "<input type='submit' name='btnSubmitCC' value='Submit'>";
							}
						?>
					</form>
				</div>
			</div>
		</div>
	</section>


<?php
	$selectQuery = "SELECT * FROM communitycookbooktb WHERE status='active' ORDER BY ID DESC";
	$result = mysqli_query($connection, $selectQuery);
	$rows = mysqli_num_rows($result);

	echo"<div class='CommunityFeedContainer'>
		 <h2>Community Feed</h2>";

	for ($i=0; $i < $rows; $i++) { 
		// code...
		$arrayCC = mysqli_fetch_array($result);
		$postID = $arrayCC['ID'];
		$title = $arrayCC['Title'];
		$sharedPost = $arrayCC['Post'];
		$type = $arrayCC['Type'];
		$userID = $arrayCC['UserID'];
		$likeCount = $arrayCC['LikeCount'];
		$image = htmlspecialchars($arrayCC['Image']);

		$usernameQuery = "SELECT * FROM registertb WHERE UserID=$userID";
		$usernameResult = mysqli_query($connection, $usernameQuery);
		$userArray  = mysqli_fetch_array($usernameResult);

		$username = $userArray['Firstname'] . ' ' . $userArray['Lastname'];

		$commentSelectSQL = "SELECT * FROM userinteractiontb Where PostID = $postID";
		$commentSelectResult = mysqli_query($connection, $commentSelectSQL);


		echo "	<div class='CookbookPostCard'>
					<h3> <span>&#128100;</span>$username";

					if (isset($_SESSION['user_id'])) {
						// code...
						$currentUser = $_SESSION['user_id'] ?? 'Guest';
		
						if ($currentUser === $userID) {
	    		echo "  <form action='DeleteProcess.php' method='POST'>
								 <button title='Delete' class='action-delete-btn' name='btnDelete' value='$postID'>&#128465;&#65039;</button>
						</form>";
						}
					}
						
		echo "		</h3>
				<p class='CookbookPostTitle'>$title ($type) </p>";

		if (!empty($image)) {
			echo "		<div class='CookbookPostImageWrapper'>
				<img src='$image' alt='Community post image' class='CookbookPostImage'>
			</div>";
		}

		echo "		<p class='CookbookPostContent'> $sharedPost </p>";

					if (isset($_SESSION['user_id'])) {
						// code...
						echo " 

							<div class='CookbookActions'>

								<form action='UserInteractionProcess.php' method='POST'>
									<input type='hidden' name='txtPostID' value='" . $postID . "'>
							 		<button class='btnCookbookLike' type='submit' name='btnLove'>&#10084; <span class='cookbookLikeCount'> $likeCount </span></button>
							 	</form>	

								<form action='UserInteractionProcess.php' method='POST' class='CookbookCommentForm'>
									<input type='hidden' name='txtPostID' value='" . $postID . "'>
									<input type='text' name='txtComment' class='CookbookCommentInput' placeholder='Add a comment...' autocomplete='off' required>
									<button type='submit' name='btnCommentSubmit' title='Submit' class='btnCookbookCommentSubmit'>&#128640;</button>	
								</form>
							</div>";
					}

				echo 	"<div class='CookbookCommentSection'>";
				echo 	"<h4 class='CookbookCommentHeader'>&#128172; Comments</h4>";
							while ($commentArray = mysqli_fetch_array($commentSelectResult)) {
								// code...
								echo "<div class='CookbookCommentItem'>
						            <div class='CookbookCommenter'> <span class='CookbookCommenterIcon'>&#128100;</span> " . htmlspecialchars($commentArray['Username']) . "</div>
						            <div class='CookbookCommentText'>" . htmlspecialchars($commentArray['Comment']) . "</div>
							          </div>";
							}	
				echo 	"</div>";		

		echo"	</div>";
	}
	echo "</div>";
?>

<script type="text/javascript">
	document.querySelectorAll('.btnCookbookLike').forEach(button => {
	  	button.addEventListener('click', function(e) {
		    this.classList.toggle('liked');
		});
	});
</script>

<script>
	const shareModal = document.getElementById('shareModal');
	const openShareModalBtn = document.getElementById('openShareModal');
	const closeShareModalBtn = document.getElementById('closeShareModal');
	const shareBackdrop = shareModal ? shareModal.querySelector('.CookbookModal__backdrop') : null;

	function openShareModal() {
		if (shareModal) {
			shareModal.classList.add('open');
			document.body.style.overflow = 'hidden';
		}
	}

	function closeShareModal() {
		if (shareModal) {
			shareModal.classList.remove('open');
			document.body.style.overflow = '';
		}
	}

	if (openShareModalBtn) {
		openShareModalBtn.addEventListener('click', openShareModal);
	}

	if (closeShareModalBtn) {
		closeShareModalBtn.addEventListener('click', closeShareModal);
	}

	if (shareBackdrop) {
		shareBackdrop.addEventListener('click', closeShareModal);
	}

	document.addEventListener('keydown', (e) => {
		if (e.key === 'Escape') {
			closeShareModal();
		}
	});

  document.querySelectorAll(".btnCookbookLike").forEach(button => {
    button.addEventListener("click", function () {
      localStorage.setItem("scrollPos", window.scrollY);
    });
  });

  document.querySelectorAll(".btnCookbookCommentSubmit").forEach(button => {
    button.addEventListener("click", function () {
      localStorage.setItem("scrollPos", window.scrollY);
    });
  });

  window.addEventListener("load", function () {
    const scrollPos = localStorage.getItem("scrollPos");
    if (scrollPos !== null) {
      window.scrollTo(0, parseInt(scrollPos));
      localStorage.removeItem("scrollPos");
    }
  });
</script>

	<?php
		include('Footer.php');
	?>
</body>
</html>
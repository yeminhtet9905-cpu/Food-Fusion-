<?php
    if (isset($_POST['btnAcceptCookies'])) {
        // code...
        setcookie("cookie_accepted", "consent_given", time() + 120, "/");
        header("Location: " .$_SERVER['PHP_SELF']);
        exit();
    }
?>
<?php
    include('Connection.php');
    session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Homepage</title>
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


    <section class="HomePageFirstSection">
        <div id="RegisterModal" class="ModalPopUp">
              <div class="ModalContent">
                <span id="CloseModal" class="CloseButton">&times;</span>
                <div id="ModalBody"></div>
              </div>
        </div>

        <div class="MissionIntro">
            <h1 class="WelcomeTitle">Welcome to FoodFusion</h1>
            Bringing together flavors from every corner of the globe,<span>FoodFusion</span> 
           is dedicated to delighting your taste buds with creative, fresh, and diverse culinary experiences.
        </div>
  
</div>
</section>


<section class="CulinaryTrendsSection">
        <h2>Culinary Trends</h2>
        <div class="CulinaryTrendsDiv">
            <div class="TrendCard">
              <img src="Background_Photos/plantpower.jpg" alt="Trend Card">
              <h1>Plant-Powered</h1>
              <p>Plant-powered cooking highlights wholesome, nutrient-dense dishes made entirely from plant ingredients.
               From rich lentil stews to colorful grain bowls, it offers a delicious and sustainable eating style — ideal
           for vegans, vegetarians, or anyone wanting to explore meat-free meals.</p>
            </div>

            <div class="TrendCard">
              <img src="Background_Photos/Global_food.jpg" alt="Trend Card">
              <h1>Global Fusion</h1>
              <p>Global fusion blends flavors from different cultures to craft exciting new dishes. Imagine Korean BBQ tacos,
               sushi burritos, or pasta infused with Indian spices — bold creations that cross borders and surprise your palate
                with unique combinations.</p>
            </div>

            <div class="TrendCard">
              <img src="Background_Photos/Gut_Friendly.jpg" alt="Trend Card">
              <h1>Gut-Friendly</h1>
              <p>Gut-friendly cuisine features foods rich in probiotics, fiber, and natural ingredients that boost digestion and 
              overall wellness. Fermented favorites like kimchi, yogurt bowls, and kombucha-infused drinks are not only
               popular — they’re delicious and great for your health as well.</p>
            </div>
        </div>
    </section>

    <section class="HomePageFeaturedRecipes">
        <h2 class="FeaturedRcpHeader">Featured Recipes</h2>
        <div id="RecipeModal" class="RecipeModalPopUp">
          <div class="RecipeModalContent">
            <span id="CloseRecipeModal" class="RecipeCloseButton">&times;</span>
            <div id="RecipeModalBody"></div>
          </div>
        </div>
        <?php
            $filterQuery = "SELECT * FROM recipecollectiontb LIMIT 3";
            $filterResult= mysqli_query($connection, $filterQuery);
            $filteredRows = mysqli_num_rows($filterResult);

            echo '<div class="RecipesDiv">';

            for ($i=0; $i < $filteredRows; $i++) { 
            // code...
                $recipeArray = mysqli_fetch_array($filterResult);
                $recipeID = $recipeArray['RecipeID'];
                $foodTitle = $recipeArray['Title'];
                $foodDescription = $recipeArray['Description'];
                $foodImage = $recipeArray['Image'];
                // Check if image exists, use placeholder if not
                if (empty($foodImage) || !file_exists($foodImage)) {
                    $foodImage = 'Background_Photos/RecipePage.jpg';
                }
                $difficulty = max(0, min(5, (int) $recipeArray['Difficulty']));
                $cuisineType = $recipeArray['CuisineType'];
                $dietaryPreference = $recipeArray['DietaryPreference'];
                $recipe = $recipeArray['Recipe'];
                $timeRequired = $recipeArray['TimeRequired'];
            
            echo    '<div class="RecipeContainer">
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
            echo '</div>';
        ?>

    </section>
    <section class="EventsCarouselSection">
        <h2>Upcoming Cooking Events</h2>
        <div class="SlideshowContainer">
                    <div class="Slides Fading">
                        <div class="CarouselCounter">1 / 3</div>
                        <img src="Background_Photos/Prime_catering.jpg" alt="Cooking Event">
                        <div class="EventText">
                                <span>October 21-23</span> <br>
                                Autumn Tasting Showcase <br>
                                Chef Collaboration Night
                        </div>
                    </div>
                    <div class="Slides Fade">
                        <div class="CarouselCounter">2 / 3</div>
                        <img src="Background_Photos/BARO.jpg" alt="Cooking Event">
                        <div class="EventText">
                                <span>Enroll by November 5</span> <br>
                                  November 12 & 13 Sessions
                   Hands-On Pasta Workshop <br>
                                   </div>
                    </div>
                    <div class="Slides Fade">
                        <div class="CarouselCounter">3 / 3</div>
                        <img src="Background_Photos/Children-Chefs.jpg" alt="Cooking Event">
                        <div class="EventText">
                                <span>December 8-10</span> <br>
                                Junior Global Kitchen Camp <br>
                                Ages 8-13 Welcome
                       </div>
          </div>

          <a class="btnPrevious" onclick="MoveSlides(-1)">&#10094;</a>
          <a class="btnNext" onclick="MoveSlides(1)">&#10095;</a>
        </div>
        <br>
        <div class="DotsDiv">
          <span class="Dot" onclick="CurrentSlideImage(1)"></span>
          <span class="Dot" onclick="CurrentSlideImage(2)"></span>
          <span class="Dot" onclick="CurrentSlideImage(3)"></span>
        </div>
    </section>
    <?php if (!isset($_COOKIE['cookie_accepted'])): ?>
                <div class="CookieBanner">
                    <p class="CookieText">
                        We use cookies to enhance your experience. By continuing to use this site, 
                        you accept our cookie policy. <a href="CookiePolicy.php">Learn More</a>
                    </p>
                    <form method="POST">
                        <button type="submit" name="btnAcceptCookies" class="btnAcceptCookies">Accept</button>
                    </form>
                </div>
    <?php endif; ?>
<script src="RecipePopUp.js"></script>
<script src="JoinUsPopUp.js"></script>
<script src="LoginPopUp.js"></script>
<script src="Carousel.js"></script>
<script src="CookieBanner.js"></script>

    <?php
        include('Footer.php');
    ?>

</body>
</html>











<?php
header('Content-Type: application/json');
include('Connection.php');

$response = ['success' => false, 'data' => null, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] == "GET" && isset($_GET['id'])) {
    $recipeID = filter_input(INPUT_GET, "id", FILTER_SANITIZE_NUMBER_INT);
    $recipeID = mysqli_real_escape_string($connection, $recipeID);

    $query = "SELECT * FROM recipecollectiontb WHERE RecipeID = '$recipeID'";
    $result = mysqli_query($connection, $query);

    if ($result && mysqli_num_rows($result) == 1) {
        $recipe = mysqli_fetch_assoc($result);
        
        // Check if image exists, use placeholder if not
        $imagePath = $recipe['Image'];
        if (empty($imagePath) || !file_exists($imagePath)) {
            $imagePath = 'Background_Photos/RecipePage.jpg';
        }
        
        $response['success'] = true;
        $response['data'] = [
            'RecipeID' => $recipe['RecipeID'],
            'Title' => htmlspecialchars_decode($recipe['Title']),
            'Description' => htmlspecialchars_decode($recipe['Description']),
            'Image' => $imagePath,
            'Difficulty' => $recipe['Difficulty'],
            'CuisineType' => htmlspecialchars_decode($recipe['CuisineType']),
            'DietaryPreference' => htmlspecialchars_decode($recipe['DietaryPreference']),
            'Recipe' => $recipe['Recipe'],
            'TimeRequired' => htmlspecialchars_decode($recipe['TimeRequired'])
        ];
    } else {
        $response['message'] = 'Recipe not found.';
    }
} else {
    $response['message'] = 'Invalid request.';
}

echo json_encode($response);
?>

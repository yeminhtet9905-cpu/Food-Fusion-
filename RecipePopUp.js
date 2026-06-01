document.addEventListener('DOMContentLoaded', function() {
    const recipeModal = document.getElementById('RecipeModal');
    const recipeModalBody = document.getElementById('RecipeModalBody');
    const closeRecipeBtn = document.getElementById('CloseRecipeModal');
    const viewRecipeButtons = document.querySelectorAll('.btnViewRecipe');

    function openRecipeModal(html) {
        if (!recipeModal || !recipeModalBody) return;
        recipeModalBody.innerHTML = html;
        recipeModal.style.display = 'block';
        document.body.style.overflow = 'hidden';
    }

    function closeRecipeModal() {
        if (!recipeModal || !recipeModalBody) return;
        recipeModal.style.display = 'none';
        recipeModalBody.innerHTML = '';
        document.body.style.overflow = '';
    }

    // Generate star rating HTML
    function generateStars(difficulty) {
        let stars = '';
        for (let i = 0; i < 5; i++) {
            if (i < difficulty) {
                stars += '&#9733;'; // filled star
            } else {
                stars += '&#9734;'; // empty star
            }
        }
        return stars;
    }

    // Format recipe instructions
    function formatRecipe(recipeText) {
        if (!recipeText) return '<p>No instructions available.</p>';
        
        // Split by newlines and create list items
        const lines = recipeText.split(/\n+/).filter(line => line.trim() !== '');
        
        if (lines.length > 1) {
            return '<ol class="RecipeInstructions">' + 
                lines.map(line => '<li>' + line.trim() + '</li>').join('') + 
                '</ol>';
        }
        return '<p>' + recipeText + '</p>';
    }

    // Fetch recipe details
    function fetchRecipeDetails(recipeId) {
        fetch('GetRecipeDetails.php?id=' + recipeId)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.data) {
                    const recipe = data.data;
                    const html = `
                        <div class="RecipeDetailPopup">
                            <div class="RecipeDetailHeader">
                                <img src="${recipe.Image}" alt="${recipe.Title}" class="RecipeDetailImage">
                                <div class="RecipeDetailInfo">
                                    <h2>${recipe.Title}</h2>
                                    <p class="RecipeDetailMeta">
                                        <span class="CuisineTag">${recipe.CuisineType}</span>
                                        <span class="DietaryTag">${recipe.DietaryPreference}</span>
                                    </p>
                                    <p class="RecipeDetailDifficulty">
                                        <strong>Difficulty:</strong> ${generateStars(recipe.Difficulty)}
                                    </p>
                                    <p class="RecipeDetailTime">
                                        <strong>Time Required:</strong> ${recipe.TimeRequired}
                                    </p>
                                </div>
                            </div>
                            <div class="RecipeDetailBody">
                                <h3>Description</h3>
                                <p>${recipe.Description}</p>
                                <h3>Instructions</h3>
                                ${formatRecipe(recipe.Recipe)}
                            </div>
                        </div>
                    `;
                    openRecipeModal(html);
                } else {
                    openRecipeModal('<p class="RecipeError">Failed to load recipe details. Please try again.</p>');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                openRecipeModal('<p class="RecipeError">An error occurred while loading the recipe.</p>');
            });
    }

    // Add click event listeners to all View Recipe buttons
    viewRecipeButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const recipeId = this.getAttribute('data-id');
            if (recipeId) {
                fetchRecipeDetails(recipeId);
            }
        });
    });

    // Close modal when clicking the close button
    if (closeRecipeBtn) {
        closeRecipeBtn.addEventListener('click', closeRecipeModal);
    }

    // Close modal when clicking outside the modal content
    if (recipeModal) {
        recipeModal.addEventListener('click', function(e) {
            if (e.target === recipeModal) {
                closeRecipeModal();
            }
        });
    }

    // Close modal when pressing Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && recipeModal && recipeModal.style.display === 'block') {
            closeRecipeModal();
        }
    });
});

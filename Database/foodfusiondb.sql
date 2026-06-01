-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 10, 2026 at 03:19 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `foodfusiondb`
--

-- --------------------------------------------------------

--
-- Table structure for table `admintb`
--

CREATE TABLE `admintb` (
  `AdminID` int(11) NOT NULL,
  `AdminName` varchar(50) DEFAULT NULL,
  `Email` varchar(50) DEFAULT NULL,
  `Password` varchar(50) NOT NULL,
  `Status` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admintb`
--

INSERT INTO `admintb` (`AdminID`, `AdminName`, `Email`, `Password`, `Status`) VALUES
(1, 'Admin77', 'admin@gmial.com', '12345678', 'active '),
(2, 'YE MIN HTET', 'Yeminhtet1@gmail.com', '12345678', 'active ');

-- --------------------------------------------------------

--
-- Table structure for table `communitycookbooktb`
--

CREATE TABLE `communitycookbooktb` (
  `ID` int(11) NOT NULL,
  `Title` varchar(50) NOT NULL,
  `Post` text NOT NULL,
  `Type` varchar(15) NOT NULL,
  `UserID` int(11) NOT NULL,
  `status` varchar(15) NOT NULL DEFAULT 'active',
  `LikeCount` int(11) NOT NULL DEFAULT 0,
  `Image` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `communitycookbooktb`
--

INSERT INTO `communitycookbooktb` (`ID`, `Title`, `Post`, `Type`, `UserID`, `status`, `LikeCount`, `Image`) VALUES
(1, 'Rest Meat Before Serving', 'Allow cooked meat to rest briefly before cutting. This gives the juices time to spread evenly, resulting in a softer texture and richer flavor. Slicing immediately can cause moisture to escape and make the meat dry.', 'Tip', 6, 'active', 3, 'RecipeImages/Resting_meat.jpg'),
(2, 'My First Time Cooking Steak', 'I tried cooking steak at home for the first time using FoodFusion videos. The tips on heat control really helped me. The steak turned out juicy and flavorful, and I feel more confident cooking now.', 'Experience', 5, 'active', 3, 'RecipeImages/steak.avif'),
(3, 'Easy Garlic Butter Pasta', 'This is a quick and simple pasta recipe made with garlic, butter, and a touch of herbs. It’s perfect for busy days and can be customised with vegetables or chicken.', 'Recipe', 2, 'active', 3, 'RecipeImages/PastawithGarlic.jpg'),
(4, 'Keep Herbs Fresh Longer', 'Wrap fresh herbs in a slightly damp paper towel and store them in the fridge. This keeps them fresh for several extra days.', 'Tip', 4, 'active', 3, 'RecipeImages/keepHerbs.webp'),
(5, 'Garlic Butter Chicken', 'This garlic butter chicken recipe is simple and perfect for a quick homemade meal. Chicken pieces are pan-fried until golden, then cooked with butter, garlic, and a light seasoning. It tastes rich but uses very few ingredients. This dish goes well with rice, pasta, or vegetables and is great for busy weekdays.', 'Recipe', 3, 'active', 3, 'RecipeImages/GBChicken.jpg'),
(6, 'Creamy Mushroom', 'This is a quick and comforting pasta recipe that is perfect for busy days. The dish is made with sautéed mushrooms, garlic, fresh cream, and simple seasonings. It takes less than 30 minutes to prepare and works well as both lunch and dinner. You can also add chicken or vegetables if you like. This recipe is beginner-friendly and very flavorful.', 'Recipe', 1, 'active', 4, 'RecipeImages/Mushroom.jpg'),
(8, 'Classic Homemade Beef Burger', 'A juicy and flavour-packed homemade beef burger made with seasoned ground beef, grilled to perfection and served in a soft toasted bun. This classic hamburger is topped with fresh lettuce, ripe tomatoes, onions, and melted cheese, making it a satisfying meal for any occasion. Easy to prepare and customisable with your favourite sauces and toppings, this recipe is perfect for quick lunches, family dinners, or weekend cookouts.', 'Recipe', 9, 'active', 1, 'RecipeImages/cc_695ffd8f907295.08248903.webp');

-- --------------------------------------------------------

--
-- Table structure for table `contacttb`
--

CREATE TABLE `contacttb` (
  `ContactId` int(11) NOT NULL,
  `Username` varchar(50) NOT NULL,
  `UserEmail` varchar(100) NOT NULL,
  `Message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contacttb`
--

INSERT INTO `contacttb` (`ContactId`, `Username`, `UserEmail`, `Message`) VALUES
(1, 'Daniel Smith', 'danielsmith@gmail.com', 'Hello FoodFusion team,I really enjoy using FoodFusion. The recipes are clear and easy to follow. Great work!'),
(2, 'Emily Johnson', 'emilyjohnson@email.com', 'Great platform for cooking lovers. Please add more international dishes?'),
(3, 'Michael Brown', 'michaelbrown@gmail.com', 'The educational resources are very helpful and informative. Thank you, FoodFusion team.'),
(4, 'Sarah Wilson', 'sarah.wilson@gmail.com', 'The website is easy to use. It would be nice to have more dessert recipes.'),
(5, 'James Taylor', 'jamestaylor@gmail.com', 'FoodFusion works smoothly on my device. The login process was quick and simple.Thank you for providing such a user-friendly and enjoyable cooking platform.'),
(6, 'Raymond Hugo', 'Rhugo@gmail.com', 'I have an enquiry about sharing my own recipes on the platform. Please advise.'),
(7, 'Hugo Vardy', 'hugovardy@gmail.com', 'I really enjoy using FoodFusion. The recipes are easy to follow and the videos are very helpful. Keep up the great work!');

-- --------------------------------------------------------

--
-- Table structure for table `recipecollectiontb`
--

CREATE TABLE `recipecollectiontb` (
  `RecipeID` int(11) NOT NULL,
  `Title` varchar(100) NOT NULL,
  `Description` text NOT NULL,
  `Image` text NOT NULL,
  `Difficulty` int(11) NOT NULL,
  `CuisineType` varchar(50) NOT NULL,
  `DietaryPreference` varchar(60) NOT NULL,
  `Recipe` text NOT NULL,
  `TimeRequired` varchar(20) NOT NULL,
  `status` varchar(15) NOT NULL DEFAULT 'active',
  `AdminID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `recipecollectiontb`
--

INSERT INTO `recipecollectiontb` (`RecipeID`, `Title`, `Description`, `Image`, `Difficulty`, `CuisineType`, `DietaryPreference`, `Recipe`, `TimeRequired`, `status`, `AdminID`) VALUES
(1, 'Salmon Poke Bowl', 'A fresh and flavorful salmon poke bowl made with sushi-grade salmon, steamed rice, and colorful toppings like avocado, cucumber, and sesame seeds. This dish is light, healthy, and perfect for seafood lovers looking for a refreshing meal.', 'RecipeImages/Japanese_food_recipe.webp', 4, 'Japanese', 'Pescatarian, Healthy', 'Cook and cool the sushi rice according to package instructions.\r\n\r\nDice fresh sushi-grade salmon into bite-sized cubes.\r\n\r\nPrepare toppings by chopping avocado, cucumber, and spring onions.\r\n\r\nIn a bowl, mix salmon with soy sauce, sesame oil, and a pinch of salt.\r\n\r\nPlace rice in a serving bowl and arrange salmon and toppings on top.\r\n\r\nGarnish with sesame seeds and optional spicy mayo or chili sauce.\r\n\r\nServe fresh and enjoy.', '25 minutes', 'active', 2),
(2, 'Korean Bibimbap Bowl', 'A classic Korean bibimbap bowl featuring steamed rice topped with seasoned vegetables, savory minced beef, and a perfectly soft-boiled egg. This colorful dish is nutritious, satisfying, and full of balanced flavors.', 'RecipeImages/korean_food.jpg', 4, 'Korean', 'High-Protein, Balanced Diet', 'Cook white rice and keep warm.\r\n\r\nJulienne carrots, cucumber, and mushrooms; lightly sauté each separately.\r\n\r\nBlanch spinach and season with sesame oil and salt.\r\n\r\nCook minced beef with soy sauce, garlic, and a little sugar until browned.\r\n\r\nBoil eggs for 6–7 minutes for a soft center, then slice in half.\r\n\r\nArrange rice in a bowl and neatly place vegetables and beef on top.\r\n\r\nFinish with egg halves and sprinkle sesame seeds before serving.', '35 minutes', 'active', 2),
(3, 'Thai Khao Soi Curry Noodles', 'A rich and comforting Northern Thai dish made with egg noodles served in a creamy coconut curry broth. Topped with crispy fried noodles, soft-boiled eggs, fresh herbs, and a squeeze of lime, Khao Soi delivers a perfect balance of spicy, savory, and tangy flavors.', 'RecipeImages/Mohinga.webp', 3, 'Thai (Northern Thailand)', 'Comfort Food', 'Prepare the coconut curry broth by simmering curry paste with coconut milk and stock.\r\n\r\nBoil egg noodles until tender and place them in a serving bowl.\r\n\r\nFry a portion of noodles until crispy for topping.\r\n\r\nPour hot curry broth over the noodles.\r\n\r\nAdd soft-boiled egg halves on top.\r\n\r\nGarnish with crispy noodles, fresh coriander, and sliced lotus root.\r\n\r\nServe with lime wedges on the side.', '40 minutes', 'active', 2),
(5, 'Mapo Tofu', 'A famous Sichuan dish featuring soft tofu cubes cooked in a rich, spicy chili-bean sauce with minced meat and aromatic spices. Mapo Tofu is known for its bold flavors, silky texture, and mouth-tingling heat.', 'RecipeImages/Chinese_food.jpg', 4, 'Chinese (Sichuan)', 'Non-Vegetarian ', 'Cut soft tofu into cubes and blanch briefly in hot water.\r\n\r\nHeat oil in a pan and sauté garlic, ginger, and Sichuan peppercorns.\r\n\r\nAdd minced meat and cook until browned.\r\n\r\nStir in chili bean paste and soy sauce.\r\n\r\nGently add tofu and simmer until the sauce thickens.\r\n\r\nFinish with chili oil and garnish with chopped spring onions.\r\n\r\nServe hot with steamed rice.', '30 minutes', 'active', 2),
(6, 'Pan-Seared Salmon with Crispy Skin', 'A beautifully pan-seared salmon fillet with crispy skin, served over sautéed vegetables and fresh herbs. This dish is light, elegant, and full of natural flavors, making it perfect for a healthy and satisfying meal.', 'RecipeImages/australian_food.avif', 4, 'Western', 'Pescatarian, Healthy', 'Pat the salmon fillet dry and season with salt and black pepper.\r\n\r\nHeat olive oil in a pan over medium-high heat.\r\n\r\nPlace salmon skin-side down and sear until the skin is crispy.\r\n\r\nFlip and cook the other side until the salmon is tender and flaky.\r\n\r\nSauté vegetables lightly with garlic and herbs.\r\n\r\nPlate the vegetables and place the salmon on top.\r\n\r\nGarnish with fresh dill and serve warm.', '25 minutes', 'active', 2),
(7, 'Brazilian Fish Moqueca', 'Moqueca is a traditional Brazilian stew made with tender fish simmered in a rich sauce of tomatoes, coconut milk, onions, and aromatic spices. This comforting dish is vibrant, flavorful, and represents the heart of Brazilian coastal cuisine.', 'RecipeImages/Brazilian_food.avif', 4, 'Brazilian', 'Pescatarian', 'Season fish pieces with salt, garlic, and lime juice.\r\n\r\nHeat oil in a pan and sauté onions, garlic, and bell peppers.\r\n\r\nAdd tomatoes and cook until softened.\r\n\r\nGently place fish into the sauce and pour in coconut milk.\r\n\r\nSimmer on low heat until the fish is tender and cooked through.\r\n\r\nDrizzle with palm oil (optional) for authentic flavor.\r\n\r\nGarnish with fresh coriander and serve hot.', '40 minutes', 'active', 2),
(8, 'Masala Dosa with Chutneys &#38; Sambar ', 'A crispy South Indian rice-lentil crepe filled with spiced potato masala, served with traditional coconut chutneys and flavorful sambar. A classic and beloved South Indian breakfast.', 'RecipeImages/indian-food.jpg', 4, 'South Indian', 'Vegetarian', 'Heat a pan, pour a ladle of dosa batter and spread in a circular motion.\r\n\r\nDrizzle oil around the edges and cook until golden and crispy.\r\n\r\nPrepare potato masala by sautéing onions, spices, and boiled potatoes.\r\n\r\nPlace masala filling in the dosa and fold it.\r\n\r\nServe hot with sambar and assorted chutneys (coconut, tomato & mint/coriander).', '40 minutes', 'inactive', 2),
(9, 'Seafood Paella', 'A flavorful and vibrant Spanish rice dish cooked with shrimp, mussels, chorizo, peas, and aromatic spices  traditionally made in a wide paella pan and served with fresh lemon wedges.', 'RecipeImages/spanish.jpg', 5, 'Spanish', 'Pescatarian', 'Heat oil in a paella pan; sauté onions, garlic, and chorizo.\r\n\r\nAdd rice, smoked paprika, and saffron; stir to coat grains.\r\n\r\nPour in stock and tomatoes; simmer without stirring.\r\n\r\nAdd shrimp and mussels on top; cook until shells open and rice absorbs liquid.\r\n\r\nSprinkle peas and fresh parsley over the top.\r\n\r\nServe hot with lemon wedges.', '60–70 minutes', 'inactive', 2),
(10, 'Seafood Paella', 'A flavorful and vibrant Spanish rice dish cooked with shrimp, mussels, chorizo, peas, and aromatic spices traditionally made in a wide paella pan and served with fresh lemon wedges.', 'RecipeImages/spanish.jpg', 5, 'Spanish', 'Pescatarian', 'Heat oil in a paella pan; sauté onions, garlic, and chorizo.\r\n\r\nAdd rice, smoked paprika, and saffron; stir to coat grains.\r\n\r\nPour in stock and tomatoes; simmer without stirring.\r\n\r\nAdd shrimp and mussels on top; cook until shells open and rice absorbs liquid.\r\n\r\nSprinkle peas and fresh parsley over the top.\r\n\r\nServe hot with lemon wedges.', '60–75 minutes', 'active', 2),
(11, 'Masala Dosa with Chutneys &#38; Sambar', 'A crispy South Indian rice-lentil crepe filled with spiced potato masala, served with traditional coconut chutneys and flavorful sambar. A classic and beloved South Indian breakfast.', 'RecipeImages/indian-food.jpg', 3, 'Indian', 'Vegetarian', 'Heat a pan, pour a ladle of dosa batter and spread in a circular motion.\r\n\r\nDrizzle oil around the edges and cook until golden and crispy.\r\n\r\nPrepare potato masala by sautéing onions, spices, and boiled potatoes.\r\n\r\nPlace masala filling in the dosa and fold it.\r\n\r\nServe hot with sambar and assorted chutneys (coconut, tomato & mint/coriander).', '40 minutes', 'active', 2),
(12, 'Kimchi Cheeseburger', 'A bold and flavorful fusion burger featuring a juicy beef patty topped with melted cheese and spicy sautéed kimchi. Served in a toasted sesame bun with fresh lettuce, this burger combines classic comfort food with Korean-inspired heat.', 'RecipeImages/hamburger_food.webp', 5, 'Korean–American Fusion', 'Non-Vegetarian', 'Season ground beef with salt and pepper and shape into patties.\r\n\r\nGrill or pan-fry the patties until cooked to your desired doneness.\r\n\r\nPlace cheese slices on the patties and let them melt.\r\n\r\nLightly sauté kimchi until warm and slightly caramelized.\r\n\r\nToast the burger buns until golden.\r\n\r\nAssemble the burger with lettuce, beef patty, melted cheese, and kimchi.\r\n\r\nTop with the bun and serve hot.', '20 minutes', 'active', 2),
(13, 'Sausage and Mushroom Pizza', 'A classic oven-baked pizza topped with juicy sausage slices, fresh mushrooms, melted mozzarella cheese, and a rich tomato sauce. Finished with fresh arugula on top, this pizza offers a perfect balance of savory flavors and freshness.', 'RecipeImages/Pizza.jpg', 4, 'Italian', 'Non-Vegetarian', 'Preheat the oven to 220°C (425°F).\r\n\r\nRoll out the pizza dough on a baking tray lined with parchment paper.\r\n\r\nSpread tomato sauce evenly over the dough.\r\n\r\nAdd sliced sausages and mushrooms on top.\r\n\r\nSprinkle generously with mozzarella cheese.\r\n\r\nBake for 12–15 minutes until the crust is golden and cheese is bubbly.\r\n\r\nRemove from oven and top with fresh arugula before serving.', '25 minutes', 'active', 2);

-- --------------------------------------------------------

--
-- Table structure for table `registertb`
--

CREATE TABLE `registertb` (
  `UserID` int(11) NOT NULL,
  `Firstname` varchar(50) NOT NULL,
  `Lastname` varchar(50) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Password` text NOT NULL,
  `status` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registertb`
--

INSERT INTO `registertb` (`UserID`, `Firstname`, `Lastname`, `Email`, `Password`, `status`) VALUES
(1, 'Ye Min', 'Htet', 'yeminhtet@gmail.com', '$2y$10$SWjpu26A33z4fdy.ng..zONKviICWZ48SJJO7VAVu1qk3yCiuBkXm', 'inactive'),
(2, 'Leo ', 'Marphy', 'leomarphy@gmail.com', '$2y$10$a20obHpcWnyOw8aIShwp9uEeQyxWev2azBJHb.y5HraCXYdut2Ae.', 'active'),
(3, 'Jame', 'Hunter', 'jamehunter@gmail.com', '$2y$10$lUMTHuLO4QKTERJMg3GmReLb1.cE6wr6UTQ/Iu0anJ5w7qolwz4BW', 'active'),
(4, 'Harry', 'Ton', 'harryton@gmail.com', '$2y$10$a1dsjCLpXEe4UchFbHJYNuQldB2licsBwRIyg9miEMD3.DYQduqPm', 'active'),
(5, 'Jack', 'Hugo', 'jackhugo@gmail.com', '$2y$10$0XzgHaNwHO9eobzQ3hSwcOF6JpfP9f6JHe/qNvevObU5UpET.4UXW', 'active'),
(6, 'Mr', 'Aung Aung ', 'aung@gmail.com', '$2y$10$amCbyjtMGFgvqAyINhm84OHrmG9z8YbN2pqYGN52VEylgzn7YfEl2', 'active'),
(7, 'Raymond ', 'Marphy', 'raymond@gmail.com', '$2y$10$EWaCVl1iQuEwpSLBZMoJa.Q2K2EujEJx0bcg9B6UpBPQ0TPUxmt6C', 'active'),
(8, 'Kio', 'Max', 'kiomax@gmail.com', '$2y$10$pyLfPSPv/NOMMKEuuRu8DOI.a5OxUwG1spWjks3LxXQuTKQIcdDZy', 'active'),
(9, 'Marco', 'Rice', 'marcorice@gmail.com', '$2y$10$//0NRs.xK3NZOh3APPlVnu5tHUtIPsTmJQrYsOL1xtU1yaAvdZaZe', 'active'),
(10, 'Hugo', 'Vardy', 'hugovardy@gmail.com', '$2y$10$9H6isLtfwIOcXMaibmQZvOZXVzIGTsGQa/OhQkfGXNHNDG1mwKPJK', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `userinteractiontb`
--

CREATE TABLE `userinteractiontb` (
  `ID` int(11) NOT NULL,
  `Comment` text NOT NULL,
  `Username` varchar(50) NOT NULL,
  `PostID` int(11) NOT NULL,
  `UserID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `userinteractiontb`
--

INSERT INTO `userinteractiontb` (`ID`, `Comment`, `Username`, `PostID`, `UserID`) VALUES
(1, 'I really needed it! Thanks for the tip!', 'Jack Hugo', 1, 5),
(2, 'Nice experience. Practice makes perfect!', 'Leo  Marphy', 2, 2),
(3, 'Great job! Cooking steak at home is very rewarding.', 'Harry Ton', 2, 4),
(4, 'This looks so easy! I’ll try it for dinner tonight.', 'Harry Ton', 3, 4),
(5, 'This tip will save a lot of food waste.', 'Jame Hunter', 4, 3),
(6, 'This looks very easy to make. I like recipes that don’t need many ingredients. I will try it this weekend.', 'Ye Min Htet', 5, 1),
(7, 'This recipe sounds delicious and easy to make. I will definitely try it this weekend!', 'Harry Ton', 6, 4),
(10, 'That sounds amazing! Resting the steak really makes a big difference. Great job on your first try!', 'Jack Hugo', 2, 5),
(11, 'This burger looks delicious!', 'Marco Rice', 8, 9);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admintb`
--
ALTER TABLE `admintb`
  ADD PRIMARY KEY (`AdminID`);

--
-- Indexes for table `communitycookbooktb`
--
ALTER TABLE `communitycookbooktb`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `UserID` (`UserID`);

--
-- Indexes for table `contacttb`
--
ALTER TABLE `contacttb`
  ADD PRIMARY KEY (`ContactId`);

--
-- Indexes for table `recipecollectiontb`
--
ALTER TABLE `recipecollectiontb`
  ADD PRIMARY KEY (`RecipeID`),
  ADD KEY `AdminID` (`AdminID`);

--
-- Indexes for table `registertb`
--
ALTER TABLE `registertb`
  ADD PRIMARY KEY (`UserID`);

--
-- Indexes for table `userinteractiontb`
--
ALTER TABLE `userinteractiontb`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `UserID` (`UserID`),
  ADD KEY `PostID` (`PostID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admintb`
--
ALTER TABLE `admintb`
  MODIFY `AdminID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `communitycookbooktb`
--
ALTER TABLE `communitycookbooktb`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `contacttb`
--
ALTER TABLE `contacttb`
  MODIFY `ContactId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `recipecollectiontb`
--
ALTER TABLE `recipecollectiontb`
  MODIFY `RecipeID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `registertb`
--
ALTER TABLE `registertb`
  MODIFY `UserID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `userinteractiontb`
--
ALTER TABLE `userinteractiontb`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `communitycookbooktb`
--
ALTER TABLE `communitycookbooktb`
  ADD CONSTRAINT `communitycookbooktb_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `registertb` (`UserID`);

--
-- Constraints for table `recipecollectiontb`
--
ALTER TABLE `recipecollectiontb`
  ADD CONSTRAINT `recipecollectiontb_ibfk_1` FOREIGN KEY (`AdminID`) REFERENCES `admintb` (`AdminID`);

--
-- Constraints for table `userinteractiontb`
--
ALTER TABLE `userinteractiontb`
  ADD CONSTRAINT `userinteractiontb_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `registertb` (`UserID`),
  ADD CONSTRAINT `userinteractiontb_ibfk_2` FOREIGN KEY (`PostID`) REFERENCES `communitycookbooktb` (`ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

<?php 

$connection = mysqli_connect('localhost', 'root', '', 'foodfusiondb');

$query = "CREATE TABLE communitycookbooktb (
              ID int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
              Title varchar(50) NOT NULL,
              Post text NOT NULL,
              Type varchar(15) NOT NULL,
              UserID int(11) NOT NULL,
              status varchar(15) NOT NULL DEFAULT 'active',
              LikeCount int(11) NOT NULL DEFAULT 0,
              Image text NOT NULL,
              FOREIGN KEY (UserID) REFERENCES registertb(UserID)
            )"; 

   $result = mysqli_query($connection, $query);

   if ($result) {
      // code...
      echo "Community Cookbook Table Created!";
   }
   else{
      echo "Fail!";
   } 
 



// $query = "CREATE TABLE userinteractiontb (
//               ID int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
//               Comment text NOT NULL,
//               Username varchar(50) NOT NULL,
//               PostID int(11) NOT NULL,
//               UserID int(11) NOT NULL,
//               FOREIGN KEY (UserID) REFERENCES registertb(UserID),
//               FOREIGN KEY (PostID) REFERENCES communitycookbooktb(ID)
//             )"; 

//    $result = mysqli_query($connection, $query);

//    if ($result) {
//       // code...
//       echo "User Interaction Table Created!";
//    }
//    else{
//       echo "Fail!";
//    }


// $query="
//     CREATE TABLE admintb
//     (
//         AdminID INT PRIMARY KEY AUTO_INCREMENT,
//         AdminName VARCHAR(50),
//         Email VARCHAR(50),
//         Password VARCHAR(50) NOT NULL,
//         Status VARCHAR(30)
//     )
// ";

// $result = mysqli_query($connection, $query);

// if ($result) {
//     echo "Admin table created!";
// } else {
//     echo "Fail! " . mysqli_error($connection);
// }

// $query = "CREATE TABLE registertb (
//              UserID int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
//               Firstname varchar(50) NOT NULL,
//               Lastname varchar(50) NOT NULL,
//               Email varchar(100) NOT NULL,
//               Password text NOT NULL,
//               status varchar(30) NOT NULL
//             )"; 
//    $result = mysqli_query($connection, $query);

//    if ($result) {
//       // code...
//       echo "User Table Created!";
//    }
//    else{
//       echo "Fail!";
//    }


// $query = "CREATE TABLE contacttb (
//          ContactId int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
//          Username varchar(50) NOT NULL,
//                   UserEmail varchar(100) NOT NULL,
//          Message text NOT NULL
//       )"; 
//    $result = mysqli_query($connection, $query);

//    if ($result) {
//       // code...
//       echo "Contact Table Created!";
//    }
//    else{
//       echo "Fail!";
//    }

// $query = "CREATE TABLE recipecollectiontb (
//               RecipeID int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
//               Title varchar(100) NOT NULL,
//               Description text NOT NULL,
//               Image text NOT NULL,
//               Difficulty int(11) NOT NULL,
//               CuisineType varchar(50) NOT NULL,
//               DietaryPreference varchar(60) NOT NULL,
//               Recipe text NOT NULL,
//               TimeRequired varchar(20) NOT NULL,
//               status varchar(15) NOT NULL DEFAULT 'active',
//               AdminID int(11) NOT NULL,
//               FOREIGN KEY (AdminID) REFERENCES admintb(AdminID)
//             )"; 

//    $result = mysqli_query($connection, $query);

//    if ($result) {
//       // code...
//       echo "Recipe Collection Table Created!";
//    }
//    else{
//       echo "Fail!";
//    }



?> 
                                                        











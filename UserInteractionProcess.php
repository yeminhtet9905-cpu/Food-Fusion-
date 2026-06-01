<?php
session_start();
require_once 'Connection.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: UserLogin.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postID = isset($_POST['txtPostID']) ? (int) $_POST['txtPostID'] : 0;

    if ($postID > 0) {
        if (isset($_POST['btnLove'])) {
            $likeStmt = mysqli_prepare($connection, 'UPDATE communitycookbooktb SET LikeCount = LikeCount + 1 WHERE ID = ?');
            if ($likeStmt) {
                mysqli_stmt_bind_param($likeStmt, 'i', $postID);
                mysqli_stmt_execute($likeStmt);
                mysqli_stmt_close($likeStmt);
            }
        } elseif (isset($_POST['btnCommentSubmit'])) {
            $comment = trim($_POST['txtComment'] ?? '');
            if ($comment !== '') {
                $userID = (int) $_SESSION['user_id'];
                $userStmt = mysqli_prepare($connection, 'SELECT Firstname, Lastname FROM registertb WHERE UserID = ?');
                if ($userStmt) {
                    mysqli_stmt_bind_param($userStmt, 'i', $userID);
                    mysqli_stmt_execute($userStmt);
                    mysqli_stmt_bind_result($userStmt, $firstName, $lastName);
                    $username = '';
                    if (mysqli_stmt_fetch($userStmt)) {
                        $username = trim($firstName . ' ' . $lastName);
                    }
                    mysqli_stmt_close($userStmt);

                    if ($username === '') {
                        $username = 'Community Member';
                    }

                    $commentStmt = mysqli_prepare($connection, 'INSERT INTO userinteractiontb (Comment, Username, PostID, UserID) VALUES (?, ?, ?, ?)');
                    if ($commentStmt) {
                        mysqli_stmt_bind_param($commentStmt, 'ssii', $comment, $username, $postID, $userID);
                        mysqli_stmt_execute($commentStmt);
                        mysqli_stmt_close($commentStmt);
                    }
                }
            }
        }
    }
}

header('Location: CommunityCookBook.php');
exit();

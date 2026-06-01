<?php
header('Content-Type: application/json');
include('Connection.php');
session_start();

$response = ['success' => false, 'message' => '', 'redirect' => '', 'blocked' => false, 'remainingTime' => 0];

// Check if blocked
if (isset($_COOKIE['login_block'])) {
    $response['blocked'] = true;
    $response['remainingTime'] = 180; // 3 minutes
    $response['message'] = 'Login is temporarily blocked!';
    echo json_encode($response);
    exit();
}

// Get counter
$counter = isset($_SESSION['login_counter']) ? $_SESSION['login_counter'] : 0;

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['txtEmail'])) {
    $email = filter_input(INPUT_POST, "txtEmail", FILTER_SANITIZE_EMAIL);
    $email = mysqli_real_escape_string($connection, $email);
    $password = $_POST['txtPassword'];
    $password = mysqli_real_escape_string($connection, $password);

    $loginQuery = "SELECT * FROM registertb WHERE Email = '$email'";
    $loginResult = mysqli_query($connection, $loginQuery);
    $count = mysqli_num_rows($loginResult);

    if ($count == 1) {
        $array = mysqli_fetch_assoc($loginResult);
        $hashedpw = $array['Password'];

        if (password_verify($password, $hashedpw)) {
            $id = $array['UserID'];
            $_SESSION['user_id'] = $id;
            unset($_SESSION['login_counter']);
            
            $response['success'] = true;
            $response['message'] = 'Login Success!';
            $response['redirect'] = 'HomePage.php';
        } else {
            $counter++;
            $_SESSION['login_counter'] = $counter;
            
            if ($counter >= 3) {
                setcookie("login_block", "1", time() + 180, "/");
                $_SESSION['login_counter'] = 0;
                $response['blocked'] = true;
                $response['remainingTime'] = 180;
                $response['message'] = 'Login is temporarily blocked!';
            } else {
                $response['message'] = "Invalid Password! Attempt: $counter/3";
            }
        }
    } else {
        // Check admin table
        $adminQuery = "SELECT * FROM admintb WHERE Email = '$email'";
        $adminResult = mysqli_query($connection, $adminQuery);
        $adminCount = mysqli_num_rows($adminResult);

        if ($adminCount == 1) {
            $adminArray = mysqli_fetch_assoc($adminResult);
            $storedPassword = $adminArray['Password'];

            if ($storedPassword === $password) {
                $id = $adminArray['AdminID'];
                $_SESSION['Admin_ID'] = $id;
                unset($_SESSION['login_counter']);
                
                $response['success'] = true;
                $response['message'] = 'Login Success!';
                $response['redirect'] = 'UserList.php';
            } else {
                $response['message'] = 'Incorrect password.';
            }
        } else {
            $response['message'] = 'Admin not found.';
        }
    }
}

echo json_encode($response);
?>

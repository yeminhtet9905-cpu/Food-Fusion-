<?php 
    session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Timer</title>    
    <link rel="stylesheet" type="text/css" href="style.css?<?php echo time(); ?>" />
</head>
<body class="LoginTimerBody">
    
    <div id="Timer"></div>
    

    <script>

    var blockDurationMinutes = 3; 

    var ResetTime = new Date().getTime() + blockDurationMinutes * 60 * 1000;

    var x = setInterval(function () {
        var now = new Date().getTime();
        var distance = ResetTime - now;

        var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        var seconds = Math.floor((distance % (1000 * 60)) / 1000);

        var formattedMinutes = String(minutes).padStart(2, '0');
        var formattedSeconds = String(seconds).padStart(2, '0');

        document.getElementById("Timer").innerHTML =
            '<div class="BlockedMessage"><h1>Login is temporarily blocked!</h1>'
             + formattedMinutes + "m " + formattedSeconds + "s</div>";
            
        if (distance < 0) {
            clearInterval(x);
            document.getElementById("Timer").innerHTML = "Redirecting...";
            window.location.href = 'UserLogin.php';
    }
}, 1000);
    </script>

</body>

</html>





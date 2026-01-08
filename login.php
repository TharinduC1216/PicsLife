<!--Dinuri-->
<!--Client login-->

<?php

include 'config.php';

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/loginstyles.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <title>Pics Life - LOGIN</title>
</head>

<body>
    <div class="box">
        <div class="container">
            <form action="loginx.php" method="post"> <!--loginx for login validation-->
                <div class="login-header">
                    <span>Have an account?</span>
                    <header>Log In</header>

                </div>

                <div class="input-field">
                    <input type="text" class="input" placeholder="email" name="email" required autocomplete="off">
                    <i class="bx bx-user"> </i>
                </div>
                <div class="input-field">
                    <input type="password" class="input" placeholder="password" name="password" required autocomplete="off">
                    <i class="bx bx-lock-alt"> </i>
                </div>
                <div class="input-field">
                    <input type="submit" class="submit" value="Log In" name="login">
                </div>

                <div class="bottom">
                    <div class="left">
                        <input type="checkbox" id="Check">
                        <label for="Check">Remember Me</label>
                    </div>
                    <div class="right">
                        <label><a href="#">Forgot Password?</a></label>

                    </div>
                </div>

                <div class="registerlink">
                    <a href="reigster.php">Don't have an account?</a>
                </div>

                <div class="goback">
                    <a href="index.php">Back</a>
                </div>
            </form>
        </div>

    </div>

    <div class="employee-login">
        <a href="employeelogin.php">
            <img src="images/employeeloginlogo.png" alt="employee login" class="user-employee">
        </a>
    </div>



</body>

</html>
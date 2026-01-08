<!--Dinuri-->
<!--Employee Login-->

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="styles/employeestyles.css">
        <title>Pics Life - Employee login</title>
    </head>
<body>
    <div class="box">
        <div class="container">
            <form action="emploginx.php" method="post">
                <div class="login-header">
                    
                    <header>Staff Login</header>

                </div>

                <div class="input-field">
                    <p class="field-name">Email</p>
                    <input name="email" type="email" class="input" placeholder="abc@gmail.com" required>
                    <i class="bx bx-user"> </i>
                </div>
                <div class="input-field">
                    <p class="field-name">Password</p>
                    <input name="password" type="password" class="input" placeholder="password" required>
                    <i class="bx bx-lock-alt"> </i>
                </div>
                <div class="input-field">
                    <input type="submit" class="submit" value="Log In">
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
            </form>

            <a class="goback" href="login.php">Back</a>

        </div>
    </div>
</body>
</html>
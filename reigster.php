
<!--Dinuri-->
<!--register page-->
<!--crud create-->

<?php
    include 'config.php';

    if(isset($_POST['submit'])){
        $firstName=$_POST['firstName'];
        $lastName=$_POST['lastName'];
        $email=$_POST['email'];
        $contactNo=$_POST['contactNo'];
        $password=$_POST['password'];

        //insert query
        $sql = "insert into `client` (firstName, lastName, email, contactNo, password)
        values('$firstName', '$lastName', '$email', '$contactNo', '$password')";

        


        $result=mysqli_query($con, $sql);

      
        if($result){
            
            echo "<script>
            alert('Account Created');
            window.location.href='registerdisplay.php';
          </script>";
        }
        else{
            die("Connection failed: " . $con->connect_error);
        }
        
    }



?>


<!--html-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/registerstyles.css">
    <script src="js/registeralert.js"></script>
    <title>Create New Account</title>
</head>
<body>

    <div class="box">
        <div class="container">

            <!--creating the form-->
            <form action="" method="post">
                <div class="header">
                    <header>Create New Account</header>
                </div>

                <div class="input-feild">
                    <div class="registername">

                    <!--name-->
                        <p class="field-name">Full Name</p>
                        <input type="text" class="input" placeholder="First Name" required name="firstName" autocomplete="off">
                        <input type="text" class="input" placeholder="Last Name" required name="lastName" autocomplete="off">
                    </div>
                </div>
                
                <!--email-->
                <div class="input-feild">
                    <p class="field-name">Email</p>
                    <input type="email" class="input" placeholder="john.w@gmail.com" required name="email" autocomplete="off">
                </div>

                <!--contact no-->
                <div class="input-feild">
                    <p class="field-name">Contact No</p>
                    <input type="text" class="input" placeholder="+940000000" required name="contactNo" autocomplete="off">
                    </div>

                <!--password-->
                <div class="input-feild">
                    <p class="field-name">Password</p>
                    <input type="password" class="input" placeholder="Password" required name="password" autocomplete="off">
                </div>

                
                <!--button-->
                <div class="input-field">
                    <input type="submit" class="submit" value="Create Account" name="submit">
                </div>

            </form>

            <a class="goback" href="login.php">Back to Login</a>
        </div>

    </div>
    



</body>
</html>
<!--Tharushi-->
<?php

include 'config.php';
if(isset($_POST['submit'])){
    $name=$_POST['name'];
    $serialno=$_POST['serialno'];
    $email=$_POST['email'];
    $mobile=$_POST['mobile'];
    $address=$_POST['address'];
    $gender=$_POST['gender'];
    $dob=$_POST['dob'];

    
    $sql = "INSERT INTO newemployee (name, serialno, email, mobile, address, gender, dob) 
        VALUES ('$name', $serialno, '$email', '$mobile', '$address', '$gender', '$dob')";
    $result = mysqli_query($con, $sql);
    if($result){
        header('Location: admindb-display.php');
    }
    else{
        die(mysqli_error($con));
    }     

}

?>

<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="styles/bookeventstyles.css">
    <title>Admin</title>
</head>

<!--Header-->
    <!--header-->
    <header class="main-header">
        <img class="header-logo" src="images/logo.png">
        
        <!--Main navigation-->
        <ul class="main-navigation">
            <li><a href="index.php">HOME</a></li>
            <li><a href="packages.php">PACKAGES</a></li>
            <li><a href="partners.php">PARTNERS</a></li>
            <li><a href="news.php">NEWS</a></li>
            <li><a href="aboutus.php">ABOUT US</a></li>
            <li><a href="logout.php">LOG OUT</a></li>
        </ul>
    </header>

    
<body>
    <div class="container my-4">
        <form method="post" >
            <div class="inputbox">
                <label>User Name</label>
                <input type="text" class="form-control" 
                placeholder="Enter user name" name="name" autocomplete="off" >
            </div>

            <div class="inputbox">
                <label>Serial Number</label>
                <input type="text" class="form-control" 
                placeholder="Enter user serial number" name="serialno" autocomplete="off">
            </div>

            <div class="inputbox">
                <label>E-mail</label>
                <input type="email" class="form-control" 
                placeholder="Enter user email address" name="email" autocomplete="off">
            </div>

            <div class="inputbox">
                <label>Mobile Number</label>
                <input type="text" class="form-control" 
                placeholder="Enter user mobile number" name="mobile" autocomplete="off">
            </div>      

            <div class="inputbox">
                <label>Address</label>
                <input type="text" class="form-control" 
                placeholder="Enter user address" name="address" autocomplete="off">
            </div>

            <div class="inputbox">
                <label>Gender</label>
                <input type="text" class="form-control" 
                placeholder="Male/ Female" name="gender" autocomplete="off">
            </div>

            <div class="inputbox">
                <label>Date of Birth</label>
                <input type="date" class="form-control" 
                placeholder="Enter user birthday" name="dob" autocomplete="off">
            </div>

            
    
            <button type="submit" class="feedback-submit1" name="submit">Submit</button>
            

        </form>
    </div>

    <!--Header-->
    <?php
    include 'footer.php';
    ?>

</body>
</html>

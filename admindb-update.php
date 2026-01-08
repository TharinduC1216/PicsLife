<!--Tharushi-->

<?php

include 'config.php';
$serialno=$_GET['updateserialno'];
$sql="Select * from newemployee where serialno=$serialno";
$result=mysqli_query($con, $sql);
$row=mysqli_fetch_assoc($result);
$name=$row['name'];
$email=$row['email'];
$mobile=$row['mobile'];
$address=$row['address'];
$gender=$row['gender'];
$dob=$row['dob'];


if(isset($_POST['submit'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $mobile=$_POST['mobile'];
    $address=$_POST['address'];
    $gender=$_POST['gender'];
    $dob=$_POST['dob'];

    $sql="update newemployee set  name='$name', email='$email',
         mobile='$mobile', address='$address', gender='$gender', dob='$dob'
         where serialno=$serialno";
    $result=mysqli_query($con,$sql);
    if($result){
        //echo "Updated successfully";
        header('location:admindb-display.php');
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
    <title>Update</title>
    

</head>
<body>
    <?php
    include 'header.php';
    ?>
    <div class="container my-4">
        <form method="post">
            <div class="inputbox">
                <label>User Name</label>
                <input type="text" class="form-control" 
                placeholder="Enter user name" name="name" autocomplete="off" 
                value=<?php echo $name;?> >
            </div>

            

            <div class="inputbox">
                <label>E-mail</label>
                <input type="email" class="form-control" 
                placeholder="Enter user email address" name="email" autocomplete="off"
                value=<?php echo $email;?>>
            </div>

            <div class="inputbox">
                <label>Mobile Number</label>
                <input type="text" class="form-control" 
                placeholder="Enter user mobile number" name="mobile" autocomplete="off"
                value=<?php echo $mobile;?>>
            </div>      

            <div class="inputbox">
                <label>Address</label>
                <input type="text" class="form-control" 
                placeholder="Enter user address" name="address" autocomplete="off"
                value=<?php echo $address;?>v>
            </div>

            <div class="inputbox">
                <label>Gender</label>
                <input type="text" class="form-control" 
                placeholder="Male/ Female" name="gender" autocomplete="off"
                value=<?php echo $gender;?>>
            </div>

            <div class="inputbox">
                <label>Date of Birth</label>
                <input type="date" class="form-control" 
                placeholder="Enter user birthday" name="dob" autocomplete="off"
                value=<?php echo $dob;?>>
            </div>

            
            <button type="submit" class="feedback-submit1" name="submit">Update</button>
        </form>
    </div>

    <?php
    include 'footer.php';
    ?>

</body>
</html>
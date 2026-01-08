<!--Dhanushka-->

<?php
include 'config.php';

if(isset($_GET['deleteid'])){
    $id=$_GET['deleteid'];

    $sql="delete from `reservation` where id=$id";
    $result=mysqli_query($con, $sql);
    if($result){
        //echo "Deleted Successfully";
        header('location: bookevent-details.php');
    }
    else{
        die(mysqli_error($con));
    }
}



?>
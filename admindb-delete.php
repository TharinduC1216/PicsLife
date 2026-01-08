<!--Tharushi-->

<?php
include'config.php';
if(isset($_GET['deleteserialno'])){
    $serialno=$_GET['deleteserialno'];

    $sql="delete from newemployee where serialno=$serialno";
    $result=mysqli_query($con,$sql);
    if($result){
        //echo "deleted successfull";
        header('location:admindb-display.php');
    }
    else{
        die(mysqli_error($con));
    }
}
?>
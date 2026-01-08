<!--Dinuri-->
<!--delete created account-->
<!--crud delete-->

<?php
include 'config.php';

if(isset($_GET['deleteid'])){
    $id=$_GET['deleteid'];

    $sql="delete from `client` where id=$id";
    $result=mysqli_query($con, $sql);
    if($result){
        echo "<script>
            alert('Deletion Completed');
            window.location.href='reigster.php';
          </script>";
    }
    else{
        die(mysqli_error($con));
    }
}



?>
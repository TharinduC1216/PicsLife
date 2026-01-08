<!--Dinuri-->
<!--Validating client login-->

<?php

include 'config.php';

$email=$_POST['email'];
$password=$_POST['password'];
echo $email;

if($con->connect_error){
    die("Failed to connect");
}
else{
    $stmt=$con->prepare("select * from client where email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt_result = $stmt->get_result();
    if($stmt_result->num_rows>0){
        $data=$stmt_result->fetch_assoc();
        if($data['password']===$password){
            header('Location: clientdb.php');
        }
        else{
            //email and password not matching
            echo "<script>
            alert('Invalid Email or Password');
            window.location.href='login.php';
          </script>";
        }
    }
    else{
        //entered email not found
        echo "<script>
            alert('Invalid Email or Password');
            window.location.href='login.php';
          </script>";
    }
}

?>
<!--Dinuri-->
<!--Validating employee login details-->
<?php
$email=$_POST['email'];
$password=$_POST['password'];
echo $email;

$con = new mysqli("localhost", "root", "", "picslife");

if($con->connect_error){
    die("Failed to connect");
}
else{
    $stmt=$con->prepare("select * from employee where email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt_result = $stmt->get_result();
    if($stmt_result->num_rows>0){
        $data=$stmt_result->fetch_assoc();
        if($data['password']===$password){
            header('Location: admindb.php');
        }
        else{
            echo "<script>
            alert('Invalid Email or Password');
            window.location.href='employeelogin.php';
          </script>";
        }
    }
    else{
        echo "<script>
            alert('Invalid Email or Password');
            window.location.href='employeelogin.php';
          </script>";
    }
}

?>
<!--Tharushi-->

<?php
include 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/bookeventdetails.css">
    <title>Pics Life</title>

</head>
<body>
<!--Header-->
<?php
include 'header.php';
?>

<div class="container">
        <button class="buttonh">
        <a href="admindb.php" >Add user</a>
        
        </button>
    
    <table class="table ">
  <thead>
    <tr>
      <th scope="col">Name</th>
      <th scope="col">Serial No</th>
      <th scope="col">Email</th>
      <th scope="col">Mobile</th>
      <th scope="col">Address</th>
      <th scope="col">Gender</th>
      <th scope="col">DOB</th>
      <th scope="col">Operations</th>
    </tr>
  </thead>
  <tbody>

  <?php 

    $sql="Select * from newemployee";
    $result=mysqli_query($con,$sql);
    if($result){
        while($row=mysqli_fetch_assoc($result)){
            $name=$row['name'];
            $serialno=$row['serialno'];
            $email=$row['email'];
            $mobile=$row['mobile'];
            $address=$row['address'];
            $gender=$row['gender'];
            $dob=$row['dob'];

            echo '<tr>
                    <th scope="row">'.$name.'</th>
                    <td>'.$serialno.'</td>
                    <td>'.$email.'</td>
                    <td>'.$mobile.'</td>
                    <td>'.$address.'</td>
                    <td>'.$gender.'</td>
                    <td>'.$dob.'</td>
                    <td>
                        <button class="buttonp"><a href="admindb-update.php?
                        updateserialno='.$serialno.'" >Update</a></button>
                        <button class="buttond"><a href="admindb-delete.php?
                        deleteserialno='.$serialno.'" >Delete</a></button>
                    </td>
            
                </tr>';
        }
    }

  ?>

  </tbody>
    </table>
    </div>

    



<!--footer-->
<?php
include 'footer.php';
?>

 
</body>
</html>
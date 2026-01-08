<!--Dhanushka-->
<?php
include 'config.php';?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/bookeventdetails.css">
    <title>details</title>
</head>
<body>
    
<?php
include 'header.php';
?>


    <button class="buttonh"><!--add button class new-->
    <a href="bookeventsbasic.php" > Add Reservation</a> 
</button> 
      
   


  <div class="scrollable" ><!--add table class new-->
   <table class="table" ><!--add table 2 class new-->
  <thead>
    <tr>
      <th scope="col">ID</th>
      <th scope="col">First Name</th>
      <th scope="col">Last Name</th>
      <th scope="col">Email</th>
      <th scope="col">Phone</th>
      <th scope="col">Date</th>
      <th scope="col">Type</th>
      <th scope="col">Package</th>

    </tr>
  </thead>
  <tbody>
<?php

$sql="select * from `reservation`";
$result=mysqli_query($con, $sql);


if($result){
   while($row=mysqli_fetch_assoc($result)){
    $id=$row['id'];
    $f_name=$row['f_name'];
    $l_name=$row['l_name'];
    $email=$row['email'];
    $phone=$row['phone'];
    $date=$row['date'];
    $type=$row['type'];
    $p_type=$row['p_type'];

    echo '<tr>
    <th scope="row">'.$id.'</th>
    <td>'.$f_name.'</td>
    <td>'.$l_name.'</td>
    <td>'.$email.'</td>
    <td>'.$phone.'</td>
    <td>'.$date.'</td>
    <td>'.$type.'</td>
    <td>'.$p_type.'</td>
    <td>
    
    <button class="buttonp" ><a href="bookevent-edit.php? updateid='.$id.'" >Edit</a></button><!--add button class new-->
    
    
    <button class="buttond"><a href="bookeventsdelete.php? deleteid='.$id.'" >Delete</a></button><!--add button class new-->
   
  </td>
  </tr>';
   }
}


?>



  </tbody>
</table>

</div><!--add table class new-->


<?php
include 'footer.php';
?>

</body>
</html>
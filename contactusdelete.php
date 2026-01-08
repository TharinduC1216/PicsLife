<!--Kojee-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/contactusdlt.css" type="text/css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <title>contactus</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>


    
    <!--header-->
    <?php
    include 'header.php';
    ?>
    
    <!--About us sub navigation-->
    <?php
    include 'aboutus-subnav.php';
    
    
    ?>
    
<body>

<?php
// Include the database configuration file
require_once 'config.php';

// Check if ID parameter is set and valid
if(isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    
    // Delete record from the database
    $stmt = $con->prepare("DELETE FROM contactus WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if($stmt->execute()) {
        echo "<div class='message'>Record deleted successfully</div>";
    } else {
        echo "<div class='message'>Error deleting record: " . $stmt->error . "</div>";
    }
} else {
    echo "<div class='message'>Invalid ID</div>";
}
?>

<div class="back-button">
    <a href="contactus.php"><i class="fas fa-home"></i> Back to Home</a>
</div>

 <!--footer-->
 <?php
   include 'footer.php';
   ?>
</body>
</html>


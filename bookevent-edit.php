<!--Dhanushka-->

<?php
include 'config.php';

// Check if updateid is present in the GET request
if (isset($_GET['updateid'])) {
    $updateid = $_GET['updateid'];
    $sql="select * from reservation where id=$updateid";
    $result=mysqli_query($con, $sql);
    $row=mysqli_fetch_assoc($result);
    $f_name = $row['f_name'];
    $l_name = $row['l_name'];
    $email = $row['email'];
    $phone = $row['phone'];
    $date = $row['date'];
    $type = $row['type'];
    $p_type = $row['p_type'];
}
function validatePhoneNumber($phone) {
    // Regular expression to match phone number format
    $pattern = '/^\d{10}$/';

    // Check if the phone number matches the pattern
    if (preg_match($pattern, $phone)) {
        return true; // Phone number is valid
    } else {
        echo "<script>alert('Invalid phone number format');</script>";
        return false; // Phone number is not valid\
       
    }
}
    // Check if the form has been submitted
    if (isset($_POST['submit'])) {
        $f_name = $_POST['f_name']; 
        $l_name = $_POST['l_name']; 
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $date = $_POST['date'];
        $type = $_POST['type']; 
        $p_type = $_POST['p_type'];

            // Validate phone number
    if (validatePhoneNumber($phone)) {
        // Phone number is valid, proceed with insertion
        $sql = "UPDATE reservation SET f_name='$f_name', l_name='$l_name', email='$email', phone='$phone', date='$date', type='$type',p_type='$p_type' WHERE id=$updateid";
        
        $result = mysqli_query($con, $sql);
        
            if ($result) {
                echo "<script>
                alert('Updated Successfully');
                window.location.href='bookevent-details.php';
              </script>";
            } else {
                echo "Update failed: " . mysqli_error($con);
            }
        }
    } 
    
    
        
    
       
    
    
    
?>



<!--html-->
<!DOCTYPE html>
<html>
    <head>
        <title>Basic Package</title>
        <link rel="stylesheet" href="styles/bookeventstyles.css">
        <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css"><!--footer logo disign-->
        <script>
        function validateDate() {
            var selectedDate = new Date(document.getElementById("date").value);
            var currentDate = new Date();
            currentDate.setHours(0, 0, 0, 0); // Set hours, minutes, seconds, and milliseconds to 0 for comparison

            if (selectedDate < currentDate) {
                alert("Please select a future date.");
                return false;
            }

            return true;
        }
    </script>
    </head>
    <body>
        
        <!--header-->
    <?php
    include 'header.php';
    
    ?>
<br>


<div class="container1">
<form method="post" onsubmit="return validateDate();">        
<h2>Book Your Event</h2>
        <div class="content">
            <div class="inputbox">
                <label for="flname">Full Name</label><br>
                <input type="text"  name="f_name" placeholder="First Name" value="<?php echo $f_name?>"required>
                <input type="text"  name="l_name" placeholder="Last Name" value="<?php echo $l_name?>"required>
            </div>




            <div class="inputbox">
                <label for="email">E-mail</label><br>
                <input type="email" id="email" name="email" placeholder="Enter Your E-mail" required value="<?php echo $email?>">
                
            </div>


            <div class="inputbox">
                <label for="phone">Contact Number</label><br>
                <input type="tel" id="phone" name="phone" placeholder="070 00 000 00" value="<?php echo $phone?>"required>
                
            </div>


            <div class="inputbox">
                <label for="date">Event Date</label><br>
                <input type="date" id="date" name="date" placeholder="12 may 2024" value="<?php echo $date?>" required>
                
            </div>

<!--event selection updage new-->
            <div class="inputbox">
    <label for="type">Event Type</label><br>
    <select event="event" name="type" required>
        <option value="Party" <?php if($type == 'Party') echo 'selected'; ?>>Party</option>
        <option value="Wedding" <?php if($type == 'Wedding') echo 'selected'; ?>>Wedding</option>
        <option value="Meeting" <?php if($type == 'Meeting') echo 'selected'; ?>>Meeting</option>
        <option value="Other" <?php if($type == 'Other') echo 'selected'; ?>>Other</option>
    </select>
</div>
<br>
<!--pakage selection updage new-->
<h3>Package selection: </h3>
<div class="switch">
    <input type="radio" id="basic" name="p_type" value="basic" <?php if($p_type == 'basic') echo 'checked'; ?>>
    <label for="basic">Basic</label>
    <input type="radio" id="standed" name="p_type" value="standed" <?php if($p_type == 'standed') echo 'checked'; ?>>
    <label for="standed">Standard</label>
    <input type="radio" id="premium" name="p_type" value="premium" <?php if($p_type == 'premium') echo 'checked'; ?>>
    <label for="premium">Premium</label>
</div>

  
	<div class="switch__inner"></div>


            <div class="ib">
            <input type="checkbox" id="terms" name="terms" value="agree">
            
            <label for="agree"> Agree to <a href="../project/terms.html">Terms & Conditions</a>
            </div>





        </div>
        <div class="feedback-submit1">
            <input type="submit" name="submit" class="feedback-submit2" value="Submit">
          </div>

    
    </form>
</div>
<br>


<!--footer-->
<?php
    include 'footer.php';
    
    ?>
    </body>
</html>
<!--Dhanushka-->

<?php
include 'config.php';

// Function to validate phone number
function validatePhoneNumber($phone) {
    // Regular expression to match phone number format
    $pattern = '/^\d{10}$/';

    // Check if the phone number matches the pattern
    if (preg_match($pattern, $phone)) {
        return true; // Phone number is valid
    } else {
        return false; // Phone number is not valid
    }
}

if(isset($_POST['submit'])) {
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
        $sql = "INSERT INTO reservation (f_name, l_name, email, phone, date, type, p_type) 
                VALUES ('$f_name', '$l_name', '$email', '$phone', '$date', '$type', '$p_type')";
        
        $result = mysqli_query($con, $sql);
        if($result) {
            echo "<script>
                    alert('Data inserted successfully');
                    window.location.href='bookevent-details.php';
                  </script>";
        } else {
            die(mysqli_error($con));
        }
    } else {
        // Phone number is not valid
        echo "<script>alert('Invalid phone number format');</script>";
    }
}
?>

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
                <input type="text"  name="f_name" placeholder="First Name" required>
                <input type="text"  name="l_name" placeholder="Last Name" required>
            </div>




            <div class="inputbox">
                <label for="email">E-mail</label><br>
                <input type="email" id="email" name="email" placeholder="Enter Your E-mail" required>
                
            </div>


            <div class="inputbox">
                <label for="phone">Contact Number</label><br>
                <input type="tel" id="phone" name="phone" placeholder="070 00 000 00" required>
                
            </div>


            <div class="inputbox">
                <label for="date">Event Date</label><br>
                <input type="date" id="date" name="date" placeholder="12 may 2024" required>
                
            </div>


            <div class="inputbox">
                <label for="type">Event Type</label><br>
                <select event="event"  name="type"  required>
                    <option value="party">Party</option>
                    <option value="wedding">Wedding</option>
                    <option value="meeting">Meeting</option>
                    <option value="other">Other</option>
                </select>
                
            </div>
            <br>


            <h3>Package selection: </h3>
            <div class="switch">
	            <input type="radio" id="basic" name="p_type" value="basic" class="ptype">
	                <label for="basic" >Basic</label>
                <input type="radio" id="standed" name="p_type" value="standed" checked class="ptype">
                    <label for="standed" >Standed</label>
                 <input type="radio" id="premium" name="p_type" value="premium" class="ptype">
                    <label for="premium" >Premium</label>
                    </div>


            
  
	        <div class="switch__inner"></div>
</div> 


            <div class="ib">
            <input type="checkbox" id="terms" name="terms" value="agree" required>
            
            <label for="agree"> Agree to <a href="terms.php">Terms & Conditions</a>
            </div>


            <div class="feedback-submit1">
            <input type="submit" name="submit" class="feedback-submit2" value="Submit">
          </div>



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
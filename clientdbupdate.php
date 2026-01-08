<?php
include 'config.php';

if(isset($_GET['updateid'])) {
    $updateid = $_GET['updateid'];

    $sql = "select * from `event` where id = $updateid";
    $result = mysqli_query($con, $sql);
    $row = mysqli_fetch_assoc($result);


    if(isset($_POST['submit'])){
        $full_name = $_POST['full_name'];
        $email = $_POST['email'];
        $phone = $_POST['phone']; 
        $event_date = $_POST['event_date'];
        $event_time = $_POST['event_time'];
        $event_type = $_POST['event_type'];
        $photographer = $_POST['photographer'];

    
        $sql = "UPDATE `event` SET full_name='$full_name', email='$email', phone='$phone', event_date='$event_date',
         event_time='$event_time', event_type='$event_type', photographer='$photographer' WHERE id=$updateid";
        $result = mysqli_query($con, $sql);

        if($result){
            echo "<script>
            alert('Data updated successfully');
            window.location.href='clientdbdisplay.php';
            </script>";
        } else {
            die(mysqli_error($con));
        }     
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Details</title>
    <link rel="stylesheet" href="styles/event.css">
</head>
<body>

    <!--Header-->
    <header class="main-header">
        <img class="header-logo" src="images/logo.png">
        
        <!--Main navigation-->
        <ul class="main-navigation">
            <li><a href="index.php">HOME</a></li>
            <li><a href="packages.php">PACKAGES</a></li>
            <li><a href="partners.php">PARTNERS</a></li>
            <li><a href="news.php">NEWS</a></li>
            <li><a href="aboutus.php">ABOUT US</a></li>
            <li><a href="logout.php">LOG OUT</a></li>
        </ul>
    </header>

    <section class="container">
        <header>Event Details Form</header>
        <form action="clientdbupdate.php?updateid=<?php echo $updateid; ?>" method="POST" class="form" id="event-form">
            <div class="input-box">
                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name" autocomplete="off" placeholder="Enter Full Name" required>
            </div>
            <div class="input-box">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" autocomplete="off" placeholder="Enter Email Address" required>
            </div>

            <div class="input-box">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" autocomplete="off" placeholder="Enter Phone Number" required>
                <div class="error-message" id="phone-error"></div>
            </div>

            <div class="input-box">
                <label for="event_date">Event Date</label>
                <input type="date" id="event_date" name="event_date" required>
                <div class="error-message" id="event-date-error"></div>
            </div>

            <div class="input-box">
                <label for="event_time">Event Time</label>
                <input type="time" id="event_time" name="event_time" required>
            </div>

            <div class="event-box">
                <label for="event type">Event Type</label>
                <div class="type-option">
                    <div class="event_type">
                        <input type="radio" id="check-party" name="event_type" value="Party" checked>
                        <label for="check-party">Party</label>
                    </div>
                    <div class="event_type">
                        <input type="radio" id="check-wedding" name="event_type" value="Wedding">
                        <label for="check-wedding">Wedding</label>
                    </div>
                    <div class="event_type">
                        <input type="radio" id="check-meeting" name="event_type" value="Meeting">
                        <label for="check-meeting">Meeting</label>
                    </div>
                    <div class="event_type">
                        <input type="radio" id="check-other" name="event_type" value="Other">
                        <label for="check-other">Other</label>
                    </div>
                </div>
            </div>

            <div class="input-box">
                <label for="photographer">Photographer</label>
                <select id="photographer" name="photographer" required>
                    <option value="" disabled selected>Select Photographer</option>
                    <option value="john-doe">John Doe</option>
                    <option value="jane-smith">Jane Smith</option>
                    <option value="michael-brown">Michael Brown</option>
                </select>
            </div>

            <button type="submit" class="submit-btn" name="submit">Update</button>
        </form>
    </section>

    <!-- JavaScript validation code... -->
    <script>
        document.getElementById('event-form').addEventListener('submit', function(event) {
            var phoneInput = document.getElementById('phone');
            var eventDateInput = document.getElementById('event_date');
            var phone = phoneInput.value;
            var eventDate = new Date(eventDateInput.value);
            var today = new Date();
            
            if (phone.length !== 10 || isNaN(phone)) {
                event.preventDefault();
                document.getElementById('phone-error').innerText = 'Phone number must be 10 digits';
            } else {
                document.getElementById('phone-error').innerText = '';
            }
            
            if (eventDate <= today) {
                event.preventDefault();
                document.getElementById('event-date-error').innerText = 'Event date must be in the future';
            } else {
                document.getElementById('event-date-error').innerText = '';
            }
        });
    </script>

    <!--Footer-->
    <?php
    include 'footer.php';
    ?>
</body>
</html>

<!--Tharushi-->
<!--Photography team-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/ourteamstyles.css">
    <link rel="stylesheet" href="styles/aboutus-subnav.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css"> <!--footer web icons-->
    <title>Pics Life - About Us</title>
</head>

<body>

<!--header-->
<?php
        include 'header.php';
    ?>

    <!--About us sub navigation-->
    <?php
        include 'aboutus-subnav.php';
    ?>

    <!--Content-->
    <h2 class="ourteam-header">Our Team</h2>

    <div class="container">
        
        <div class="ourteam_cards">

            <!-- staff card 1 -->
            <div class="card">
                <img src="images/pgrapher1.jpg" alt="Salon image">
                <div class="card_body">
                    <h5 class="card_title">David Miller</h5>
                    <p class="card_text">Creative Director</p>
                </div>
            </div>
            <!-- staff card 2 -->
            <div class="card">
                <img src="images/pgrapher2.jpg" alt="Salon image">
                <div class="card_body">
                    <h5 class="card_title">Liam Davies</h5>
                    <p class="card_text">Lead Photographer</p>
                </div>
            </div>
            <!-- staff card 3 -->
            <div class="card">
                <img src="images/pgrapher3.jpg" alt="Salon image">
                <div class="card_body">
                    <h5 class="card_title">Ethan Chen </h5>
                    <p class="card_text">Drone Photographer </p>
                </div>
            </div>
            <!-- staff card 4 -->
            <div class="card">
                <img src="images/pgrapher4.jpg" alt="Decoration store image">
                <div class="card_body">
                    <h5 class="card_title">Benjamin Moore</h5>
                    <p class="card_text">Senior Photo Editor</p>
                </div>
            </div>
            <!-- staff card 5 -->
            <div class="card">
                <img src="images/pgrapher5.jpg" alt="Fresh flowers store image">
                <div class="card_body">
                    <h5 class="card_title">Maya Patel</h5>
                    <p class="card_text">Associate Photographer</p>
                </div>
            </div>
            <!-- staff card 6 -->
            <div class="card">
                <img src="images/pgrapher6.jpg" alt="Decoration store image">
                <div class="card_body">
                    <h5 class="card_title">Olivia Garcia</h5>
                    <p class="card_text">Staff Photographer</p>
                </div>
            </div>
           
        </div>
        <br><br>
    </div>


    <!--footer-->
    <?php
        include 'footer.php';
    ?>

</body> 
</html>
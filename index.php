<!--Dinuri-->
<!--Home page-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/indexstyles.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@48,400,0,0" />
   <script src="js/homescript.js">defer</script>
    <title>Pics Life - Home</title>
</head>

<body>
    <!--header-->
    <?php
        include 'header.php';
    ?>

    <!--slide show-->
    <div class="slider-container">
        <div class="slider-wrapper">
            <button id="prev-slide" class="material-symbols-rounded">chevron_left</button>
            <div class="image-list">
                <img src="images/homeslide1.jpg" alt="img1" class="image-item">
                <img src="images/homeslide2.jpg" alt="img2" class="image-item">
                <img src="images/homeslide3.jpg" alt="img3" class="image-item">
                <img src="images/homeslide4.jpg" alt="img4" class="image-item">
                <img src="images/homeslide5.jpg" alt="img5" class="image-item">
                <img src="images/homeslide6.jpg" alt="img6" class="image-item">
                <img src="images/homeslide7.jpg" alt="img7" class="image-item">
                <img src="images/homeslide8.jpg" alt="img8" class="image-item">
                <img src="images/homeslide9.jpg" alt="img9" class="image-item">
                <img src="images/homeslide10.jpg" alt="img10" class="image-item">
                
            </div>
            <button id="next-slide" class="slide button material-symbols-rounded">chevron_right</button>
        </div>

        <!--scrollbar-->
        <div class="slider-scrollbar">
            <div class="scrollbar-track">
                <div class="scrollbar-thumb">

                </div>
            </div>
        </div>

    </div>

   

    <!--Quote-->
    <p class="quote">
        "Great photography is about depth of feeling, not depth of feild." 
    </p>
    <p class="quote-n">-Peter Adams</p>


    <!--recent albums-->
    <section>
        <h2 class="home-section3-header">
            Recent Albums
        </h2>

        <!--Album cover row 1-->
        <div class="recentalbum-row">

            <!--Album cover 1-->
            <div class="section3-col">
            <div class="img-container"><img class="home-albumcover" src="images/recentalbumcover1.jpg" alt=""><br><div class="cover-title" ><a href="gallery.php">Birthday</a></div></div>
            </div>

            <!--Album cover 2-->
            <div class="section3-col">
            <div class="img-container"><img class="home-albumcover" src="images/recentalbumcover2.jpg" alt=""><br><div class="cover-title" ><a href="gallery.php">Get-Together</a></div></div>
            </div>

            <!--Album cover 3-->
            <div class="section3-col">
            <div class="img-container"><img class="home-albumcover" src="images/recentalbumcover3.jpg" alt=""><br><div class="cover-title" ><a href="gallery.php">Holi</a></div></div>
            </div>

        </div>    

 
         
    </section>


    <!--see more in gallery-->
    <section>
        <div class="link"><a href="gallery.php">See more in Gallery →</a></div>
    </section>


    <!--footer-->
    <?php
        include 'footer.php';
    ?>
</body> 
</html>
<!--Tharushi-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/newsstyles.css" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" 
    integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" 
    crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Pics Life - News</title>
  
</head>
<body>


     <!--header-->
     <?php
    include 'header.php';

     ?>
    
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Two Image Sliders</title>
      <link rel="stylesheet" href="styles/newsstyles.css">
    </head>
    <body>
    
    <div class="para1">
        <h2>News</h2>
    </div>
    <div class="slider-wrapper">
      <button id="prev-slide1" class="slider-btn">&lt;</button>
      <div class="image-list" id="image-list1">
        <img class="image-item" src="../PicsLife/images/slider-image-1.jpg" alt="Slide 1">
        <img class="image-item" src="../PicsLife/images/slider-image-2.jpg" alt="Slide 2">
        <img class="image-item" src="../PicsLife/images/slider-image-3.jpg" alt="Slide 3">
        <img class="image-item" src="../PicsLife/images/slider-image-4.jpg" alt="Slide 4">

      </div>
      <button id="next-slide1" class="slider-btn">&gt;</button>
    </div>
    <div class="para1">
        <h2>Updates</h2>
    </div>
 
    <div class="slider-wrapper"> 
      <button id="prev-slide2" class="slider-btn">&lt;</button>
      <div class="image-list" id="image-list2">
        <img class="image-item" src="../PicsLife/images/slider-image-5.jpg" alt="Slide 5">
        <img class="image-item" src="../PicsLife/images/slider-image-6.jpg" alt="Slide 6">
        <img class="image-item" src="images/slider-image-15.jpg" alt="Slide 9">
        <img class="image-item" src="../PicsLife/images/slider-image-8.jpg" alt="Slide 8">

      </div>
      <button id="next-slide2" class="slider-btn">&gt;</button>
    </div>
    
    <script src="js/scriptnews.js"></script>

    <!--Footer-->
    <?php
    include 'footer.php';
    ?>
    </body>
    </html>
    
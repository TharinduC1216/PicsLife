<!--Tharindu-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/clientdbstyles.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <title>Client Dashboard</title>
</head>


<body>

    <!--header-->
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

    <main class="main-content">
        <!--Side navigation-->
        <input type="checkbox" id="check">
        <label for="check">
            <i class='bx bx-menu'id="btn"></i>
            <i class='bx bx-x'id="cancel"></i>
        </label>
            <div class="sidebar">
                <header>MENU</header>
                <ul class="side-navigation">
                    <li><a href="#"><i class='bx bxs-user-account'></i>Account</a></li>
                    <li><a href="#"><i class='bx bxs-cog'></i>Settings</a></li>
                    <li><a href="bookeventsbasic.php"><i class='bx bxs-book-add'></i>Reservations</a></li>
                </ul>
            </div>

    
        <section class="user-info">
            <div class="centered-text">
            <h2>HELLO!</h2>
            </div>
            <div class="centered-text">
            <p>Pics Life Event Photography Management System is a user-friendly web  application where  users can  reserve
                  a  photographer  or a  team  of  photographers  to  capture  the essence  of  their  special  event  easily.</p>
            </div>
        </section>
            <section class="grid-wrapper">
                <div class="tall">
                    <img src="Images/groom-7983097_1920.jpg">
                </div>
                <div>
                    <img src="Images/baby-8056153_1920.jpg">
                </div>
                <div class="tall">
                    <img src="Images/dunlins-7560078_1920.jpg">
                </div>
                <div class="big">
                    <img src="Images/carousel-4500761_1920.jpg">
                </div>
                <div class="tall">
                    <img src="Images/selina-stauffer-Krp0HhgGhlA-unsplash.jpg">
                </div>
                <div>
                    <img src="Images/sports-1818691_1920.jpg">
                </div>
                <div class="big">
                    <img src="Images/smile-2072907_1920.jpg">
                </div>
                <div class="wide">
                    <img src="Images/wedding-1846114_1920.jpg">
                </div>
                <div>
                    <img src="Images/woman-1822656_1920.jpg">
                </div>
                <div>
                    <img src="Images/woman-8364265_1920.jpg">
                </div>
        
                </div>
            </div>
        </section>
        <section class="user-events">
            
            <ul>
                <li><a href="event.php">Create New Event</a></li>
            </ul>
        </section>
        <section class="favorite-items">
            <h3>Favorite Items</h3>
    <div class="favorites-wrapper">
        <div class="favorite-item">
            <img src="Images/marry.jpg" alt="Wedding Photoshoots">
            <li><a href="">Wedding Photography</a></li>
        </div>
        <div class="favorite-item">
            <img src="Images/peacock.jpg" alt="Nature Photoshoots">
            <li><a href="">Nature Photography</a></li>
        </div>
    </div>
            </section>

    </main>
    <!--footer-->
    <?php
    include 'footer.php';
    ?>
</body>
</html>

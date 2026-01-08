<!--Kojee-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/contactus.css" type="text/css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <title>contactus</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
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

    <div class="wrapper">
        
        <div class="contactus" >
            <h2>CONTACT US</h2>
            <form action="contactusinsert.php" method="post">
                <div class="form-group">
                    <label for="full_name">Full Name:</label>
                    <div class="input-field">
                        <input type="text" id="full_name" name="full_name" required>
                    </div>
                    
                </div>
        
                <div class="form-group">
                    <label for="contact_number">Contact Number:</label>
                    <div class="input-field">
                        <input type="tel" id="contact_number" name="contact_number" required>
                    </div>  
                </div>
        
                <div class="form-group">
                    <label for="email">Email:</label>
                    <div class="input-field">   
                    <input type="email" id="email" name="email" required>
                    </div>
                </div>
        
                <div class="form-group">
                    <label for="subject">Subject:</label>
                    <div class="input-field">
                        <input type="text" id="subject" name="subject" required>
                    </div>
                    
                </div>
        
                <div class="form-group">
                    <label for="message">Message:</label>
                    <div class="input-field">
                        <textarea id="message" name="message" required></textarea>
                    </div>
                    
                </div>
        
                <div class="form-group">
                    <input type="submit" value="Submit">
                </div>
            </form>
              </div>
            
        </div>
        
    

    <!--footer-->
    <?php
   include 'footer.php';
   ?>
</body>
</html>
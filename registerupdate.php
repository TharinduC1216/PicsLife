<!--Dinuri-->
<!--register page-->
<!--crud update-->

<?php
include 'config.php';

// Check if updateid is present in the GET request
if (isset($_GET['updateid'])) {
    $updateid = $_GET['updateid'];
    $sql = "select * from `client` where id=$updateid";
    $result = mysqli_query($con, $sql);
    $row = mysqli_fetch_assoc($result);
    $firstName = $row['firstName'];
    $lastName = $row['lastName'];
    $email = $row['email'];
    $contactNo = $row['contactNo'];
    $password = $row['password'];


    // Check if the form has been submitted
    if (isset($_POST['submit'])) {
        $firstName = $_POST['firstName'];
        $lastName = $_POST['lastName'];
        $email = $_POST['email'];
        $contactNo = $_POST['contactNo'];
        $password = $_POST['password'];

        // assign the string values in SQL update query
        $sql = "UPDATE `client` SET firstName='$firstName', lastName='$lastName', email='$email', contactNo='$contactNo', password='$password' WHERE id=$updateid";

        $result = mysqli_query($con, $sql);

        if ($result) {
            echo "<script>
            alert('Updated Successfully');
            window.location.href='registerdisplay.php';
          </script>";
        } else {
            echo "Update failed: " . mysqli_error($con);
        }
    }
}
?>



<!--html-->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/registerstyles.css">
    <script src="js/registeralert.js"></script>
    <title>Create New Account</title>
</head>

<body>

    <div class="box">
        <div class="container">

            <!--creating the form-->
            <form action="" method="post">
                <div class="header">
                    <header>Create New Account</header>
                </div>

                <div class="input-feild">
                    <div class="registername">

                        <!--name-->
                        <p class="field-name">Full Name</p>
                        <input type="text" class="input" placeholder="First Name" required name="firstName" autocomplete="off" value="<?php echo $firstName ?>">
                        <input type="text" class="input" placeholder="Last Name" required name="lastName" autocomplete="off" value="<?php echo $lastName ?>">
                    </div>
                </div>

                <!--email-->
                <div class="input-feild">
                    <p class="field-name">Email</p>
                    <input type="email" class="input" placeholder="john.w@gmail.com" required name="email" autocomplete="off" value="<?php echo $email ?>">
                </div>

                <!--contact no-->
                <div class="input-feild">
                    <p class="field-name">Contact No</p>
                    <input type="text" class="input" placeholder="+940000000" required name="contactNo" autocomplete="off" value="<?php echo $contactNo ?>">
                </div>

                <!--password-->
                <div class="input-feild">
                    <p class="field-name">Password</p>
                    <input type="password" class="input" placeholder="Password" required name="password" autocomplete="off" value="<?php echo $password ?>">
                </div>


                <!--button-->
                <div class="input-field">
                    <input type="submit" class="submit" value="Update Details" name="submit">
                </div>

            </form>

            <a class="goback" href="login.html">Back to Login</a>
        </div>

    </div>

</body>

</html>
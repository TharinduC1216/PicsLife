<!--Tharindu-->

<?php
include 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Details</title>
    <link rel="stylesheet" href="styles/clientdbdisplay.css">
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
    
        <button class="buttonh">
            <a href="event.php">Add user</a>
        </button>
    
        <div class="scrollable">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Id</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Mobile</th>
                    <th scope="col">Event Date</th>
                    <th scope="col">Event Time</th>
                    <th scope="col">Event Type</th>
                    <th scope="col">Photographer</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php 
            $sql = "SELECT * FROM event";
            $result = mysqli_query($con, $sql);
            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $id = $row['id'];
                    $full_name = $row['full_name'];
                    $email = $row['email'];
                    $phone = $row['phone'];
                    $event_date = $row['event_date'];
                    // Format time to remove leading zeros
                    $event_time = date("g:i A", strtotime($row['event_time']));
                    $event_type = $row['event_type'];
                    $photographer = $row['photographer'];

                    echo '<tr>
                            <td>'.$id.'</td>
                            <td>'.$full_name.'</td>
                            <td>'.$email.'</td>
                            <td>'.$phone.'</td>
                            <td>'.$event_date.'</td>
                            <td>'.$event_time.'</td>
                            <td>'.$event_type.'</td>
                            <td>'.$photographer.'</td>
                            <td>
                                <button class="buttonp"><a href="clientdbupdate.php?updateid='.$id.'">Update</a></button>
                                <button class="buttond"><a href="clientdbdelete.php?deleteid='.$id.'">Delete</a></button>
                            </td>
                        </tr>';
                }
            } else {
                echo "<tr><td colspan='9'>No records found</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>

    <!--Footer-->
<?php
include 'footer.php';

?>
</body>
</html>


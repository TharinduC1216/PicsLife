<!--Kojee-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/contactusinsert.css" type="text/css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <title>contactus</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>


    
    <!--header-->
    <?php
    include 'header.php';
    ?>
    
    <!--About us sub navigation-->
    <?php
    include 'aboutus-subnav.php';
    
    
    ?>

<body>

<?php
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Include the database configuration file
    require_once 'config.php';

    // Check if the required POST variables are set
    if (isset($_POST['full_name']) && isset($_POST['contact_number']) && isset($_POST['email']) && isset($_POST['subject']) && isset($_POST['message'])) {
        // Prepare and bind parameters
        $stmt = $con->prepare("INSERT INTO contactus (full_name, contact_number, email, subject, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $full_name, $contact_number, $email, $subject, $message);

        // Set parameters
        $full_name = $_POST['full_name'];
        $contact_number = $_POST['contact_number'];
        $email = $_POST['email'];
        $subject = $_POST['subject'];
        $message = $_POST['message'];

        // Execute statement
        if ($stmt->execute()) {
            $success_message = "New record created successfully";
        } else {
            $error_message = "Error: " . $stmt->error;
        }

        // Close statement
        $stmt->close();
    }
}

// Fetch last inserted data from the database
require_once 'config.php';
$result = $con->query("SELECT * FROM contactus ORDER BY id DESC LIMIT 1");

// Check if the query was successful
if ($result) {
    // Display data in table if available
    if ($result->num_rows > 0) {
        echo "<div class='message'>"; // Start message div
        if (isset($success_message)) {
            echo "<p style='color: green;'>$success_message</p>"; // Display success message if set
        }
        if (isset($error_message)) {
            echo "<p style='color: red;'>$error_message</p>"; // Display error message if set
        }
        echo "</div>"; // End message div

        echo "<table>";
        echo "<tr><th>ID</th><th>Full Name</th><th>Contact Number</th><th>Email</th><th>Subject</th><th>Message</th><th>Action</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["id"] . "</td>";
            echo "<td>" . $row["full_name"] . "</td>";
            echo "<td>" . $row["contact_number"] . "</td>";
            echo "<td>" . $row["email"] . "</td>";
            echo "<td>" . $row["subject"] . "</td>";
            echo "<td>" . $row["message"] . "</td>";
            echo "<td>

            <a href='contactusedit.php?id=" . $row["id"] . "' style='color: green;'>Edit</a> 
            <a href='contactusdelete.php?id=" . $row["id"] . "' style='color: red;'>Delete</a></td>";
            
            echo "</tr>";
        }
        echo "</table>";
        
        // Add back button
        echo "<a href='contactus.php' class='back-button'>Back</a>";
    } else {
        echo "<div class='message'>No records found</div>";
    }
} else {
    echo "<div class='message' style='color: red;'>Error fetching records: " . $con->error . "</div>";
}

// Close connection
$con->close();
?>

    

        
    

    <!--footer-->
    <?php
   include 'footer.php';
   ?>
</body>
</html>

<!--Kojee-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/contactusedit.css" type="text/css">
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

<?php
// Include the database configuration file
require_once 'config.php';

// Check if ID parameter is set and valid
if(isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch record from the database
    $stmt = $con->prepare("SELECT * FROM contactus WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // Check if the form is submitted
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Check if the required POST variables are set
            if (isset($_POST['full_name']) && isset($_POST['contact_number']) && isset($_POST['email']) && isset($_POST['subject']) && isset($_POST['message'])) {
                // Prepare and bind parameters for update query
                $stmt_update = $con->prepare("UPDATE contactus SET full_name = ?, contact_number = ?, email = ?, subject = ?, message = ? WHERE id = ?");
                $stmt_update->bind_param("sssssi", $_POST['full_name'], $_POST['contact_number'], $_POST['email'], $_POST['subject'], $_POST['message'], $id);

                // Execute update statement
                if ($stmt_update->execute()) {
                    // Redirect to edit.php after successful update
                    header("Location: contactusedit.php?id=$id&success=1");
                    exit();
                } else {
                    echo "<div>Error updating data: " . $stmt_update->error . "</div>";
                }

                // Close statement
                $stmt_update->close();
            }
        }

        
?>

<body>

<div class="container">
    <h1>Update Data</h1>

    <?php if(isset($_GET['success']) && $_GET['success'] == 1): ?>
        <div class="success-message">Data updated successfully!</div>
    <?php endif; ?>

    <table>
        <tr>
            <th>Field</th>
            <th>Value</th>
        </tr>
        <form action="contactusedit.php?id=<?php echo $id; ?>" method="POST">
            <tr>
                <td>ID</td>
                <td><?php echo $row['id']; ?></td>
            </tr>
            <tr>
                <td>Full Name</td>
                <td><input type="text" name="full_name" value="<?php echo $row['full_name']; ?>"></td>
            </tr>
            <tr>
                <td>Contact Number</td>
                <td><input type="text" name="contact_number" value="<?php echo $row['contact_number']; ?>"></td>
            </tr>
            <tr>
                <td>Email</td>
                <td><input type="text" name="email" value="<?php echo $row['email']; ?>"></td>
            </tr>
            <tr>
                <td>Subject</td>
                <td><input type="text" name="subject" value="<?php echo $row['subject']; ?>"></td>
            </tr>
            <tr>
                <td>Message</td>
                <td><input type="text" name="message" value="<?php echo $row['message']; ?>"></td>
            </tr>
            <tr>
                <td colspan="2">
                    <input type="submit" class="update-button" value="Update">
                </td>
            </tr>
        </form>
    </table>
</div>

<?php
    } else {
        echo "Record not found";
    }
} else {
    echo "Invalid ID";
}
?>

        
    

    <!--footer-->
    <?php
   include 'footer.php';
   ?>
</body>
</html>


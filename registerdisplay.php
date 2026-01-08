<!--Dinuri-->
<!--redirected after creating account-->
<!--crud read and display-->

<?php
include 'config.php';

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/registerstyles.css">
    <link rel="stylesheet" href="styles/registerdisplaystyles.css">
    <link rel="stylesheet" href="styles/headerfooterstyles.css">
    <title>Confirm Your Details</title>
</head>

<body>


    <div class="box">
        <div class="container">
            <table class="table">
                <thead>
                    <tr>
                        <th class="col">First Name</th>
                        <th class="col">Last Name</th>
                        <th class="col">Email</th>
                        <th class="col">Contact Number</th>
                    </tr>
                </thead>

                <tbody>

                    <!--php-->
                    <?php
                    $sql = "SELECT * FROM `client` ORDER BY id DESC LIMIT 1";

                    $result = mysqli_query($con, $sql);

                    if ($result) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $id = $row['id'];
                            $firstname = $row['firstName'];
                            $lastName = $row['lastName'];
                            $email = $row['email'];
                            $contactNo = $row['contactNo'];

                            echo '<tr class="tr">
                <td class="td">' . $firstname . '</td>
                <td class="td">' . $lastName . '</td>
                <td class="td">' . $email . '</td>
                <td class="td">' . $contactNo . '</td>
                <td></td>
              </tr>';

                            // Second row for buttons
                            echo '<tr>
                <td colspan="5" style="text-align: center;">  <!-- colspan="5" makes it span all the columns -->
                    <button class="crud-btn-dn" onclick="window.location.href=\'registerupdate.php?updateid=' . $id . '\';">Edit Details</button>
                    <button class="crud-btn-dn" onclick="window.location.href=\'registerdelete.php?deleteid=' . $id . '\';">Delete Account</button>
                    <button class="crud-btn-dn" onclick="window.location.href=\'clientdb.php\';">Go to Dashboard</button>
                </td>
              </tr>';
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>




</body>

</html>
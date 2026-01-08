<!--Dinuri-->
<!--Logout function for all pages-->

<?php

session_start();

session_destroy();

header('Location: index.php');

?>
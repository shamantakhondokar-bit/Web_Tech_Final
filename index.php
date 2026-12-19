<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<!DOCTYPE html>

<html lang="en">

<head>     
    <meta charset="UTF-8">  
    <title>Patient Portal - HealthCare</title>     
    <link rel="stylesheet" href="style.css"> 
</head>

<body>

<header class="header">     
<h2>HealthCare - Patient Portal\</h2>     
<p>Welcome to your patient account\</p> 
</header>

<div class="container">

<nav class="menu">

    <a href="index.php?page=profile">My Profile</a>

    <a href="index.php?page=booking">Book Appointment</a>

    <a href="index.php?page=appointments">My Appointments</a>

    <a href="index.php?page=records">Medical Records</a> 

</nav>

<?php

$page = $_GET['page'] ?? 'profile';

$page = $_GET['page'] ?? 'profile';

if($page == 'profile') {

include 'profile.php';

}

elseif($page == 'booking') {

    include 'booking.php';

}
elseif($page == 'appointments') {

    include 'appointments.php';

}
elseif($page == 'records') {

    include 'records.php';

}
else {

    echo "<h2>Page Not Found</h2>";

}

?>


</div>

</body>
</html>

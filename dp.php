<?php

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $mobile = $_POST["mobile"];
    $age = $_POST["age"];


    // Name Validation
    if (empty($name)) {
        $errors[] = "Name is required.";
    }


    // Email Validation
    if (empty($email)) {
        $errors[] = "Email is required.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }


    // Mobile Validation
    if (empty($mobile)) {
        $errors[] = "Mobile number is required.";
    }
    elseif (!preg_match("/^01[3-9][0-9]{8}$/", $mobile)) {
        $errors[] = "Invalid mobile number.";
    }


    // Age Validation
    if (empty($age)) {
        $errors[] = "Age is required.";
    }
    elseif (!is_numeric($age) || $age < 1 || $age > 120) {
        $errors[] = "Invalid age.";
    }


    // Result
    if (count($errors) == 0) {

        echo "<h2>Profile Updated Successfully!</h2>";

        echo "Name: " . htmlspecialchars($name) . "<br>";
        echo "Email: " . htmlspecialchars($email) . "<br>";
        echo "Mobile: " . htmlspecialchars($mobile) . "<br>";
        echo "Age: " . htmlspecialchars($age);

    }

}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile Result</title>
</head>
<body>

<?php

if (count($errors) > 0) {

    echo "<h2>Profile Update Failed</h2>";

    foreach ($errors as $error) {

        echo "<p>$error</p>";

    }

    echo '<a href="Demo.php">Go Back</a>';

}

?>

</body>
</html>
<?php

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $department = $_POST["department"];
    $doctor = $_POST["doctor"];
    $date = $_POST["date"];
    $time = $_POST["time"];
    $reason = $_POST["reason"];


    // Name Validation
    if (empty($name)) {
        $errors[] = "Patient name is required.";
    }


    // Department Validation
    if (empty($department)) {
        $errors[] = "Please select a department.";
    }


    // Doctor Validation
    if (empty($doctor)) {
        $errors[] = "Please select a doctor.";
    }


    // Date Validation
    if (empty($date)) {
        $errors[] = "Appointment date is required.";
    }
    elseif ($date < date("Y-m-d")) {
        $errors[] = "Appointment date cannot be in the past.";
    }


    // Time Validation
    if (empty($time)) {
        $errors[] = "Please select appointment time.";
    }


    // Reason Validation
    if (empty($reason)) {
        $errors[] = "Reason for visit is required.";
    }


    // Result
    if (count($errors) == 0) {

        echo "<h2>Appointment Booked Successfully!</h2>";

        echo "Patient Name: " . htmlspecialchars($name) . "<br>";
        echo "Department: " . htmlspecialchars($department) . "<br>";
        echo "Doctor: " . htmlspecialchars($doctor) . "<br>";
        echo "Date: " . htmlspecialchars($date) . "<br>";
        echo "Time: " . htmlspecialchars($time) . "<br>";
        echo "Reason: " . htmlspecialchars($reason);

    }

}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Appointment Result</title>
</head>
<body>

<?php

if (count($errors) > 0) {

    echo "<h2>Appointment Booking Failed</h2>";

    foreach ($errors as $error) {

        echo "<p>$error</p>";

    }

    echo '<a href="index.php">Go Back</a>';

}

?>

</body>
</html>
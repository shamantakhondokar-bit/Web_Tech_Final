<?php

include 'config.php';

$errors = [];
$old = $_POST;
$success = "";

if(isset($_POST['updateProfile'])) {

    $name = trim($_POST['patientName'] ?? '');
    $email = trim($_POST['patientEmail'] ?? '');
    $mobile = trim($_POST['patientMobile'] ?? '');
    $age = trim($_POST['patientAge'] ?? '');

    // Name validation
    if(empty($name)) {
        $errors['patientName'] = "Name is required";
    }

    // Email validation
    if(empty($email)) {
        $errors['patientEmail'] = "Email is required";
    }
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['patientEmail'] = "Invalid email";
    }

    // Mobile validation
    if(empty($mobile)) {
        $errors['patientMobile'] = "Mobile number is required";
    }
    elseif(!preg_match("/^[0-9]{11}$/", $mobile)) {
        $errors['patientMobile'] = "Enter 11 digit mobile number";
    }

    // Age validation
    if(empty($age)) {
        $errors['patientAge'] = "Age is required";
    }
    elseif(!is_numeric($age) || $age < 1 || $age > 120) {
        $errors['patientAge'] = "Invalid age";
    }

    // Insert data into database
    if(empty($errors)) {

        $sql = "INSERT INTO patients
        (patientName, patientEmail, patientMobile, patientAge)
        VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sssi",
            $name,
            $email,
            $mobile,
            $age
        );

        if(mysqli_stmt_execute($stmt)) {

            $success = "Profile Created Successfully!";

        }
        else {

            $success = "Database Insert Failed!";

        }

        mysqli_stmt_close($stmt);

    }

}

$page = 'profile';

include 'index.php';

?>
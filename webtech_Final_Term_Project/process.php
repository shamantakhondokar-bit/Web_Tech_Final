<?php

//include 'config.php';

header('Content-Type: application/json');

$errors = [];

$name = trim($_POST['patientName'] ?? '');
$email = trim($_POST['patientEmail'] ?? '');
$mobile = trim($_POST['patientMobile'] ?? '');
$age = trim($_POST['patientAge'] ?? '');

// Name validation
if(empty($name)) {
    $errors['patientName'] = "Name is required";
}
elseif(!preg_match("/^[a-zA-Z ]+$/", $name)) {
    $errors['patientName'] = "Invalid name! Only letters are allowed";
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


if(empty($errors)) {

    mysqli_report(MYSQLI_REPORT_OFF);

    $conn = new mysqli("localhost", "root", "", "healthcare_db");

    
    if(!$conn->connect_error) {

        $sql = "INSERT INTO patients
        (patientName, patientEmail, patientMobile, patientAge)
        VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        if($stmt) {

            mysqli_stmt_bind_param(
                $stmt, "sssi",
                $name, $email, $mobile, $age
            );

            if(mysqli_stmt_execute($stmt)) {
                echo json_encode([
                    "success" => true,
                    "message" => "Profile Created Successfully!"
                ]);
            }

            mysqli_stmt_close($stmt);
        }

        mysqli_close($conn);

    }

    
    else {

        $file = "patients.json";
        $data = [];

        if(file_exists($file)) {
            $data = json_decode(file_get_contents($file), true) ?? [];
        }

        $data[] = [
            "patientName" => $name,
            "patientEmail" => $email,
            "patientMobile" => $mobile,
            "patientAge" => $age
        ];

        file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));

        echo json_encode([
            "success" => true,
            "message" => "Data saved in JSON file!"
        ]);
    }

}
else {

    echo json_encode([
        "success" => false,
        "message" => "Validation Failed!",
        "errors" => $errors
    ]);

}
?>

<?php
session_start();
include 'config.php';
$errors = [];
$old = $_POST;
$success = "";


if(isset($_POST['bookAppointment'])) {

    $name = trim($_POST['patientName'] ?? '');
    $email = trim($_POST['patientEmail'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $doctor = trim($_POST['doctor'] ?? '');
    $date = $_POST['appointmentDate'] ?? '';
    $time = $_POST['appointmentTime'] ?? '';
    $reason = trim($_POST['reason'] ?? '');

    $errors = [];

    // Name validation
if (empty($name)) {
    $errors[] = "Patient name is required";
}
elseif (!preg_match("/^[a-zA-Z ]+$/", $name)) {
    $errors[] = "Invalid name! Only letters are allowed";
}
    // Email validation
    if(empty($email)) {
        $errors['patientEmail'] = "Email is required";
    }
    else if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['patientEmail'] = "Invalid email address";
    }

    // Other fields validation
    if(empty($department) || empty($doctor) ||
       empty($date) || empty($time) || empty($reason)) {
        $errors[] = "All fields are required";
    }

    // Date validation
    if(!empty($date) && $date < date('Y-m-d')) {
        $errors[] = "Please select a valid future date";
    }

    if(!empty($errors)) {
        foreach($errors as $error) {
            echo "<p style='color:red;'>"
                . htmlspecialchars($error) . "</p>";
        }
        echo "<a href='index.php?page=booking'>Go Back</a>";
        exit();
    }

    // Insert appointment
    $sql = "INSERT INTO appointments
    (patientName, patientEmail, department,
     doctor, appointmentDate, appointmentTime,
     reason)
    VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssssss",
        $name,
        $email,
        $department,
        $doctor,
        $date,
        $time,
        $reason
    );

  if($stmt->execute()) {
    $_SESSION['patientName'] = $name;
    $_SESSION['patientEmail'] = $email;

    setcookie("patientName", $name, time() + (86400 * 30), "/");

    $stmt->close();
    $conn->close();

    header("Location: index.php?page=booking&success=1");
    exit();

}else {
        echo "Booking Failed: " . htmlspecialchars($stmt->error);
    }
    

    $stmt->close();
}

$conn->close();

?>

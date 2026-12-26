<?php
if(isset($_GET['success']) && $_GET['success'] == 1) {
    echo "<p style='color:green; font-size:22px;'>
    Appointment Booked Successfully!
    </p>";
}
?>
<?php
session_start();

if(isset($_SESSION['patientName'])) {
    echo "<p style='color:green;'>Welcome, " .
    htmlspecialchars($_SESSION['patientName']) . "</p>";
}
?>
<section class="page">

    <h2>Book Appointment</h2>

    <p class="error">* All fields are required</p>

    <form action="booking_process.php" method="POST">

        <div class="form-group">
            <label>Patient Name</label>
            <input type="text" name="patientName" value="<?php echo htmlspecialchars($_COOKIE['patientName'] ?? ''); ?>"
             placeholder="Enter your full name" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="patientEmail"
                   placeholder="Enter your email" required>
        </div>

        <div class="form-group">
            <label>Department</label>
            <select name="department" required>
                <option value="">Select Department</option>
                <option value="Medicine">Medicine</option>
                <option value="Cardiology">Cardiology</option>
                <option value="Neurology">Neurology</option>
                <option value="Orthopedics">Orthopedics</option>
                <option value="Dental">Dental</option>
                <option value="Pediatrics">Pediatrics</option>
            </select>
        </div>

        <div class="form-group">
            <label>Doctor Name</label>
            <input type="text" name="doctor"
                   placeholder="Enter doctor name" required>
        </div>

        <div class="form-group">
            <label>Appointment Date</label>
            <input type="date" name="appointmentDate"
                   min="<?php echo date('Y-m-d'); ?>" required>
        </div>

        <div class="form-group">
            <label>Appointment Time</label>
            <input type="time" name="appointmentTime" required>
        </div>

        <div class="form-group">
            <label>Reason for Visit</label>
            <textarea name="reason" rows="4"
                      placeholder="Write your problem"
                      required></textarea>
        </div>

        <button type="submit" name="bookAppointment">
            Book Appointment
        </button>

    </form>
    

</section>

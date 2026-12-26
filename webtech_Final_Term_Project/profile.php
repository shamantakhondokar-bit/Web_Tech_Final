<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<?php $errors = $errors ?? [];
$old = $old ?? [];
$success = $success ?? "" ?>

<section class="page">

<h2>My Profile</h2>

<p class="error">* required fields</p>

<form action="process.php" method="POST" >

    <div class="form-group">
        <label>Full Name</label>

        <input type="text" name="patientName" id="patientName">

       <span class="error" id="nameMessage">
    <?php echo $errors['patientName'] ?? ''; ?>
</span>
    </div>

    <div class="form-group">
        <label>Email</label>

        <input type="text" name="patientEmail"
        value="<?php echo htmlspecialchars($old['patientEmail'] ?? ''); ?>">

        <span class="error" id="emailMessage">
            <?php echo $errors['patientEmail'] ?? ''; ?>
        </span>
    </div>

    <div class="form-group">
        <label>Mobile Number</label>

        <input type="text" name="patientMobile"
        value="<?php echo htmlspecialchars($old['patientMobile'] ?? ''); ?>">

        <span class="error">
            <?php echo $errors['patientMobile'] ?? ''; ?>
        </span>
    </div>

    <div class="form-group">
        <label>Age</label>

        <input type="text" name="patientAge"
        value="<?php echo htmlspecialchars($old['patientAge'] ?? ''); ?>">

        <span class="error">
            <?php echo $errors['patientAge'] ?? ''; ?>
        </span>
    </div>

    <button type="submit" name="updateProfile">
    Update Profile
    </button>
</form>


<p id="result"></p>

<script>
document.getElementById("patientName").addEventListener("input", function() {

    let name = this.value;
    let xhr = new XMLHttpRequest();

    xhr.open("POST", "ajax.php", true);

    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    xhr.onload = function() {
        let data = JSON.parse(xhr.responseText);
        document.getElementById("nameMessage").innerHTML = data.message;
        
    };

    xhr.send("patientName=" + encodeURIComponent(name));

});
</script>
</section>

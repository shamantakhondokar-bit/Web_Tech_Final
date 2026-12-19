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

<form action="process.php" method="POST">

    <div class="form-group">
        <label>Full Name</label>

        <input type="text" name="patientName"
        value="<?php echo htmlspecialchars($old['patientName'] ?? ""); ?>">

        <span class="error">
            <?php echo $errors['patientName'] ?? ''; ?>
        </span>
    </div>

    <div class="form-group">
        <label>Email</label>

        <input type="text" name="patientEmail"
        value="<?php echo htmlspecialchars($old['patientEmail'] ?? ''); ?>">

        <span class="error">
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

<p class="result"><?php echo $success; ?></p>

</section>

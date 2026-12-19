
<?php
include __DIR__ . "/../CONTROL/LoanOfficerUpdateProfileControl.php";

function safeValue($key)
{
    return htmlspecialchars($GLOBALS["profile"][$key] ?? "", ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Loan Officer Profile</title>
    <link rel="stylesheet" href="../LoanOfficer/LoanOfficerUpdateProfile.css">
</head>

<body>

    <div class="container">
        <h1>Update Profile</h1>
        <p class="subtitle">Edit your Loan Officer information</p>

        <?php if (!empty($successMessage)): ?>
            <p class="success-message">
                <?php echo htmlspecialchars($successMessage); ?>
            </p>
        <?php endif; ?>

        <?php if (!empty($errorMessage)): ?>
            <p class="error-message">
                <?php echo htmlspecialchars($errorMessage); ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="">

            <div class="form-group">
                <label>First Name</label>
                <input type="text" name="firstName" value="<?php echo safeValue('first_name'); ?>" required>
                <span class="error"><?php echo htmlspecialchars($firstNameError); ?></span>
            </div>

            <div class="form-group">
                <label>Last Name</label>
                <input type="text" name="lastName" value="<?php echo safeValue('last_name'); ?>" required>
                <span class="error"><?php echo htmlspecialchars($lastNameError); ?></span>
            </div>

            <div class="form-group">
                <label>Father Name</label>
                <input type="text" name="fatherName" value="<?php echo safeValue('father_name'); ?>">
            </div>

            <div class="form-group">
                <label>Date of Birth</label>
                <input type="date" name="dob" value="<?php echo safeValue('dob'); ?>">
            </div>

            <div class="form-group">
                <label>Gender</label>
                <select name="gender" required>
                    <option value="">Select Gender</option>
                    <option value="Male" <?php echo safeValue('gender') === 'Male' ? 'selected' : ''; ?>>Male</option>
                    <option value="Female" <?php echo safeValue('gender') === 'Female' ? 'selected' : ''; ?>>Female</option>
                    <option value="Other" <?php echo safeValue('gender') === 'Other' ? 'selected' : ''; ?>>Other</option>
                </select>
            </div>

            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" value="<?php echo safeValue('phone'); ?>" required>
                <span class="error"><?php echo htmlspecialchars($phoneError); ?></span>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?php echo safeValue('email'); ?>" required>
                <span class="error"><?php echo htmlspecialchars($emailError); ?></span>
            </div>

            <div class="form-group">
                <label>Address</label>
                <textarea name="address" required><?php echo safeValue('address'); ?></textarea>
                <span class="error"><?php echo htmlspecialchars($addressError); ?></span>
            </div>

            <div class="form-group">
                <label>Employee ID</label>
                <input type="text" name="employeeId" value="<?php echo safeValue('employee_id'); ?>">
            </div>

            <div class="form-group">
                <label>Branch</label>
                <input type="text" name="branch" value="<?php echo safeValue('branch'); ?>">
            </div>

            <div class="form-group">
                <label>Joining Date</label>
                <input type="date" name="joiningDate" value="<?php echo safeValue('joining_date'); ?>">
            </div>

            <div class="form-group">
                <label>Username (Cannot be changed)</label>
                <input type="text" value="<?php echo safeValue('username'); ?>" readonly>
            </div>

            <div class="button-group">
                <button type="submit" name="updateProfile">Update Profile</button>
                <a href="LoanOfficerProfileView.php" class="back-button">Cancel</a>
            </div>

        </form>
    </div>

</body>
</html>

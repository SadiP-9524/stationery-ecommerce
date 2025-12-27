<?php
include('header.php');
if (isset($_POST['reset_password'])) {
    $email = $_POST['email'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if the email exists in the database
    $email_check_sql = "SELECT * FROM tbl_users WHERE email='$email'";
    $email_check_res = mysqli_query($conn, $email_check_sql);
    $email_count = mysqli_num_rows($email_check_res);

    if ($email_count == 1) {
        if ($new_password === $confirm_password) {
            // Query to update user password
            $sql = "UPDATE tbl_users SET password='$new_password' WHERE email='$email'";
            $res = mysqli_query($conn, $sql);

            if ($res) {
                // Redirect to signin.php with success message
                header('Location: signin.php?message=password_updated');
                exit;
            } else {
                echo "<div class='error'>Failed to update password. Please try again.</div>";
            }
        } else {
            echo "<div class='error'>Passwords do not match. Please try again.</div>";
        }
    } else {
        echo "<div class='error'>User is not registered or invalid email.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
</head>
<body>
    <div class="container" id="reset_password">
        <div class="title"> Reset Password </div>
        <form method="POST" action="" >
            <div class="form">
                <div class="input_field">
                    <label>Email</label>
                    <input type="email" class="input" required="required" name="email">
                </div>
                <div class="input_field">
                    <label>New Password</label>
                    <input type="password" class="input" required="required" name="new_password">
                </div>
                <div class="input_field">
                    <label>Confirm Password</label>
                    <input type="password" class="input" required="required" name="confirm_password">
                </div>
                <div class="input_field">
                <input type="submit" value="Reset Password" name="reset_password" class="btn">
                </div>
            </div>
        </form>
    </div>
</body>
</html>
<?php include('footer.php'); ?>

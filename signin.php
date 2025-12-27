<?php
include('header.php');
if (isset($_POST['signin'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Query to check user credentials
    $sql = "SELECT * FROM tbl_users WHERE email='$email' AND password='$password'";
    $res = mysqli_query($conn, $sql);
    $count = mysqli_num_rows($res);

    if ($count == 1) {
        // User found, store user info in session
        $row = mysqli_fetch_assoc($res);
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['user_name'] = $row['name'];
        
        // Redirect to furniture page
        header('Location: stationary.php');
        exit;
    } else {
        echo "<div class='error'>Invalid Email or Password.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>
</head>
<body>
        <?php if (isset($_GET['message']) && $_GET['message'] == 'password_updated'): ?>
            <div class="success">Password updated successfully. Please sign in.</div>
        <?php endif; ?>
    <div class="container" id="signin">
        <div class="title"> Sign In </div>
        <form method="POST" action="" >
            <div class="form">
                <div class="input_field">
                    <label>Email</label>
                    <input type="email" class="input" required="required" name="email">
                </div>
                <div class="input_field">
                    <label>Password</label>
                    <input type="password" class="input" required="required" name="password">
                </div>
                <div class="input_field">
                <input type="submit" value="Sign In" name="signin" class="btn">
                </div>

                <p>Don't have an account?<p>
                <div class="input_field">
                <a href="user.php" class="btn"> Sign Up
                </a>
                </div>

                <p><a href="forgot_password.php" class="btn">Forgot Password?</a></p>
            </div>
        </form>
    </div>
</body>
</html>
<?php include('footer.php'); ?>

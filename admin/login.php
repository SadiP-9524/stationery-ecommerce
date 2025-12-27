<?php include('../config/constants.php');?>
<html>
    <head>
        <title>Login-furniture</title>
        <link rel="stylesheet" href="../css/admin.css">
    </head>
    <body>
        <div class="login">
            <h1>Admin Login</h1>
            <br>
            <?php
            if(isset($_SESSION['login'])){
                echo $_SESSION['login'];
                unset ($_SESSION['login']);
            }
            if(isset($_SESSION['no-login-message'])){
                echo $_SESSION['no-login-message'];
                unset ($_SESSION['no-login-message']);
            }

            ?>
            <br><br>

            <!-- login form start here -->
             <form action="" method="POST" >
                Username: <br>
                <input type="text" name="username" class="box" placeholder="enter username"><br><br>
                Password: <br>
                <input type="password" name="password" class="box" placeholder="Enter Password"> <br><br>
                <input type="submit" name="submit" value="login" class="btn-primary">
                <br><br>
             </form>
            <!-- login form ends here -->

        </div>
    </body>
</html>
<?php
//check whether the submit button is clicked or not
if(isset($_POST['submit'])){
    // process for login
    // 1.get the data from login form
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password=$_POST['password'];

    // 2. sql to check whether the user with username and password exists or not
    $sql = "SELECT * FROM tbl_admin WHERE username='$username'";

    // 3. Execute the query
    $res=mysqli_query($conn, $sql);

    // 4. Count rows to check whether the user exists or not
    $count=mysqli_num_rows($res);

         if ($count == 1) {
        // Fetch the user data
        $row = mysqli_fetch_assoc($res);
        $stored_password = $row['password']; // The stored hashed password in the database
            
        // 5. Verify if the password matches
            if (password_verify($password, $stored_password)) {
                // If the password matches, set session as logged in
                $_SESSION['login'] = "<div class='success'>Login Successful.</div>";
                $_SESSION['user'] = $username; // To check whether the user is logged in or not
                // Redirect to the home page
                header('location:' . SITEURL . 'admin/admin.php');
            } else {
                // If password doesn't match, show an error message
                $_SESSION['login'] = "<div class='error'>Incorrect Password.</div>";
                header('location:' . SITEURL . 'admin/login.php');
            }
        } else {
            // If user doesn't exist, show an error message
            $_SESSION['login'] = "<div class='error'>Username or Password doesn't exist.</div>";
            header('location:' . SITEURL . 'admin/login.php');
        }
}
?>

<?php
include('header.php');
if (isset($_POST['signup'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    try {
        // Query to insert user data into the database
        $sql = "INSERT INTO tbl_users (name, email, password, phone, address) VALUES ('$name', '$email', '$password', '$phone', '$address')";
        $res = mysqli_query($conn, $sql);

        if ($res) {
            // Redirect to sign-in page
            header('Location: signin.php');
            exit;
        } else {
            echo "<div class='error'>Failed to Register.</div>";
        }
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1062) {
            // 1062 is the error code for duplicate entry
            echo "<div class='error'>User is already registered with this email.</div>";
        } else {
            echo "<div class='error'>Failed to Register. Error: " . $e->getMessage() . "</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User - Login and Register</title>
    <script>
        function validateForm() {
            var name = document.forms["signupForm"]["name"].value;
            var email = document.forms["signupForm"]["email"].value;
            var phone = document.forms["signupForm"]["phone"].value;
            var password = document.forms["signupForm"]["password"].value;
            var namePattern = /^[a-zA-Z\s]{4,}$/;
            var emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;
            var phonePattern = /^(98|97)[0-9]{8}$/;


            if (!namePattern.test(name)) {
                alert("Name must contain at least 4 letters and cannot contain numbers or special characters.");
                return false;
            }

            if (!emailPattern.test(email)) {
                alert("Please enter a valid email address.");
                return false;
            }

            if (!passwordPattern.test(password)) {
                alert("Password must be at least 6 characters long and include at least one uppercase letter, one lowercase letter, one number, and one special character.");
                return false;
            }

            if (password.length < 6) {
                alert("Password must be at least 6 characters long.");
                return false;
            }

            if (!phonePattern.test(phone)) {
                alert("Please enter a valid 10-digit phone number starting with 98 or 97.");
                return false;
            }

            return true;
        }
    </script>
</head>
<body>
    <div class="container" id="signup">
        <div class="title"> Register </div>
        <form method="POST" action="" name="signupForm" onsubmit="return validateForm()">
            <div class="form">
                <div class="input_field">
                    <label>Name</label>
                    <input type="text" class="input" required="required" name="name">
                </div>
                <div class="input_field">
                    <label>Email</label>
                    <input type="email" class="input" required="required" name="email">
                </div>
                <div class="input_field">
                    <label>Password</label>
                    <input type="password" class="input" required="required" name="password">
                </div>

                <div class="input_field">
                <label>Phone</label>
                <input type="tel" class="input" id="phone" name="phone" pattern="[0-9]{10}" maxlength="10" placeholder="Enter 10 digit number" required>
                </div>
                <div class="input_field">
                    <label>Address</label>
                    <input type="text" class="input" required="required" name="address">
                </div>
                <div class="input_field">
                <input type="submit" value="Sign Up" name="signup" class="btn">
                </div>
                <p>Already have an account?<p>
                <div class="input_field">
                <a href="signin.php" class="btn"> Sign In </a>
                </div>
            </div>
        </form>
    </div>
</body>
</html>
<?php include('footer.php'); ?>

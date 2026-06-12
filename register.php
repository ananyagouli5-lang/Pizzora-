<?php
session_start();
include("db.php");
$message = "";

if(isset($_POST['register']))//creates new user account
{
    $fullname = mysqli_real_escape_string(
        $conn,
        $_POST['fullname']
    );
    $email = mysqli_real_escape_string(
        $conn,
        $_POST['email']
    );
    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );
    $check =
    mysqli_query(
        $conn,
        "SELECT * FROM users WHERE email='$email'"
    );
    if(mysqli_num_rows($check) > 0)
    {
        $message = "Email already exists!";
    }
    else
    {
        $sql =
        "INSERT INTO users
        (fullname,email,password)
        VALUES
        ('$fullname','$email','$password')";

        if(mysqli_query($conn,$sql))
        {
            $message =
            "Registration successful! Login now.";
        }
        else
        {
            $message = "Registration failed!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
     <title>Register - Pizzora</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <form method="POST">
        <h2>Create Account</h2>
        <br>
        <?php
        if($message!="")
        {
            echo "<p>$message</p>";
        }
        ?>
        <label>Full Name</label>
        <input type="text"name="fullname"required>
        <label>Email</label>
        <input type="email"name="email"required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit"name="register"> Register </button>
        <br><br>
        <a href="login.php">
                       Already have account? Login
        </a>
    </form>
</div>
</body>
</html>
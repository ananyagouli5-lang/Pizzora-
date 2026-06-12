<?php
session_start();
include("db.php");
$message = "";
if(isset($_POST['login']))//Authenticates user and starts session,if correct then los them in
{
    $email =
    mysqli_real_escape_string(
        $conn,
        $_POST['email']
    );
    $password =
    $_POST['password'];
    $sql =
    mysqli_query(
        $conn,
        "SELECT * FROM users
        WHERE email='$email'"
    );
    if(mysqli_num_rows($sql) > 0)
    {
        $user =
        mysqli_fetch_assoc($sql);

        if(
            password_verify(
                $password,
                $user['password']
            )
        )
        {
            $_SESSION['user_id']
            = $user['id'];

            $_SESSION['fullname']
            = $user['fullname'];

            header("Location:index.php");
            exit();
        }
        else
        {
            $message =
            "Invalid Password!";
        }
    }
    else
    {
        $message =
        "User not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login - Pizzora</title>
<link rel="stylesheet"href="style.css">
</head>
<body>
<div class="container">
<form method="POST">
<h2>Login</h2>
<?php
if($message!="")
{
    echo "<p>$message</p>";
}
?>
<label>Email</label>
<input type="email" name="email" required>
<label>Password</label>
<input type="password" name="password" required>
<button type="submit" name="login">Login</button>
<br><br>
<a href="register.php">
Create New Account
</a>
</form>
</div>
</body>
</html>
<?php

include 'config.php';
$message = '';
if(isset($_POST['register'])){
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=:email OR username=:username");
    $stmt->execute(['email'=>$email,'username'=>$username]);
    if($stmt->rowCount() > 0){
        $message = "User already exists!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (username,email,password) VALUES (:username,:email,:password)");
        $stmt->execute(['username'=>$username,'email'=>$email,'password'=>$password]);
        header('Location: login.php'); exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - Student Management</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form-container">
<h2>Register</h2>
<?php if($message) echo "<p class='error'>$message</p>"; ?>
<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit" name="register">Register</button>
<p>Already have an account? <a href="login.php">Login</a></p>
</form>
</div>
</body>
</html>

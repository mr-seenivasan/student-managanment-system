<?php
session_start();
include "db.php";

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM staff WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if($result->num_rows == 1){
        $_SESSION['staff'] = $username;
        header("Location: dashboard.php");
        exit();
    }else{
        $error = "Login Failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Staff Login</title>

<style>

body{
    margin:0;
    font-family: Arial, Helvetica, sans-serif;
    background: linear-gradient(135deg,#667eea,#764ba2);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.login-box{
    background:white;
    padding:40px;
    width:320px;
    border-radius:10px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
    text-align:center;
}

.login-box h2{
    margin-bottom:25px;
}

input{
    width:100%;
    padding:10px;
    margin:10px 0;
    border-radius:6px;
    border:1px solid #ccc;
    font-size:15px;
}

.login-btn{
    width:100%;
    padding:10px;
    background:#667eea;
    border:none;
    color:white;
    font-size:16px;
    border-radius:6px;
    cursor:pointer;
}

.login-btn:hover{
    background:#5563d1;
}

.register-btn{
    margin-top:15px;
    display:inline-block;
    padding:10px 20px;
    background:#28a745;
    color:white;
    text-decoration:none;
    border-radius:6px;
}

.register-btn:hover{
    background:#1f8c38;
}

.error{
    color:red;
    margin-bottom:10px;
}

</style>
</head>

<body>

<div class="login-box">

<h2>Staff Login</h2>

<?php if(isset($error)){ ?>
<p class="error"><?php echo $error; ?></p>
<?php } ?>

<form method="POST">

<input type="text" name="username" placeholder="Enter Username" required>

<input type="password" name="password" placeholder="Enter Password" required>

<button type="submit" name="login" class="login-btn">Login</button>

</form>

<a href="register.php" class="register-btn">Register</a>

</div>

</body>
</html>
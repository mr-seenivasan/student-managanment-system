<?php
include "db.php";

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile_number'];
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $sql = "INSERT INTO staff(name,email,mobile_number,username,password) 
            VALUES('$name','$email','$mobile','$username','$password')";
    
    if($conn->query($sql)){
        header("Location: login.php");
        exit();
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Staff Register</title>

<style>

body{
    margin:0;
    font-family: Arial, Helvetica, sans-serif;
    background: linear-gradient(135deg,#43cea2,#185a9d);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.register-box{
    background:white;
    padding:40px;
    width:350px;
    border-radius:10px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
    text-align:center;
}

.register-box h2{
    margin-bottom:20px;
}

input{
    width:100%;
    padding:10px;
    margin:8px 0;
    border-radius:6px;
    border:1px solid #ccc;
    font-size:14px;
}

.register-btn{
    width:100%;
    padding:10px;
    background:#43cea2;
    border:none;
    color:white;
    font-size:16px;
    border-radius:6px;
    cursor:pointer;
    margin-top:10px;
}

.register-btn:hover{
    background:#36b58f;
}

.login-link{
    margin-top:15px;
    display:block;
    text-decoration:none;
    color:#185a9d;
    font-weight:bold;
}

.error{
    color:red;
    margin-bottom:10px;
}

</style>

</head>

<body>

<div class="register-box">

<h2>Staff Register</h2>

<?php if(isset($error)){ ?>
<p class="error"><?php echo $error; ?></p>
<?php } ?>

<form method="POST">

<input type="text" name="name" placeholder="Enter Name" required>

<input type="email" name="email" placeholder="Enter Email" required>

<input type="text" name="mobile_number" placeholder="Enter Mobile Number" required>

<input type="text" name="username" placeholder="Enter Username" required>

<input type="password" name="password" placeholder="Enter Password" required>

<button type="submit" name="register" class="register-btn">Register</button>

</form>

<a href="login.php" class="login-link">Already have an account? Login</a>

</div>

</body>
</html>
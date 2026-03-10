<?php
include "db.php";

if(isset($_POST['save'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $register_number = $_POST['register_number'];
    $mobile_number = $_POST['mobile_number'];

    $sql = "INSERT INTO students(name,email,course,register_number,mobile_number)
            VALUES('$name','$email','$course','$register_number','$mobile_number')";

    if($conn->query($sql)){
        $msg = "Student Added Successfully";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>

<style>

body{
    margin:0;
    font-family: Arial, Helvetica, sans-serif;
    background: linear-gradient(135deg,#ff9966,#ff5e62);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.form-box{
    background:white;
    padding:40px;
    width:380px;
    border-radius:10px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

.form-box h2{
    text-align:center;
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

button{
    width:100%;
    padding:10px;
    margin-top:10px;
    border:none;
    border-radius:6px;
    font-size:16px;
    cursor:pointer;
}

.save-btn{
    background:#28a745;
    color:white;
}

.save-btn:hover{
    background:#1f8a38;
}

.view-btn{
    background:#007bff;
    color:white;
    margin-top:10px;
}

.view-btn:hover{
    background:#0062cc;
}

.message{
    color:green;
    text-align:center;
    margin-bottom:10px;
}

</style>

</head>

<body>

<div class="form-box">

<h2>Add Student</h2>

<?php if(isset($msg)){ ?>
<p class="message"><?php echo $msg; ?></p>
<?php } ?>

<form method="POST">

<input type="text" name="name" placeholder="Enter Name" required>

<input type="text" name="register_number" placeholder="Register Number" required>

<input type="text" name="mobile_number" placeholder="Mobile Number" required>

<input type="email" name="email" placeholder="Email Address" required>

<input type="text" name="course" placeholder="Course" required>

<button type="submit" name="save" class="save-btn">Save Student</button>

</form>

<a href="view_student.php">
<button class="view-btn">View Students</button>
</a>

</div>

</body>
</html>
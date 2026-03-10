<?php
session_start();

if(!isset($_SESSION['staff'])){
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<style>

body{
    margin:0;
    font-family: Arial, Helvetica, sans-serif;
    background: linear-gradient(135deg,#4facfe,#00f2fe);
    height:100vh;
}

.header{
    background:white;
    padding:20px;
    text-align:center;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

.header h2{
    margin:0;
}

.container{
    display:flex;
    justify-content:center;
    align-items:center;
    height:80vh;
    gap:30px;
}

.card{
    background:white;
    width:200px;
    padding:30px;
    text-align:center;
    border-radius:10px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
    transition:0.3s;
}

.card:hover{
    transform:scale(1.05);
}

.card a{
    text-decoration:none;
    font-size:18px;
    color:white;
    display:block;
    padding:12px;
    border-radius:6px;
}

.add{
    background:#28a745;
}

.view{
    background:#007bff;
}

.logout{
    background:#dc3545;
}

</style>

</head>

<body>

<div class="header">
<h2>Welcome <?php echo $_SESSION['staff']; ?></h2>
</div>

<div class="container">

<div class="card">
<a href="add_student.php" class="add">Add Student</a>
</div>

<div class="card">
<a href="view_student.php" class="view">View Students</a>
</div>

<div class="card">
<a href="logout.php" class="logout">Logout</a>
</div>

</div>

</body>
</html>
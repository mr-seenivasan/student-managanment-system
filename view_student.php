<?php
include "db.php";
$result = $conn->query("SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
<title>View Students</title>

<style>

body{
    margin:0;
    font-family: Arial, Helvetica, sans-serif;
    background: linear-gradient(135deg,#667eea,#764ba2);
    padding:40px;
}

.container{
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

h2{
    text-align:center;
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th, td{
    padding:12px;
    text-align:center;
}

th{
    background:#667eea;
    color:white;
}

tr:nth-child(even){
    background:#f2f2f2;
}

tr:hover{
    background:#ddd;
}

.delete-btn{
    padding:6px 12px;
    background:red;
    color:white;
    text-decoration:none;
    border-radius:5px;
}

.delete-btn:hover{
    background:darkred;
}

.back-btn{
    margin-top:20px;
    display:inline-block;
    padding:10px 20px;
    background:#28a745;
    color:white;
    text-decoration:none;
    border-radius:6px;
}

</style>

</head>

<body>

<div class="container">

<h2>Student List</h2>

<table>

<tr>
<th>Name</th>
<th>Register Number</th>
<th>Mobile Number</th>
<th>Email</th>
<th>Course</th>
<th>Action</th>
</tr>

<?php
while($row = $result->fetch_assoc()){
?>

<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['register_number']; ?></td>
<td><?php echo $row['mobile_number']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['course']; ?></td>

<td>
<a class="delete-btn" href="delete_student.php?id=<?php echo $row['id']; ?>" 
onclick="return confirm('Are you sure you want to delete this student?')">
Delete
</a>
</td>

</tr>

<?php } ?>

</table>

<br>

<a href="dashboard.php" class="back-btn">Back to Dashboard</a>

</div>

</body>
</html>
<?php
include 'db.php';

if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    mysqli_query($conn, "INSERT INTO students (id,name, email, course) 
                         VALUES ('$id','$name', '$email', '$course')");

    header("Location: index.php");
}
?>


<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Add Client</title>

<link rel="stylesheet" href="style.css">
</head>
<body>


<div class="container">

<div class="header">
<h2>Add Student</h2></div>

<form method="POST" class="form">
    <div class="form-group">
    <label>Id</label>
    <input type="text" name="id" required><br><br>

    <label>Name</label>
    <input type="text" name="name" required><br><br>

    <label>Email</label>
    <input type="email" name="email" required><br><br>

   <label>Course</label>
    <input type="text" name="course" required><br><br>
    </div>

    <button type="submit" name="submit" class="btn-add">Add Student</button>
</form></div></body></html>
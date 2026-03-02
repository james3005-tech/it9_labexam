<?php
include 'db.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    mysqli_query($conn, "UPDATE students 
                         SET name='$name', email='$email', course='$course' 
                         WHERE id=$id");

    header("Location: index.php");
}
?>


<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit Client</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">
<h2>Edit Student</h2>

<form method="POST" class="form">
    <div class="form-group">
    <label>ID</label>
    <input type="text" name="id" value="<?php echo $row['id']; ?>" required><br><br>

    <label>Name</label>
    <input type="text" name="name" value="<?php echo $row['name']; ?>" required><br><br>

    <label>Email</label>
    <input type="email" name="email" value="<?php echo $row['email']; ?>" required><br><br>

    <label>Course</label>
    <input type="text" name="course" value="<?php echo $row['course']; ?>" required><br><br>
    </div>
    <button type="submit" name="update" class="btn">Update Student</button>
</form></div></body></html>
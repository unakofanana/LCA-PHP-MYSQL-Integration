<?php
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name =$_POST['first_name'];
    $last_name =$_POST['last_name'];
    $department =$_POST['department'];
    $email =$_POST['email'];

    $stmt =$conn->prepare("INSERT INTO staff (first_name, last_name, department, email) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $first_name,$last_name, $department,$email);
    
    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Staff Member</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Add New Staff Member</h2>
    <form action="add.php" method="POST">
        <div class="form-group">
            <label>First Name</label>
            <input type="text" name="first_name" required>
        </div>
        <div class="form-group">
            <label>Last Name</label>
            <input type="text" name="last_name" required>
        </div>
        <div class="form-group">
            <label>Department</label>
            <input type="text" name="department" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <button type="submit" class="btn">Save Staff</button>
        <a href="index.php">Cancel</a>
    </form>
</body>
</html>
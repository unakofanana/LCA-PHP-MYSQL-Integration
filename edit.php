<?php
require_once 'config/db.php';

$id =$_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name =$_POST['first_name'];
    $last_name =$_POST['last_name'];
    $department =$_POST['department'];
    $email =$_POST['email'];

    $stmt =$conn->prepare("UPDATE staff SET first_name = ?, last_name = ?, department = ?, email = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $first_name, $last_name,$department, $email,$id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error updating record: " . $stmt->error;
    }
} else {
    $stmt =$conn->prepare("SELECT * FROM staff WHERE id = ?");
    $stmt->bind_param("i", $id);$stmt->execute();
    $result =$stmt->get_result();
    $staff =$result->fetch_assoc();

    if (!$staff) {
        header("Location: index.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Staff Member</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Edit Staff Member</h2>
    <form action="edit.php?id=<?= htmlspecialchars($id) ?>" method="POST">
        <div class="form-group">
            <label>First Name</label>
            <input type="text" name="first_name" value="<?= htmlspecialchars($staff['first_name']) ?>" required>
        </div>
        <div class="form-group">
            <label>Last Name</label>
            <input type="text" name="last_name" value="<?= htmlspecialchars($staff['last_name']) ?>" required>
        </div>
        <div class="form-group">
            <label>Department</label>
            <input type="text" name="department" value="<?= htmlspecialchars($staff['department']) ?>" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($staff['email']) ?>" required>
        </div>
        <button type="submit" class="btn">Update Staff</button>
        <a href="index.php">Cancel</a>
    </form>
</body>
</html>
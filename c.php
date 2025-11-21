<?php
include 'connect.php';
session_start();
if(!isset($_SESSION['email'])){
    header("Location: sign_in.php");
    exit();
}

if (isset($_POST['submit'])) {
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$role = $_POST['role'];

$sql = "INSERT INTO users (email, password_hash, role) VALUES (?, ?, ?)";
$stmt = $con->prepare($sql);
$stmt->bind_param("sss", $email, $password, $role);
$stmt->execute();
$user_id = $stmt->insert_id;
if($role === 'teacher'){
    $id = $_POST['license_no'];
    $FirstName = $_POST['FirstName'];
    $MiddleName = $_POST['MiddleName'];
    $LastName = $_POST['LastName'];
    $department = $_POST['department'];
    $section = $_POST['section'];
    $sql2 = "INSERT INTO teachers (user_id, teacher_id, department, section, FirstName, LastName, MiddleName) VALUES (?, ?, ?, ?, ? ,? , ?)";
    $stmt2 = $con->prepare($sql2);
    $stmt2->bind_param("issssss", $user_id, $id, $department, $section, $FirstName, $LastName, $MiddleName);
    $stmt2->execute();
}
$user_id = $stmt->insert_id;
if($role === 'user'){
    $id = $_POST['license_no'];
    $FirstName = $_POST['FirstName'];
    $MiddleName = $_POST['MiddleName'];
    $LastName = $_POST['LastName'];
    $department = $_POST['department'];
    $section = $_POST['section'];
    $sql2 = "INSERT INTO students (user_id, student_id, grade, section, FirstName, LastName, MiddleName) VALUES (?, ?, ?, ?, ? , ?, ?)";
    $stmt2 = $con->prepare($sql2);
    $stmt2->bind_param("issssss", $user_id, $id, $department, $section, $FirstName, $LastName, $MiddleName);
    $stmt2->execute();
}

header("Location: c.php");
exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
        <div class="text-start mt-3" style="padding: 20px;">
    <a href="dashboard.php" class="btn btn-secondary">← Back</a>
    </div>
    <form method="POST">
        <input type="email" name = "email">
        <input type="password" name="password">
        <select name="role" id="role">
            <option>...</option>
            <option value="user">Student</option>
            <option value="teacher">Teacher</option>
        </select>
        <input type="text" name="license_no" placeholder="License Number">
        <input type="text" name="FirstName" placeholder="First Name">
        <input type="text" name="MiddleName" placeholder="Middle Name">        
        <input type="text" name="LastName" placeholder="Last Name">
        <input type="text" name="department" placeholder="Grade">
        <input type="text" name="section" placeholder="Section">
        <input type="submit" name="submit" class="btn btn-login text-white" value="Continue">
    </form>
</body>
</html>
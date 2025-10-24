<?php
session_start();
include 'db.php';

if(!isset($_SESSION['username']) || $_SESSION['role'] != 'admin'){
    header("Location: login.html");
    exit();
}

if(isset($_GET['id'])){
    $id = $_GET['id'];

    if(isset($_POST['update'])){
        $status = $_POST['status'];
        $stmt = $conn->prepare("UPDATE reports SET status=? WHERE id=?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
        header("Location: dashboard.php");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Status</title>
</head>
<body>
    <h2>Update Report Status</h2>
    <form action="" method="post">
        <select name="status">
            <option value="Pending">Pending</option>
            <option value="Resolved">Resolved</option>
        </select><br><br>
        <button type="submit" name="update">Update</button>
    </form>
    <br>
    <a href="dashboard.php">Back to Dashboard</a>
</body>
</html>

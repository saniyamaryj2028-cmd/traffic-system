<?php
session_start();
include 'db.php';

if(!isset($_SESSION['username'])){
    header("Location: login.html");
    exit();
}

if(isset($_POST['submit'])){
    $location = $_POST['location'];
    $description = $_POST['description'];
    $user_id = $_SESSION['id'];

    $stmt = $conn->prepare("INSERT INTO reports (location, description, user_id) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $location, $description, $user_id);
    $stmt->execute();
    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submit Traffic Report</title>
</head>
<body>
    <h2>Submit Traffic Report</h2>
    <form action="" method="post">
        <input type="text" name="location" placeholder="Location" required><br><br>
        <textarea name="description" placeholder="Description" required></textarea><br><br>
        <button type="submit" name="submit">Submit</button>
    </form>
    <br>
    <a href="dashboard.php">Back to Dashboard</a>
</body>
</html>

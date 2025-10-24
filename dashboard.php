<?php
session_start();
include 'db.php';

if(!isset($_SESSION['username'])){
    header("Location: login.html");
    exit();
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];

$sql = "SELECT reports.id, reports.location, reports.description, reports.status, users.username 
        FROM reports JOIN users ON reports.user_id = users.id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Traffic Management</title>
    <style>
         h2 {
      margin-bottom: 4rem;
      color: var(--text-dark);
      font-weight: 1000;
      color:darkblue;
      font-size:50px;
      text-align:center;
      text-transform: uppercase;
      letter-spacing: 1px;
    }
h3{font-size:25px; text-align:center;}
        table { border-collapse: collapse; width: 80%; margin: 20px auto; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #007bff; color: white; }
        a { align:center;text-decoration: none; color: #0b4278ff; font-size:20px;}
         
    </style>
</head>
<body>
    <h2>WELCOME <?php echo $username; ?></h2>
    
    <h3>Traffic Reports</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Location</th>
            <th>Description</th>
            <th>Status</th>
            <th>Reported By</th>
            <?php if($role == 'admin') echo "<th>Action</th>"; ?>
        </tr>
        
        <?php while($row = $result->fetch_assoc()){ ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['location']; ?></td>
            <td><?php echo $row['description']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td><?php echo $row['username']; ?></td>
            <?php if($role == 'admin'){ ?>
            <td><a href="status_update.php?id=<?php echo $row['id']; ?>">Update Status</a></td>
            <?php } ?>
        </tr>
    
        <?php } ?>
    </table>
    <a href="report.php">SubmitReport</a> | 
    <a href="logout.php">Logout</a>
</body>
</html> 
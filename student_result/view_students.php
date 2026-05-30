<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("location:index.php");
}
include('config.php');
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Students</title>
    <style>
        body { font-family: Arial; background: #f0f0f0; margin: 0; }
        .navbar { background: #4CAF50; padding: 15px; color: white; }
        .navbar h2 { margin: 0; display: inline; }
        .navbar a { color: white; float: right; text-decoration: none; padding: 5px 10px; background: #ff4444; border-radius: 5px; }
        .container { padding: 30px; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th { background: #4CAF50; color: white; padding: 10px; }
        td { padding: 10px; border: 1px solid #ddd; text-align: center; }
        tr:hover { background: #f5f5f5; }
        a.back { display: inline-block; margin-bottom: 15px; padding: 8px 15px; background: #4CAF50; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
<div class="navbar">
    <h2>Student Result Management System</h2>
    <a href="logout.php">Logout</a>
</div>
<div class="container">
    <a href="dashboard.php" class="back">Back to Dashboard</a>
    <h2>All Students</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>USN</th>
            <th>Name</th>
            <th>Branch</th>
            <th>Semester</th>
        </tr>
        <?php
        $query = "SELECT * FROM students";
        $result = mysqli_query($conn, $query);
        while($row = mysqli_fetch_assoc($result)){
            echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['usn']}</td>
                <td>{$row['name']}</td>
                <td>{$row['branch']}</td>
                <td>{$row['semester']}</td>
            </tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
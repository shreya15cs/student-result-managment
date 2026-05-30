<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("location:index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body { font-family: Arial; background: #f0f0f0; margin: 0; }
        .navbar { background: #4CAF50; padding: 15px; color: white; }
        .navbar h2 { margin: 0; display: inline; }
        .navbar a { color: white; float: right; text-decoration: none; padding: 5px 10px; background: #ff4444; border-radius: 5px; }
        .container { padding: 30px; }
        .cards { display: flex; gap: 20px; flex-wrap: wrap; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); text-align: center; width: 200px; text-decoration: none; color: #333; }
        .card:hover { background: #4CAF50; color: white; }
        .card h3 { margin: 0; }
    </style>
</head>
<body>
<div class="navbar">
    <h2>Student Result Management System</h2>
    <a href="logout.php">Logout</a>
</div>
<div class="container">
    <h2>Welcome, <?php echo $_SESSION['admin']; ?>!</h2>
    <div class="cards">
        <a href="view_results.php" class="card"><h3>View Results</h3></a>
        <a href="add_marks.php" class="card"><h3>Add Marks</h3></a>
        <a href="view_students.php" class="card"><h3>View Students</h3></a>
    </div>
</div>
</body>
</html>
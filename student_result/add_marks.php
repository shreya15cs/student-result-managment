<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("location:index.php");
}
include('config.php');

if(isset($_POST['submit'])){
    $usn = $_POST['usn'];
    $subject_code = $_POST['subject_code'];
    $cie1 = $_POST['cie1'];
    $cie2 = $_POST['cie2'];
    $avg_cie = ($cie1 + $cie2) / 2;
    $assignment1 = $_POST['assignment1'];
    $assignment2 = $_POST['assignment2'];
    $quiz = $_POST['quiz'];
    $assi_quiz_total = $assignment1 + $assignment2 + $quiz;
    $assi_quiz_scaled = ($assi_quiz_total / 50) * 25;
    $cie_total = $avg_cie + $assi_quiz_scaled;
    $see = $_POST['see'];
    $grand_total = $cie_total + $see;
    $result = ($grand_total >= 40) ? 'PASS' : 'FAIL';

    $query = "INSERT INTO marks (usn, subject_code, cie1, cie2, avg_cie, assignment1, assignment2, quiz, assi_quiz_total, assi_quiz_scaled, cie_total, see, grand_total, result) VALUES ('$usn','$subject_code',$cie1,$cie2,$avg_cie,$assignment1,$assignment2,$quiz,$assi_quiz_total,$assi_quiz_scaled,$cie_total,$see,$grand_total,'$result')";
    
    if(mysqli_query($conn, $query)){
        echo "<script>alert('Marks added successfully!'); window.location='add_marks.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Marks</title>
    <style>
        body { font-family: Arial; background: #f0f0f0; margin: 0; }
        .navbar { background: #4CAF50; padding: 15px; color: white; }
        .navbar h2 { margin: 0; display: inline; }
        .navbar a { color: white; float: right; text-decoration: none; padding: 5px 10px; background: #ff4444; border-radius: 5px; }
        .container { padding: 30px; }
        .form-box { background: white; padding: 30px; border-radius: 10px; max-width: 500px; }
        input, select { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #4CAF50; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; }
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
    <h2>Add Marks</h2>
    <div class="form-box">
        <form method="POST">
            <label>Select Student</label>
            <select name="usn">
                <?php
                $q = mysqli_query($conn, "SELECT * FROM students");
                while($r = mysqli_fetch_assoc($q)){
                    echo "<option value='{$r['usn']}'>{$r['usn']} - {$r['name']}</option>";
                }
                ?>
            </select>
            <label>Select Subject</label>
            <select name="subject_code">
                <?php
                $q = mysqli_query($conn, "SELECT * FROM subjects");
                while($r = mysqli_fetch_assoc($q)){
                    echo "<option value='{$r['subject_code']}'>{$r['subject_code']} - {$r['subject_name']}</option>";
                }
                ?>
            </select>
            <label>CIE 1 (out of 25)</label>
            <input type="number" name="cie1" max="25" required>
            <label>CIE 2 (out of 25)</label>
            <input type="number" name="cie2" max="25" required>
            <label>Assignment 1 (out of 15)</label>
            <input type="number" name="assignment1" max="15" required>
            <label>Assignment 2 (out of 15)</label>
            <input type="number" name="assignment2" max="15" required>
            <label>Quiz (out of 20)</label>
            <input type="number" name="quiz" max="20" required>
            <label>SEE (out of 50)</label>
            <input type="number" name="see" max="50" required>
            <button type="submit" name="submit">Add Marks</button>
        </form>
    </div>
</div>
</body>
</html>
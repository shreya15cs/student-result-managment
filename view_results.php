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
    <title>View Results</title>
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
        .pass { color: green; font-weight: bold; }
        .fail { color: red; font-weight: bold; }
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
    <h2>Student Results</h2>
    <table>
        <tr>
            <th>USN</th>
            <th>Name</th>
            <th>Subject</th>
            <th>CIE1</th>
            <th>CIE2</th>
            <th>Avg CIE</th>
            <th>Assi1</th>
            <th>Assi2</th>
            <th>Quiz</th>
            <th>CIE Total</th>
            <th>SEE</th>
            <th>Grand Total</th>
            <th>Result</th>
        </tr>
        <?php
        $query = "SELECT s.usn, s.name, sub.subject_name, m.cie1, m.cie2, m.avg_cie, m.assignment1, m.assignment2, m.quiz, m.cie_total, m.see, m.grand_total, m.result FROM marks m JOIN students s ON m.usn=s.usn JOIN subjects sub ON m.subject_code=sub.subject_code";
        $result = mysqli_query($conn, $query);
        while($row = mysqli_fetch_assoc($result)){
            $class = $row['result'] == 'PASS' ? 'pass' : 'fail';
            echo "<tr>
                <td>{$row['usn']}</td>
                <td>{$row['name']}</td>
                <td>{$row['subject_name']}</td>
                <td>{$row['cie1']}</td>
                <td>{$row['cie2']}</td>
                <td>{$row['avg_cie']}</td>
                <td>{$row['assignment1']}</td>
                <td>{$row['assignment2']}</td>
                <td>{$row['quiz']}</td>
                <td>{$row['cie_total']}</td>
                <td>{$row['see']}</td>
                <td>{$row['grand_total']}</td>
                <td class='{$class}'>{$row['result']}</td>
            </tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
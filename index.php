<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Engineers List</title>
  <style>
    body { font-family: Arial; margin:40px; }
    table { border-collapse:collapse; width:80%; }
    th,td { border:1px solid #ccc; padding:8px; text-align:left; }
    th { background:#eee; }
  </style>
</head>
<body>
  <h2>Engineer Directory</h2>
  <a href="home.php">Home</a> | <a href="login.php">Login</a>
  <table>
    <tr><th>ID</th><th>Name</th><th>Position</th><th>Salary</th></tr>
    <?php
    $result = mysqli_query($conn, "SELECT * FROM engineers");
    while ($row = mysqli_fetch_assoc($result)) {
      echo "<tr><td>{$row['id']}</td><td>{$row['name']}</td><td>{$row['position']}</td><td>{$row['salary']}</td></tr>";
    }
    ?>
  </table>
</body>
</html>

<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Engineer Management System</title>
  <style>
    body { font-family: Arial; margin:40px; }
    a { text-decoration:none; color:blue; }
  </style>
</head>
<body>
  <h1>Welcome to Engineer Management System 👷‍♂️</h1>
  <p>This platform manages engineers, their roles, and salaries </p>
  <a href="index.php">View Engineers</a> |
  <a href="login.php">Login</a>
  <hr>
  <h3>Recent Engineers:</h3>
  <?php
  $res = mysqli_query($conn, "SELECT * FROM engineers ORDER BY id DESC LIMIT 3");
  while ($r = mysqli_fetch_assoc($res)) {
    echo "<p>{$r['name']} - {$r['position']} (Salary: {$r['salary']})</p>";
  }
  ?>
</body>
</html>

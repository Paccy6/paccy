<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST['username'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $role = $_POST['role'];

  $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
  if ($conn->query($sql)) {
    echo "Registration successful! <a href='login.php'>Login</a>";
  } else {
    echo "Error: " . $conn->error;
  }
}
?>

<form method="POST">
  <h2>Register</h2>
  Username: <input type="text" name="username" required><br>
  Password: <input type="password" name="password" required><br>
  Role: 
  <select name="role">
    <option value="engineer">Engineer</option>
    <option value="admin">Admin</option>
  </select><br>
  <input type="submit" value="Register">
</form>

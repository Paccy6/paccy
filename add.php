<?php
include 'config.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST['name'];
  $position = $_POST['position'];
  $salary = $_POST['salary'];

  $sql = "INSERT INTO engineers (name, position, salary) VALUES ('$name', '$position', '$salary')";
  if ($conn->query($sql)) {
    header("Location: project.php");
  } else {
    echo "Error: " . $conn->error;
  }
}
?>

<form method="POST">
  <h2>Add Engineer</h2>
  Name: <input type="text" name="name" required><br>
  Position: <input type="text" name="position" required><br>
  Salary: <input type="number" step="0.01" name="salary" required><br>
  <input type="submit" value="Save">
</form>

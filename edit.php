<?php
include 'config.php';
$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST['name'];
  $position = $_POST['position'];
  $salary = $_POST['salary'];
  $sql = "UPDATE engineers SET name='$name', position='$position', salary='$salary' WHERE id=$id";
  $conn->query($sql);
  header("Location: project.php");
}

$result = $conn->query("SELECT * FROM engineers WHERE id=$id");
$row = $result->fetch_assoc();
?>

<form method="POST">
  <h2>Edit Engineer</h2>
  Name: <input type="text" name="name" value="<?php echo $row['name']; ?>"><br>
  Position: <input type="text" name="position" value="<?php echo $row['position']; ?>"><br>
  Salary: <input type="number" step="0.01" name="salary" value="<?php echo $row['salary']; ?>"><br>
  <input type="submit" value="Update">
</form>

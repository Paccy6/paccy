<?php
include 'config.php';
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit();
}
?>

<h2>Welcome <?php echo $_SESSION['username']; ?></h2>
<a href="add.php">Add Engineer</a> | 
<a href="logout.php">Logout</a>

<table border="1" cellpadding="8">
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Position</th>
    <th>Salary</th>
    <th>Action</th>
  </tr>

<?php
$result = $conn->query("SELECT * FROM engineers");
while ($row = $result->fetch_assoc()) {
  echo "<tr>
          <td>{$row['id']}</td>
          <td>{$row['name']}</td>
          <td>{$row['position']}</td>
          <td>{$row['salary']}</td>
          <td>
            <a href='edit.php?id={$row['id']}'>Edit</a> |
            <a href='delete.php?id={$row['id']}'>Delete</a>
          </td>
        </tr>";
}
?>
</table>

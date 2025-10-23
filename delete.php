<?php
include 'config.php';
$id = $_GET['id'];
$conn->query("DELETE FROM engineers WHERE id=$id");
header("Location: project.php");
?>

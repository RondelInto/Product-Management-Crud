<?php
$conn = mysqli_connect('localhost', 'root', '', 'manegemnts');
if (!$conn) die("Connection failed: " . mysqli_connect_error());

$upload_dir = 'uploads/';
if (!file_exists($upload_dir)) mkdir($upload_dir, 0777, true);
?>
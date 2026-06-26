<?php
require 'config/database.php';
echo '<h1>Database Connection Test</h1>';

if($pdo) {
    echo '<p style="color: green;">Connected to database successfully!</p>';
}

$sql = "SELECT * from student";

$stmt = $pdo-> query($sql);

$students = $stmt->fetchAll();

echo '<h2>Student List</h2>';

echo '<pre>';
print_r($students);
echo '</pre>';

?>
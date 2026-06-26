<?php
require 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$gender = $_POST['gender'] ?? 'Other';
$major = trim($_POST['major'] ?? '');
$address = trim($_POST['address'] ?? '');

if ($name === '' || $email === '' || $major === '') {
    die('Name, email and major are required.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die('Invalid email format.');
}

$sql = "INSERT INTO student (name, email, phone, gender, major, address)
        VALUES (:name, :email, :phone, :gender, :major, :address)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':name' => $name,
    ':email' => $email,
    ':phone' => $phone,
    ':gender' => $gender,
    ':major' => $major,
    ':address' => $address
]);

header('Location: index.php');
exit;
?>
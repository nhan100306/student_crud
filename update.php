<?php
require 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$gender = $_POST['gender'] ?? 'Other';
$major = trim($_POST['major'] ?? '');
$address = trim($_POST['address'] ?? '');

if (!$id || $name === '' || $email === '' || $major === '') {
    die('Invalid input.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die('Invalid email format.');
}

$sql = "UPDATE student
        SET name = :name,
            email = :email,
            phone = :phone,
            gender = :gender,
            major = :major,
            address = :address
        WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':name' => $name,
    ':email' => $email,
    ':phone' => $phone,
    ':gender' => $gender,
    ':major' => $major,
    ':address' => $address,
    ':id' => $id
]);

header('Location: index.php');
exit;
?>
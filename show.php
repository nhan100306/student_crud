<?php
require 'config/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: index.php');
    exit;
}

$sql = "SELECT * FROM student WHERE id = :id";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    'id' => $id
]);

$student = $stmt->fetch();

if (!$student) {
    die('Student not found.');
}
?>

<?php include 'includes/header.php'; ?>

<div class="page-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Student Detail</h1>
        <a href="index.php" class="btn btn-secondary">
            Back
        </a>
    </div>

    <table class="table table-bordered">
        <tr>
            <th style="width: 180px;">ID</th>
            <td><?= $student['id'] ?></td>
        </tr>
        <tr>
            <th>Name</th>
            <td><?= htmlspecialchars($student['name']) ?></td>
        </tr>
        <tr>
            <th>Email</th>
            <td><?= htmlspecialchars($student['email']) ?></td>
        </tr>
        <tr>
            <th>Phone</th>
            <td><?= htmlspecialchars($student['phone']) ?></td>
        </tr>
        <tr>
            <th>Gender</th>
            <td><?= htmlspecialchars($student['gender']) ?></td>
        </tr>
        <tr>
            <th>Major</th>
            <td><?= htmlspecialchars($student['major']) ?></td>
        </tr>
        <tr>
            <th>Address</th>
            <td><?= nl2br(htmlspecialchars($student['address'])) ?></td>
        </tr>
        <tr>
            <th>Created at</th>
            <td><?= $student['create_at'] ?></td>
        </tr>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
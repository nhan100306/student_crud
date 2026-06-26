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
        <h1 class="h3 mb-0">Edit Student</h1>
        <a href="index.php" class="btn btn-secondary">
            Back
        </a>
    </div>

    <form action="update.php" method="POST" class="row g-3">
        <input type="hidden" name="id" value="<?= $student['id'] ?>">
        
        <div class="col-md-6">
            <label class="form-label">Name</label>
            <input
                type="text"
                name="name"
                class="form-control"
                value="<?= htmlspecialchars($student['name']) ?>"
                required
            >
        </div>

        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input
                type="email"
                name="email"
                class="form-control"
                value="<?= htmlspecialchars($student['email']) ?>"
                required
            >
        </div>
        
        <div class="col-md-6">
            <label class="form-label">Phone</label>
            <input
                type="text"
                name="phone"
                class="form-control"
                value="<?= htmlspecialchars($student['phone']) ?>"
            >
        </div>

        <div class="col-md-6">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-select">
                <option value="Male" <?= $student['gender'] === 'Male' ? 'selected' : '' ?>>Male</option>
                <option value="Female" <?= $student['gender'] === 'Female' ? 'selected' : '' ?>>Female</option>
                <option value="Other" <?= $student['gender'] === 'Other' ? 'selected' : '' ?>>Other</option>
            </select>
        </div>

        <div class="col-md-12">
            <label class="form-label">Major</label>
            <input
                type="text"
                name="major"
                class="form-control"
                value="<?= htmlspecialchars($student['major']) ?>"
                required
            >
        </div>

        <div class="col-md-12">
            <label class="form-label">Address</label>
            <textarea
                name="address"
                class="form-control"
                rows="3"><?= htmlspecialchars($student['address']) ?></textarea>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-warning">
                Update
            </button>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
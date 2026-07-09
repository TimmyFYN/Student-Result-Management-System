<?php
require_once __DIR__ . '/../config/database.php';
requireLogin();

$pageTitle = 'Edit Student';
$pdo = getDbConnection();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM students WHERE id = ?');
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    setFlash('danger', 'Student not found.');
    header('Location: ' . BASE_URL . '/students/view_students.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matricNumber = trim($_POST['matric_number'] ?? '');
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $level = trim($_POST['level'] ?? '');
    $dateOfBirth = trim($_POST['date_of_birth'] ?? '');
    $phoneNumber = trim($_POST['phone_number'] ?? '');
    $email = trim($_POST['email'] ?? '');

    $updateStmt = $pdo->prepare('UPDATE students SET matric_number = ?, first_name = ?, last_name = ?, gender = ?, department = ?, level = ?, date_of_birth = ?, phone_number = ?, email = ? WHERE id = ?');
    if ($updateStmt->execute([$matricNumber, $firstName, $lastName, $gender, $department, $level, $dateOfBirth, $phoneNumber, $email, $id])) {
        setFlash('success', 'Student updated successfully.');
        header('Location: ' . BASE_URL . '/students/view_students.php');
        exit;
    }

    setFlash('danger', 'Unable to update student.');
}

include __DIR__ . '/../includes/header.php';
?>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="post">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Matric Number</label><input type="text" name="matric_number" class="form-control" value="<?php echo e($student['matric_number']); ?>" required></div>
                <div class="col-md-6"><label class="form-label">First Name</label><input type="text" name="first_name" class="form-control" value="<?php echo e($student['first_name']); ?>" required></div>
                <div class="col-md-6"><label class="form-label">Last Name</label><input type="text" name="last_name" class="form-control" value="<?php echo e($student['last_name']); ?>" required></div>
                <div class="col-md-6"><label class="form-label">Gender</label><select name="gender" class="form-select" required><option value="">Select</option><option value="Male" <?php echo $student['gender'] === 'Male' ? 'selected' : ''; ?>>Male</option><option value="Female" <?php echo $student['gender'] === 'Female' ? 'selected' : ''; ?>>Female</option></select></div>
                <div class="col-md-6"><label class="form-label">Department</label><input type="text" name="department" class="form-control" value="<?php echo e($student['department']); ?>" required></div>
                <div class="col-md-6"><label class="form-label">Level</label><input type="text" name="level" class="form-control" value="<?php echo e($student['level']); ?>" required></div>
                <div class="col-md-6"><label class="form-label">Date of Birth</label><input type="date" name="date_of_birth" class="form-control" value="<?php echo e($student['date_of_birth']); ?>" required></div>
                <div class="col-md-6"><label class="form-label">Phone Number</label><input type="text" name="phone_number" class="form-control" value="<?php echo e($student['phone_number']); ?>" required></div>
                <div class="col-md-12"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?php echo e($student['email']); ?>" required></div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Update Student</button>
                <a href="view_students.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

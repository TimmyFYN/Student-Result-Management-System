<?php
require_once __DIR__ . '/../config/database.php';
requireLogin();

$pageTitle = 'Add Student';
$pdo = getDbConnection();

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

    if ($matricNumber === '' || $firstName === '' || $lastName === '' || $gender === '' || $department === '' || $level === '' || $dateOfBirth === '' || $phoneNumber === '' || $email === '') {
        setFlash('danger', 'Please fill in all student fields.');
    } else {
        $stmt = $pdo->prepare('INSERT INTO students (matric_number, first_name, last_name, gender, department, level, date_of_birth, phone_number, email) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        if ($stmt->execute([$matricNumber, $firstName, $lastName, $gender, $department, $level, $dateOfBirth, $phoneNumber, $email])) {
            setFlash('success', 'Student added successfully.');
            header('Location: ' . BASE_URL . '/students/view_students.php');
            exit;
        }
        setFlash('danger', 'Unable to add student.');
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="post">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Matric Number</label><input type="text" name="matric_number" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">First Name</label><input type="text" name="first_name" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Last Name</label><input type="text" name="last_name" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Gender</label><select name="gender" class="form-select" required><option value="">Select</option><option>Male</option><option>Female</option></select></div>
                <div class="col-md-6"><label class="form-label">Department</label><input type="text" name="department" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Level</label><input type="text" name="level" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Date of Birth</label><input type="date" name="date_of_birth" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Phone Number</label><input type="text" name="phone_number" class="form-control" required></div>
                <div class="col-md-12"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Save Student</button>
                <a href="view_students.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

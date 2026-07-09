<?php
require_once __DIR__ . '/../config/database.php';
requireLogin();

$pageTitle = 'Add Course';
$pdo = getDbConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courseCode = trim($_POST['course_code'] ?? '');
    $courseTitle = trim($_POST['course_title'] ?? '');
    $creditUnit = (int)($_POST['credit_unit'] ?? 0);

    if ($courseCode === '' || $courseTitle === '' || $creditUnit <= 0) {
        setFlash('danger', 'Please enter valid course details.');
    } else {
        $stmt = $pdo->prepare('INSERT INTO courses (course_code, course_title, credit_unit) VALUES (?, ?, ?)');
        if ($stmt->execute([$courseCode, $courseTitle, $creditUnit])) {
            setFlash('success', 'Course added successfully.');
            header('Location: ' . BASE_URL . '/courses/view_courses.php');
            exit;
        }
        setFlash('danger', 'Unable to add course.');
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="post">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Course Code</label><input type="text" name="course_code" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Credit Unit</label><input type="number" name="credit_unit" class="form-control" min="1" max="6" required></div>
                <div class="col-md-12"><label class="form-label">Course Title</label><input type="text" name="course_title" class="form-control" required></div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Save Course</button>
                <a href="view_courses.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

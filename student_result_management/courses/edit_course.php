<?php
require_once __DIR__ . '/../config/database.php';
requireLogin();

$pageTitle = 'Edit Course';
$pdo = getDbConnection();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM courses WHERE id = ?');
$stmt->execute([$id]);
$course = $stmt->fetch();

if (!$course) {
    setFlash('danger', 'Course not found.');
    header('Location: ' . BASE_URL . '/courses/view_courses.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courseCode = trim($_POST['course_code'] ?? '');
    $courseTitle = trim($_POST['course_title'] ?? '');
    $creditUnit = (int)($_POST['credit_unit'] ?? 0);

    $updateStmt = $pdo->prepare('UPDATE courses SET course_code = ?, course_title = ?, credit_unit = ? WHERE id = ?');
    if ($updateStmt->execute([$courseCode, $courseTitle, $creditUnit, $id])) {
        setFlash('success', 'Course updated successfully.');
        header('Location: ' . BASE_URL . '/courses/view_courses.php');
        exit;
    }

    setFlash('danger', 'Unable to update course.');
}

include __DIR__ . '/../includes/header.php';
?>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="post">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Course Code</label><input type="text" name="course_code" class="form-control" value="<?php echo e($course['course_code']); ?>" required></div>
                <div class="col-md-6"><label class="form-label">Credit Unit</label><input type="number" name="credit_unit" class="form-control" min="1" max="6" value="<?php echo e($course['credit_unit']); ?>" required></div>
                <div class="col-md-12"><label class="form-label">Course Title</label><input type="text" name="course_title" class="form-control" value="<?php echo e($course['course_title']); ?>" required></div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Update Course</button>
                <a href="view_courses.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

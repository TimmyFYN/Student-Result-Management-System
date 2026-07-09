<?php
require_once __DIR__ . '/../config/database.php';
requireLogin();

$pageTitle = 'Add Result';
$pdo = getDbConnection();

$students = $pdo->query('SELECT id, matric_number, first_name, last_name FROM students ORDER BY first_name')->fetchAll();
$courses = $pdo->query('SELECT id, course_code, course_title, credit_unit FROM courses ORDER BY course_code')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = (int)($_POST['student_id'] ?? 0);
    $courseId = (int)($_POST['course_id'] ?? 0);
    $score = (int)($_POST['score'] ?? 0);

    if ($studentId <= 0 || $courseId <= 0 || $score < 0) {
        setFlash('danger', 'Please select a student, course, and enter a valid score.');
    } else {
        $course = $pdo->prepare('SELECT credit_unit FROM courses WHERE id = ?');
        $course->execute([$courseId]);
        $creditUnit = $course->fetchColumn();
        $gradeData = calculateGradeData($score, (int)$creditUnit);

        $stmt = $pdo->prepare('INSERT INTO results (student_id, course_id, score, grade, grade_point, quality_point) VALUES (?, ?, ?, ?, ?, ?)');
        if ($stmt->execute([$studentId, $courseId, $score, $gradeData['grade'], $gradeData['grade_point'], $gradeData['quality_point']])) {
            setFlash('success', 'Result added successfully.');
            header('Location: ' . BASE_URL . '/results/view_results.php');
            exit;
        }
        setFlash('danger', 'Unable to add result.');
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="post">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Student</label>
                    <select name="student_id" class="form-select" required>
                        <option value="">Select Student</option>
                        <?php foreach ($students as $student): ?>
                            <option value="<?php echo e($student['id']); ?>"><?php echo e($student['matric_number'] . ' - ' . $student['first_name'] . ' ' . $student['last_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Course</label>
                    <select name="course_id" class="form-select" required>
                        <option value="">Select Course</option>
                        <?php foreach ($courses as $course): ?>
                            <option value="<?php echo e($course['id']); ?>"><?php echo e($course['course_code'] . ' - ' . $course['course_title']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Score</label>
                    <input type="number" name="score" class="form-control" min="0" max="100" required>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Save Result</button>
                <a href="view_results.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

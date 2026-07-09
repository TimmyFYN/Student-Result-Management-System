<?php
require_once __DIR__ . '/../config/database.php';
requireLogin();

$pageTitle = 'Student Report';
$pdo = getDbConnection();
$students = $pdo->query('SELECT id, matric_number, first_name, last_name, department, level FROM students ORDER BY first_name')->fetchAll();

$studentId = (int)($_GET['student_id'] ?? 0);
$report = null;
if ($studentId > 0) {
    $stmt = $pdo->prepare('SELECT * FROM students WHERE id = ?');
    $stmt->execute([$studentId]);
    $student = $stmt->fetch();

    $resultStmt = $pdo->prepare('SELECT r.score, r.grade, r.grade_point, r.quality_point, c.course_code, c.course_title, c.credit_unit FROM results r JOIN courses c ON c.id = r.course_id WHERE r.student_id = ?');
    $resultStmt->execute([$studentId]);
    $results = $resultStmt->fetchAll();

    $totalCredits = array_sum(array_column($results, 'credit_unit'));
    $totalQualityPoints = array_sum(array_column($results, 'quality_point'));
    $gpa = $totalCredits > 0 ? round($totalQualityPoints / $totalCredits, 2) : 0;

    $report = [
        'student' => $student,
        'results' => $results,
        'totalCredits' => $totalCredits,
        'totalQualityPoints' => $totalQualityPoints,
        'gpa' => $gpa,
    ];
}

include __DIR__ . '/../includes/header.php';
?>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="get" class="row g-2 align-items-end">
            <div class="col-md-8">
                <label class="form-label">Select Student</label>
                <select name="student_id" class="form-select" required>
                    <option value="">Choose a student</option>
                    <?php foreach ($students as $student): ?>
                        <option value="<?php echo e($student['id']); ?>" <?php echo $studentId === (int)$student['id'] ? 'selected' : ''; ?>><?php echo e($student['matric_number'] . ' - ' . $student['first_name'] . ' ' . $student['last_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">Load Report</button>
            </div>
        </form>
    </div>
</div>

<?php if ($report && $report['student']): ?>
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3 no-print">
                <h5 class="mb-0">Printable Student Report</h5>
                <button class="btn btn-outline-primary" onclick="window.print()">Print</button>
            </div>
            <h5 class="mb-3">Student Details</h5>
            <p><strong>Name:</strong> <?php echo e($report['student']['first_name'] . ' ' . $report['student']['last_name']); ?></p>
            <p><strong>Matric Number:</strong> <?php echo e($report['student']['matric_number']); ?></p>
            <p><strong>Department:</strong> <?php echo e($report['student']['department']); ?></p>
            <p><strong>Level:</strong> <?php echo e($report['student']['level']); ?></p>

            <h5 class="mt-4">Registered Courses and Results</h5>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Course Code</th>
                            <th>Course Title</th>
                            <th>Credit Unit</th>
                            <th>Score</th>
                            <th>Grade</th>
                            <th>GP</th>
                            <th>QP</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($report['results'] as $row): ?>
                            <tr>
                                <td><?php echo e($row['course_code']); ?></td>
                                <td><?php echo e($row['course_title']); ?></td>
                                <td><?php echo e($row['credit_unit']); ?></td>
                                <td><?php echo e($row['score']); ?></td>
                                <td><?php echo e($row['grade']); ?></td>
                                <td><?php echo e($row['grade_point']); ?></td>
                                <td><?php echo e($row['quality_point']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="row mt-3">
                <div class="col-md-4"><strong>Total Credit Units:</strong> <?php echo e($report['totalCredits']); ?></div>
                <div class="col-md-4"><strong>Total Quality Points:</strong> <?php echo e($report['totalQualityPoints']); ?></div>
                <div class="col-md-4"><strong>GPA:</strong> <?php echo e($report['gpa']); ?></div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<?php
require_once __DIR__ . '/../config/database.php';
requireLogin();

$pageTitle = 'Class Report';
$pdo = getDbConnection();

$stmt = $pdo->query('SELECT s.id, s.matric_number, s.first_name, s.last_name, s.department, s.level, SUM(r.quality_point) AS total_quality_points, SUM(c.credit_unit) AS total_credit_units FROM students s LEFT JOIN results r ON r.student_id = s.id LEFT JOIN courses c ON c.id = r.course_id GROUP BY s.id ORDER BY s.first_name');
$students = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3 no-print">
            <h5 class="mb-0">Class Performance Summary</h5>
            <button class="btn btn-outline-primary" onclick="window.print()">Print</button>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Matric Number</th>
                        <th>Student Name</th>
                        <th>Department</th>
                        <th>Level</th>
                        <th>Total Credit Units</th>
                        <th>Total Quality Points</th>
                        <th>GPA</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?php echo e($student['matric_number']); ?></td>
                            <td><?php echo e($student['first_name'] . ' ' . $student['last_name']); ?></td>
                            <td><?php echo e($student['department']); ?></td>
                            <td><?php echo e($student['level']); ?></td>
                            <td><?php echo e($student['total_credit_units'] ?? 0); ?></td>
                            <td><?php echo e($student['total_quality_points'] ?? 0); ?></td>
                            <td><?php echo number_format((($student['total_credit_units'] ?? 0) > 0 ? ($student['total_quality_points'] ?? 0) / $student['total_credit_units'] : 0), 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

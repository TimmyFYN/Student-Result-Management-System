<?php
require_once __DIR__ . '/config/database.php';
requireLogin();

$pageTitle = 'Dashboard';
$pdo = getDbConnection();

$studentCount = $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
$courseCount = $pdo->query('SELECT COUNT(*) FROM courses')->fetchColumn();
$resultCount = $pdo->query('SELECT COUNT(*) FROM results')->fetchColumn();
$gpaQuery = $pdo->query('SELECT ROUND(AVG(student_gpa), 2) FROM (SELECT (SUM(r.quality_point) / NULLIF(SUM(c.credit_unit), 0)) AS student_gpa FROM results r JOIN courses c ON c.id = r.course_id GROUP BY r.student_id) AS gp')->fetchColumn();

include __DIR__ . '/includes/header.php';
?>

<div class="row g-4">
    <div class="col-md-6 col-xl-3">
        <div class="card card-stat text-white bg-primary h-100">
            <div class="card-body">
                <h5 class="card-title">Total Students</h5>
                <h2 class="display-6 fw-bold"><?php echo e($studentCount); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card card-stat text-white bg-success h-100">
            <div class="card-body">
                <h5 class="card-title">Total Courses</h5>
                <h2 class="display-6 fw-bold"><?php echo e($courseCount); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card card-stat text-white bg-warning h-100">
            <div class="card-body">
                <h5 class="card-title">Total Results</h5>
                <h2 class="display-6 fw-bold"><?php echo e($resultCount); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card card-stat text-white bg-info h-100">
            <div class="card-body">
                <h5 class="card-title">Average GPA</h5>
                <h2 class="display-6 fw-bold"><?php echo number_format((float) $gpaQuery, 2); ?></h2>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Quick Navigation</h5>
                <p class="text-muted">Manage students, courses, results, and reports from this dashboard.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?php echo BASE_URL; ?>/students/view_students.php" class="btn btn-outline-primary">View Students</a>
                    <a href="<?php echo BASE_URL; ?>/courses/view_courses.php" class="btn btn-outline-success">View Courses</a>
                    <a href="<?php echo BASE_URL; ?>/results/view_results.php" class="btn btn-outline-warning">View Results</a>
                    <a href="<?php echo BASE_URL; ?>/reports/student_report.php" class="btn btn-outline-info">Reports</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

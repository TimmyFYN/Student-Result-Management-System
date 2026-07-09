<?php
require_once __DIR__ . '/../config/database.php';
requireLogin();

$pageTitle = 'View Results';
$pdo = getDbConnection();

$search = trim($_GET['search'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$query = 'SELECT r.id, r.score, r.grade, r.grade_point, r.quality_point, s.matric_number, s.first_name, s.last_name, c.course_code, c.course_title, c.credit_unit FROM results r JOIN students s ON s.id = r.student_id JOIN courses c ON c.id = r.course_id';
$params = [];

if ($search !== '') {
    $query .= ' WHERE s.matric_number LIKE ? OR s.first_name LIKE ? OR s.last_name LIKE ? OR c.course_code LIKE ? OR c.course_title LIKE ?';
    $like = '%' . $search . '%';
    $params = [$like, $like, $like, $like, $like];
}

$query .= ' ORDER BY r.id DESC LIMIT ' . $perPage . ' OFFSET ' . (($page - 1) * $perPage);
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$results = $stmt->fetchAll();

$countStmt = $pdo->prepare('SELECT COUNT(*) FROM results r JOIN students s ON s.id = r.student_id JOIN courses c ON c.id = r.course_id' . ($search !== '' ? ' WHERE s.matric_number LIKE ? OR s.first_name LIKE ? OR s.last_name LIKE ? OR c.course_code LIKE ? OR c.course_title LIKE ?' : ''));
if ($search !== '') {
    $countStmt->execute([$like, $like, $like, $like, $like]);
} else {
    $countStmt->execute();
}
$totalPages = (int)ceil($countStmt->fetchColumn() / $perPage);

include __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="add_result.php" class="btn btn-primary">Add Result</a>
    <form method="get" class="d-flex gap-2">
        <input type="text" name="search" class="form-control" placeholder="Search results" value="<?php echo e($search); ?>">
        <button type="submit" class="btn btn-outline-primary">Search</button>
    </form>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Course</th>
                        <th>Score</th>
                        <th>Grade</th>
                        <th>GP</th>
                        <th>QP</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $result): ?>
                        <tr>
                            <td><?php echo e($result['matric_number'] . ' - ' . $result['first_name'] . ' ' . $result['last_name']); ?></td>
                            <td><?php echo e($result['course_code'] . ' - ' . $result['course_title']); ?></td>
                            <td><?php echo e($result['score']); ?></td>
                            <td><?php echo e($result['grade']); ?></td>
                            <td><?php echo e($result['grade_point']); ?></td>
                            <td><?php echo e($result['quality_point']); ?></td>
                            <td>
                                <a href="edit_result.php?id=<?php echo e($result['id']); ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                <a href="delete_result.php?id=<?php echo e($result['id']); ?>" class="btn btn-sm btn-outline-danger delete-btn">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<nav aria-label="Page navigation" class="mt-3">
    <ul class="pagination justify-content-center">
        <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
            <a class="page-link" href="?page=<?php echo max(1, $page - 1); ?>&search=<?php echo urlencode($search); ?>">Previous</a>
        </li>
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>"><?php echo $i; ?></a>
            </li>
        <?php endfor; ?>
        <li class="page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">
            <a class="page-link" href="?page=<?php echo min($totalPages, $page + 1); ?>&search=<?php echo urlencode($search); ?>">Next</a>
        </li>
    </ul>
</nav>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<?php
require_once __DIR__ . '/../config/database.php';
requireLogin();

$pageTitle = 'View Students';
$pdo = getDbConnection();

$search = trim($_GET['search'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$query = 'SELECT * FROM students';
$params = [];

if ($search !== '') {
    $query .= ' WHERE matric_number LIKE ? OR first_name LIKE ? OR last_name LIKE ? OR department LIKE ?';
    $like = '%' . $search . '%';
    $params = [$like, $like, $like, $like];
}

$query .= ' ORDER BY id DESC LIMIT ' . $perPage . ' OFFSET ' . (($page - 1) * $perPage);
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$students = $stmt->fetchAll();

$countStmt = $pdo->prepare('SELECT COUNT(*) FROM students' . ($search !== '' ? ' WHERE matric_number LIKE ? OR first_name LIKE ? OR last_name LIKE ? OR department LIKE ?' : ''));
if ($search !== '') {
    $countStmt->execute([$like, $like, $like, $like]);
} else {
    $countStmt->execute();
}
$totalPages = (int)ceil($countStmt->fetchColumn() / $perPage);

include __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="add_student.php" class="btn btn-primary">Add Student</a>
    <form method="get" class="d-flex gap-2">
        <input type="text" name="search" class="form-control" placeholder="Search students" value="<?php echo e($search); ?>">
        <button type="submit" class="btn btn-outline-primary">Search</button>
    </form>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Matric Number</th>
                        <th>Full Name</th>
                        <th>Department</th>
                        <th>Level</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?php echo e($student['id']); ?></td>
                            <td><?php echo e($student['matric_number']); ?></td>
                            <td><?php echo e($student['first_name'] . ' ' . $student['last_name']); ?></td>
                            <td><?php echo e($student['department']); ?></td>
                            <td><?php echo e($student['level']); ?></td>
                            <td><?php echo e($student['phone_number']); ?></td>
                            <td>
                                <a href="edit_student.php?id=<?php echo e($student['id']); ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                <a href="delete_student.php?id=<?php echo e($student['id']); ?>" class="btn btn-sm btn-outline-danger delete-btn">Delete</a>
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

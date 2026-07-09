<?php
require_once __DIR__ . '/../config/database.php';
requireLogin();

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare('DELETE FROM courses WHERE id = ?');
    $stmt->execute([$id]);
    setFlash('success', 'Course deleted successfully.');
}

header('Location: ' . BASE_URL . '/courses/view_courses.php');
exit;

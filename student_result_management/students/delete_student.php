<?php
require_once __DIR__ . '/../config/database.php';
requireLogin();

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare('DELETE FROM students WHERE id = ?');
    $stmt->execute([$id]);
    setFlash('success', 'Student deleted successfully.');
}

header('Location: ' . BASE_URL . '/students/view_students.php');
exit;

<?php
require_once 'includes/db.php';

$id = $_GET['id'] ?? 0;
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM cursuri WHERE id = ?");
    $stmt->execute([$id]);
}
header('Location: pages/courses.php');
exit;
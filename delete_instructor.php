<?php
require_once 'includes/db.php';

$id = $_GET['id'] ?? 0;
if ($id) {
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM inscrieri WHERE id_instructor = ?");
        $stmt->execute([$id]);
        $count = $stmt->fetchColumn();
        
        if ($count > 0) {
            $pdo->prepare("UPDATE inscrieri SET id_instructor = NULL WHERE id_instructor = ?")->execute([$id]);
        }
        
        $stmt = $pdo->prepare("DELETE FROM instructor WHERE id = ?");
        $stmt->execute([$id]);
        
        header('Location: pages/instructors.php?msg=deleted');
    } catch (PDOException $e) {
        header('Location: pages/instructors.php?error=' . urlencode($e->getMessage()));
    }
} else {
    header('Location: pages/instructors.php');
}
exit;
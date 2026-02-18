<?php
require_once 'includes/db.php';

if (isset($_GET['action']) && $_GET['action'] == 'delete_empty_emails') {
    $stmt = $pdo->prepare("DELETE FROM inscrieri WHERE email_participant IS NULL OR email_participant = ''");
    $stmt->execute();
    header('Location: pages/enrollments.php?msg=Inscrieri cu email gol sterse');
    exit;
}
?>
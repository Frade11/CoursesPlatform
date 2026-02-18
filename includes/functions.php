<?php
function sanitizeInput($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function getCourses($pdo, $filters = []) {
    $sql = "SELECT * FROM cursuri WHERE 1=1";
    $params = [];

    if (!empty($filters['categorie'])) {
        $sql .= " AND categorie = :categorie";
        $params['categorie'] = $filters['categorie'];
    }
    if (!empty($filters['nivel'])) {
        $sql .= " AND nivel = :nivel";
        $params['nivel'] = $filters['nivel'];
    }
    if (!empty($filters['pret_max'])) {
        $sql .= " AND pret <= :pret_max";
        $params['pret_max'] = $filters['pret_max'];
    }
    if (!empty($filters['activ'])) {
        $sql .= " AND activ = 1";
    }
    if (!empty($filters['data_start_dupa'])) {
        $sql .= " AND data_start > CURDATE()";
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getInstructors($pdo, $minExperienta = null) {
    $sql = "SELECT * FROM instructor";
    if ($minExperienta !== null) {
        $sql .= " WHERE experienta_ani > :min";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['min' => $minExperienta]);
    } else {
        $stmt = $pdo->query($sql);
    }
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getEnrollments($pdo, $statusPlata = null) {
    $sql = "SELECT i.*, c.titlu_curs, CONCAT(ins.nume, ' ', ins.prenume) as instructor_nume 
            FROM inscrieri i
            LEFT JOIN cursuri c ON i.id_curs = c.id
            LEFT JOIN instructor ins ON i.id_instructor = ins.id";
    if ($statusPlata !== null) {
        $sql .= " WHERE i.status_plata = :status";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['status' => $statusPlata]);
    } else {
        $stmt = $pdo->query($sql);
    }
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getCourseById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM cursuri WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getInstructorById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM instructor WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getEnrollmentById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM inscrieri WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
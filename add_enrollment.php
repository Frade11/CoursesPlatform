<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

$errors = [];
$cursuri = $pdo->query("SELECT * FROM cursuri WHERE activ = 1 AND locuri_disponibile > 0")->fetchAll(PDO::FETCH_ASSOC);
$instructori = $pdo->query("SELECT * FROM instructor")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_curs = $_POST['id_curs'] ?? 0;
    $id_instructor = $_POST['id_instructor'] ?? 0;
    $nume = sanitizeInput($_POST['nume'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $data_inscriere = date('Y-m-d'); 
    $status_plata = isset($_POST['status_plata']) ? 1 : 0;

    if (empty($id_curs)) $errors[] = 'Selectati un curs.';
    if (empty($id_instructor)) $errors[] = 'Selectati un instructor.';
    if (empty($nume)) $errors[] = 'Numele participantului este obligatoriu.';
    if (!validateEmail($email)) $errors[] = 'Email invalid.';

    if ($id_curs) {
        $curs = getCourseById($pdo, $id_curs);
        if ($curs && $curs['locuri_disponibile'] <= 0) {
            $errors[] = 'Nu mai sunt locuri disponibile la acest curs.';
        }
    }

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare("INSERT INTO inscrieri (id_curs, id_instructor, nume_participant, email_participant, data_inscriere, status_plata) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$id_curs, $id_instructor, $nume, $email, $data_inscriere, $status_plata]);

            $pdo->prepare("UPDATE cursuri SET locuri_disponibile = locuri_disponibile - 1 WHERE id = ?")->execute([$id_curs]);

            $pdo->commit();
            header('Location: pages/enrollments.php?msg=added');
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = 'Eroare: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Inscriere noua</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <div class="container mt-4">
        <h1>Inscriere participanta</h1>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" class="row g-3">
            <div class="col-md-6">
                <label for="id_curs" class="form-label">Curs *</label>
                <select name="id_curs" id="id_curs" class="form-select" required>
                    <option value="">Alege curs...</option>
                    <?php foreach ($cursuri as $curs): ?>
                        <option value="<?= $curs['id'] ?>" <?= (isset($_POST['id_curs']) && $_POST['id_curs'] == $curs['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($curs['titlu_curs']) ?> (<?= $curs['locuri_disponibile'] ?> locuri)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label for="id_instructor" class="form-label">Instructor *</label>
                <select name="id_instructor" id="id_instructor" class="form-select" required>
                    <option value="">Alege instructor...</option>
                    <?php foreach ($instructori as $inst): ?>
                        <option value="<?= $inst['id'] ?>" <?= (isset($_POST['id_instructor']) && $_POST['id_instructor'] == $inst['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($inst['nume'] . ' ' . $inst['prenume']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label for="nume" class="form-label">Nume participant *</label>
                <input type="text" class="form-control" id="nume" name="nume" value="<?= htmlspecialchars($_POST['nume'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
                <label for="email" class="form-label">Email participant *</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
                <label for="data_inscriere" class="form-label">Data inscriere</label>
                <input type="date" class="form-control" id="data_inscriere" name="data_inscriere" value="<?= date('Y-m-d') ?>" readonly>
            </div>
            <div class="col-md-6">
                <div class="form-check mt-4">
                    <input class="form-check-input" type="checkbox" id="status_plata" name="status_plata" <?= (isset($_POST['status_plata']) || !isset($_POST['submit'])) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="status_plata">Plata achitata</label>
                </div>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Inscrie</button>
                <a href="pages/enrollments.php" class="btn btn-secondary">Anuleaza</a>
            </div>
        </form>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
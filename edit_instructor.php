<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

$id = $_GET['id'] ?? 0;
$instructor = getInstructorById($pdo, $id);
if (!$instructor) {
    header('Location: pages/instructors.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nume = sanitizeInput($_POST['nume'] ?? '');
    $prenume = sanitizeInput($_POST['prenume'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $specializare = sanitizeInput($_POST['specializare'] ?? '');
    $experienta = $_POST['experienta'] ?? '';

    if (empty($nume)) $errors[] = 'Numele este obligatoriu.';
    if (empty($prenume)) $errors[] = 'Prenumele este obligatoriu.';
    if (empty($email)) $errors[] = 'Emailul este obligatoriu.';
    elseif (!validateEmail($email)) $errors[] = 'Adresa de email nu este valida.';
    if (empty($specializare)) $errors[] = 'Specializarea este obligatorie.';
    if (!is_numeric($experienta) || $experienta < 0) $errors[] = 'Experienta trebuie sa fie un numar pozitiv.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM instructor WHERE email = ? AND id != ?");
        $stmt->execute([$email, $id]);
        if ($stmt->fetch()) {
            $errors[] = 'Exista deja un alt instructor cu acest email.';
        }
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("UPDATE instructor SET nume=?, prenume=?, email=?, specializare=?, experienta_ani=? WHERE id=?");
            $stmt->execute([$nume, $prenume, $email, $specializare, $experienta, $id]);
            header('Location: pages/instructors.php?msg=updated');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Eroare la baza de date: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editeaza Instructor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .form-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .page-header {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 30px 0;
            margin-bottom: 30px;
            border-radius: 0 0 20px 20px;
        }
    </style>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <div class="page-header">
        <div class="container">
            <h1 class="display-4">Editeaza instructor</h1>
            <p class="lead">Actualizeaza informatiile pentru <?= htmlspecialchars($instructor['nume'] . ' ' . $instructor['prenume']) ?></p>
        </div>
    </div>

    <div class="container mt-4">
        <div class="form-container">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <h5 class="alert-heading">Erori:</h5>
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST" class="needs-validation" novalidate>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nume" class="form-label">Nume *</label>
                        <input type="text" class="form-control" id="nume" name="nume" 
                               value="<?= htmlspecialchars($_POST['nume'] ?? $instructor['nume']) ?>" required>
                        <div class="invalid-feedback">Numele este obligatoriu.</div>
                    </div>

                    <div class="col-md-6">
                        <label for="prenume" class="form-label">Prenume *</label>
                        <input type="text" class="form-control" id="prenume" name="prenume" 
                               value="<?= htmlspecialchars($_POST['prenume'] ?? $instructor['prenume']) ?>" required>
                        <div class="invalid-feedback">Prenumele este obligatoriu.</div>
                    </div>

                    <div class="col-12">
                        <label for="email" class="form-label">Email *</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?= htmlspecialchars($_POST['email'] ?? $instructor['email']) ?>" required>
                        <div class="invalid-feedback">Email valid este obligatoriu.</div>
                    </div>

                    <div class="col-12">
                        <label for="specializare" class="form-label">Specializare *</label>
                        <input type="text" class="form-control" id="specializare" name="specializare" 
                               value="<?= htmlspecialchars($_POST['specializare'] ?? $instructor['specializare']) ?>" required>
                        <div class="invalid-feedback">Specializarea este obligatorie.</div>
                    </div>

                    <div class="col-md-6">
                        <label for="experienta" class="form-label">Experienta (ani) *</label>
                        <input type="number" class="form-control" id="experienta" name="experienta" 
                               value="<?= htmlspecialchars($_POST['experienta'] ?? $instructor['experienta_ani']) ?>" 
                               min="0" step="1" required>
                        <div class="invalid-feedback">Experienta trebuie sa fie un numar pozitiv.</div>
                    </div>

                    <div class="col-12 mt-4 d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="pages/instructors.php" class="btn btn-secondary me-md-2">Anuleaza</a>
                        <button type="submit" class="btn btn-primary">Actualizeaza</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
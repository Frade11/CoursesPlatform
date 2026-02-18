<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

$errors = [];
$success = false;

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
        $stmt = $pdo->prepare("SELECT id FROM instructor WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Exista deja un instructor cu acest email.';
        }
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO instructor (nume, prenume, email, specializare, experienta_ani) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$nume, $prenume, $email, $specializare, $experienta]);
            $success = true;
            header('Location: pages/instructors.php?msg=added');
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
    <title>Adauga Instructor</title>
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            <h1 class="display-4">Adauga un instructor nou</h1>
            <p class="lead">Completeaza formularul pentru a adauga un instructor in platforma</p>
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
                        <input type="text" class="form-control <?= isset($errors) && in_array('Numele este obligatoriu.', $errors) ? 'is-invalid' : '' ?>" 
                               id="nume" name="nume" value="<?= htmlspecialchars($_POST['nume'] ?? '') ?>" 
                               placeholder="Ex: Popescu" required>
                        <div class="invalid-feedback">
                            Numele este obligatoriu.
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="prenume" class="form-label">Prenume *</label>
                        <input type="text" class="form-control <?= isset($errors) && in_array('Prenumele este obligatoriu.', $errors) ? 'is-invalid' : '' ?>" 
                               id="prenume" name="prenume" value="<?= htmlspecialchars($_POST['prenume'] ?? '') ?>" 
                               placeholder="Ex: Ion" required>
                        <div class="invalid-feedback">
                            Prenumele este obligatoriu.
                        </div>
                    </div>

                    <div class="col-12">
                        <label for="email" class="form-label">Email *</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i>@</span>
                            <input type="email" class="form-control <?= isset($errors) && (in_array('Adresa de email nu este valida.', $errors) || in_array('Exista deja un instructor cu acest email.', $errors)) ? 'is-invalid' : '' ?>" 
                                   id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" 
                                   placeholder="exemplu@domeniu.com" required>
                            <div class="invalid-feedback">
                                <?php 
                                if (in_array('Adresa de email nu este valida.', $errors)) echo 'Adresa de email nu este valida.';
                                elseif (in_array('Exista deja un instructor cu acest email.', $errors)) echo 'Exista deja un instructor cu acest email.';
                                else echo 'Emailul este obligatoriu.';
                                ?>
                            </div>
                        </div>
                        <small class="text-muted">Folosim emailul pentru comunicari importante</small>
                    </div>

                    <div class="col-12">
                        <label for="specializare" class="form-label">Specializare *</label>
                        <input type="text" class="form-control <?= isset($errors) && in_array('Specializarea este obligatorie.', $errors) ? 'is-invalid' : '' ?>" 
                               id="specializare" name="specializare" value="<?= htmlspecialchars($_POST['specializare'] ?? '') ?>" 
                               placeholder="Ex: PHP, JavaScript, Design Grafic" required>
                        <div class="invalid-feedback">
                            Specializarea este obligatorie.
                        </div>
                        <small class="text-muted">Separa specializarile prin virgula</small>
                    </div>

                    <div class="col-md-6">
                        <label for="experienta" class="form-label">Experienta (ani) *</label>
                        <input type="number" class="form-control <?= isset($errors) && in_array('Experienta trebuie sa fie un numar pozitiv.', $errors) ? 'is-invalid' : '' ?>" 
                               id="experienta" name="experienta" value="<?= htmlspecialchars($_POST['experienta'] ?? '') ?>" 
                               min="0" step="1" placeholder="Ex: 5" required>
                        <div class="invalid-feedback">
                            Experienta trebuie sa fie un numar pozitiv.
                        </div>
                    </div>

                    <div class="col-12 mt-4">
                        <div class="alert alert-info" role="alert">
                            <i class="bi bi-info-circle"></i>
                            Toate campurile marcate cu * sunt obligatorii.
                        </div>
                    </div>

                    <div class="col-12 d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="pages/instructors.php" class="btn btn-secondary me-md-2">
                            <i class="bi bi-x-circle"></i> Anuleaza
                        </a>
                        <button type="submit" name="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Salveaza instructor
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            'use strict'
            var forms = document.querySelectorAll('.needs-validation')
            Array.prototype.slice.call(forms).forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
        })()

        setTimeout(function() {
            var alert = document.querySelector('.alert-dismissible');
            if (alert) {
                var bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }
        }, 5000);
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</body>
</html>
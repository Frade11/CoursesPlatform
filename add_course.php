<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titlu = sanitizeInput($_POST['titlu'] ?? '');
    $categorie = sanitizeInput($_POST['categorie'] ?? '');
    $nivel = sanitizeInput($_POST['nivel'] ?? '');
    $durata = $_POST['durata'] ?? '';
    $pret = $_POST['pret'] ?? '';
    $data_start = $_POST['data_start'] ?? '';
    $locuri = $_POST['locuri'] ?? '';
    $activ = isset($_POST['activ']) ? 1 : 0;

    if (empty($titlu)) $errors[] = 'Titlul este obligatoriu.';
    if (empty($categorie)) $errors[] = 'Categoria este obligatorie.';
    if (empty($nivel)) $errors[] = 'Nivelul este obligatoriu.';
    if (!is_numeric($durata) || $durata <= 0) $errors[] = 'Durata trebuie sa fie un numar pozitiv.';
    if (!is_numeric($pret) || $pret <= 0) $errors[] = 'Pretul trebuie sa fie un numar pozitiv.';
    if (empty($data_start)) $errors[] = 'Data de start este obligatorie.';
    if (!is_numeric($locuri) || $locuri < 0) $errors[] = 'Numarul de locuri trebuie sa fie un numar intreg >= 0.';

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO cursuri (titlu_curs, categorie, nivel, durata_ore, pret, data_start, locuri_disponibile, activ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$titlu, $categorie, $nivel, $durata, $pret, $data_start, $locuri, $activ]);
            $success = true;
            header('Location: pages/courses.php?msg=added');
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
    <title>Adauga Curs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <div class="container mt-4">
        <h1>Adauga un curs nou</h1>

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
                <label for="titlu" class="form-label">Titlu curs *</label>
                <input type="text" class="form-control" id="titlu" name="titlu" value="<?= htmlspecialchars($_POST['titlu'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
                <label for="categorie" class="form-label">Categorie *</label>
                <input type="text" class="form-control" id="categorie" name="categorie" value="<?= htmlspecialchars($_POST['categorie'] ?? '') ?>" required>
            </div>
            <div class="col-md-4">
                <label for="nivel" class="form-label">Nivel *</label>
                <select class="form-select" id="nivel" name="nivel" required>
                    <option value="">Alege...</option>
                    <option value="Incepator" <?= (isset($_POST['nivel']) && $_POST['nivel'] == 'Incepator') ? 'selected' : '' ?>>Incepator</option>
                    <option value="Intermediar" <?= (isset($_POST['nivel']) && $_POST['nivel'] == 'Intermediar') ? 'selected' : '' ?>>Intermediar</option>
                    <option value="Avansat" <?= (isset($_POST['nivel']) && $_POST['nivel'] == 'Avansat') ? 'selected' : '' ?>>Avansat</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="durata" class="form-label">Durata (ore) *</label>
                <input type="number" class="form-control" id="durata" name="durata" min="1" step="1" value="<?= htmlspecialchars($_POST['durata'] ?? '') ?>" required>
            </div>
            <div class="col-md-2">
                <label for="pret" class="form-label">Pret (lei) *</label>
                <input type="number" class="form-control" id="pret" name="pret" min="0.01" step="0.01" value="<?= htmlspecialchars($_POST['pret'] ?? '') ?>" required>
            </div>
            <div class="col-md-2">
                <label for="data_start" class="form-label">Data start *</label>
                <input type="date" class="form-control" id="data_start" name="data_start" value="<?= htmlspecialchars($_POST['data_start'] ?? '') ?>" required>
            </div>
            <div class="col-md-2">
                <label for="locuri" class="form-label">Locuri disponibile *</label>
                <input type="number" class="form-control" id="locuri" name="locuri" min="0" step="1" value="<?= htmlspecialchars($_POST['locuri'] ?? '') ?>" required>
            </div>
            <div class="col-md-2">
                <div class="form-check mt-4">
                    <input class="form-check-input" type="checkbox" id="activ" name="activ" <?= (isset($_POST['activ']) || !isset($_POST['submit'])) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="activ">Activ</label>
                </div>
            </div>
            <div class="col-12">
                <button type="submit" name="submit" class="btn btn-primary">Salveaza</button>
                <a href="pages/courses.php" class="btn btn-secondary">Anuleaza</a>
            </div>
        </form>
    </div>

    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

$filters = [];
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!empty($_GET['categorie'])) $filters['categorie'] = $_GET['categorie'];
    if (!empty($_GET['nivel'])) $filters['nivel'] = $_GET['nivel'];
    if (!empty($_GET['pret_max'])) $filters['pret_max'] = $_GET['pret_max'];
    if (isset($_GET['activ']) && $_GET['activ'] == '1') $filters['activ'] = true;
    if (isset($_GET['data_start_dupa']) && $_GET['data_start_dupa'] == '1') $filters['data_start_dupa'] = true;
}

$cursuri = getCourses($pdo, $filters);

$categorii = $pdo->query("SELECT DISTINCT categorie FROM cursuri")->fetchAll(PDO::FETCH_COLUMN);
$nivele = $pdo->query("SELECT DISTINCT nivel FROM cursuri")->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Cursuri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/navbar.php'; ?>

    <div class="container mt-4">
        <h1>Cursuri disponibile</h1>
        <a href="../add_course.php" class="btn btn-success mb-3">Adauga curs nou</a>

        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5>Filtre</h5>
            </div>
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label for="categorie" class="form-label">Categorie</label>
                        <select name="categorie" id="categorie" class="form-select">
                            <option value="">Toate</option>
                            <?php foreach ($categorii as $cat): ?>
                                <option value="<?= htmlspecialchars($cat) ?>" <?= (isset($_GET['categorie']) && $_GET['categorie'] == $cat) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="nivel" class="form-label">Nivel</label>
                        <select name="nivel" id="nivel" class="form-select">
                            <option value="">Toate</option>
                            <?php foreach ($nivele as $niv): ?>
                                <option value="<?= htmlspecialchars($niv) ?>" <?= (isset($_GET['nivel']) && $_GET['nivel'] == $niv) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($niv) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="pret_max" class="form-label">Pret maxim (lei)</label>
                        <input type="number" name="pret_max" id="pret_max" class="form-control" value="<?= $_GET['pret_max'] ?? '' ?>" min="0" step="0.01">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <div class="form-check me-3">
                            <input class="form-check-input" type="checkbox" name="activ" value="1" id="activ" <?= (isset($_GET['activ']) && $_GET['activ'] == '1') ? 'checked' : '' ?>>
                            <label class="form-check-label" for="activ">Doar active</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="data_start_dupa" value="1" id="data_start_dupa" <?= (isset($_GET['data_start_dupa']) && $_GET['data_start_dupa'] == '1') ? 'checked' : '' ?>>
                            <label class="form-check-label" for="data_start_dupa">Incep dupa azi</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">Aplica filtre</button>
                        <a href="courses.php" class="btn btn-secondary">Reseteaza</a>
                    </div>
                </form>
            </div>
        </div>

        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Titlu</th>
                    <th>Categorie</th>
                    <th>Nivel</th>
                    <th>Durata (ore)</th>
                    <th>Pret (lei)</th>
                    <th>Data start</th>
                    <th>Locuri</th>
                    <th>Activ</th>
                    <th>Actiuni</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cursuri as $curs): ?>
                <tr>
                    <td><?= $curs['id'] ?></td>
                    <td><?= htmlspecialchars($curs['titlu_curs']) ?></td>
                    <td><?= htmlspecialchars($curs['categorie']) ?></td>
                    <td><?= htmlspecialchars($curs['nivel']) ?></td>
                    <td><?= $curs['durata_ore'] ?></td>
                    <td><?= number_format($curs['pret'], 2) ?></td>
                    <td><?= $curs['data_start'] ?></td>
                    <td><?= $curs['locuri_disponibile'] ?></td>
                    <td><?= $curs['activ'] ? 'Da' : 'Nu' ?></td>
                    <td>
                        <a href="../edit_course.php?id=<?= $curs['id'] ?>" class="btn btn-sm btn-warning">Editeaza</a>
                        <a href="../delete_course.php?id=<?= $curs['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Sigur stergeti?')">Sterge</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php include '../includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
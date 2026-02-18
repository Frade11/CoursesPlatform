<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

$cursuri = $pdo->query("SELECT id, titlu_curs, locuri_disponibile, activ FROM cursuri")->fetchAll(PDO::FETCH_ASSOC);
$inscrieri = $pdo->query("SELECT id, nume_participant, status_plata FROM inscrieri")->fetchAll(PDO::FETCH_ASSOC);

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_locuri'])) {
        $id_curs = $_POST['id_curs'];
        $locuri_noi = $_POST['locuri_noi'];
        $stmt = $pdo->prepare("UPDATE cursuri SET locuri_disponibile = ? WHERE id = ?");
        $stmt->execute([$locuri_noi, $id_curs]);
        $message = 'Locuri actualizate cu succes.';
    } elseif (isset($_POST['toggle_activ'])) {
        $id_curs = $_POST['id_curs'];
        $activ = $_POST['activ'];
        $stmt = $pdo->prepare("UPDATE cursuri SET activ = ? WHERE id = ?");
        $stmt->execute([$activ, $id_curs]);
        $message = 'Status activ actualizat.';
    } elseif (isset($_POST['update_status_plata'])) {
        $id_inscriere = $_POST['id_inscriere'];
        $status = $_POST['status_plata'];
        $stmt = $pdo->prepare("UPDATE inscrieri SET status_plata = ? WHERE id = ?");
        $stmt->execute([$status, $id_inscriere]);
        $message = 'Status plata actualizat.';
    }
    header('Location: admin.php?msg=' . urlencode($message));
    exit;
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Administrare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include '../includes/navbar.php'; ?>

    <div class="container mt-4">
        <h1>Pagina de administrare</h1>
        <?php if (isset($_GET['msg'])): ?>
            <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5>Actualizare locuri disponibile</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label for="id_curs_loc" class="form-label">Selecteaza curs</label>
                                <select name="id_curs" id="id_curs_loc" class="form-select" required>
                                    <?php foreach ($cursuri as $c): ?>
                                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['titlu_curs']) ?> (actual: <?= $c['locuri_disponibile'] ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="locuri_noi" class="form-label">Numar nou de locuri</label>
                                <input type="number" name="locuri_noi" id="locuri_noi" class="form-control" min="0" required>
                            </div>
                            <button type="submit" name="update_locuri" class="btn btn-primary">Actualizeaza</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-warning">
                        <h5>Activare/Dezactivare curs</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label for="id_curs_activ" class="form-label">Selecteaza curs</label>
                                <select name="id_curs" id="id_curs_activ" class="form-select" required>
                                    <?php foreach ($cursuri as $c): ?>
                                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['titlu_curs']) ?> (activ: <?= $c['activ'] ? 'Da' : 'Nu' ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Status activ</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="activ" id="activ1" value="1" checked>
                                    <label class="form-check-label" for="activ1">Activ</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="activ" id="activ0" value="0">
                                    <label class="form-check-label" for="activ0">Inactiv</label>
                                </div>
                            </div>
                            <button type="submit" name="toggle_activ" class="btn btn-warning">Schimba status</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        <h5>Modificare status plata inscriere</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label for="id_inscriere" class="form-label">Selecteaza inscriere</label>
                                <select name="id_inscriere" id="id_inscriere" class="form-select" required>
                                    <?php foreach ($inscrieri as $ins): ?>
                                        <option value="<?= $ins['id'] ?>"><?= htmlspecialchars($ins['nume_participant']) ?> (status: <?= $ins['status_plata'] ? 'Achitat' : 'Neachitat' ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Status plata</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="status_plata" id="platit" value="1" checked>
                                    <label class="form-check-label" for="platit">Achitat</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="status_plata" id="neplatit" value="0">
                                    <label class="form-check-label" for="neplatit">Neachitat</label>
                                </div>
                            </div>
                            <button type="submit" name="update_status_plata" class="btn btn-info">Actualizeaza</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
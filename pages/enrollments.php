<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

$statusPlata = isset($_GET['status_plata']) ? (int)$_GET['status_plata'] : null;
$inscrieri = getEnrollments($pdo, $statusPlata);

$cursuri = $pdo->query("SELECT id, titlu_curs FROM cursuri")->fetchAll(PDO::FETCH_ASSOC);
$selectedCurs = $_GET['curs_id'] ?? null;
$participantiCurs = [];
if ($selectedCurs) {
    $stmt = $pdo->prepare("SELECT nume_participant, email_participant FROM inscrieri WHERE id_curs = ?");
    $stmt->execute([$selectedCurs]);
    $participantiCurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Inscrieri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include '../includes/navbar.php'; ?>

    <div class="container mt-4">
        <h1>Inscrieri</h1>
        <a href="../add_enrollment.php" class="btn btn-success mb-3">Inscriere noua</a>
        <a href="../admin_actions.php?action=delete_empty_emails" class="btn btn-danger mb-3" onclick="return confirm('Stergeti toate inscrierile cu email gol?')">Sterge inscrieri fara email</a>

        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row">
                    <div class="col-auto">
                        <label for="status_plata" class="form-label">Status plata:</label>
                        <select name="status_plata" id="status_plata" class="form-select">
                            <option value="">Toate</option>
                            <option value="1" <?= isset($_GET['status_plata']) && $_GET['status_plata'] == '1' ? 'selected' : '' ?>>Achitat</option>
                            <option value="0" <?= isset($_GET['status_plata']) && $_GET['status_plata'] == '0' ? 'selected' : '' ?>>Neachitat</option>
                        </select>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary mt-4">Filtreaza</button>
                        <a href="enrollments.php" class="btn btn-secondary mt-4">Reseteaza</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h5>Participanti la un curs specific</h5>
            </div>
            <div class="card-body">
                <form method="GET" class="row">
                    <div class="col-md-4">
                        <select name="curs_id" class="form-select">
                            <option value="">Alege un curs...</option>
                            <?php foreach ($cursuri as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= $selectedCurs == $c['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($c['titlu_curs']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-info">Afiseaza</button>
                    </div>
                </form>
                <?php if ($selectedCurs && count($participantiCurs) > 0): ?>
                    <table class="table mt-3">
                        <thead>
                            <tr>
                                <th>Nume participant</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($participantiCurs as $p): ?>
                                <tr>
                                    <td><?= htmlspecialchars($p['nume_participant']) ?></td>
                                    <td><?= htmlspecialchars($p['email_participant']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php elseif ($selectedCurs): ?>
                    <p class="mt-3">Nu exista inscrieri pentru acest curs.</p>
                <?php endif; ?>
            </div>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Curs</th>
                    <th>Instructor</th>
                    <th>Participant</th>
                    <th>Email participant</th>
                    <th>Data inscriere</th>
                    <th>Status plata</th>
                    <th>Actiuni</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($inscrieri as $insc): ?>
                <tr>
                    <td><?= $insc['id'] ?></td>
                    <td><?= htmlspecialchars($insc['titlu_curs'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($insc['instructor_nume'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($insc['nume_participant']) ?></td>
                    <td><?= htmlspecialchars($insc['email_participant']) ?></td>
                    <td><?= $insc['data_inscriere'] ?></td>
                    <td>
                        <?php if ($insc['status_plata']): ?>
                            <span class="badge bg-success">Achitat</span>
                        <?php else: ?>
                            <span class="badge bg-warning">Neachitat</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="../edit_enrollment.php?id=<?= $insc['id'] ?>" class="btn btn-sm btn-warning">Editeaza</a>
                        <a href="../delete_enrollment.php?id=<?= $insc['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Stergeti?')">Sterge</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
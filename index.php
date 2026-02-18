<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

$totalCursuri = $pdo->query("SELECT COUNT(*) FROM cursuri")->fetchColumn();
$totalInstructori = $pdo->query("SELECT COUNT(*) FROM instructor")->fetchColumn();
$totalInscrieri = $pdo->query("SELECT COUNT(*) FROM inscrieri")->fetchColumn();

$cursuriEpuizate = $pdo->query("SELECT titlu_curs FROM cursuri WHERE locuri_disponibile = 0")->fetchAll(PDO::FETCH_COLUMN);

$cursuriLungi = $pdo->query("SELECT titlu_curs FROM cursuri WHERE durata_ore > 40")->fetchAll(PDO::FETCH_COLUMN);

$venit = $pdo->query("
    SELECT c.titlu_curs, COUNT(i.id) * c.pret AS venit_estimat
    FROM cursuri c
    LEFT JOIN inscrieri i ON c.id = i.id_curs
    GROUP BY c.id
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Platforma Cursuri Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <div class="container mt-4">
        <h1 class="mb-4">Dashboard</h1>
        
        <div class="row">
            <div class="col-md-4">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Cursuri</h5>
                        <p class="card-text display-4"><?= $totalCursuri ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-success mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Instructori</h5>
                        <p class="card-text display-4"><?= $totalInstructori ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-info mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Inscrieri</h5>
                        <p class="card-text display-4"><?= $totalInscrieri ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-warning">
                        <h5>Cursuri cu locuri epuizate</h5>
                    </div>
                    <div class="card-body">
                        <?php if (count($cursuriEpuizate) > 0): ?>
                            <ul>
                                <?php foreach ($cursuriEpuizate as $curs): ?>
                                    <li><?= htmlspecialchars($curs) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p>Nu exista cursuri cu locuri epuizate.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-info">
                        <h5>Cursuri cu durata > 40 ore</h5>
                    </div>
                    <div class="card-body">
                        <?php if (count($cursuriLungi) > 0): ?>
                            <ul>
                                <?php foreach ($cursuriLungi as $curs): ?>
                                    <li><?= htmlspecialchars($curs) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p>Nu exista cursuri cu durata mai mare de 40 ore.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-secondary text-white">
                        <h5>Venit estimat per curs</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Curs</th>
                                    <th>Venit estimat (lei)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($venit as $v): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($v['titlu_curs']) ?></td>
                                        <td><?= number_format($v['venit_estimat'], 2) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
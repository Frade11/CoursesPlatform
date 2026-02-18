<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

$query = $_GET['query'] ?? '';
$results = ['cursuri' => [], 'instructori' => [], 'inscrieri' => []];

if (!empty($query)) {
    $stmt = $pdo->prepare("SELECT * FROM cursuri WHERE titlu_curs LIKE ?");
    $stmt->execute(["%$query%"]);
    $results['cursuri'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt = $pdo->prepare("SELECT * FROM instructor WHERE nume LIKE ? OR prenume LIKE ?");
    $stmt->execute(["%$query%", "%$query%"]);
    $results['instructori'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt = $pdo->prepare("SELECT i.*, c.titlu_curs FROM inscrieri i LEFT JOIN cursuri c ON i.id_curs = c.id WHERE i.email_participant LIKE ?");
    $stmt->execute(["%$query%"]);
    $results['inscrieri'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Cautare globala</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include '../includes/navbar.php'; ?>

    <div class="container mt-4">
        <h1>Cautare globala</h1>
        <form method="GET" class="mb-4">
            <div class="input-group">
                <input type="text" name="query" class="form-control" placeholder="Introduceti titlu curs, nume instructor sau email participant..." value="<?= htmlspecialchars($query) ?>" required>
                <button type="submit" class="btn btn-primary">Cauta</button>
            </div>
        </form>

        <?php if (!empty($query)): ?>
            <h3>Cursuri gasite</h3>
            <?php if (count($results['cursuri']) > 0): ?>
                <table class="table table-sm">
                    <thead><tr><th>Titlu</th><th>Categorie</th><th>Nivel</th><th>Pret</th></tr></thead>
                    <tbody>
                        <?php foreach ($results['cursuri'] as $c): ?>
                            <tr>
                                <td><?= htmlspecialchars($c['titlu_curs']) ?></td>
                                <td><?= htmlspecialchars($c['categorie']) ?></td>
                                <td><?= htmlspecialchars($c['nivel']) ?></td>
                                <td><?= $c['pret'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Nu s-au gasit cursuri.</p>
            <?php endif; ?>

            <h3>Instructori gasiti</h3>
            <?php if (count($results['instructori']) > 0): ?>
                <table class="table table-sm">
                    <thead><tr><th>Nume</th><th>Prenume</th><th>Email</th><th>Specializare</th></tr></thead>
                    <tbody>
                        <?php foreach ($results['instructori'] as $i): ?>
                            <tr>
                                <td><?= htmlspecialchars($i['nume']) ?></td>
                                <td><?= htmlspecialchars($i['prenume']) ?></td>
                                <td><?= htmlspecialchars($i['email']) ?></td>
                                <td><?= htmlspecialchars($i['specializare']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Nu s-au gasit instructori.</p>
            <?php endif; ?>

            <h3>Inscrieri dupa email participant</h3>
            <?php if (count($results['inscrieri']) > 0): ?>
                <table class="table table-sm">
                    <thead><tr><th>Curs</th><th>Participant</th><th>Email</th><th>Data</th><th>Status plata</th></tr></thead>
                    <tbody>
                        <?php foreach ($results['inscrieri'] as $e): ?>
                            <tr>
                                <td><?= htmlspecialchars($e['titlu_curs'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($e['nume_participant']) ?></td>
                                <td><?= htmlspecialchars($e['email_participant']) ?></td>
                                <td><?= $e['data_inscriere'] ?></td>
                                <td><?= $e['status_plata'] ? 'Achitat' : 'Neachitat' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Nu s-au gasit inscrieri.</p>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
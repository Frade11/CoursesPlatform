<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

$minExp = isset($_GET['min_experienta']) ? 5 : null; 
$instructori = getInstructors($pdo, $minExp);
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Instructori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include '../includes/navbar.php'; ?>

    <div class="container mt-4">
        <h1>Instructori</h1>
        <a href="../add_instructor.php" class="btn btn-success mb-3">Adauga instructor</a>

        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row">
                    <div class="col-auto">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="min_experienta" value="1" id="minExp" <?= isset($_GET['min_experienta']) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="minExp">Doar cu experienta > 5 ani</label>
                        </div>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">Aplica</button>
                        <a href="instructors.php" class="btn btn-secondary">Reseteaza</a>
                    </div>
                </form>
            </div>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nume</th>
                    <th>Prenume</th>
                    <th>Email</th>
                    <th>Specializare</th>
                    <th>Experienta (ani)</th>
                    <th>Actiuni</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($instructori as $inst): ?>
                <tr>
                    <td><?= $inst['id'] ?></td>
                    <td><?= htmlspecialchars($inst['nume']) ?></td>
                    <td><?= htmlspecialchars($inst['prenume']) ?></td>
                    <td><?= htmlspecialchars($inst['email']) ?></td>
                    <td><?= htmlspecialchars($inst['specializare']) ?></td>
                    <td><?= $inst['experienta_ani'] ?></td>
                    <td>
                        <a href="../edit_instructor.php?id=<?= $inst['id'] ?>" class="btn btn-sm btn-warning">Editeaza</a>
                        <a href="../delete_instructor.php?id=<?= $inst['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Stergeti?')">Sterge</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
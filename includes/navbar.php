<?php
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$inPagesDir = strpos($scriptName, '/pages/') !== false;
$baseUrl = $inPagesDir ? dirname(dirname($scriptName)) : dirname($scriptName);
$baseUrl = rtrim($baseUrl, '/\\');
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="<?= htmlspecialchars($baseUrl . '/index.php') ?>">Platforma Cursuri</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars($baseUrl . '/pages/courses.php') ?>">Cursuri</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars($baseUrl . '/pages/instructors.php') ?>">Instructori</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars($baseUrl . '/pages/enrollments.php') ?>">Inscrieri</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars($baseUrl . '/pages/admin.php') ?>">Admin</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars($baseUrl . '/pages/search.php') ?>">Cautare globala</a></li>
            </ul>
            <form class="d-flex" action="<?= htmlspecialchars($baseUrl . '/pages/search.php') ?>" method="GET">
                <input class="form-control me-2" type="search" name="query" placeholder="Cauta curs, instructor, email..." required>
                <button class="btn btn-outline-light" type="submit">Cauta</button>
            </form>
        </div>
    </div>
</nav>

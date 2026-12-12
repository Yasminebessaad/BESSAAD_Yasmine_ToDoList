<?php
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ToDo List — Architecture MVC PHP</title>
    <base href="<?= htmlspecialchars($basePath) ?>">
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <header class="app-header">
        <div class="container">
            <h1><a href="index.php?action=index">ToDo_List</a></h1>
            <p class="subtitle">Gestionnaire de tâches PHP 8 / PDO / MVC</p>
        </div>
    </header>

    <main class="container">
        <?= $content ?>
    </main>

    <footer class="app-footer">
        <div class="container">
            <p>ISSAT Sousse — 2ème Année Cycle Ingénieur (Génie Logiciel) — AU 2026/2027</p>
        </div>
    </footer>

    <script src="public/js/app.js"></script>
</body>
</html>
<div id="ajax-alert" class="alert" style="display: none;"></div>

<?php if (!empty($flash)): ?>
    <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>">
        <?= htmlspecialchars($flash['message']) ?>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-error">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<!-- Formulaire d'ajout ou de modification -->
<section class="card form-section">
    <h2><?= $editingTask ? 'Modifier la tâche' : 'Nouvelle tâche' ?></h2>

    <form
        action="index.php?action=<?= $editingTask ? 'update' : 'add' ?>"
        method="POST"
        id="task-form"
        class="task-form"
        data-mode="<?= $editingTask ? 'edit' : 'add' ?>"
    >
        <input type="hidden" name="csrf_token" id="csrf-token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <?php if ($editingTask): ?>
            <input type="hidden" name="id" value="<?= (int) $editingTask['id'] ?>">
        <?php endif; ?>

        <div class="input-group">
            <input
                type="text"
                name="title"
                id="task-title"
                placeholder="Saisissez le titre de la tâche..."
                maxlength="255"
                value="<?= htmlspecialchars($editingTask['title'] ?? '') ?>"
                required
                autofocus
            >
            <button type="submit" id="submit-btn" class="btn btn-primary">
                <?= $editingTask ? 'Enregistrer' : 'Ajouter' ?>
            </button>
            <?php if ($editingTask): ?>
                <a href="index.php?action=index" class="btn btn-secondary">Annuler</a>
            <?php endif; ?>
        </div>
    </form>
</section>

<!-- Liste des tâches et filtres -->
<section class="card list-section">
    <div class="list-header">
        <h2>Mes tâches</h2>

        <nav class="filter-bar" aria-label="Filtrer les tâches">
            <a href="index.php?action=index&filter=all"
               data-filter="all"
               class="filter-btn <?= $filter === 'all' ? 'active' : '' ?>">
                Toutes (<span id="count-all"><?= $counts['all'] ?></span>)
            </a>
            <a href="index.php?action=index&filter=pending"
               data-filter="pending"
               class="filter-btn <?= $filter === 'pending' ? 'active' : '' ?>">
                En cours (<span id="count-pending"><?= $counts['pending'] ?></span>)
            </a>
            <a href="index.php?action=index&filter=done"
               data-filter="done"
               class="filter-btn <?= $filter === 'done' ? 'active' : '' ?>">
                Terminées (<span id="count-done"><?= $counts['done'] ?></span>)
            </a>
        </nav>
    </div>

    <p id="empty-state" class="empty-state" style="<?= empty($tasks) ? '' : 'display: none;' ?>">
        Aucune tâche à afficher dans cette catégorie.
    </p>

    <ul id="task-list" class="task-list" data-current-filter="<?= htmlspecialchars($filter) ?>">
        <?php foreach ($tasks as $task): ?>
            <li class="task-item <?= $task['done'] ? 'is-done' : '' ?>" data-id="<?= (int) $task['id'] ?>" data-done="<?= (int) $task['done'] ?>">
                <div class="task-info">
                    <span class="task-title"><?= htmlspecialchars($task['title']) ?></span>
                    <small class="task-date">Ajoutée le <?= htmlspecialchars($task['created_at']) ?></small>
                </div>

                <div class="task-actions">
                    <form action="index.php?action=toggle" method="POST" class="inline-form toggle-form">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                        <input type="hidden" name="id" value="<?= (int) $task['id'] ?>">
                        <button type="submit" class="btn btn-toggle">
                            <?= $task['done'] ? 'Rouvrir' : 'Terminer' ?>
                        </button>
                    </form>

                    <a href="index.php?action=edit&id=<?= (int) $task['id'] ?>" class="btn btn-edit">
                        Modifier
                    </a>

                    <form action="index.php?action=delete" method="POST" class="inline-form delete-form">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                        <input type="hidden" name="id" value="<?= (int) $task['id'] ?>">
                        <button type="submit" class="btn btn-delete">
                            Supprimer
                        </button>
                    </form>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
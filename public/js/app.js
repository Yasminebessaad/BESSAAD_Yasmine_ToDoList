document.addEventListener('DOMContentLoaded', () => {
    const taskForm = document.getElementById('task-form');
    const titleInput = document.getElementById('task-title');
    const submitBtn = document.getElementById('submit-btn');
    const taskList = document.getElementById('task-list');
    const emptyState = document.getElementById('empty-state');
    const ajaxAlert = document.getElementById('ajax-alert');
    const csrfToken = document.getElementById('csrf-token')?.value || '';

    // Échappement XSS côté client pour le rendu DOM dynamique
    const escapeHtml = (str) => {
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    };

    const showAlert = (message, type = 'success') => {
        if (!ajaxAlert) return;
        ajaxAlert.textContent = message;
        ajaxAlert.className = `alert alert-${type}`;
        ajaxAlert.style.display = 'block';
        setTimeout(() => {
            ajaxAlert.style.display = 'none';
        }, 3000);
    };

    // Mise à jour des compteurs et de l'affichage selon le filtre actif
    const refreshUIState = () => {
        if (!taskList) return;
        const currentFilter = taskList.dataset.currentFilter || 'all';
        const items = Array.from(taskList.querySelectorAll('.task-item'));

        let visibleCount = 0;
        items.forEach((item) => {
            const isDone = item.dataset.done === '1';
            const visible =
                currentFilter === 'all' ||
                (currentFilter === 'done' && isDone) ||
                (currentFilter === 'pending' && !isDone);

            item.style.display = visible ? 'flex' : 'none';
            if (visible) visibleCount++;
        });

        if (emptyState) {
            emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
        }
    };

    const updateCounters = (deltaAll, deltaPending, deltaDone) => {
        const updateSpan = (id, delta) => {
            const el = document.getElementById(id);
            if (el) el.textContent = Math.max(0, parseInt(el.textContent, 10) + delta);
        };
        updateSpan('count-all', deltaAll);
        updateSpan('count-pending', deltaPending);
        updateSpan('count-done', deltaDone);
    };

    // 1. Désactivation du bouton si le champ est vide
    const toggleSubmitState = () => {
        if (titleInput && submitBtn) {
            submitBtn.disabled = titleInput.value.trim() === '';
        }
    };

    if (titleInput && submitBtn) {
        toggleSubmitState();
        titleInput.addEventListener('input', toggleSubmitState);
    }

    // 2. Ajout d'une tâche en AJAX (uniquement en mode "add", le mode "edit" reste en POST classique)
    if (taskForm && taskForm.dataset.mode === 'add') {
        taskForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            const title = titleInput.value.trim();
            if (!title) return;

            submitBtn.disabled = true;

            try {
                const formData = new FormData(taskForm);
                const response = await fetch('index.php?action=add', {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: formData,
                });
                const data = await response.json();

                if (!data.success) {
                    showAlert(data.message || 'Erreur lors de l\'ajout.', 'error');
                    return;
                }

                const task = data.task;
                const li = document.createElement('li');
                li.className = 'task-item';
                li.dataset.id = task.id;
                li.dataset.done = '0';
                li.innerHTML = `
                    <div class="task-info">
                        <span class="task-title">${escapeHtml(task.title)}</span>
                        <small class="task-date">Ajoutée le ${escapeHtml(task.created_at)}</small>
                    </div>
                    <div class="task-actions">
                        <form action="index.php?action=toggle" method="POST" class="inline-form toggle-form">
                            <input type="hidden" name="csrf_token" value="${escapeHtml(csrfToken)}">
                            <input type="hidden" name="id" value="${Number(task.id)}">
                            <button type="submit" class="btn btn-toggle">Terminer</button>
                        </form>
                        <a href="index.php?action=edit&id=${Number(task.id)}" class="btn btn-edit">Modifier</a>
                        <form action="index.php?action=delete" method="POST" class="inline-form delete-form">
                            <input type="hidden" name="csrf_token" value="${escapeHtml(csrfToken)}">
                            <input type="hidden" name="id" value="${Number(task.id)}">
                            <button type="submit" class="btn btn-delete">Supprimer</button>
                        </form>
                    </div>
                `;

                taskList.prepend(li);
                titleInput.value = '';
                updateCounters(1, 1, 0);
                refreshUIState();
                showAlert(data.message, 'success');
            } catch (err) {
                showAlert('Erreur réseau lors de l\'ajout.', 'error');
            } finally {
                toggleSubmitState();
            }
        });
    }

    // 3. Délégation d'événements pour Toggle et Delete en AJAX
    if (taskList) {
        taskList.addEventListener('submit', async (event) => {
            const form = event.target;
            const item = form.closest('.task-item');
            if (!item) return;

            // Bascule Terminée / Rouvrir
            if (form.classList.contains('toggle-form')) {
                event.preventDefault();
                try {
                    const response = await fetch('index.php?action=toggle', {
                        method: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        body: new FormData(form),
                    });
                    const data = await response.json();

                    if (data.success) {
                        const isNowDone = Number(data.done) === 1;
                        item.dataset.done = isNowDone ? '1' : '0';
                        item.classList.toggle('is-done', isNowDone);
                        form.querySelector('button').textContent = isNowDone ? 'Rouvrir' : 'Terminer';

                        updateCounters(0, isNowDone ? -1 : 1, isNowDone ? 1 : -1);
                        refreshUIState();
                    }
                } catch (err) {
                    showAlert('Impossible de mettre à jour l\'état.', 'error');
                }
            }

            // Suppression avec confirmation
            if (form.classList.contains('delete-form')) {
                event.preventDefault();
                if (!window.confirm('Voulez-vous vraiment supprimer cette tâche ?')) {
                    return;
                }

                try {
                    const response = await fetch('index.php?action=delete', {
                        method: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        body: new FormData(form),
                    });
                    const data = await response.json();

                    if (data.success) {
                        const wasDone = item.dataset.done === '1';
                        item.remove();
                        updateCounters(-1, wasDone ? 0 : -1, wasDone ? -1 : 0);
                        refreshUIState();
                        showAlert(data.message, 'success');
                    }
                } catch (err) {
                    showAlert('Impossible de supprimer la tâche.', 'error');
                }
            }
        });
    }
});
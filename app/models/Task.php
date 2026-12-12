<?php

/**
 * Modèle Task : gère l'accès aux données de la table `tasks` via PDO.
 * Toutes les requêtes sont préparées pour éviter les injections SQL.
 */
class Task
{
    private PDO $pdo;

    /**
     * @param PDO $pdo Connexion PDO fournie par config/database.php
     */
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Retourne toutes les tâches, de la plus récente à la plus ancienne.
     *
     * @return array Liste de tâches (tableaux associatifs)
     */
    public function getAll(): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, title, done, created_at FROM tasks ORDER BY created_at DESC, id DESC'
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Retourne une tâche à partir de son identifiant.
     *
     * @param int $id Identifiant de la tâche
     * @return array|false La tâche, ou false si elle n'existe pas
     */
    public function getById(int $id): array|false
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, title, done, created_at FROM tasks WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Ajoute une nouvelle tâche (non terminée par défaut).
     *
     * @param string $title Titre déjà validé par le contrôleur
     * @return bool true si l'insertion a réussi
     */
    public function add(string $title): bool
    {
        $stmt = $this->pdo->prepare('INSERT INTO tasks (title) VALUES (:title)');
        return $stmt->execute(['title' => $title]);
    }

    /**
     * Modifie le titre d'une tâche existante.
     *
     * @param int    $id    Identifiant de la tâche
     * @param string $title Nouveau titre déjà validé
     * @return bool true si la mise à jour a réussi
     */
    public function update(int $id, string $title): bool
    {
        $stmt = $this->pdo->prepare('UPDATE tasks SET title = :title WHERE id = :id');
        return $stmt->execute([
            'id'    => $id,
            'title' => $title,
        ]);
    }

    /**
     * Inverse l'état d'une tâche (terminée <-> non terminée).
     *
     * @param int $id Identifiant de la tâche
     * @return bool true si la mise à jour a réussi
     */
    public function toggleDone(int $id): bool
    {
        $stmt = $this->pdo->prepare('UPDATE tasks SET done = NOT done WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Supprime définitivement une tâche.
     *
     * @param int $id Identifiant de la tâche
     * @return bool true si la suppression a réussi
     */
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM tasks WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
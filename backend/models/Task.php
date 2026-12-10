<?php

class Task
{
    private $pdo;

    // Receive database connection
    public function __construct($db)
    {
        $this->pdo = $db;
    }

    // Get all tasks
    public function getAll()
    {
        $sql = "SELECT
                    t.task_id,
                    t.project_id,
                    t.github_issue_number,
                    t.title,
                    t.issue_url,
                    t.created_by_github_user_id,
                    t.source_created_at,
                    t.status,
                    t.task_type,
                    t.source_platform,
                    p.full_name AS project_name,
                    g.github_login AS created_by
                FROM tasks t
                LEFT JOIN projects p
                    ON t.project_id = p.project_id
                LEFT JOIN github_users g
                    ON t.created_by_github_user_id = g.github_user_id
                ORDER BY t.task_id DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Get tasks by project ID
    public function getByProjectId($projectId)
    {
        $sql = "SELECT
                    t.task_id,
                    t.project_id,
                    t.github_issue_number,
                    t.title,
                    t.issue_url,
                    t.created_by_github_user_id,
                    t.source_created_at,
                    t.status,
                    t.task_type,
                    t.source_platform,
                    p.full_name AS project_name,
                    g.github_login AS created_by
                FROM tasks t
                LEFT JOIN projects p
                    ON t.project_id = p.project_id
                LEFT JOIN github_users g
                    ON t.created_by_github_user_id = g.github_user_id
                WHERE t.project_id = :project_id
                ORDER BY t.task_id DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(["project_id" => $projectId]);

        return $stmt->fetchAll();
    }

    // Get task by ID
    public function getById($id)
    {
        $sql = "SELECT
                    t.task_id,
                    t.project_id,
                    t.github_issue_number,
                    t.title,
                    t.issue_url,
                    t.created_by_github_user_id,
                    t.source_created_at,
                    t.status,
                    t.task_type,
                    t.source_platform,
                    p.full_name AS project_name,
                    g.github_login AS created_by
                FROM tasks t
                LEFT JOIN projects p
                    ON t.project_id = p.project_id
                LEFT JOIN github_users g
                    ON t.created_by_github_user_id = g.github_user_id
                WHERE t.task_id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(["id" => $id]);

        return $stmt->fetch();
    }
}

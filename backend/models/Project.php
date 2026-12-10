<?php

class Project
{
    private $pdo;

    // Receive database connection
    public function __construct($db)
    {
        $this->pdo = $db;
    }

    // Get all projects with their programming languages
    public function getAll()
    {
        $sql = "SELECT
                    p.project_id,
                    p.github_repo_id,
                    p.owner_login,
                    p.repo_name,
                    p.full_name,
                    p.description,
                    p.project_url,
                    p.default_branch,
                    p.stars_count,
                    p.forks_count,
                    p.license_name,
                    p.source_platform,
                    p.imported_at,
                    GROUP_CONCAT(
                        l.language_name
                        ORDER BY l.language_name
                        SEPARATOR ', '
                    ) AS languages
                FROM projects p
                LEFT JOIN project_languages pl
                    ON p.project_id = pl.project_id
                LEFT JOIN languages l
                    ON pl.language_id = l.language_id
                GROUP BY p.project_id
                ORDER BY p.imported_at DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Get one project by ID with its programming languages
    public function getById($id)
    {
        $sql = "SELECT
                    p.project_id,
                    p.github_repo_id,
                    p.owner_login,
                    p.repo_name,
                    p.full_name,
                    p.description,
                    p.project_url,
                    p.default_branch,
                    p.stars_count,
                    p.forks_count,
                    p.license_name,
                    p.source_platform,
                    p.imported_at,
                    GROUP_CONCAT(
                        l.language_name
                        ORDER BY l.language_name
                        SEPARATOR ', '
                    ) AS languages
                FROM projects p
                LEFT JOIN project_languages pl
                    ON p.project_id = pl.project_id
                LEFT JOIN languages l
                    ON pl.language_id = l.language_id
                WHERE p.project_id = :id
                GROUP BY p.project_id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(["id" => $id]);

        return $stmt->fetch();
    }
}

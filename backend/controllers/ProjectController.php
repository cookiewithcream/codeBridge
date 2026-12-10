<?php

require_once __DIR__ . "/../models/Project.php";

class ProjectController
{
    private $projectModel;

    public function __construct($db)
    {
        $this->projectModel = new Project($db);
    }

    // Get all projects
    public function getProjects()
    {
        return $this->projectModel->getAll();
    }

    // Get project by ID
    public function getProject($id)
    {
        return $this->projectModel->getById($id);
    }
}

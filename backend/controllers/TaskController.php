<?php

require_once __DIR__ . "/../models/Task.php";

class TaskController
{
    private $taskModel;

    public function __construct($db)
    {
        $this->taskModel = new Task($db);
    }

    // Get all tasks
    public function getTasks()
    {
        return $this->taskModel->getAll();
    }

    // Get tasks for a specific project
    public function getTasksByProject($projectId)
    {
        return $this->taskModel->getByProjectId($projectId);
    }

    // Get one task
    public function getTask($id)
    {
        return $this->taskModel->getById($id);
    }
}

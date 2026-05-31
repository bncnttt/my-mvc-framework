<?php
namespace App\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\TaskStatus;
use Core\Http\Request;
use Core\Http\Response;
use Core\View\Engine;

class TaskController
{
    public function __construct(private readonly Engine $view) {}

    public function index(Request $request): Response
    {
        $projects = Project::all();
        $tasks = Task::all();
        $projectNames = [];

        foreach ($projects as $project) {
            $projectNames[(int) $project['id']] = $project['name'];
        }

        return Response::html($this->view->render('tasks.index', compact('projects', 'tasks', 'projectNames')));
    }

    public function createProject(Request $request): Response
    {
        return Response::html($this->view->render('projects.create', ['errors' => []]));
    }

    public function storeProject(Request $request): Response
    {
        [$data, $errors] = $this->validateProject($request);

        if (!empty($errors)) {
            return Response::html($this->view->render('projects.create', compact('errors')));
        }

        (new Project(name: $data['name']))->save();

        return Response::redirect('/tasks');
    }

    public function destroyProject(Request $request, string $id): Response
    {
        Project::find((int) $id)?->delete();
        return Response::redirect('/tasks');
    }

    public function createTask(Request $request): Response
    {
        $projects = Project::all();

        return Response::html($this->view->render('tasks.create', [
            'projects' => $projects,
            'statuses' => TaskStatus::values(),
            'errors' => [],
            'old' => [],
        ]));
    }

    public function storeTask(Request $request): Response
    {
        [$data, $errors] = $this->validateTask($request);
        $projects = Project::all();

        if (!empty($errors)) {
            return Response::html($this->view->render('tasks.create', [
                'projects' => $projects,
                'statuses' => TaskStatus::values(),
                'errors' => $errors,
                'old' => $data,
            ]));
        }

        (new Task(
            project_id: (int) $data['project_id'],
            title: $data['title'],
            due_date: $data['due_date'],
            status: $data['status'],
        ))->save();

        return Response::redirect('/tasks');
    }

    public function editTask(Request $request, string $id): Response
    {
        $task = Task::find((int) $id);

        if ($task === null) {
            return Response::html('<h1>Task not found</h1>', 404);
        }

        return Response::html($this->view->render('tasks.edit', [
            'task' => $task,
            'projects' => Project::all(),
            'statuses' => TaskStatus::values(),
            'errors' => [],
            'old' => [],
        ]));
    }

    public function updateTask(Request $request, string $id): Response
    {
        $task = Task::find((int) $id);

        if ($task === null) {
            return Response::html('<h1>Task not found</h1>', 404);
        }

        [$data, $errors] = $this->validateTask($request);

        if (!empty($errors)) {
            return Response::html($this->view->render('tasks.edit', [
                'task' => $task,
                'projects' => Project::all(),
                'statuses' => TaskStatus::values(),
                'errors' => $errors,
                'old' => $data,
            ]));
        }

        $task->project_id = (int) $data['project_id'];
        $task->title = $data['title'];
        $task->due_date = $data['due_date'];
        $task->status = $data['status'];
        $task->save();

        return Response::redirect('/tasks');
    }

    public function destroyTask(Request $request, string $id): Response
    {
        Task::find((int) $id)?->delete();
        return Response::redirect('/tasks');
    }

    private function validateProject(Request $request): array
    {
        $name = trim((string) $request->input('name', ''));
        $errors = [];

        if ($name === '') {
            $errors['name'] = 'Project name is required.';
        } elseif (mb_strlen($name) > 100) {
            $errors['name'] = 'Project name must be 100 characters or fewer.';
        }

        return [['name' => $name], $errors];
    }

    private function validateTask(Request $request): array
    {
        $projectId = (int) $request->input('project_id', 0);
        $title = trim((string) $request->input('title', ''));
        $dueDate = trim((string) $request->input('due_date', ''));
        $status = trim((string) $request->input('status', TaskStatus::Pending->value));
        $errors = [];

        if (Project::find($projectId) === null) {
            $errors['project_id'] = 'Choose an existing project.';
        }

        if ($title === '') {
            $errors['title'] = 'Task title is required.';
        } elseif (mb_strlen($title) > 150) {
            $errors['title'] = 'Task title must be 150 characters or fewer.';
        }

        if ($dueDate === '') {
            $errors['due_date'] = 'Due date is required.';
        } elseif (!$this->validDate($dueDate)) {
            $errors['due_date'] = 'Use a valid due date.';
        }

        if (!in_array($status, TaskStatus::values(), true)) {
            $errors['status'] = 'Choose a valid status.';
        }

        return [
            [
                'project_id' => $projectId,
                'title' => $title,
                'due_date' => $dueDate,
                'status' => $status,
            ],
            $errors,
        ];
    }

    private function validDate(string $date): bool
    {
        $parsed = date_create_from_format('Y-m-d', $date);

        return $parsed !== false && $parsed->format('Y-m-d') === $date;
    }
}

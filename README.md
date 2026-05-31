# my-mvc-framework

A custom PHP 8.3+ MVC framework built from scratch for my Web Applications Development final project. The MVP application is a simple task manager for projects, tasks, due dates, and status tracking.

## Requirements

- PHP 8.3+
- Composer
- MySQL 8.0+

## Setup

1. Clone the repo and go into the folder.
2. Run `composer install`.
3. Create the database by running `database.sql`, or run this SQL manually:

```sql
CREATE DATABASE IF NOT EXISTS mvc_task_manager CHARACTER SET utf8mb4;

USE mvc_task_manager;

CREATE TABLE IF NOT EXISTS projects (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS tasks (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    project_id INT UNSIGNED NOT NULL,
    title      VARCHAR(150) NOT NULL,
    due_date   DATE NOT NULL,
    status     ENUM('pending', 'in_progress', 'completed') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_tasks_project
        FOREIGN KEY (project_id) REFERENCES projects(id)
        ON DELETE CASCADE
);
```

4. Open `config/database.php` and put in your MySQL credentials.
5. Start the server:

```bash
php -S localhost:8000 -t public
```

6. Visit `http://localhost:8000/tasks`.

## Routes

| Method | URI | Description |
|--------|-----|-------------|
| GET | `/` | Task manager dashboard |
| GET | `/tasks` | List projects and tasks |
| GET | `/projects/create` | Show the project form |
| POST | `/projects` | Validate and save a project |
| POST | `/projects/{id}/delete` | Delete a project and its tasks |
| GET | `/tasks/create` | Show the task form |
| POST | `/tasks` | Validate and save a task |
| GET | `/tasks/{id}/edit` | Show the edit form for a task |
| POST | `/tasks/{id}/update` | Update a task |
| POST | `/tasks/{id}/delete` | Delete a task |

## MVP - Task Manager

The task manager supports:

- Projects
- Tasks
- Due dates
- Status tracking with `pending`, `in_progress`, and `completed`

The pages are intentionally plain text-style pages with simple forms and tables. There is no custom UI styling.

## Framework Notes

The entry point is `public/index.php`. Every request goes through this front controller, which loads Composer, configures the DI container, registers routes, and runs the application.

Classes are loaded using Composer PSR-4. `Core\` maps to the `core/` folder for framework code, and `App\` maps to the `app/` folder for the MVP application.

The Router matches the incoming URL against registered routes. Route parameters such as `/tasks/{id}/edit` are extracted and passed into the controller action.

The DI Container uses Reflection to read constructor type hints and inject dependencies. The database layer depends on the `DatabaseDriver` interface, so the concrete driver can be swapped in the container without changing controller or model code.

Models talk to the database through `QueryBuilder`. Controllers handle HTTP flow, validation, redirects, and view selection.

Views are plain PHP templates rendered by `Core\View\Engine`.

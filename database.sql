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

SELECT * FROM projects;
SELECT * FROM tasks;

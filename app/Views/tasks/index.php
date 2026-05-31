<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager</title>
</head>
<body>
    <h1>Task Manager</h1>

    <p>
        <a href="/projects/create">New Project</a>
        |
        <a href="/tasks/create">New Task</a>
    </p>

    <h2>Projects</h2>

    <?php if (empty($projects)): ?>
        <p>No projects yet.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($projects as $project): ?>
                <li>
                    <?= htmlspecialchars($project['name']) ?>
                    <form method="POST" action="/projects/<?= (int) $project['id'] ?>/delete" style="display:inline">
                        <button type="submit">Delete</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <h2>Tasks</h2>

    <?php if (empty($tasks)): ?>
        <p>No tasks yet.</p>
    <?php else: ?>
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>Project</th>
                    <th>Task</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks as $task): ?>
                    <tr>
                        <td><?= htmlspecialchars($projectNames[(int) $task['project_id']] ?? 'Unknown') ?></td>
                        <td><?= htmlspecialchars($task['title']) ?></td>
                        <td><?= htmlspecialchars($task['due_date']) ?></td>
                        <td><?= htmlspecialchars(str_replace('_', ' ', $task['status'])) ?></td>
                        <td>
                            <a href="/tasks/<?= (int) $task['id'] ?>/edit">Edit</a>
                            <form method="POST" action="/tasks/<?= (int) $task['id'] ?>/delete" style="display:inline">
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>

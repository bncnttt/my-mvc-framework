<?php
/** @var array<int, array{id: int|string, name: string}> $projects */
/** @var array<int, string> $statuses */
/** @var array<string, string> $errors */
/** @var array<string, mixed> $old */

$projects ??= [];
$statuses ??= [];
$errors ??= [];
$old ??= [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Task</title>
</head>
<body>
    <h1>New Task</h1>

    <p><a href="/tasks">Back to task manager</a></p>

    <?php if (empty($projects)): ?>
        <p>Create a project first before adding tasks.</p>
        <p><a href="/projects/create">New Project</a></p>
    <?php else: ?>
        <form method="POST" action="/tasks">
            <p>
                <label for="project_id">Project</label><br>
                <select id="project_id" name="project_id">
                    <?php foreach ($projects as $project): ?>
                        <?php $selected = (string) ($old['project_id'] ?? '') === (string) $project['id']; ?>
                        <option value="<?= (int) $project['id'] ?>" <?= $selected ? 'selected' : '' ?>>
                            <?= htmlspecialchars($project['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (!empty($errors['project_id'])): ?>
                    <br><strong><?= htmlspecialchars($errors['project_id']) ?></strong>
                <?php endif; ?>
            </p>

            <p>
                <label for="title">Task</label><br>
                <input id="title" type="text" name="title" value="<?= htmlspecialchars((string) ($old['title'] ?? '')) ?>">
                <?php if (!empty($errors['title'])): ?>
                    <br><strong><?= htmlspecialchars($errors['title']) ?></strong>
                <?php endif; ?>
            </p>

            <p>
                <label for="due_date">Due Date</label><br>
                <input id="due_date" type="date" name="due_date" value="<?= htmlspecialchars((string) ($old['due_date'] ?? '')) ?>">
                <?php if (!empty($errors['due_date'])): ?>
                    <br><strong><?= htmlspecialchars($errors['due_date']) ?></strong>
                <?php endif; ?>
            </p>

            <p>
                <label for="status">Status</label><br>
                <select id="status" name="status">
                    <?php foreach ($statuses as $status): ?>
                        <?php $selected = ($old['status'] ?? 'pending') === $status; ?>
                        <option value="<?= htmlspecialchars($status) ?>" <?= $selected ? 'selected' : '' ?>>
                            <?= htmlspecialchars(str_replace('_', ' ', $status)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (!empty($errors['status'])): ?>
                    <br><strong><?= htmlspecialchars($errors['status']) ?></strong>
                <?php endif; ?>
            </p>

            <button type="submit">Save Task</button>
        </form>
    <?php endif; ?>
</body>
</html>

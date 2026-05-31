<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Project</title>
</head>
<body>
    <h1>New Project</h1>

    <p><a href="/tasks">Back to task manager</a></p>

    <form method="POST" action="/projects">
        <p>
            <label for="name">Project Name</label><br>
            <input id="name" type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
            <?php if (!empty($errors['name'])): ?>
                <br><strong><?= htmlspecialchars($errors['name']) ?></strong>
            <?php endif; ?>
        </p>

        <button type="submit">Save Project</button>
    </form>
</body>
</html>

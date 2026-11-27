<?php
require_once 'config.php';

// Обработка форм
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Добавление задачи
    if (isset($_POST['add_task'])) {
        $title = trim($_POST['title']);
        if (!empty($title)) {
            $stmt = $pdo->prepare("INSERT INTO tasks (title) VALUES (?)");
            $stmt->execute([$title]);
        }
    }
    
    // Удаление задачи
    if (isset($_POST['delete_task'])) {
        $id = (int)$_POST['delete_task'];
        $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
        $stmt->execute([$id]);
    }

    // Смена статуса
    if (isset($_POST['toggle_task'])) {
        $id = (int)$_POST['toggle_task'];
        $stmt = $pdo->prepare("UPDATE tasks SET is_completed = NOT is_completed WHERE id = ?");
        $stmt->execute([$id]);
    }

    // Редирект, чтобы при обновлении страницы форма не сабмитилась снова
    header("Location: index.php");
    exit;
}

// Получаем все задачи
$tasks = $pdo->query("SELECT * FROM tasks ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My To-Do List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Мои задачи</h1>
        
        <form method="POST" class="add-form">
            <input type="text" name="title" placeholder="Что нужно сделать?" required>
            <button type="submit" name="add_task">Добавить</button>
        </form>

        <ul class="task-list">
            <?php if (empty($tasks)): ?>
                <li class="empty">Пока нет задач. Самое время добавить первую!</li>
            <?php else: ?>
                <?php foreach ($tasks as $task): ?>
                    <li class="task-item <?= $task['is_completed'] ? 'completed' : '' ?>">
                        <div class="task-content">
                            <form method="POST" style="display:inline;">
                                <button type="submit" name="toggle_task" value="<?= $task['id'] ?>" class="btn-check">
                                    <?= $task['is_completed'] ? '↩️' : '✅' ?>
                                </button>
                            </form>
                            <span class="task-title"><?= htmlspecialchars($task['title']) ?></span>
                        </div>
                        <form method="POST" style="display:inline;">
                            <button type="submit" name="delete_task" value="<?= $task['id'] ?>" class="btn-delete">🗑️</button>
                        </form>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>
</body>
</html>
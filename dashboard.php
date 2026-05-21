<script>
history.pushState(null, null, location.href);
window.onpopstate = function () {
    history.go(1);
};
</script>

<?php
include 'auth.php';
include 'db.php';

$user_id = $_SESSION['user_id'];

$stmt = $db->prepare("SELECT * FROM tasks WHERE user_id = ?");
$stmt->execute([$user_id]);
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo Dashboard</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            padding: 2rem 1rem;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .dashboard-container {
            background-color: #ffffff;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 650px;
            margin-top: 2rem;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #f1f5f9;
            padding-bottom: 1rem;
            margin-bottom: 1.5rem;
        }

        h2 {
            color: #1e293b;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .logout-btn {
            color: #64748b;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            transition: all 0.2s ease;
        }

        .logout-btn:hover {
            background-color: #f8fafc;
            color: #dc2626;
            border-color: #fee2e2;
        }

        .task-form {
            display: flex;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .task-input {
            flex: 1;
            padding: 0.75rem 1rem;
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
            border-radius: 6px;
            font-size: 0.95rem;
            color: #334155;
            outline: none;
            transition: all 0.2s ease;
        }

        .task-input:focus {
            background-color: #ffffff;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
        }

        .add-btn {
            padding: 0.75rem 1.5rem;
            background-color: #4f46e5;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .add-btn:hover {
            background-color: #4338ca;
        }

        .task-list {
            list-style: none;
        }

        .task-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            margin-bottom: 0.75rem;
        }

        .task-text {
            color: #334155;
            font-size: 0.95rem;
            word-break: break-word;
            max-width: 75%;
        }

        .action-links {
            display: flex;
            gap: 0.5rem;
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }

        .action-btn:hover {
            background-color: #f1f5f9;
            border-color: #cbd5e1;
        }
    </style>
</head>
<body>

<div class="dashboard-container">
    <div class="header-section">
        <h2>Todo Dashboard</h2>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <form class="task-form" action="add_task.php" method="POST">
        <input type="text" class="task-input" name="task" placeholder="New task..." required>
        <button class="add-btn">Add</button>
    </form>

    <ul class="task-list">
        <?php foreach ($tasks as $task): ?>
            <li class="task-item">
                <span class="task-text"><?= htmlspecialchars($task['task']) ?></span>
                <div class="action-links">
                    <a href="edit_task.php?id=<?= $task['id'] ?>" class="action-btn">✏️</a>
                    <a href="delete_task.php?id=<?= $task['id'] ?>" class="action-btn">❌</a>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
</div>

</body>
</html>
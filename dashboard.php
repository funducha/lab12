<?php
require_once 'header.php';

// 1. ПРОВЕРКА АВТОРИЗАЦИИ
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$currentUser = $_SESSION['user'];
$tasks = [];
$message = '';

// Загрузка существующих задач из файла
if (file_exists('tasks.json')) {
    $jsonContent = file_get_contents('tasks.json');
    $tasks = json_decode($jsonContent, true) ?? [];
}

// 2. ОБРАБОТКА ДОБАВЛЕНИЯ НОВОЙ ЗАДАЧИ (CREATE)
if (isset($_POST['new_task']) && !empty(trim($_POST['new_task']))) {
    $newTaskText = trim($_POST['new_task']);
    
    $newTask = [
        "id" => time(), // Уникальный ID на основе времени
        "user" => $currentUser,
        "text" => $newTaskText
    ];
    
    $tasks[] = $newTask;
    file_put_contents('tasks.json', json_encode($tasks, JSON_PRETTY_PRINT));
    $message = "Задача успешно добавлена!";
    // Перенаправление, чтобы избежать повторной отправки формы при обновлении страницы
    header("Location: dashboard.php");
    exit;
}

?>

    <p>Добро пожаловать, <strong><?php echo htmlspecialchars($currentUser); ?></strong>! <a href="logout.php">Выйти</a></p>

    <?php if ($message): ?>
        <p class="success"><?php echo $message; ?></p>
    <?php endif; ?>

    <h2>Добавить новую задачу</h2>
    <form method="post">
        <input type="text" name="new_task" placeholder="Введите задачу..." required>
        <button type="submit">Добавить</button>
    </form>

    <h2>Мои задачи</h2>
    <?php
    // 3. ОТОБРАЖЕНИЕ ЗАДАЧ ТЕКУЩЕГО ПОЛЬЗОВАТЕЛЯ (READ)
    $userTasks = array_filter($tasks, function($task) use ($currentUser) {
        return isset($task['user']) && $task['user'] === $currentUser;
    });

    if (empty($userTasks)): ?>
        <p>У вас пока нет задач.</p>
    <?php else: ?>
        <?php foreach ($userTasks as $task): ?>
            <div class="task-item">
                <?php echo htmlspecialchars($task['text']); ?>
                <a href="dashboard.php?delete=<?php echo $task['id']; ?>" 
                   onclick="return confirm('Удалить задачу?')">[Удалить]</a>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

<?php
// 4. ОБРАБОТКА УДАЛЕНИЯ ЗАДАЧИ (DELETE)
if (isset($_GET['delete'])) {
    $idToDelete = $_GET['delete'];
    $taskFound = false;
    
    foreach ($tasks as $key => $task) {
        // Проверяем, что ID совпадает и задача принадлежит текущему пользователю
        if ($task['id'] == $idToDelete && $task['user'] === $currentUser) {
            unset($tasks[$key]);
            $taskFound = true;
            break;
        }
    }
    
    if ($taskFound) {
        // Переиндексируем массив и сохраняем
        file_put_contents('tasks.json', json_encode(array_values($tasks), JSON_PRETTY_PRINT));
    }
    // Перенаправление обратно на dashboard, чтобы убрать параметр delete из URL
    header("Location: dashboard.php");
    exit;
}

require_once 'footer.php'; 
?>
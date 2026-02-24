<?php
require_once 'header.php';

$error = '';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name'] ?? '');
    if ($name !== "") {
        $_SESSION['user'] = $name;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Имя не может быть пустым.";
    }
}

// Если пользователь уже залогинен, отправляем его на dashboard
if (isset($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit;
}
?>

    <?php if ($error): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="post">
        <label for="name">Введите ваше имя для входа:</label><br>
        <input type="text" id="name" name="name" required>
        <button type="submit">Войти</button>
    </form>

<?php require_once 'footer.php'; ?>
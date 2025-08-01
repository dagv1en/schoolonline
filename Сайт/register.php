<?php
session_start();
require 'config.php';

$error = null;
$success = false;


if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Ошибка безопасности!");
    }

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $full_name = trim($_POST['full_name']);


    if (empty($email) || empty($password) || empty($full_name)) {
        $error = "Все поля обязательны для заполнения!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Некорректный формат email!";
    } elseif (strlen($password) < 8) {
        $error = "Пароль должен содержать минимум 8 символов!";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() > 0) {
                $error = "Этот email уже зарегистрирован!";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                

                $stmt = $pdo->prepare("INSERT INTO users (email, password, full_name) VALUES (?, ?, ?)");
                $stmt->execute([$email, $hashed_password, $full_name]);
                $success = true;
            }
        } catch (PDOException $e) {
            $error = "Ошибка базы данных: " . $e->getMessage();
        }
    }
}

include 'header.php';
?>

<main class="auth-container">
    <div class="container">
        <div class="auth-form">
            <h2>📝 Регистрация</h2>

            <?php if ($error): ?>
                <div class="alert error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert success">
                    ✅ Регистрация успешна! <a href="login.php">Войти в аккаунт</a>
                </div>
            <?php else: ?>
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

                    <div class="form-group">
                        <label>ФИО:</label>
                        <input type="text" name="full_name" 
                               value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>" 
                               required>
                    </div>

                    <div class="form-group">
                        <label>Email:</label>
                        <input type="email" name="email" 
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" 
                               required>
                    </div>

                    <div class="form-group">
                        <label>Пароль:</label>
                        <input type="password" name="password" minlength="8" required>
                    </div>

                    <button type="submit" class="cta-button">Зарегистрироваться</button>
                </form>

                <div class="auth-links">
                    Уже есть аккаунт? <a href="login.php">Войти</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>
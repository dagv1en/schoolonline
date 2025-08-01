<?php
session_start();
require 'config.php';

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$pageTitle = "Профиль";
$user = null;

try {
    // Получаем данные текущего пользователя
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
} catch (PDOException $e) {
    die("Ошибка: " . $e->getMessage());
}

include 'header.php';
?>

<main class="profile-page">
    <div class="container">
        <?php if($user): ?>
            <div class="profile-card">
                <h2>👤 <?= htmlspecialchars($user['full_name']) ?></h2>
                
                <div class="profile-info">
                    <div class="info-item">
                        <span class="label">Email:</span>
                        <span class="value"><?= htmlspecialchars($user['email']) ?></span>
                    </div>
                    
                    <!-- Если нужно поле phone - добавьте его в таблицу users -->
                    <?php if(isset($user['phone'])): ?>
                        <div class="info-item">
                            <span class="label">Телефон:</span>
                            <span class="value"><?= htmlspecialchars($user['phone']) ?></span>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="courses-list">
                    <h3>Мои курсы</h3>
                    <div class="course-item">
                        <span>Математика</span>
                        <a href="themes.php" class="cta-button small">Перейти</a>
                    </div>
                    <div class="course-item">
                        <span>Русский язык</span>
                        <a href="themes.php" class="cta-button small">Перейти</a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="alert error">Пользователь не найден</div>
        <?php endif; ?>
    </div>
</main>

<?php include 'footer.php'; ?>
<!-- <!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="./main.js" defer="defer"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter&display=swap"
      rel="stylesheet"
    />
    <title>SKHOOL|Профиль</title>
    <style>
      * {
        margin: 0;
        padding: 0;
        font-family: "Inter", sans-serif;
        scroll-behavior: smooth;
      }
    </style>
  </head>
  <body>
    <header class="bg-[#6DD3E0]">
      <div class="container mx-auto">
        <div class="flex flex-wrap justify-between items-center py-[54px]">
          <h1 class="text-[32px]">YOU SKHOOL</h1>
          <h2 class="text-[24px]">Личный кабинет</h2>
          <a
            href="./index.html"
            class="rounded-[45px] text-[24px] bg-[#FEB6BD] p-[15px] text-wrap"
            >На главную</a
          >
        </div>
      </div>
    </header>
    <main class="mt-[36px]">
      <div class="container mx-auto">
        <div class="flex justify-start flex-col items-start">
          <div
            class="rounded-[45px] text-[24px] bg-[#FEB6BD] p-[15px] text-wrap text-white"
          >
            <p class="text-[32px]">Иванов Иван</p>
            <p class="text-[24px]">ivanovivan@gmail.com</p>
          </div>
        </div>
        <div class="grid grid-cols-2 grid-rows-2 mt-[62px]">
          <h2 class="text-[32px] col-start-1 col-end-2 row-start-1 row-end-2">
            Учетные данные
          </h2>
          <h2 class="text-[32px] col-start-1 col-end-2 row-start-2 row-end-3">
            Программа обучения
          </h2>
          <div
            class="col-start-2 col-end-3 row-start-1 row-end-3 bg-[#6DD3E0] rounded-[35px] p-[35px]"
          >
            <div class="border-b border-black flex items-end">
              <p class="text-[16px] mr-[137px]">Имя</p>
              <p class="text-[24px]">Иван</p>
            </div>
            <div class="border-b border-black flex items-end">
              <p class="text-[16px] mr-[98px]">Фамилия</p>
              <p class="text-[24px]">Иванов</p>
            </div>
            <div class="border-b border-black flex items-end">
              <p class="text-[16px] mr-[50px]">Возраст, класс</p>
              <p class="text-[24px]">7 лет, 1 класс</p>
            </div>
            <div class="border-b border-black flex items-end">
              <p class="text-[16px] mr-[35px]">Номер телефона</p>
              <p class="text-[24px]">89371231212</p>
            </div>
            <div
              class="border-b border-black flex items-end justify-between mt-[61px]"
            >
              <p class="text-[24px]">Математика</p>
              <a
                href="./themes.html"
                class="rounded-[45px] text-[16px] bg-[#FEB6BD] p-[5px] text-wrap text-white my-[14px]"
                >перейти</a
              >
            </div>
            <div class="border-b border-black flex items-end justify-between">
              <p class="text-[24px]">Русский язык</p>
              <a
                href="./themes.html"
                class="rounded-[45px] text-[16px] bg-[#FEB6BD] p-[5px] text-wrap text-white my-[14px]"
                >перейти</a
              >
            </div>
            <div class="border-b border-black flex items-end justify-between">
              <p class="text-[24px]">Окружающий мир</p>
              <a
                href="./themes.html"
                class="rounded-[45px] text-[16px] bg-[#FEB6BD] p-[5px] text-wrap text-white my-[14px]"
                >перейти</a
              >
            </div>
            <div class="border-b border-black flex items-end justify-between">
              <p class="text-[24px]">Изобразительное искусство</p>
              <a
                href="./themes.html"
                class="rounded-[45px] text-[16px] bg-[#FEB6BD] p-[5px] text-wrap text-white my-[14px]"
                >перейти</a
              >
            </div>
          </div>
        </div>
      </div>
    </main>
  </body>
</html> -->

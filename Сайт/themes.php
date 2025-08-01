<?php
session_start();
require 'config.php';

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$pageTitle = "Темы";
include 'header.php';
?>

<main class="themes-page">
    <div class="container">
        <h1 class="page-title">Математика</h1>
        
        <div class="themes-list">
            <ul class="topics">
                <!-- Темы -->
                <li class="topic-item">
                    <span>Много. Один. Письмо цифры 1</span>
                    <a href="course.php" class="cta-button small">Перейти</a>
                </li>
                
                <li class="topic-item">
                    <span>Числа 1, 2. Письмо цифры 2</span>
                    <a href="course.php" class="cta-button small">Перейти</a>
                </li>

                <!-- Остальные темы по аналогии -->

                <li class="topic-item">
                    <span>Число 3. Письмо цифры 3</span>
                    <a href="course.php" class="cta-button small">Перейти</a>
                </li>
                
                <li class="topic-item">
                    <span>Числа 1, 2. Письмо цифры 2</span>
                    <a href="course.php" class="cta-button small">Перейти</a>
                </li>
                <li class="topic-item">
                    <span>Знаки +, –, =. „Прибавить“, „вычесть“, „получится“</span>
                    <a href="course.php" class="cta-button small">Перейти</a>
                </li>
                
                <li class="topic-item">
                    <span>Сложение и вычитание в пределах 10</span>
                    <a href="course.php" class="cta-button small">Перейти</a>
                </li>
                <li class="topic-item">
                    <span>Число 4. Письмо цифры 4</span>
                    <a href="course.php" class="cta-button small">Перейти</a>
                </li>
                
                <li class="topic-item">
                    <span>Длиннее. Короче</span>
                    <a href="course.php" class="cta-button small">Перейти</a>
                </li>
                <li class="topic-item">
                    <span>Знаки „больше“, „меньше“, „равно“</span>
                    <a href="course.php" class="cta-button small">Перейти</a>
                </li>
                
                <li class="topic-item">
                    <span>Равенство. Неравенство</span>
                    <a href="course.php" class="cta-button small">Перейти</a>
                </li>

                <li class="topic-item">
                    <span>Многоугольник</span>
                    <a href="course.php" class="cta-button small">Перейти</a>
                </li>
            </ul>

            <img src="images/themes-bg.png" class="themes-bg" alt="Фон">
        </div>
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
    <title>SKHOOL|Темы</title>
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
        <div class="flex justify-between items-center py-[54px]">
          <h1 class="text-[32px]">YOU SKHOOL</h1>
          <h2 class="text-[24px]">Математика</h2>
          <a
            href="./profile.html"
            class="rounded-[45px] text-[24px] bg-[#FEB6BD] p-[15px] text-wrap"
            >Назад</a
          >
        </div>
      </div>
    </header>
    <main class="my-[33px]">
      <div class="flex flex-col items-center">
        <h2 class="text-[32px]">Темы</h2>
              <img src="images/themes-bg.png" class="max-[1000px]:collapse absolute z-0 right-[20%]" alt="">

        <ul
          class="z-50 max-[700px]:text-[20px] w-full list-disc px-20 text-[24px] min-h-[70dvh]"
          
        >
          <li>
            <div class="flex justify-between mt-[10px]">
              <p>Много. Один. Письмо цифры 1</p>
              <a
                href="./course.html"
                class="rounded-[45px] text-white bg-[#FEB6BD] p-[5px] text-[24px]"
                >Перейти</a
              >
            </div>
            
          </li>
          <li>
            <div class="flex justify-between mt-[10px]">
              <p>Числа 1, 2. Письмо цифры 2</p>
              <a
                href="./course.html"
                class="rounded-[45px] text-white bg-[#FEB6BD] p-[5px] text-[24px]"
                >Перейти</a
              >
            </div>
          </li>
          <li>
            <div class="flex justify-between mt-[10px]">
              <p>Число 3. Письмо цифры 3</p>
              <a
                href="./course.html"
                class="rounded-[45px] text-white bg-[#FEB6BD] p-[5px] text-[24px]"
                >Перейти</a
              >
            </div>
          </li>
          <li>
            <div class="flex justify-between mt-[10px]">
              <p>Знаки +, –, =. „Прибавить“, „вычесть“, „получится“</p>
              <a
                href="./course.html"
                class="rounded-[45px] text-white bg-[#FEB6BD] p-[5px] text-[24px]"
                >Перейти</a
              >
            </div>
          </li>
          <li>
            <div class="flex justify-between mt-[10px]">
              <p>Сложение и вычитание в пределах 10</p>
              <a
                href="./course.html"
                class="rounded-[45px] text-white bg-[#FEB6BD] p-[5px] text-[24px]"
                >Перейти</a
              >
            </div>
          </li>
          <li>
            <div class="flex justify-between mt-[10px]">
              <p>Число 4. Письмо цифры 4</p>
              <a
                href="./course.html"
                class="rounded-[45px] text-white bg-[#FEB6BD] p-[5px] text-[24px]"
                >Перейти</a
              >
            </div>
          </li>
          <li>
            <div class="flex justify-between mt-[10px]">
              <p>Длиннее. Короче</p>
              <a
                href="./course.html"
                class="rounded-[45px] text-white bg-[#FEB6BD] p-[5px] text-[24px]"
                >Перейти</a
              >
            </div>
          </li>
          <li>
            <div class="flex justify-between mt-[10px]">
              <p>Знаки „больше“, „меньше“, „равно“</p>
              <a
                href="./course.html"
                class="rounded-[45px] text-white bg-[#FEB6BD] p-[5px] text-[24px]"
                >Перейти</a
              >
            </div>
          </li>
          <li>
            <div class="flex justify-between mt-[10px]">
              <p>Равенство. Неравенство</p>
              <a
                href="./course.html"
                class="rounded-[45px] text-white bg-[#FEB6BD] p-[5px] text-[24px]"
                >Перейти</a
              >
            </div>
          </li>
          <li>
            <div class="flex justify-between mt-[10px]">
              <p>Многоугольник</p>
              <a href="./course.html" class="rounded-[45px] text-white bg-[]"
                >Перейти</a
              >
            </div>
          </li>
        </ul>
      </div>
    </main>
  </body>
</html> -->

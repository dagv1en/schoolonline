<?php
session_start();
require 'config.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}


$course_id = $_GET['id'] ?? 1; 

try {
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
    $stmt->execute([$course_id]);
    $course = $stmt->fetch();
} catch (PDOException $e) {
    die("Ошибка: " . $e->getMessage());
}

$pageTitle = $course['title'] ?? "Курс";
include 'header.php';
?>

<main class="courses-page">
    <div class="container">
        <div class="course-header">
            <h1 class="course-title"><?= htmlspecialchars($course['title']) ?></h1>
            <img src="<?= htmlspecialchars($course['image']) ?>" class="course-image" alt="Обложка курса">
        </div>

        <div class="course-content">
          
            <section class="theory-section">
                <h3>Теория</h3>
                <div class="theory-text">
                    <?= nl2br(htmlspecialchars($course['description'])) ?>
                </div>
            </section>

          
            <aside class="tasks-section">
                <h3>Задания</h3>
                <div class="task-item">
                    <p>Задача 1: Сложение чисел</p>
                    <button class="cta-button small">Решить</button>
                </div>
              
            </aside>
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
    <script src="./course.js" defer="defer"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter&display=swap"
      rel="stylesheet"
    />
    <title>SKHOOL|Курс</title>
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
<div class="modal w-full"></div>

    <header class="bg-[#6DD3E0]">
      <div class="container mx-auto">
        <div class="flex justify-between items-center py-[54px]">
          <h1 class="text-[32px] text-center sm:text-left">YOU SKHOOL</h1>
          <h2 class="text-[24px] ">Математика</h2>
          <a
            href="./profile.html"
            class="rounded-[45px] text-[24px] bg-[#FEB6BD] p-[15px] text-wrap"
            >Назад</a
          >
        </div>
      </div>
    </header>
    <main>
      <div class="container mx-auto">
        <div class="flex flex-col items-center">
          <h2 class="text-[32px] my-[32px]">
            "Сложение и вычитание в пределах 10"
          </h2>
          <p class="text-[24px] mb-[52px]">
            Сегодня на уроке математики работаем над темой “сложение и вычитание
            в пределах 10”. На уроке мы покажем, как умеем работать, считать,
            решать задачи, помогать друг другу. Итак, успех зависит от внимания.
          </p>
          <div class="flex justify-between items-center w-full">
            <div class="text-[24px] flex flex-col gap-[20px]">
              <p>У нас есть ряд чисел: 1,2,3,5,4,6,8,7,9,10</p>
              <ul class="list-disc flex flex-col gap-3">
                <li>
                  <p>
                    Какие числа надо переставить, чтобы они шли в порядке
                    возрастания? (4,5,7,8)
                  </p>
                </li>

                <li>
                  <p>Почитайте числа в порядке убывания</p>
                </li>

                <li>
                  <p>Назовите следующее число, числа 5,8,9.</p>
                </li>
              </ul>
            </div>
            <button
              class="rounded-[45px] text-[24px] bg-[#FEB6BD] p-[15px] text-wrap text-white"
              id="getAnswer"
            >
              Ответ
            </button>
          </div>

          <div class="flex justify-between items-center w-full">
            <div class="flex flex-col gap-[65px] text-[24px]">
              <p>
                Маша вымыла 7 чашек, а Настя 3 чашки. Сколько всего чашек вымыли
                девочки?
              </p>
              <p>
                Женя отгадал 10 ребусов, а Ирина на 3 ребуса меньше. Сколько
                ребусов отгадала Ирина?
              </p>
              <p>
                У Коли 6 книг, а у Лены на 2 книги больше. Сколько книг у Лены?
              </p>
            </div>

            <img src="./images/course-bg.png" alt="" />
          </div>
          <button
            class="rounded-[45px] text-[24px] bg-[#FEB6BD] p-[5px] text-wrap text-white self-end mt-[48px]"
          >
            следующая тема
          </button>
        </div>
      </div>
    </main>
    <div
      class="fixed top-0 left-0 h-full w-full bg-black/80 flex justify-center items-center hidden"
      id="modalCourseBackground"
    >
      <div class="bg-white w-[658px]">
        <div
          class="w-[500px] mx-auto relative min-h-[185px] flex justify-center items-center"
        >
          <p class="text-center text-[24px]">Ответ: 4, 5, 7, 8</p>
          <img
            src="./images/course-modal.png"
            alt=""
            class="absolute right-0"
          />
        </div>
      </div>
    </div>
  </body>
</html> -->

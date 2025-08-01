<?php
require 'config.php';

$error = null;
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);


    if (empty($name) || empty($phone) || empty($email)) {
        $error = "Все поля обязательны для заполнения!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Некорректный формат email!";
    } elseif (!preg_match('/^\+?[0-9\s\-\(\)]{7,}$/', $phone)) {
        $error = "Некорректный формат телефона!";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO applications (name, phone, email) VALUES (?, ?, ?)");
            $stmt->execute([$name, $phone, $email]);
            $success = true;
        } catch (PDOException $e) {
            $error = "Ошибка при сохранении данных: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SKHOOL | Главная</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <header class="header">
        <div class="container">
            <nav class="nav">
                <h1 class="logo">YOU SKHOOL</h1>
                <div class="nav-links">
                    <a href="#main" class="nav-link">Главная</a>
                    <a href="#about" class="nav-link">О школе</a>
                    <a href="#teachers" class="nav-link">Учителя</a>
                    <a href="#costs" class="nav-link">Стоимость</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="profile.php" class="nav-link">Профиль</a>
                    <a href="logout.php" class="cta-button">Выйти</a>
                <?php else: ?>
                    <a href="login.php" class="cta-button">Войти</a>
                    <a href="register.php" class="cta-button secondary">Регистрация</a>
                <?php endif; ?>
                </div>
                <button class="cta-button" id="addToSchoolButton">Поступить</button>
            </nav>
        </div>
    </header>

    <main>
        <section class="hero" id="main">
            <div class="container">
                <img src="images/banner.png" alt="Обучение" class="hero-image">
            </div>
        </section>

        
        <section class="stats-section">
            <div class="container">
                <div class="stats-grid">
                    <div class="stats-card">
                        <h2>10000+</h2>
                        <p>учеников</p>
                    </div>
                    <div class="stats-card">
                        <h2>80+</h2>
                        <p>стран</p>
                    </div>
                    <div class="stats-card">
                        <h2>550+</h2>
                        <p>учителей</p>
                    </div>
                </div>
            </div>
        </section>

       
        <section class="about-section" id="about">
            <div class="container">
                <h2 class="section-title">Школа у вас дома!</h2>
                <div class="about-content">
                    <div class="about-text">
                        <p>Дистанционная школа — полноценная общеобразовательная школа
                  России с официальным зачислением, реализующая школьные
                  образовательные программы с применением дистанционных
                  технологий. Наши ученики занимаются из дома через сеть Интернет. Все
                  занятия проходят с учителями в режиме реального времени.
                  Каждый ученик может поднять руку и задать свой вопрос. Все ученики, сдавшие экзамен, получают аттестат
                  государственного образца от аккредитованной школы-партнера.
                  В дистанционной школе учатся дети, которые хотят повысить
                  успеваемость, а также спортсмены, артисты, те кто живут
                  за границей и не могут посещать обычную школу. Для нас крайне важно, чтобы каждый ученик не только получал
                  качественное образование, но и чувствовал себя «как дома«</p>
                    </div>
                    <img src="images/about.png" alt="О школе" class="about-image">
                </div>
            </div>
        </section>

       
        <section class="teachers-section" id="teachers">
            <div class="container">
                <h2 class="section-title">Лучшие учителя</h2>
                <div class="teachers-grid">
                    <div class="teacher-card">
                        <div class="teacher-image-wrap">
                            <img src="images/t-1.png" alt="Никульникова Татьяна">
                        </div>
                        <h3>Никульникова Татьяна</h3>
                        <p>Учитель года 2020</p>
                    </div>
                     <div class="teacher-card">
                        <div class="teacher-image-wrap">
                            <img src="images/t-2.png" alt="Никульникова Татьяна">
                        </div>
                        <h3>Арачашвили Лариса</h3>
                        <p>Учитель года 2019</p>
                    </div>
                    <div class="teacher-card">
                        <div class="teacher-image-wrap">
                            <img src="images/t-3.png" alt="Никульникова Татьяна">
                        </div>
                        <h3>Динаев Алихан</h3>
                        <p>Учитель года 2018</p>
                    </div>
                    <div class="teacher-card">
                        <div class="teacher-image-wrap">
                            <img src="images/t-4.png" alt="Никульникова Татьяна">
                        </div>
                        <h3>Савинков Инга</h3>
                        <p>Русский язык и Литература</p>
                    </div>
                    <div class="teacher-card">
                        <div class="teacher-image-wrap">
                            <img src="images/t-5.png" alt="Никульникова Татьяна">
                        </div>
                        <h3>Татьяна Иванова</h3>
                        <p>Химия</p>
                    </div>
                    <div class="teacher-card">
                        <div class="teacher-image-wrap">
                            <img src="images/t-6.png" alt="Никульникова Татьяна">
                        </div>
                        <h3>Ирина Родина/h3>
                        <p>Биологиия</p>
                    </div>
                </div>
            </div>
        </section>

<section class="cta-section">
    <div class="container">
        <div class="cta-block">
            <h2>Начните обучение сегодня!</h2>
            <a href="register.php" class="cta-button">Зарегистрироваться бесплатно</a>
        </div>
    </div>
</section>

        <section class="pricing-section" id="costs">
            <div class="container">
                <h2 class="section-title">Стоимость обучения</h2>
                <div class="pricing-grid">
                    <div class="pricing-card">
                        <h3>Без зачисления</h3>
                        <ul class="price-features">
                            <li>Занятия с учителями по всем предметам школьной программы</li>
                            <li>Живые онлайн-занятия с преподавателями школы</li>
                            <li>Проверка индивидуальных заданий преподавателями</li>
                            <li>Личный куратор</li>
                            <li>Подготовка к ЕГЭ и ОГЭ</li>
                            <li>Доступ к обучающей платформе</li>
                            <li>Система контроля знаний</li>
                        </ul>
                        <div class="price">от 17 600 ₽</div>
                        <button class="cta-button">Выбрать</button>
                    </div>
                     <div class="pricing-card">
                        <h3>Зачисление</h3>
                        <ul class="price-features">
                            <li>Зачисление в школу</li>
                            <li>Прохождение промежуточной и итоговой аттестации</li>
                            <li>Живые онлайн-занятия с преподавателями школы</li>
                            <li>Проверка индивидуальных заданий преподавателями</li>
                            <li>Мониторинг успеваемости учеников</li>
                            <li>Личный куратор</li>
                            <li>Подготовка к ЕГЭ и ОГЭ</li>
                            <li>Социализация и развивающие курсы</li>
                            <li>Получение аттестата по окончании обучения</li>
                        </ul>
                        <div class="price">от 19 700 ₽</div>
                        <button class="cta-button">Выбрать</button>
                    </div>
                    <div class="pricing-card">
                        <h3>Персональный</h3>
                        <ul class="price-features">
                            <li>Персональная траектория обучения и индивидуальные занятия</li>
                            <li>Личное расписание занятий</li>
                            <li>Занятия тет-а-тет</li>
                            <li>Привлечение специалистов узкого профиля</li>
                        </ul>
                        <div class="price">от 25 500 ₽</div>
                        <button class="cta-button">Выбрать</button>
                    </div>
                </div>
            </div>
        </section>

        <div class="modal" id="modal">
            <div class="modal-content">
                <span class="modal-close">&times;</span>
                <h2>📨 Отправка заявки</h2>
                <form method="POST">
                    <div class="form-group">
                        <input type="text" name="name" placeholder="ФИО" required>
                    </div>
                    <div class="form-group">
                        <input type="tel" name="phone" placeholder="Телефон" pattern="\+?[0-9\s-]+" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" placeholder="E-mail" required>
                    </div>
                    <button type="submit" class="cta-button full-width">Отправить</button>
                </form>
            </div>
        </div>


        <div class="modal" id="successModal">
            <div class="modal-content">
                <span class="modal-close">&times;</span>
                <h2>✅ Успешно!</h2>
                <p>Ваша заявка принята. Данные для входа отправлены на почту.</p>
            </div>
        </div>
    </main>


    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <p>© 2024 Онлайн-школа №1</p>
                <div class="footer-contacts">
                    <a href="tel:+78005004302">8(800)500-43-02</a>
                    <a href="tel:+79365694322">8(936)569-43-22</a>
                </div>
            </div>
        </div>
    </footer>

    <script>

        const modals = {
            main: document.getElementById('modal'),
            success: document.getElementById('successModal')
        };

        document.getElementById('addToSchoolButton').addEventListener('click', () => {
            modals.main.style.display = 'block';
        });

    
        document.querySelectorAll('.modal-close, .modal').forEach(element => {
            element.addEventListener('click', (e) => {
                if (e.target === element || e.target.classList.contains('modal-close')) {
                    element.closest('.modal').style.display = 'none';
                }
            });
        });


        <?php if(isset($_GET['success'])): ?>
            modals.success.style.display = 'block';
        <?php endif; ?>
    </script>
</body>
</html>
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
    <title>SKHOOL|Главная</title>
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
    <header class="bg-[#6DD3E0] fixed top-0 w-full flex justify-center">
      <div class="container flex max-[500px]:text-[5px] sm:justify-between justify-center items-center max-[650px]:pb-[10px] py-[45px] flex-wrap">
        <h1 class="text-[32px] max-[500px]:text-[20px] text-center md:text-left">YOU SKHOOL</h1>
        <nav class="gap-2 items-center flex-wrap sm:flex hidden">
          <ul class="flex gap-4 items-center list-none max-[500px]:text-[5px]">
            <li class="">
              <a
                href="#main"
                class="hover:text-gray-500 max-[500px]:text-[7px] transition-all text-[24px]"
                >Главная страница</a
              >
            </li>
            <li>
              <a
                href="#about"
                class="hover:text-gray-500 max-[500px]:text-[7px] transition-all text-[24px]"
                >О школе</a
              >
            </li>
            <li>
              <a
                href="#teachers"
                class="hover:text-gray-500 max-[500px]:text-[7px] transition-all text-[24px]"
                >Наши учителя</a
              >
            </li>
            <li>
              <a
                href="#costs"
                class="hover:text-gray-500 max-[500px]:text-[7px] transition-all text-[24px]"
                >Стоимость обучения</a
              >
            </li>
          </ul>
          <button
            class="bg-[#FEB6BD] max-[500px]:text-[7px] rounded-lg p-1 text-[24px]"
            id="addToSchoolButton"
          >
            Поступить в школу
          </button>
        </nav>
      </div>
    </header>

    <main class="mt-[184px] max-[600px]:mt-[120px] ">
      <section id="main">
        <div class="container mx-auto">
          <img src="./images/banner.png" class="w-full" />
        </div>
      </section>

      <section class="mt-[97px]">
        <div class="container mx-auto">
          <div class="flex justify-around flex-wrap gap-5 items-center">
            <p
              class="block w-[350px] bg-[#6DD3E0] text-[64px] text-wrap text-white p-14 rounded-[45px] text-center"
            >
              10000+ учеников
            </p>
            <p
              class="block w-[350px] bg-[#6DD3E0] text-[64px] text-wrap text-white p-14 rounded-[45px] text-center"
            >
              80+ стран, в которых живут наши ученики
            </p>
            <p
              class="block w-[350px] bg-[#6DD3E0] text-[64px] text-wrap text-white p-14 rounded-[45px] text-center"
            >
              550+ учителей
            </p>
          </div>
        </div>
      </section>

      <section id="about" class="pt-[81px]">
        <div class="container mx-auto">
          <div class="flex flex-col text-center justify-around mx-auto items-start">
            <h3
              class="text-[32px] p-[15px] bg-[#FEB6BD] rounded-[45px] text-white"
            >
              О дистанционной школе
            </h3>

            <h2 class="text-[64px]">Школа у вас дома!</h2>

            <div class="flex justify-between flex-wrap items-center">
              <div class="flex mx-auto flex-col gap-9 sm:w-[50%] ">
                <p class="text-[32px] max-[600px]:text-[24px]">
                  Дистанционная школа — полноценная общеобразовательная школа
                  России с официальным зачислением, реализующая школьные
                  образовательные программы с применением дистанционных
                  технологий.
                </p>
                <p class="text-[32px] max-[600px]:text-[24px]">
                  Наши ученики занимаются из дома через сеть Интернет. Все
                  занятия проходят с учителями в режиме реального времени.
                  Каждый ученик может поднять руку и задать свой вопрос.
                </p>
                <p class="text-[32px] max-[600px]:text-[24px]">
                  Все ученики, сдавшие экзамен, получают аттестат
                  государственного образца от аккредитованной школы-партнера.
                  В дистанционной школе учатся дети, которые хотят повысить
                  успеваемость, а также спортсмены, артисты, те кто живут
                  за границей и не могут посещать обычную школу.
                </p>
                <p class="text-[32px] max-[600px]:text-[24px]">
                  Для нас крайне важно, чтобы каждый ученик не только получал
                  качественное образование, но и чувствовал себя «как дома».
                </p>
              </div>
              <img src="./images/about.png" alt="" />
            </div>

            <div class="flex flex-wrap justify-around items-center mt-[95px]">
              <div
                class="bg-[#F8D57A] p-[22px] text-[64px] text-white rounded-[45px]"
              >
                Опыт работы<br />
                более 10 лет!
              </div>
              <div class="flex flex-col gap-9 w-[50%]">
                <p class="text-[32px] max-[600px]:text-[24px]">
                  Дистанционная школа существует уже более 10 лет.
                </p>
                <p class="text-[32px] max-[600px]:text-[24px]">
                  Многие годы мы совершенствовали методики и программное
                  обеспечение, чтобы каждый ученик, учащийся удаленно, смог
                  использовать лучшие мировые практики.
                </p>
                <p class="text-[32px] max-[600px]:text-[24px]">
                  Сейчас наша школа может с гордость говорить о высоком качестве
                  образовательного процесса и профессиональном преподавательском
                  составе.
                </p>
                <p class="text-[32px] max-[600px]:text-[24px]">
                  Каждый учитель в Дистанционной школе проходит тщательный отбор
                  по 30 критериям, и только лучшие становятся преподавателями
                  «YOUSKHOOL».
                </p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="mt-[41px]" id="teachers">
        <div class="container mx-auto">
          <div class="flex flex-col text-center justify-start gap-[38px]">
            <h2 class="text-[64px]">Лучшие учителя для вашего ребёнка!</h2>

            <h3 class="text-[32px]">топ 6 лучших учителей нашей школы</h3>

            <div class="grid grid-cols-3 gap-[53px]">
              <div class="flex flex-col gap-[22px]">
                <div
                  class="rounded-[45px] bg-[#FEB6BD] flex justify-center items-center max-h-[428px] max-w-[428px]"
                >
                  <img src="./images/t-1.png" alt="" />
                </div>
                <p class="text-[32px] text-center max-[600px]:text-[24px]">
                  Никульникова Татьяна <br />Учитель года 2020
                </p>
              </div>

              <div class="flex flex-col gap-[22px]">
                <div
                  class="rounded-[45px] bg-[#6DD3E0] flex justify-center items-center max-h-[428px] max-w-[428px]"
                >
                  <img src="./images/t-2.png" alt="" />
                </div>
                <p class="text-[32px] text-center max-[600px]:text-[24px]">
                  Арачашвили Лариса <br />Учитель года 2019
                </p>
              </div>

              <div class="flex flex-col gap-[22px]">
                <div
                  class="rounded-[45px] bg-[#B7AAE9] flex justify-center items-center max-h-[428px] max-w-[428px]"
                >
                  <img src="./images/t-3.png" alt="" />
                </div>
                <p class="text-[32px] text-center max-[600px]:text-[24px]">
                  Динаев Алихан <br />Учитель года 2018
                </p>
              </div>

              <div class="flex flex-col gap-[22px]">
                <div
                  class="rounded-[45px] bg-[#FEB6BD] flex justify-center items-center max-h-[428px] max-w-[428px]"
                >
                  <img src="./images/t-4.png" alt="" />
                </div>
                <p class="text-[32px] text-center max-[600px]:text-[24px]">
                  Савинков Инга <br />Русский язык и литература
                </p>
              </div>

              <div class="flex flex-col gap-[22px]">
                <div
                  class="rounded-[45px] bg-[#6DD3E0] flex justify-center items-center max-h-[428px] max-w-[428px]"
                >
                  <img src="./images/t-5.png" alt="" />
                </div>
                <p class="text-[32px] text-center max-[600px]:text-[24px]">
                  Татьяна Иванова <br />Химия
                </p>
              </div>

              <div class="flex flex-col gap-[22px]">
                <div
                  class="rounded-[45px] bg-[#B7AAE9] flex justify-center items-center max-h-[428px] max-w-[428px]"
                >
                  <img src="./images/t-6.png" alt="" />
                </div>
                <p class="text-[32px] text-center max-[600px]:text-[24px]">
                  Ирина Родина <br />Биология
                </p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="mt-[105px]" id="costs">
        <div class="container mx-auto">
          <div class="flex flex-col flex-wrap gap-[44px]">
            <h2 class="text-[64px]">Стоимость обучения</h2>

            <div class="flex flex-wrap justify-around items-start gap-[52px]">
              <div
                class="flex flex-col w-[350px] bg-[#F8D57A] p-[40px] rounded-[45px] gap-[29px] text-center text-[32px]"
              >
                <p>БЕЗ ЗАЧИСЛЕНИЯ</p>
                <ul class="list-disc text-left">
                  <li>
                    Занятия с учителями по всем предметам школьной программы
                  </li>
                  <li>Живые онлайн-занятия с преподавателями школы</li>
                  <li>Проверка индивидуальных заданий преподавателями</li>
                  <li>Личный куратор</li>
                  <li>Подготовка к ЕГЭ и ОГЭ</li>
                  <li>Доступ к обучающей платформе</li>
                  <li>Система контроля знаний</li>
                </ul>
                <p>от 17 600 ₽</p>
                <button class="rounded-[35px] bg-white py-[16px]" id="addToSchoolButton">
                  Подать заявку
                </button>
              </div>
              <div
                class="flex w-[350px] flex-col bg-[#F8D57A] p-[40px] rounded-[45px] gap-[29px] text-center text-[32px]"
              >
                <p>С ЗАЧИСЛЕНИЕМ</p>
                <ul class="list-disc text-left">
                  <li>
                    Полноценное обучение с зачислением в школу и прохождением
                    аттестации
                  </li>
                  <li>Зачисление в школу</li>
                  <li>Прохождение промежуточной и итоговой аттестации</li>
                  <li>Живые онлайн-занятия с преподавателями школы</li>
                  <li>Проверка индивидуальных заданий преподавателями</li>
                  <li>Мониторинг успеваемости учеников</li>
                  <li>Личный куратор</li>
                  <li>Подготовка к ЕГЭ и ОГЭ</li>
                  <li>Социализация и развивающие курсы</li>
                  <li>Получение аттестата по окончании обучения</li>
                </ul>
                <p>от 19 700 ₽</p>
                <button class="rounded-[35px] bg-white py-[16px]" id="addToSchoolButton">
                  Подать заявку
                </button>
              </div>
              <div
                class="flex flex-col w-[350px] bg-[#F8D57A] p-[40px] rounded-[45px] gap-[29px] text-center text-[32px]"
              >
                <p>Персональный</p>
                <ul class="list-disc text-left">
                  <li>
                    Персональная траектория обучения и индивидуальные занятия
                  </li>
                  <li>Личное расписание занятий</li>
                  <li>Занятия тет-а-тет</li>
                  <li>Привлечение специалистов узкого профиля</li>
                </ul>
                <p>от 25 500 ₽</p>
                <button class="rounded-[35px] bg-white py-[16px]" id="addToSchoolButton">
                  Подать заявку
                </button>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>

    <footer class="mt-[130px]">
      <div class="container mx-auto">
        <div class="flex justify-between items-center">
          <p>© 2024 Онлайн-школа №1</p>

          <div class="flex flex-col">
            <a href="tel:+78005004302" class="transition-all hover:border-b"
              >8(800)500-43-02</a
            >
            <a href="tel:+79365694322" class="transition-all hover:border-b"
              >8(936)569-43-22</a
            >
          </div>
        </div>
      </div>
    </footer>

    <div
      class="fixed top-0 left-0 h-full w-full bg-black/80 flex justify-center items-center hidden"
      id="modalBackground"
    >
      <div class="bg-white flex hidden" id="addToSchool">
        <img src="./images/modal-img.png" class="max-[770px]:hidden" alt="" />
        <div class="flex flex-col px-[64px] py-[22px] items-center gap-[39px]">
          <h2 class="text-[40px]">Поступить в школу</h2>
          <p class="text-[20px]">
            Заполните заявку, и специалист приемной комиссии свяжется с Вами,
            проконсультирует по возможным форматам обучения и поможет
            подготовить документы.
          </p>
          <form class="flex flex-col gap-[33px] w-full" method="POST">
        <input
            class="bg-inherit border-b border-black placeholder:text-black text-black outline-none text-[16px] w-full"
            placeholder="Ваше Ф.И.О." 
            type="text" 
            name="name" 
            required
        />

        <input
            class="bg-inherit border-b border-black placeholder:text-black text-black outline-none text-[16px] w-full"
            placeholder="Ваш телефон"  
            type="tel" 
            name="phone" 
            pattern="^\+?[0-9]{10,15}$"
            required
        />

        <input
            class="bg-inherit border-b border-black placeholder:text-black text-black outline-none text-[16px] w-full"
            placeholder="Ваша электронная почта" 
            type="email" 
            name="email" 
            required
        />

        <div class="flex flex-wrap justify-between items-center">
            <button
                class="mb-2 rounded-[45px] text-[24px] bg-[#FEB6BD] p-[15px] text-wrap text-white"
                type="button"
                id="haveAccount"
            >
                У меня уже есть<br />аккаунт
            </button>

            <button
                class="rounded-[45px] text-[24px] bg-[#FEB6BD] p-[15px] text-wrap text-white"
                type="submit"
                
            >
                Отправить заявку
            </button>
            </div>
          </form>

          <p class="text-[14px]">
            Нажимая на кнопку, я соглашаюсь на обработку персональных данных
          </p>
        </div>
      </div>

      <div class="bg-white flex max-w-[70vh] hidden" id="sendedTicket">
        <img src="./images/modal-img.png" class="max-[770px]:hidden" alt="" />
        <div
          class="flex flex-col px-[64px] py-[22px] items-center relative w-full"
        >
          <h2 class="text-[40px]">Поступить в школу</h2>
          <div class="flex justify-center items-center flex-col mt-[177px]">
            <h3 class="text-[24px]">Заявка отправлена!</h3>
            <p class="text-[15px] text-center">
              Данные для входа в личный кабинет, были отправлены на указанную
              вами почту
            </p>
          </div>
          <button
            id="closeModals"
            type="submit"
            class="absolute right-2 bottom-2 rounded-[45px] text-[24px] bg-[#FEB6BD] p-[15px] text-wrap text-white"
          >
            На главную
          </button>
        </div>
      </div>

      <div class="bg-white flex max-w-[70vh] hidden" id="login">
        <img src="./images/modal-img.png" class="max-[770px]:hidden" alt="" />
        <div class="flex flex-col px-[64px] py-[22px] items-center gap-[39px]">
          <h2 class="text-[40px]">Поступить в школу</h2>
          <p class="text-[20px]">
            Введите данные, которые пришли вам на почту, указанную при отправке
            заявки
          </p>
          <form class="flex flex-col gap-[33px] w-full items-center">
            <input
              type="text"
              class="bg-inherit border-b border-black placeholder:text-black text-black outline-none text-[16px] w-full"
              placeholder="Ваш логин"
            />

            <input
              type="tel"
              class="bg-inherit border-b border-black placeholder:text-black text-black outline-none text-[16px] w-full"
              placeholder="Ваш пароль"
            />

            <a
              class="rounded-[45px] text-[24px] bg-[#FEB6BD] p-[15px] px-[100px] text-wrap text-white mt-[107px]"
              type="button"
              id="login"
              href="/profile.html"
            >
              Войти
            </a>
          </form>
        </div>
      </div>
    </div>
    
  </body>
</html> -->

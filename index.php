<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>
        <?php
        if(!empty($tab_name)){
            echo $tab_name;
        }else{
            echo 'Главная';
        }
        ?>
    </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="./general.css">
    <link rel="stylesheet" href="./html.css">
</head>
<body>
<div class="d-flex flex-column min-vh-100 background_all">

    <!-- ШАПКА ПРОФИЛЯ -->
    <header class="d-flex align-items-center ps-3">
        <h1 class="ms-2 mb-0">
            <a href="./" class="js-home">Пособник</a>
        </h1>
    </header>

    <!-- ОСНОВНАЯ ЧАСТЬ: каркас row = aside + main -->
    <div class="container-fluid py-4 flex-grow-1">
        <div class="row g-4 h-100">

            <!-- БЛОК ЗАМЕТОК: один раз, вне main, не трогается AJAX -->
            <aside class="col-xl-3 col-xxl-3 d-none d-xl-block">
                <div class="notes_wrapper p-3 h-100">
                    <h3 class="notes_title mb-3">Заметки</h3>
                    <div class="notes_content">
                        <div class="note_item mt-3 p-2 bg-white bg-opacity-50 rounded-3">
                            <small class="text-dark">📌 Не забыть проверить адаптив</small>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- ДИНАМИЧЕСКАЯ ЗОНА: сюда AJAX вставляет контент страниц -->
            <main class="col-12 col-xl-9 col-xxl-9">

                <!-- ПО УМОЛЧАНИЮ (главная) — сетка карточек -->
                <div class="row card-grid row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">

                    <!-- карточка 1 -->
                    <div class="col d-flex justify-content-center">
                        <a href="./pages/html.php" class="visit_card">
                            <p class="font_visitC">HTML</p>
                        </a>
                    </div>

                    <!-- карточка 2 -->
                    <div class="col d-flex justify-content-center">
                        <a href="pages/css.html" class="visit_card">
                            <p class="font_visitC">CSS</p>
                        </a>
                    </div>

                    <!-- карточка 3 -->
                    <div class="col d-flex justify-content-center">
                        <a href="pages/bootstrap.html" class="visit_card">
                            <p class="font_visitC">Bootstrap 5</p>
                        </a>
                    </div>

                    <!-- карточка 4 -->
                    <div class="col d-flex justify-content-center">
                        <a href="pages/php.html" class="visit_card">
                            <p class="font_visitC">PHP</p>
                        </a>
                    </div>

                    <!-- карточка 5 -->
                    <div class="col d-flex justify-content-center">
                        <a href="pages/git.html" class="visit_card">
                            <p class="font_visitC">Git</p>
                        </a>
                    </div>

                    <!-- карточка 6 -->
                    <div class="col d-flex justify-content-center">
                        <a href="pages/js.html" class="visit_card">
                            <p class="font_visitC">JS</p>
                        </a>
                    </div>

                    <!-- карточка 7 -->
                    <div class="col d-flex justify-content-center">
                        <a href="pages/templates.html" class="visit_card">
                            <p class="font_visitC">Шаблоны</p>
                        </a>
                    </div>
                </div>

            </main>
        </div>
    </div>

    <!-- ПОДВАЛ САЙТА -->
    <footer class="text-center py-3">
        <p class="mb-0" style="font-family: 'Rubik Dirt', sans-serif;">&copy; 2026 Пособник</p>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<script src="script.js"></script>
</body>
</html>

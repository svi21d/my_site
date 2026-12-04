// =========================================
// AJAX-НАВИГАЦИЯ ДЛЯ ПОСОБНИКА
// =========================================

document.addEventListener('DOMContentLoaded', function () {

    const mainContent = document.querySelector('main');

    // --- ЗАПОМИНАЕМ КОРЕНЬ САЙТА ---
    // Делаем это ОДИН РАЗ при первой загрузке, пока URL ещё "честный" (index.php).
    // После pushState адрес меняется на .../pages/html.php, и относительные пути
    // начали бы резолвиться от /pages/ -> отсюда 404 у логотипа и карточек.
    const APP_BASE = (function () {
        let p = window.location.pathname;
        p = p.replace(/\/pages\/[^/]*$/, '/');        // /my_site/pages/html.php -> /my_site/
        p = p.replace(/\/index\.(php|html)$/i, '/');  // /my_site/index.php      -> /my_site/
        if (!p.endsWith('/')) p += '/';               // /my_site                -> /my_site/
        return p;
    })();

    // Шаблон главной (карточки) — чтобы "Назад" и логотип не требовали перезагрузки.
    const HOME_TEMPLATE = `
        <div class="row card-grid row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
            <div class="col d-flex justify-content-center">
                <a href="pages/html.php" class="visit_card">
                    <p class="font_visitC">HTML</p>
                </a>
            </div>
            <div class="col d-flex justify-content-center">
                <a href="pages/css.php" class="visit_card">
                    <p class="font_visitC">CSS</p>
                </a>
            </div>
            <div class="col d-flex justify-content-center">
                <a href="pages/bootstrap.php" class="visit_card">
                    <p class="font_visitC">Bootstrap 5</p>
                </a>
            </div>
            <div class="col d-flex justify-content-center">
                <a href="pages/php.php" class="visit_card">
                    <p class="font_visitC">PHP</p>
                </a>
            </div>
            <div class="col d-flex justify-content-center">
                <a href="pages/git.php" class="visit_card">
                    <p class="font_visitC">Git</p>
                </a>
            </div>
            <div class="col d-flex justify-content-center">
                <a href="pages/js.php" class="visit_card">
                    <p class="font_visitC">JS</p>
                </a>
            </div>
            <div class="col d-flex justify-content-center">
                <a href="pages/templates.php" class="visit_card">
                    <p class="font_visitC">Шаблоны</p>
                </a>
            </div>
        </div>`;

    // Показать главную без перезагрузки
    function showHome() {
        mainContent.innerHTML = HOME_TEMPLATE;
        bindCards();                       // карточки пересозданы -> навешиваем обработчики заново
        history.pushState({ page: 'home' }, 'Главная', APP_BASE);
        window.scrollTo(0, 0);
    }

    // Загрузка страницы через AJAX
    function loadPage(relPath, pageTitle) {
        mainContent.style.opacity = '0.5';

        // ПУТЬ СОБИРАЕМ ОТ APP_BASE, а не от текущего URL -> никаких /pages/pages/...
        const url = relPath.startsWith('/') ? relPath : APP_BASE + relPath;

        fetch(url)
            .then(response => {
                if (!response.ok) throw new Error('HTTP ' + response.status + ' для ' + url);
                return response.text();
            })
            .then(html => {
                mainContent.innerHTML = html;
                mainContent.style.opacity = '1';
                history.pushState({ page: relPath }, pageTitle, url); // в state — относительный путь
                window.scrollTo(0, 0);
            })
            .catch(error => {
                console.error('Ошибка загрузки:', error);
                mainContent.innerHTML =
                    '<div class="container py-5"><h2>Ошибка загрузки страницы</h2>' +
                    '<p>Не удалось загрузить контент. Открой DevTools → Network и посмотри статус запроса.</p></div>';
                mainContent.style.opacity = '1';
            });
    }

    // Навешиваем клики на карточки (вызывается и при первой загрузке, и после showHome)
    function bindCards() {
        document.querySelectorAll('.visit_card').forEach(card => {
            card.addEventListener('click', function (e) {
                e.preventDefault();
                loadPage(this.getAttribute('href'),
                    this.querySelector('.font_visitC').textContent);
            });
        });
    }

    // --- ЛОГОТИП -> главная через AJAX (без перезагрузки) ---
    document.querySelectorAll('.js-home').forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            showHome();
        });
    });

    bindCards(); // первая инициализация

    // --- Кнопки "Назад/Вперёд" браузера ---
    window.addEventListener('popstate', function (e) {
        if (e.state && e.state.page === 'home') {
            showHome();
        } else if (e.state && e.state.page) {
            loadPage(e.state.page, '');
        } else {
            showHome(); // дошли до самой первой записи истории
        }
    });

    // Ставим корректное стартовое состояние, чтобы "Назад" работал с первой страницы
    history.replaceState({ page: 'home' }, 'Главная', APP_BASE);
});
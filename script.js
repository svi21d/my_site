// =========================================
// AJAX-НАВИГАЦИЯ ДЛЯ ПОСОБНИКА
// =========================================

document.addEventListener('DOMContentLoaded', function() {
    // Находим элементы
    const mainContent = document.querySelector('main');
    const cards = document.querySelectorAll('.visit_card');

    // Функция загрузки страницы через AJAX
    function loadPage(pageUrl, pageTitle) {
        // 1. Показываем индикатор загрузки (опционально)
        mainContent.style.opacity = '0.5';

        // 2. Делаем AJAX-запрос к файлу страницы
        fetch(pageUrl)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Страница не найдена');
                }
                return response.text();
            })
            .then(html => {
                // 3. Вставляем полученный HTML в блок main
                mainContent.innerHTML = html;

                // 4. Возвращаем нормальную прозрачность
                mainContent.style.opacity = '1';

                // 5. Меняем URL в адресной строке (без перезагрузки)
                history.pushState({ page: pageUrl }, pageTitle, pageUrl);

                // 6. Прокручиваем страницу наверх
                window.scrollTo(0, 0);
            })
            .catch(error => {
                console.error('Ошибка загрузки:', error);
                mainContent.innerHTML = '<div class="container py-5"><h2>Ошибка загрузки страницы</h2><p>Не удалось загрузить контент. Попробуйте обновить страницу.</p></div>';
                mainContent.style.opacity = '1';
            });
    }

    // 7. Обработчик кликов по карточкам
    cards.forEach(card => {
        card.addEventListener('click', function(e) {
            e.preventDefault(); // Отменяем стандартный переход

            const href = this.getAttribute('href');
            const title = this.querySelector('.font_visitC').textContent;

            // Загружаем страницу
            loadPage(href, title);
        });
    });

    // 8. Обработчик кнопок "назад/вперёд" в браузере
    window.addEventListener('popstate', function(e) {
        if (e.state && e.state.page) {
            loadPage(e.state.page, '');
        } else {
            // Если состояния нет, загружаем главную
            location.reload();
        }
    });

    // 9. Если пользователь открыл страницу напрямую (например, pages/html.html)
    // перенаправляем его на главную
    if (window.location.pathname.includes('/pages/')) {
        window.location.href = '/';
    }
});
<!-- pages/html.php -->
<h1 class="html-main-title mb-4">Основные теги HTML</h1>

<!-- БЛОК «ОСНОВНЫЕ ТЕГИ» -->
<div class="content-section">
    <h2 class="section-title">Основные теги</h2>
    <div class="tags-row">
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-structure">структура</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-html">&lt;HTML&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-head">&lt;head&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-title">&lt;title&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-meta">&lt;meta&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-style">&lt;style&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-link">&lt;link&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-script">&lt;script&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-body">&lt;body&gt;</button>
    </div>
</div>

<!-- ОПИСАНИЕ HTML-ЭЛЕМЕНТОВ -->
<div class="content-section">
    <h2 class="section-title">HTML-элементы</h2>
    <p class="section-desc">
        HTML-элементы — основы языка HTML. Каждый HTML-документ состоит из дерева HTML-элементов и текста.
        Каждый HTML-элемент обозначается начальным (открывающим) и конечным (закрывающим) тегом.
        Открывающий и закрывающий теги содержат имя элемента.
    </p>
    <p class="section-desc">Все HTML-элементы делятся на 5 типов:</p>
    <ul class="types-list">
        <li>пустые элементы — не имеют закрывающего тега и содержимого (например, <code>&lt;br&gt;</code>, <code>&lt;hr&gt;</code>, <code>&lt;img&gt;</code>)</li>
        <li>элементы с неформатированным текстом — содержат только текст без вложенных тегов</li>
        <li>элементы, выводящие неформатированный текст — отображают текст как есть (например, <code>&lt;pre&gt;</code>, <code>&lt;code&gt;</code>)</li>
        <li>элементы из другого пространства имён — SVG, MathML</li>
        <li>обычные элементы — могут содержать другие элементы и текст</li>
    </ul>
</div>

<!-- БЛОК: ТЕКСТ И ФОРМАТИРОВАНИЕ -->
<div class="content-section">
    <h2 class="section-title">Текст и форматирование</h2>
    <div class="tags-row">
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-i">&lt;i&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-b">&lt;b&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-s">&lt;s&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-u">&lt;u&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-sub">&lt;sub&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-sup">&lt;sup&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-small">&lt;small&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-mark">&lt;mark&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-br">&lt;br&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-hr">&lt;hr&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-code">&lt;code&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-pre">&lt;pre&gt;</button>
    </div>
</div>

<!-- БЛОК: СПИСКИ -->
<div class="content-section">
    <h2 class="section-title">Списки</h2>
    <div class="tags-row">
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-ol">&lt;ol&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-ul">&lt;ul&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-li">&lt;li&gt;</button>
    </div>
</div>

<!-- БЛОК: ССЫЛКИ -->
<div class="content-section">
    <h2 class="section-title">Ссылки и навигация</h2>
    <div class="tags-row">
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-a">&lt;a&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-nav">&lt;nav&gt;</button>
    </div>
</div>

<!-- БЛОК: МЕДИА -->
<div class="content-section">
    <h2 class="section-title">Медиа</h2>
    <div class="tags-row">
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-img">&lt;img&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-video">&lt;video&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-source">&lt;source&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-audio">&lt;audio&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-iframe">&lt;iframe&gt;</button>
    </div>
</div>

<!-- БЛОК: ЦИТАТЫ -->
<div class="content-section">
    <h2 class="section-title">Цитаты</h2>
    <div class="tags-row">
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-blockquote">&lt;blockquote&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-cite">&lt;cite&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-q">&lt;q&gt;</button>
    </div>
</div>

<!-- БЛОК: ТАБЛИЦЫ -->
<div class="content-section">
    <h2 class="section-title">Таблицы</h2>
    <div class="tags-row">
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-table">&lt;table&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-tr">&lt;tr&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-td">&lt;td&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-th">&lt;th&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-caption">&lt;caption&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-thead">&lt;thead&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-tbody">&lt;tbody&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-tfoot">&lt;tfoot&gt;</button>
    </div>
</div>

<!-- БЛОК: ФОРМЫ -->
<div class="content-section">
    <h2 class="section-title">Формы</h2>
    <div class="tags-row">
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-form">&lt;form&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-fieldset">&lt;fieldset&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-legend">&lt;legend&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-label">&lt;label&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-input">&lt;input&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-textarea">&lt;textarea&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-select">&lt;select&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-option">&lt;option&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-optgroup">&lt;optgroup&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-button">&lt;button&gt;</button>
    </div>
</div>

<!-- БЛОК: СТРУКТУРА СТРАНИЦЫ -->
<div class="content-section">
    <h2 class="section-title">Структура страницы</h2>
    <div class="tags-row">
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-header">&lt;header&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-footer">&lt;footer&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-main">&lt;main&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-section">&lt;section&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-article">&lt;article&gt;</button>
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-aside">&lt;aside&gt;</button>
    </div>
</div>

<!-- БЛОК: SVG -->
<div class="content-section">
    <h2 class="section-title">Графика</h2>
    <div class="tags-row">
        <button class="tag-btn" data-bs-toggle="modal" data-bs-target="#modal-svg">&lt;svg&gt;</button>
    </div>
</div>

<!-- ============================================================ -->
<!--                     МОДАЛЬНЫЕ ОКНА                           -->
<!-- ============================================================ -->

<!-- МОДАЛКА: СТРУКТУРА -->
<div class="modal fade" id="modal-structure" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Структура HTML</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Элементы, находящиеся внутри элемента <span class="highlight">&lt;html&gt;</span>, образуют дерево документа, так называемую объектную модель документа, DOM (Document Object Model). При этом элемент <span class="highlight">&lt;html&gt;</span> является корневым элементом.</p>

                <img src="../img/DOM.png" class="img-fluid mx-auto d-block my-3" alt="DOM дерево">

                <p>Для полного понимания структуры элементов, рассмотрим "родственные отношения" между ними. Отношения между множественными вложенными элементами подразделяются на родительские, дочерние и сестринские.</p>

                <ul class="relations-list">
                    <li><strong>Предок</strong> — элемент, который заключает в себе другие элементы. На картинке этим элементом является тег <span class="highlight">&lt;html&gt;</span>. В то же время элемент <span class="highlight">&lt;body&gt;</span> является предком для всех содержащихся в нем элементов: <span class="highlight">&lt;h1&gt;</span>, <span class="highlight">&lt;p&gt;</span>, <span class="highlight">&lt;span&gt;</span>, <span class="highlight">&lt;nav&gt;</span> и т.д.</li>
                    <li><strong>Потомок</strong> — элемент, расположенный внутри одного или более типов элементов. Например, <span class="highlight">&lt;body&gt;</span> является потомком <span class="highlight">&lt;html&gt;</span>, а элемент <span class="highlight">&lt;p&gt;</span> является потомком одновременно для <span class="highlight">&lt;body&gt;</span> и <span class="highlight">&lt;html&gt;</span>.</li>
                    <li><strong>Родительский элемент</strong> — элемент, связанный с другими элементами более низкого уровня, и находящийся на дереве выше их. На рисунке выше <span class="highlight">&lt;html&gt;</span> является родительским только для <span class="highlight">&lt;head&gt;</span> и <span class="highlight">&lt;body&gt;</span>. Элемент <span class="highlight">&lt;p&gt;</span> является родительским только для <span class="highlight">&lt;span&gt;</span>.</li>
                    <li><strong>Дочерний элемент</strong> — элемент, непосредственно подчиненный другому элементу более высокого уровня. На рисунке выше элементы <span class="highlight">&lt;h1&gt;</span>, <span class="highlight">&lt;h2&gt;</span>, <span class="highlight">&lt;p&gt;</span> и <span class="highlight">&lt;nav&gt;</span> являются дочерними по отношению к <span class="highlight">&lt;body&gt;</span>.</li>
                    <li><strong>Сестринский элемент</strong> — элемент, имеющий общий родительский элемент с рассматриваемым, так называемые элементы одного уровня. На рисунке выше <span class="highlight">&lt;head&gt;</span> и <span class="highlight">&lt;body&gt;</span> — элементы одного уровня, так же как и элементы <span class="highlight">&lt;h1&gt;</span>, <span class="highlight">&lt;h2&gt;</span> и <span class="highlight">&lt;p&gt;</span> являются между собой сестринскими.</li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <HTML> -->
<div class="modal fade" id="modal-html" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;html&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Является корневым элементом документа. Все остальные элементы содержатся внутри
                    <span class="highlight">&lt;html&gt;...&lt;/html&gt;</span>. Всё, что находится за пределами
                    элемента, не воспринимается браузером как HTML-код и никак им не обрабатывается.
                </p>

                <div class="code-example"><span class="code-tag">&lt;!DOCTYPE html&gt;</span>
                    <span class="code-tag">&lt;html</span> <span class="code-attr">lang</span>=<span class="code-value">"ru"</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;head&gt;</span>...<span class="code-tag">&lt;/head&gt;</span>
                    <span class="code-tag">&lt;body&gt;</span>...<span class="code-tag">&lt;/body&gt;</span>
                    <span class="code-tag">&lt;/html&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <HEAD> -->
<div class="modal fade" id="modal-head" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;head&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Раздел <span class="highlight">&lt;head&gt;...&lt;/head&gt;</span> содержит техническую информацию о странице: заголовок, описание, ключевые слова для поисковых машин, кодировку и т.д. Введённая в нём информация не отображается в окне браузера, однако содержит данные, которые указывают браузеру, как следует обрабатывать страницу.</p>

                <div class="code-example">&lt;head&gt;
                    &lt;meta charset="UTF-8"&gt;
                    &lt;meta name="viewport" content="width=device-width, initial-scale=1.0"&gt;
                    &lt;title&gt;Мой сайт&lt;/title&gt;
                    &lt;link rel="stylesheet" href="style.css"&gt;
                    &lt;/head&gt;</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <TITLE> -->
<div class="modal fade" id="modal-title" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;title&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Обязательным элементом раздела <span class="highlight">&lt;head&gt;</span> является <span class="highlight">&lt;title&gt;</span>. Текст, размещённый внутри элемента <span class="highlight">&lt;title&gt;</span>, отображается в строке заголовка веб-браузера.</p>

                <p>Длина заголовка должна быть не более 60 символов, чтобы полностью поместиться в заголовке. Текст заголовка должен содержать максимально полное описание содержимого веб-страницы.</p>

                <div class="code-example">&lt;title&gt;Мой сайт — Главная страница&lt;/title&gt;</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <META> -->
<div class="modal fade" id="modal-meta" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;meta&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Необязательным элементом раздела <span class="highlight">&lt;head&gt;</span> является элемент <span class="highlight">&lt;meta&gt;</span>. С его помощью можно задать описание содержимого страницы и ключевые слова для поисковых машин, автора HTML-документа и прочие свойства метаданных.</p>

                <p>Элемент <span class="highlight">&lt;head&gt;</span> может содержать несколько элементов <span class="highlight">&lt;meta&gt;</span>, потому что в зависимости от используемых атрибутов они несут различную информацию.</p>

                <div class="code-example">&lt;meta name="description" content="описание содержимого страницы"&gt;
                    &lt;meta name="keywords" content="ключевые слова через запятую"&gt;</div>

                <p>Описание содержимого страницы и ключевые слова одновременно можно указывать на нескольких языках, например, на русском и английском:</p>

                <div class="code-example">&lt;meta name="description" lang="ru" content="описание содержимого страницы"&gt;
                    &lt;meta name="description" lang="en" content="description"&gt;
                    &lt;meta name="keywords" lang="ru" content="ключевые слова через запятую"&gt;
                    &lt;meta name="keywords" lang="en" content="keywords"&gt;</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <STYLE> -->
<div class="modal fade" id="modal-style" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;style&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Внутри этого элемента задаются стили, которые используются на странице. Для задания стилей в HTML-документе используется язык CSS. Таких элементов на странице может быть несколько.</p>

                <p>Элемент может содержать код форматирования как самих элементов веб-страницы, так и веб-страницы целиком.</p>

                <div class="code-example">&lt;style&gt;
                    .paper {
                    width: 200px;
                    height: 300px;
                    background-color: #ef4444;
                    color: #666666;
                    }
                    &lt;/style&gt;</div>

                <p>Для подключения заданного стиля к элементу необходимо присвоить соответствующее название через атрибут <span class="highlight">class</span>:</p>

                <div class="code-example">&lt;div class="paper"&gt;
                    ...
                    &lt;/div&gt;</div>

                <p>CSS-код можно встраивать непосредственно в элемент разметки в виде значения атрибута <span class="highlight">style</span>, например:</p>

                <div class="code-example">&lt;p style="color: #666666; background-color: #ef4444; padding: 20px;"&gt;</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <LINK> -->
<div class="modal fade" id="modal-link" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;link&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Задать стили для документа можно также при помощи другого способа — записать их в отдельный файл с расширением <span class="highlight">.css</span>, например, <span class="highlight">style.css</span>.</p>

                <p>Подключить файл со стилями к веб-странице можно двумя способами:</p>
                <ul class="types-list">
                    <li>через директиву <code>@import url</code></li>
                    <li>с использованием элемента <code>&lt;link&gt;</code>. Данный способ является предпочтительным.</li>
                </ul>

                <div class="code-example">&lt;!DOCTYPE html&gt;
                    &lt;html&gt;
                    &lt;head&gt;
                    &lt;style&gt;
                    @import url(style.css);
                    &lt;/style&gt;
                    &lt;meta&gt;
                    &lt;title&gt;&lt;/title&gt;
                    &lt;/head&gt;</div>

                <p>Элемент <span class="highlight">&lt;link&gt;</span> определяет отношение между текущей страницей и другими документами. Таких элементов на странице может быть несколько.</p>

                <div class="code-example">&lt;link rel="stylesheet" href="style.css" type="text/css"&gt;</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <SCRIPT> -->
<div class="modal fade" id="modal-script" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;script&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Элемент <span class="highlight">&lt;script&gt;</span> позволяет присоединять к документу различные сценарии. Текст сценария может располагаться либо внутри этого элемента, либо во внешнем файле. Если текст сценария расположен во внешнем файле, то он подключается с помощью атрибутов элемента.</p>

                <div class="code-example">&lt;!-- Внутренний скрипт --&gt;
                    &lt;script&gt;
                    console.log("Привет!");
                    &lt;/script&gt;

                    &lt;!-- Внешний скрипт --&gt;
                    &lt;script src="app.js" defer&gt;&lt;/script&gt;</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <BODY> -->
<div class="modal fade" id="modal-body" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;body&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>В разделе <span class="highlight">&lt;body&gt;</span> располагается всё содержимое документа.</p>

                <div class="code-example">&lt;body&gt;
                    &lt;header&gt;...&lt;/header&gt;
                    &lt;main&gt;
                    &lt;h1&gt;Добро пожаловать!&lt;/h1&gt;
                    &lt;p&gt;Это содержимое страницы.&lt;/p&gt;
                    &lt;/main&gt;
                    &lt;footer&gt;...&lt;/footer&gt;
                    &lt;/body&gt;</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- Остальные модалки (i, b, s, u, sub, sup, small, mark, br, hr, code, pre, ol, ul, li, a, nav, img, video, source, audio, iframe, blockquote, cite, q, table, tr, td, th, caption, thead, tbody, tfoot, form, fieldset, legend, label, input, textarea, select, option, optgroup, button, header, footer, main, section, article, aside, svg) остаются как были -->

<!-- Остальные модальные окна остаются без изменений, просто скопируйте их из вашего исходного файла -->
<!-- МОДАЛКА: <HTML>, <HEAD>, <TITLE>, <META>, <STYLE>, <LINK>, <SCRIPT>, <BODY>, <A>, <IMG>, <TABLE>, <FORM>, <INPUT>, <I>, <B>, <BR>, <NAV>, <VIDEO>, <BUTTON>, <MAIN>, <SVG> -->
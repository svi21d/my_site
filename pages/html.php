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
<!--            МОДАЛКИ: ТЕКСТ И ФОРМАТИРОВАНИЕ                   -->
<!-- ============================================================ -->

<!-- ============================================================ -->
<!--            ВЕРХНИЕ МОДАЛКИ: СЕКЦИЯ «ОСНОВНЫЕ ТЕГИ»          -->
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

                <img src="../img/DOM.png" alt="DOM дерево">

                <p>Для полного понимания структуры элементов, рассмотрим «родственные отношения» между ними. Отношения между множественными вложенными элементами подразделяются на родительские, дочерние и сестринские.</p>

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
                <p>Является корневым элементом документа. Все остальные элементы содержатся внутри <span class="highlight">&lt;html&gt;...&lt;/html&gt;</span>. Всё, что находится за пределами элемента, не воспринимается браузером как HTML-код и никак им не обрабатывается.</p>

                <h6>Атрибуты</h6>
                <table class="attr-table">
                    <tr><th>Атрибут</th><th>Значение</th><th>Описание</th></tr>
                    <tr><td><code>lang</code></td><td>ru, en, fr...</td><td>Язык содержимого документа</td></tr>
                    <tr><td><code>xmlns</code></td><td>URL</td><td>Пространство имён (для XHTML)</td></tr>
                </table>

                <div class="code-example"><span class="code-tag">&lt;!DOCTYPE html&gt;</span>
                    <span class="code-tag">&lt;html</span> <span class="code-attr">lang</span>=<span class="code-value">"ru"</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;head&gt;</span>...<span class="code-tag">&lt;/head&gt;</span>
                    <span class="code-tag">&lt;body&gt;</span>...<span class="code-tag">&lt;/body&gt;</span>
                    <span class="code-tag">&lt;/html&gt;</span></div>

                <div class="note-box"><strong>⚠ Замечание:</strong> атрибут <span class="highlight">lang</span> важен для доступности (скринридеры) и SEO (поисковые системы определяют язык страницы).</div>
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

                <h6>Что обычно входит</h6>
                <ul class="types-list">
                    <li><span class="highlight">&lt;title&gt;</span> — заголовок вкладки</li>
                    <li><span class="highlight">&lt;meta&gt;</span> — метаданные</li>
                    <li><span class="highlight">&lt;link&gt;</span> — подключение CSS, иконок</li>
                    <li><span class="highlight">&lt;style&gt;</span> — внутренние стили</li>
                    <li><span class="highlight">&lt;script&gt;</span> — скрипты</li>
                </ul>

                <div class="code-example"><span class="code-tag">&lt;head&gt;</span>
                    <span class="code-tag">&lt;meta</span> <span class="code-attr">charset</span>=<span class="code-value">"UTF-8"</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;meta</span> <span class="code-attr">name</span>=<span class="code-value">"viewport"</span> <span class="code-attr">content</span>=<span class="code-value">"width=device-width, initial-scale=1.0"</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;title&gt;</span>Мой сайт<span class="code-tag">&lt;/title&gt;</span>
                    <span class="code-tag">&lt;link</span> <span class="code-attr">rel</span>=<span class="code-value">"stylesheet"</span> <span class="code-attr">href</span>=<span class="code-value">"style.css"</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;/head&gt;</span></div>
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

                <h6>Атрибуты</h6>
                <p>Не имеет атрибутов. Содержит только текст.</p>

                <div class="code-example"><span class="code-tag">&lt;title&gt;</span>Мой сайт — Главная страница<span class="code-tag">&lt;/title&gt;</span></div>

                <div class="note-box"><strong>⚠ Замечание:</strong> <span class="highlight">&lt;title&gt;</span> обязателен для каждого HTML-документа. Идеальная длина для SEO — 50–60 символов.</div>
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

                <h6>Атрибуты</h6>
                <table class="attr-table">
                    <tr><th>Атрибут</th><th>Значение</th><th>Описание</th></tr>
                    <tr><td><code>charset</code></td><td>UTF-8</td><td>Кодировка документа</td></tr>
                    <tr><td><code>name</code></td><td>description, keywords, author, viewport</td><td>Имя метаданных</td></tr>
                    <tr><td><code>content</code></td><td>текст</td><td>Содержимое метаданных</td></tr>
                    <tr><td><code>http-equiv</code></td><td>refresh, content-type</td><td>HTTP-заголовок</td></tr>
                </table>

                <div class="code-example"><span class="code-tag">&lt;meta</span> <span class="code-attr">charset</span>=<span class="code-value">"UTF-8"</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;meta</span> <span class="code-attr">name</span>=<span class="code-value">"viewport"</span> <span class="code-attr">content</span>=<span class="code-value">"width=device-width, initial-scale=1.0"</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;meta</span> <span class="code-attr">name</span>=<span class="code-value">"description"</span> <span class="code-attr">content</span>=<span class="code-value">"описание содержимого страницы"</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;meta</span> <span class="code-attr">name</span>=<span class="code-value">"keywords"</span> <span class="code-attr">content</span>=<span class="code-value">"ключевые слова через запятую"</span><span class="code-tag">&gt;</span></div>

                <p>Описание содержимого страницы и ключевые слова одновременно можно указывать на нескольких языках, например, на русском и английском:</p>

                <div class="code-example"><span class="code-tag">&lt;meta</span> <span class="code-attr">name</span>=<span class="code-value">"description"</span> <span class="code-attr">lang</span>=<span class="code-value">"ru"</span> <span class="code-attr">content</span>=<span class="code-value">"описание содержимого страницы"</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;meta</span> <span class="code-attr">name</span>=<span class="code-value">"description"</span> <span class="code-attr">lang</span>=<span class="code-value">"en"</span> <span class="code-attr">content</span>=<span class="code-value">"description"</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;meta</span> <span class="code-attr">name</span>=<span class="code-value">"keywords"</span> <span class="code-attr">lang</span>=<span class="code-value">"ru"</span> <span class="code-attr">content</span>=<span class="code-value">"ключевые слова через запятую"</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;meta</span> <span class="code-attr">name</span>=<span class="code-value">"keywords"</span> <span class="code-attr">lang</span>=<span class="code-value">"en"</span> <span class="code-attr">content</span>=<span class="code-value">"keywords"</span><span class="code-tag">&gt;</span></div>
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

                <h6>Атрибуты</h6>
                <table class="attr-table">
                    <tr><th>Атрибут</th><th>Значение</th><th>Описание</th></tr>
                    <tr><td><code>type</code></td><td>text/css</td><td>Тип содержимого (по умолчанию)</td></tr>
                    <tr><td><code>media</code></td><td>screen, print, all</td><td>Медиа-тип</td></tr>
                </table>

                <div class="code-example"><span class="code-tag">&lt;style&gt;</span>
                    <span class="code-tag">.paper</span> {
                    <span class="code-attr">width</span>: <span class="code-value">200px</span>;
                    <span class="code-attr">height</span>: <span class="code-value">300px</span>;
                    <span class="code-attr">background-color</span>: <span class="code-value">#ef4444</span>;
                    <span class="code-attr">color</span>: <span class="code-value">#666666</span>;
                    }
                    <span class="code-tag">&lt;/style&gt;</span></div>

                <p>Для подключения заданного стиля к элементу необходимо присвоить соответствующее название через атрибут <span class="highlight">class</span>:</p>

                <div class="code-example"><span class="code-tag">&lt;div</span> <span class="code-attr">class</span>=<span class="code-value">"paper"</span><span class="code-tag">&gt;</span>
                    ...
                    <span class="code-tag">&lt;/div&gt;</span></div>

                <p>CSS-код можно встраивать непосредственно в элемент разметки в виде значения атрибута <span class="highlight">style</span>, например:</p>

                <div class="code-example"><span class="code-tag">&lt;p</span> <span class="code-attr">style</span>=<span class="code-value">"color: #666666; background-color: #ef4444; padding: 20px;"</span><span class="code-tag">&gt;</span></div>

                <div class="note-box"><strong>⚠ Замечание:</strong> для больших проектов стили лучше выносить в отдельный <span class="highlight">.css</span> файл и подключать через <span class="highlight">&lt;link&gt;</span>.</div>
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
                    <li>с использованием элемента <span class="highlight">&lt;link&gt;</span>. Данный способ является предпочтительным.</li>
                </ul>

                <h6>Атрибуты</h6>
                <table class="attr-table">
                    <tr><th>Атрибут</th><th>Значение</th><th>Описание</th></tr>
                    <tr><td><code>href</code></td><td>URL</td><td>Адрес ресурса</td></tr>
                    <tr><td><code>rel</code></td><td>stylesheet, icon, preconnect</td><td>Тип связи</td></tr>
                    <tr><td><code>type</code></td><td>text/css, image/x-icon</td><td>MIME-тип</td></tr>
                    <tr><td><code>media</code></td><td>screen, print</td><td>Медиа-запрос</td></tr>
                </table>

                <div class="code-example"><span class="code-comment">&lt;!-- Подключение CSS --&gt;</span>
                    <span class="code-tag">&lt;link</span> <span class="code-attr">rel</span>=<span class="code-value">"stylesheet"</span> <span class="code-attr">href</span>=<span class="code-value">"style.css"</span> <span class="code-attr">type</span>=<span class="code-value">"text/css"</span><span class="code-tag">&gt;</span>

                    <span class="code-comment">&lt;!-- Иконка вкладки --&gt;</span>
                    <span class="code-tag">&lt;link</span> <span class="code-attr">rel</span>=<span class="code-value">"icon"</span> <span class="code-attr">href</span>=<span class="code-value">"favicon.ico"</span> <span class="code-attr">type</span>=<span class="code-value">"image/x-icon"</span><span class="code-tag">&gt;</span>

                    <span class="code-comment">&lt;!-- Google Fonts --&gt;</span>
                    <span class="code-tag">&lt;link</span> <span class="code-attr">rel</span>=<span class="code-value">"preconnect"</span> <span class="code-attr">href</span>=<span class="code-value">"https://fonts.googleapis.com"</span><span class="code-tag">&gt;</span></div>

                <p>Элемент <span class="highlight">&lt;link&gt;</span> определяет отношение между текущей страницей и другими документами. Таких элементов на странице может быть несколько.</p>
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

                <h6>Атрибуты</h6>
                <table class="attr-table">
                    <tr><th>Атрибут</th><th>Значение</th><th>Описание</th></tr>
                    <tr><td><code>src</code></td><td>URL</td><td>Путь к внешнему JS-файлу</td></tr>
                    <tr><td><code>async</code></td><td>async</td><td>Асинхронная загрузка</td></tr>
                    <tr><td><code>defer</code></td><td>defer</td><td>Отложенное выполнение (после парсинга HTML)</td></tr>
                    <tr><td><code>type</code></td><td>text/javascript, module</td><td>Тип скрипта</td></tr>
                </table>

                <div class="code-example"><span class="code-comment">&lt;!-- Внутренний скрипт --&gt;</span>
                    <span class="code-tag">&lt;script&gt;</span>
                    console.log(<span class="code-value">"Привет!"</span>);
                    <span class="code-tag">&lt;/script&gt;</span>

                    <span class="code-comment">&lt;!-- Внешний скрипт --&gt;</span>
                    <span class="code-tag">&lt;script</span> <span class="code-attr">src</span>=<span class="code-value">"app.js"</span> <span class="code-attr">defer</span><span class="code-tag">&gt;&lt;/script&gt;</span></div>

                <div class="note-box"><strong>⚠ Замечание:</strong> размещайте скрипты перед закрывающим <span class="highlight">&lt;/body&gt;</span> или используйте атрибут <span class="highlight">defer</span>, чтобы не блокировать загрузку страницы.</div>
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

                <h6>Атрибуты</h6>
                <table class="attr-table">
                    <tr><th>Атрибут</th><th>Значение</th><th>Описание</th></tr>
                    <tr><td><code>bgcolor</code></td><td>цвет</td><td>Цвет фона (устарел, используйте CSS)</td></tr>
                    <tr><td><code>text</code></td><td>цвет</td><td>Цвет текста (устарел)</td></tr>
                    <tr><td><code>onload</code></td><td>JS-код</td><td>Событие при загрузке страницы</td></tr>
                </table>

                <div class="code-example"><span class="code-tag">&lt;body&gt;</span>
                    <span class="code-tag">&lt;header&gt;</span>...<span class="code-tag">&lt;/header&gt;</span>
                    <span class="code-tag">&lt;main&gt;</span>
                    <span class="code-tag">&lt;h1&gt;</span>Добро пожаловать!<span class="code-tag">&lt;/h1&gt;</span>
                    <span class="code-tag">&lt;p&gt;</span>Это содержимое страницы.<span class="code-tag">&lt;/p&gt;</span>
                    <span class="code-tag">&lt;/main&gt;</span>
                    <span class="code-tag">&lt;footer&gt;</span>...<span class="code-tag">&lt;/footer&gt;</span>
                    <span class="code-tag">&lt;/body&gt;</span></div>

                <div class="note-box"><strong>⚠ Замечание:</strong> тег <span class="highlight">&lt;body&gt;</span> должен быть только один на странице. Все визуальные элементы размещаются внутри него.</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <b> -->
<div class="modal fade" id="modal-b" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;b&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Жирное выделение текста <strong>без смысловой нагрузки</strong>. Используется, когда нужно визуально выделить слово, но не сообщить о его важности.</p>
                <div class="note-box"><strong>⚠ Отличие от &lt;strong&gt;:</strong> скринридеры читают <span class="highlight">&lt;strong&gt;</span> с интонацией важности, а <span class="highlight">&lt;b&gt;</span> — как обычный текст, просто жирный.</div>
                <div class="code-example"><span class="code-tag">&lt;p&gt;</span>Обычный текст, <span class="code-tag">&lt;b&gt;</span>жирный текст<span class="code-tag">&lt;/b&gt;</span> и снова обычный.<span class="code-tag">&lt;/p&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <i> -->
<div class="modal fade" id="modal-i" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;i&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Курсивный текст <strong>без смысловой нагрузки</strong>. Часто используется для названий книг, статей, технических терминов, слов на иностранном языке.</p>
                <div class="note-box"><strong>⚠ Отличие от &lt;em&gt;:</strong> <span class="highlight">&lt;em&gt;</span> несёт акцент и читается скринридером с выделением, <span class="highlight">&lt;i&gt;</span> — просто оформление.</div>
                <div class="code-example"><span class="code-tag">&lt;p&gt;</span>Я читаю книгу <span class="code-tag">&lt;i&gt;</span>Война и мир<span class="code-tag">&lt;/i&gt;</span>.<span class="code-tag">&lt;/p&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <s> -->
<div class="modal fade" id="modal-s" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;s&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Зачёркивает текст, показывая, что он <strong>потерял актуальность</strong>. Например, старая цена товара.</p>
                <div class="code-example"><span class="code-tag">&lt;p&gt;</span>Старая цена: <span class="code-tag">&lt;s&gt;</span>1999 ₽<span class="code-tag">&lt;/s&gt;</span> Новая: 999 ₽<span class="code-tag">&lt;/p&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <u> -->
<div class="modal fade" id="modal-u" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;u&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Подчёркивание текста. В HTML5 используется для обозначения <strong>орфографических ошибок</strong> или некачественного текста.</p>
                <div class="note-box"><strong>⚠ Важно:</strong> не используй <span class="highlight">&lt;u&gt;</span> просто для красоты — пользователи путают его со ссылкой. Для оформления лучше CSS <code>text-decoration: underline</code>.</div>
                <div class="code-example"><span class="code-tag">&lt;p&gt;</span>В тексте есть <span class="code-tag">&lt;u&gt;</span>ошибкa<span class="code-tag">&lt;/u&gt;</span>.<span class="code-tag">&lt;/p&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <sub> -->
<div class="modal fade" id="modal-sub" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;sub&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Подстрочный текст (нижний индекс). Идеален для <strong>химических формул</strong>.</p>
                <div class="code-example"><span class="code-tag">&lt;p&gt;</span>Вода: H<span class="code-tag">&lt;sub&gt;</span>2<span class="code-tag">&lt;/sub&gt;</span>O<span class="code-tag">&lt;/p&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <sup> -->
<div class="modal fade" id="modal-sup" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;sup&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Надстрочный текст (верхний индекс). Используется для <strong>степеней чисел</strong>, сносок, единиц измерения.</p>
                <div class="code-example"><span class="code-tag">&lt;p&gt;</span>2<span class="code-tag">&lt;sup&gt;</span>10<span class="code-tag">&lt;/sup&gt;</span> = 1024<span class="code-tag">&lt;/p&gt;</span>
                    <span class="code-tag">&lt;p&gt;</span>Площадь: 10 м<span class="code-tag">&lt;sup&gt;</span>2<span class="code-tag">&lt;/sup&gt;</span><span class="code-tag">&lt;/p&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <small> -->
<div class="modal fade" id="modal-small" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;small&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Уменьшает размер шрифта примерно на <strong>20%</strong> относительно окружающего текста. Для второстепенного контента: дисклеймеры, авторские права, сноски.</p>
                <div class="code-example"><span class="code-tag">&lt;p&gt;</span>Главная информация.<span class="code-tag">&lt;br&gt;</span><span class="code-tag">&lt;small&gt;</span>© 2026 Все права защищены.<span class="code-tag">&lt;/small&gt;</span><span class="code-tag">&lt;/p&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <mark> -->
<div class="modal fade" id="modal-mark" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;mark&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Жёлтое выделение текста. Применяется для <strong>подсветки результатов поиска</strong> и ключевых слов.</p>
                <div class="code-example"><span class="code-tag">&lt;p&gt;</span>Найдено слово: <span class="code-tag">&lt;mark&gt;</span>HTML<span class="code-tag">&lt;/mark&gt;</span>.<span class="code-tag">&lt;/p&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <br> -->
<div class="modal fade" id="modal-br" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;br&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Разрыв строки. Одиночный тег (не имеет закрывающего). Используется в <strong>стихах, адресах</strong>, подписях.</p>
                <div class="note-box"><strong>⚠ Важно:</strong> не используй <span class="highlight">&lt;br&gt;</span> для отступов между блоками — для этого есть CSS <code>margin</code>.</div>
                <div class="code-example"><span class="code-tag">&lt;p&gt;</span>Первая строка<span class="code-tag">&lt;br&gt;</span>
                    Вторая строка<span class="code-tag">&lt;br&gt;</span>
                    Третья строка<span class="code-tag">&lt;/p&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <hr> -->
<div class="modal fade" id="modal-hr" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;hr&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Горизонтальная линия для <strong>логического разделения</strong> смысловых блоков. Одиночный тег.</p>
                <div class="code-example"><span class="code-tag">&lt;p&gt;</span>Первый абзац.<span class="code-tag">&lt;/p&gt;</span>
                    <span class="code-tag">&lt;hr&gt;</span>
                    <span class="code-tag">&lt;p&gt;</span>Второй абзац.<span class="code-tag">&lt;/p&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <code> -->
<div class="modal fade" id="modal-code" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;code&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Выделяет <strong>фрагмент кода</strong> внутри текста. Содержимое отображается моноширинным шрифтом, HTML-теги внутри <span class="highlight">&lt;code&gt;</span> не исполняются (если экранированы).</p>
                <div class="code-example"><span class="code-tag">&lt;p&gt;</span>Используйте тег <span class="code-tag">&lt;code&gt;</span>&amp;lt;div&amp;gt;<span class="code-tag">&lt;/code&gt;</span> для контейнера.<span class="code-tag">&lt;/p&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <pre> -->
<div class="modal fade" id="modal-pre" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;pre&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Отображает текст <strong>в точности как он написан</strong> в HTML: сохраняются пробелы, переносы строк, отступы. Часто используется вместе с <span class="highlight">&lt;code&gt;</span> для многострочных фрагментов кода.</p>
                <div class="code-example"><span class="code-tag">&lt;pre&gt;</span>
                    <span class="code-tag">&lt;code&gt;</span>
                    function hello() {
                    console.log("Привет!");
                    }
                    <span class="code-tag">&lt;/code&gt;</span>
                    <span class="code-tag">&lt;/pre&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!--                   МОДАЛКИ: СПИСКИ                            -->
<!-- ============================================================ -->

<!-- МОДАЛКА: <ol> -->
<div class="modal fade" id="modal-ol" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;ol&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Нумерованный список. Внутри содержатся элементы <span class="highlight">&lt;li&gt;</span>.</p>
                <h6 class="fw-bold mt-3">Атрибуты</h6>
                <table class="attr-table">
                    <tr><th>Атрибут</th><th>Значение</th><th>Описание</th></tr>
                    <tr><td><code>type</code></td><td>1, A, a, I, i</td><td>Тип нумерации</td></tr>
                    <tr><td><code>start</code></td><td>число</td><td>Начальное значение</td></tr>
                    <tr><td><code>reversed</code></td><td>reversed</td><td>Нумерация в обратном порядке</td></tr>
                </table>
                <div class="code-example"><span class="code-tag">&lt;ol</span> <span class="code-attr">type</span>=<span class="code-value">"A"</span> <span class="code-attr">start</span>=<span class="code-value">"3"</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;li&gt;</span>Первый пункт<span class="code-tag">&lt;/li&gt;</span>
                    <span class="code-tag">&lt;li&gt;</span>Второй пункт<span class="code-tag">&lt;/li&gt;</span>
                    <span class="code-tag">&lt;/ol&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <ul> -->
<div class="modal fade" id="modal-ul" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;ul&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Неупорядоченный маркированный список. Внутри содержатся элементы <span class="highlight">&lt;li&gt;</span>.</p>
                <div class="code-example"><span class="code-tag">&lt;ul&gt;</span>
                    <span class="code-tag">&lt;li&gt;</span>Пункт 1<span class="code-tag">&lt;/li&gt;</span>
                    <span class="code-tag">&lt;li&gt;</span>Пункт 2<span class="code-tag">&lt;/li&gt;</span>
                    <span class="code-tag">&lt;/ul&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <li> -->
<div class="modal fade" id="modal-li" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;li&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Элемент списка. Используется <strong>только внутри</strong> <span class="highlight">&lt;ul&gt;</span> или <span class="highlight">&lt;ol&gt;</span>. Количество не ограничено.</p>
                <div class="code-example"><span class="code-tag">&lt;ul&gt;</span>
                    <span class="code-tag">&lt;li&gt;</span>Яблоко<span class="code-tag">&lt;/li&gt;</span>
                    <span class="code-tag">&lt;li&gt;</span>Груша<span class="code-tag">&lt;/li&gt;</span>
                    <span class="code-tag">&lt;/ul&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!--               МОДАЛКИ: ССЫЛКИ И НАВИГАЦИЯ                    -->
<!-- ============================================================ -->

<!-- МОДАЛКА: <a> -->
<div class="modal fade" id="modal-a" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;a&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Гиперссылка. С помощью <span class="highlight">&lt;a&gt;</span> можно:</p>
                <ul class="types-list">
                    <li><strong>Ссылка на страницу</strong> — <code>href="https://example.com"</code></li>
                    <li><strong>Якорь</strong> — <code>href="#contacts"</code> (нужен элемент с <code>id="contacts"</code>)</li>
                    <li><strong>Скачать файл</strong> — <code>href="./file.zip" download</code></li>
                    <li><strong>Открыть почту</strong> — <code>href="mailto:mail@example.com"</code></li>
                    <li><strong>Позвонить</strong> — <code>href="tel:+79652854424"</code></li>
                    <li><strong>Новая вкладка</strong> — <code>href="..." target="_blank" rel="noopener"</code></li>
                </ul>

                <h6 class="fw-bold mt-4">Относительный и абсолютный путь</h6>
                <div class="path-block">
                    <strong>Относительный путь</strong> — ссылается на ресурс относительно файла, в котором указан путь.
                    <br><br>
                    <code>images/1.jpg</code>
                    <div class="path-comment">— предпочтительнее, так как говорит о том, что мы стартуем от текущего файла</div>
                    <br>
                    <code>../images/1.jpg</code>
                    <div class="path-comment">— благодаря данному сочетанию мы выходим на уровень вверх по иерархии структуры папок</div>
                    <br>
                    <code>../../images/1.jpg</code>
                    <div class="path-comment">— можно выйти и на 2 уровня вверх</div>
                </div>
                <div class="path-block">
                    <strong>Абсолютный путь</strong> — указывает адрес до ресурса относительно корня сайта.
                    <br><br>
                    <code>/images/1.jpg</code>
                    <div class="path-comment">— самый удобный способ: всегда от корня сайта</div>
                </div>

                <div class="code-example"><span class="code-comment">&lt;!-- Обычная ссылка --&gt;</span>
                    <span class="code-tag">&lt;a</span> <span class="code-attr">href</span>=<span class="code-value">"https://example.com"</span><span class="code-tag">&gt;</span>Перейти<span class="code-tag">&lt;/a&gt;</span>

                    <span class="code-comment">&lt;!-- В новой вкладке --&gt;</span>
                    <span class="code-tag">&lt;a</span> <span class="code-attr">href</span>=<span class="code-value">"https://example.com"</span> <span class="code-attr">target</span>=<span class="code-value">"_blank"</span> <span class="code-attr">rel</span>=<span class="code-value">"noopener"</span><span class="code-tag">&gt;</span>Новая вкладка<span class="code-tag">&lt;/a&gt;</span>

                    <span class="code-comment">&lt;!-- Якорь --&gt;</span>
                    <span class="code-tag">&lt;a</span> <span class="code-attr">href</span>=<span class="code-value">"#contacts"</span><span class="code-tag">&gt;</span>К контактам<span class="code-tag">&lt;/a&gt;</span>

                    <span class="code-comment">&lt;!-- Скачать файл --&gt;</span>
                    <span class="code-tag">&lt;a</span> <span class="code-attr">href</span>=<span class="code-value">"./file.zip"</span> <span class="code-attr">download</span><span class="code-tag">&gt;</span>Скачать<span class="code-tag">&lt;/a&gt;</span>

                    <span class="code-comment">&lt;!-- Почта и телефон --&gt;</span>
                    <span class="code-tag">&lt;a</span> <span class="code-attr">href</span>=<span class="code-value">"mailto:mail@example.com"</span><span class="code-tag">&gt;</span>Написать<span class="code-tag">&lt;/a&gt;</span>
                    <span class="code-tag">&lt;a</span> <span class="code-attr">href</span>=<span class="code-value">"tel:+79652854424"</span><span class="code-tag">&gt;</span>Позвонить<span class="code-tag">&lt;/a&gt;</span></div>

                <div class="note-box"><strong>⚠ Безопасность:</strong> при <code>target="_blank"</code> всегда добавляй <code>rel="noopener noreferrer"</code>.</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <nav> -->
<div class="modal fade" id="modal-nav" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;nav&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Блок для <strong>основных ссылок навигации</strong> по сайту или документу. Рекомендация: «хлебные крошки» тоже оборачивать в <span class="highlight">&lt;nav&gt;</span>.</p>
                <div class="code-example"><span class="code-tag">&lt;nav</span> <span class="code-attr">aria-label</span>=<span class="code-value">"Главная навигация"</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;ul&gt;</span>
                    <span class="code-tag">&lt;li&gt;&lt;a</span> <span class="code-attr">href</span>=<span class="code-value">"/"</span><span class="code-tag">&gt;</span>Главная<span class="code-tag">&lt;/a&gt;&lt;/li&gt;</span>
                    <span class="code-tag">&lt;li&gt;&lt;a</span> <span class="code-attr">href</span>=<span class="code-value">"/about"</span><span class="code-tag">&gt;</span>О нас<span class="code-tag">&lt;/a&gt;&lt;/li&gt;</span>
                    <span class="code-tag">&lt;/ul&gt;</span>
                    <span class="code-tag">&lt;/nav&gt;</span></div>
                <div class="note-box"><strong>⚠ Важно:</strong> не оборачивай в <span class="highlight">&lt;nav&gt;</span> все ссылки на странице — только основные навигационные блоки.</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!--                    МОДАЛКИ: МЕДИА                            -->
<!-- ============================================================ -->

<!-- МОДАЛКА: <img> -->
<div class="modal fade" id="modal-img" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;img&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Вставляет изображение на страницу. Одиночный тег.</p>
                <h6 class="fw-bold mt-3">Атрибуты</h6>
                <table class="attr-table">
                    <tr><th>Атрибут</th><th>Описание</th></tr>
                    <tr><td><code>src</code></td><td>Ссылка на источник (обязательный)</td></tr>
                    <tr><td><code>alt</code></td><td>Альтернативный текст (обязательный — для скринридера и при незагрузке)</td></tr>
                    <tr><td><code>width</code></td><td>Ширина (обязательный, см. видео-урок 7)</td></tr>
                    <tr><td><code>height</code></td><td>Высота — резервирует место в HTML-файле</td></tr>
                    <tr><td><code>loading</code></td><td>Стратегия загрузки: <code>lazy</code> / <code>eager</code></td></tr>
                </table>
                <div class="code-example"><span class="code-tag">&lt;img</span> <span class="code-attr">src</span>=<span class="code-value">"photo.jpg"</span> <span class="code-attr">alt</span>=<span class="code-value">"Закат"</span> <span class="code-attr">width</span>=<span class="code-value">"600"</span> <span class="code-attr">height</span>=<span class="code-value">"400"</span> <span class="code-attr">loading</span>=<span class="code-value">"lazy"</span><span class="code-tag">&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <video> -->
<div class="modal fade" id="modal-video" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;video&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Выводит плеер для воспроизведения видео.</p>
                <h6 class="fw-bold mt-3">Атрибуты</h6>
                <table class="attr-table">
                    <tr><th>Атрибут</th><th>Описание</th></tr>
                    <tr><td><code>src</code></td><td>Ссылка на видео</td></tr>
                    <tr><td><code>controls</code></td><td>Показать элементы управления</td></tr>
                    <tr><td><code>width / height</code></td><td>Размеры плеера</td></tr>
                    <tr><td><code>autoplay muted</code></td><td>Автозапуск (muted обязателен — без звука)</td></tr>
                    <tr><td><code>loop</code></td><td>Зацикливание после завершения</td></tr>
                    <tr><td><code>poster</code></td><td>Картинка-заглушка до воспроизведения</td></tr>
                    <tr><td><code>playsinline</code></td><td>Проигрывать без полноэкранного режима</td></tr>
                </table>
                <div class="code-example"><span class="code-tag">&lt;video</span> <span class="code-attr">controls</span> <span class="code-attr">width</span>=<span class="code-value">"640"</span> <span class="code-attr">poster</span>=<span class="code-value">"preview.jpg"</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;source</span> <span class="code-attr">src</span>=<span class="code-value">"video.mp4"</span> <span class="code-attr">type</span>=<span class="code-value">"video/mp4"</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;source</span> <span class="code-attr">src</span>=<span class="code-value">"video.webm"</span> <span class="code-attr">type</span>=<span class="code-value">"video/webm"</span><span class="code-tag">&gt;</span>
                    Ваш браузер не поддерживает видео.
                    <span class="code-tag">&lt;/video&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <source> -->
<div class="modal fade" id="modal-source" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;source&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Указывает <strong>несколько медиа-ресурсов</strong> для элементов <span class="highlight">&lt;video&gt;</span>, <span class="highlight">&lt;audio&gt;</span>, <span class="highlight">&lt;picture&gt;</span>. Если ни один <span class="highlight">&lt;source&gt;</span> не загрузился — можно вывести текст или изображение-заглушку.</p>
                <div class="code-example"><span class="code-tag">&lt;picture&gt;</span>
                    <span class="code-tag">&lt;source</span> <span class="code-attr">srcset</span>=<span class="code-value">"photo.avif"</span> <span class="code-attr">type</span>=<span class="code-value">"image/avif"</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;source</span> <span class="code-attr">srcset</span>=<span class="code-value">"photo.webp"</span> <span class="code-attr">type</span>=<span class="code-value">"image/webp"</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;img</span> <span class="code-attr">src</span>=<span class="code-value">"photo.jpg"</span> <span class="code-attr">alt</span>=<span class="code-value">"Фото"</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;/picture&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <audio> -->
<div class="modal fade" id="modal-audio" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;audio&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Встраивает звуковой контент в документ. Поддерживает те же атрибуты, что и <span class="highlight">&lt;video&gt;</span> (кроме <code>poster</code> и <code>width/height</code>).</p>
                <div class="code-example"><span class="code-tag">&lt;audio</span> <span class="code-attr">controls</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;source</span> <span class="code-attr">src</span>=<span class="code-value">"music.mp3"</span> <span class="code-attr">type</span>=<span class="code-value">"audio/mpeg"</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;source</span> <span class="code-attr">src</span>=<span class="code-value">"music.ogg"</span> <span class="code-attr">type</span>=<span class="code-value">"audio/ogg"</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;/audio&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <iframe> -->
<div class="modal fade" id="modal-iframe" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;iframe&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Создаёт на странице <strong>независимое окно</strong>, в которое можно загрузить другой HTML-документ: Яндекс.Карту, YouTube-плеер, сторонний виджет.</p>
                <div class="code-example"><span class="code-tag">&lt;iframe</span> <span class="code-attr">src</span>=<span class="code-value">"https://www.youtube.com/embed/VIDEO_ID"</span>
                    <span class="code-attr">width</span>=<span class="code-value">"560"</span> <span class="code-attr">height</span>=<span class="code-value">"315"</span>
                    <span class="code-attr">title</span>=<span class="code-value">"YouTube"</span> <span class="code-attr">loading</span>=<span class="code-value">"lazy"</span>
                    <span class="code-attr">allowfullscreen</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;/iframe&gt;</span></div>
                <div class="note-box"><strong>⚠ Безопасность:</strong> не вставляй <span class="highlight">&lt;iframe&gt;</span> из ненадёжных источников — это вектор XSS-атак.</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!--                    МОДАЛКИ: ЦИТАТЫ                           -->
<!-- ============================================================ -->

<!-- МОДАЛКА: <blockquote> -->
<div class="modal fade" id="modal-blockquote" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;blockquote&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Большой блок с цитатой. <strong>Блочный тег</strong> (занимает всю ширину). Внутри обычно оборачивается в <span class="highlight">&lt;p&gt;</span>.</p>
                <h6 class="fw-bold mt-3">Атрибут</h6>
                <table class="attr-table">
                    <tr><th>Атрибут</th><th>Описание</th></tr>
                    <tr><td><code>cite</code></td><td>URL источника цитаты (см. видео #8)</td></tr>
                </table>
                <div class="code-example"><span class="code-tag">&lt;blockquote</span> <span class="code-attr">cite</span>=<span class="code-value">"https://example.com/article"</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;p&gt;</span>Знание — сила.<span class="code-tag">&lt;/p&gt;</span>
                    <span class="code-tag">&lt;cite&gt;</span>Фрэнсис Бэкон<span class="code-tag">&lt;/cite&gt;</span>
                    <span class="code-tag">&lt;/blockquote&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <cite> -->
<div class="modal fade" id="modal-cite" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;cite&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Указывает <strong>источник цитаты</strong> или произведение (книга, фильм, песня). Строчный тег.</p>
                <div class="code-example"><span class="code-tag">&lt;p&gt;</span>Как сказано в <span class="code-tag">&lt;cite&gt;</span>«Война и мир»<span class="code-tag">&lt;/cite&gt;</span>...<span class="code-tag">&lt;/p&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <q> -->
<div class="modal fade" id="modal-q" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;q&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Короткая <strong>строчная цитата</strong>. Браузер автоматически добавляет кавычки.</p>
                <div class="code-example"><span class="code-tag">&lt;p&gt;</span>Он сказал: <span class="code-tag">&lt;q&gt;</span>Привет!<span class="code-tag">&lt;/q&gt;</span> и ушёл.<span class="code-tag">&lt;/p&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!--                    МОДАЛКИ: ТАБЛИЦЫ                          -->
<!-- ============================================================ -->

<!-- МОДАЛКА: <table> -->
<div class="modal fade" id="modal-table" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;table&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Создаёт <strong>каркас для табличного представления данных</strong>. Внутри используются <span class="highlight">&lt;tr&gt;</span>, <span class="highlight">&lt;td&gt;</span>, <span class="highlight">&lt;th&gt;</span>, <span class="highlight">&lt;caption&gt;</span>, <span class="highlight">&lt;thead&gt;</span>, <span class="highlight">&lt;tbody&gt;</span>, <span class="highlight">&lt;tfoot&gt;</span>.</p>
                <div class="code-example"><span class="code-tag">&lt;table&gt;</span>
                    <span class="code-tag">&lt;caption&gt;</span>Расписание<span class="code-tag">&lt;/caption&gt;</span>
                    <span class="code-tag">&lt;thead&gt;</span>
                    <span class="code-tag">&lt;tr&gt;&lt;th&gt;</span>День<span class="code-tag">&lt;/th&gt;&lt;th&gt;</span>Предмет<span class="code-tag">&lt;/th&gt;&lt;/tr&gt;</span>
                    <span class="code-tag">&lt;/thead&gt;</span>
                    <span class="code-tag">&lt;tbody&gt;</span>
                    <span class="code-tag">&lt;tr&gt;&lt;td&gt;</span>Пн<span class="code-tag">&lt;/td&gt;&lt;td&gt;</span>Математика<span class="code-tag">&lt;/td&gt;&lt;/tr&gt;</span>
                    <span class="code-tag">&lt;/tbody&gt;</span>
                    <span class="code-tag">&lt;/table&gt;</span></div>
                <div class="note-box"><strong>⚠ Важно:</strong> не используй таблицы для вёрстки макета — только для табличных данных. Для макета — CSS Grid/Flexbox.</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <tr> -->
<div class="modal fade" id="modal-tr" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;tr&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Строка таблицы. Содержит ячейки <span class="highlight">&lt;td&gt;</span> или <span class="highlight">&lt;th&gt;</span>.</p>
                <div class="code-example"><span class="code-tag">&lt;tr&gt;</span>
                    <span class="code-tag">&lt;td&gt;</span>Ячейка 1<span class="code-tag">&lt;/td&gt;</span>
                    <span class="code-tag">&lt;td&gt;</span>Ячейка 2<span class="code-tag">&lt;/td&gt;</span>
                    <span class="code-tag">&lt;/tr&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <td> -->
<div class="modal fade" id="modal-td" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;td&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Обычная ячейка таблицы. Используется внутри <span class="highlight">&lt;tr&gt;</span>.</p>
                <h6 class="fw-bold mt-3">Атрибуты</h6>
                <table class="attr-table">
                    <tr><th>Атрибут</th><th>Описание</th></tr>
                    <tr><td><code>colspan</code></td><td>Объединение нескольких колонок в одну ячейку по горизонтали</td></tr>
                    <tr><td><code>rowspan</code></td><td>Объединение ячеек по вертикали</td></tr>
                </table>
                <div class="code-example"><span class="code-tag">&lt;td</span> <span class="code-attr">colspan</span>=<span class="code-value">"2"</span><span class="code-tag">&gt;</span>Занимает 2 колонки<span class="code-tag">&lt;/td&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <th> -->
<div class="modal fade" id="modal-th" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;th&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Заголовочная ячейка таблицы. Обычно в первой строке или первом столбце.</p>
                <div class="code-example"><span class="code-tag">&lt;tr&gt;</span>
                    <span class="code-tag">&lt;th&gt;</span>Имя<span class="code-tag">&lt;/th&gt;</span>
                    <span class="code-tag">&lt;th&gt;</span>Возраст<span class="code-tag">&lt;/th&gt;</span>
                    <span class="code-tag">&lt;/tr&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <caption> -->
<div class="modal fade" id="modal-caption" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;caption&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Общий заголовок таблицы. Размещается <strong>первым</strong> внутри <span class="highlight">&lt;table&gt;</span>.</p>
                <div class="code-example"><span class="code-tag">&lt;table&gt;</span>
                    <span class="code-tag">&lt;caption&gt;</span>Список сотрудников<span class="code-tag">&lt;/caption&gt;</span>
                    <span class="code-tag">&lt;tr&gt;&lt;td&gt;</span>...<span class="code-tag">&lt;/td&gt;&lt;/tr&gt;</span>
                    <span class="code-tag">&lt;/table&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <thead> -->
<div class="modal fade" id="modal-thead" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;thead&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Создаёт <strong>«шапку»</strong> таблицы (заголовочные строки).</p>
                <div class="code-example"><span class="code-tag">&lt;thead&gt;</span>
                    <span class="code-tag">&lt;tr&gt;&lt;th&gt;</span>Имя<span class="code-tag">&lt;/th&gt;&lt;th&gt;</span>Возраст<span class="code-tag">&lt;/th&gt;&lt;/tr&gt;</span>
                    <span class="code-tag">&lt;/thead&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <tbody> -->
<div class="modal fade" id="modal-tbody" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;tbody&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Группирует <strong>основные данные</strong> таблицы. Может быть несколько <span class="highlight">&lt;tbody&gt;</span> в одной таблице.</p>
                <div class="code-example"><span class="code-tag">&lt;tbody&gt;</span>
                    <span class="code-tag">&lt;tr&gt;&lt;td&gt;</span>Иван<span class="code-tag">&lt;/td&gt;&lt;td&gt;</span>25<span class="code-tag">&lt;/td&gt;&lt;/tr&gt;</span>
                    <span class="code-tag">&lt;tr&gt;&lt;td&gt;</span>Мария<span class="code-tag">&lt;/td&gt;&lt;td&gt;</span>30<span class="code-tag">&lt;/td&gt;&lt;/tr&gt;</span>
                    <span class="code-tag">&lt;/tbody&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <tfoot> -->
<div class="modal fade" id="modal-tfoot" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;tfoot&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Нижняя часть таблицы — итоги, суммы, примечания.</p>
                <div class="code-example"><span class="code-tag">&lt;tfoot&gt;</span>
                    <span class="code-tag">&lt;tr&gt;&lt;td</span> <span class="code-attr">colspan</span>=<span class="code-value">"2"</span><span class="code-tag">&gt;</span>Всего: 2 человека<span class="code-tag">&lt;/td&gt;&lt;/tr&gt;</span>
                    <span class="code-tag">&lt;/tfoot&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!--                    МОДАЛКИ: ФОРМЫ                            -->
<!-- ============================================================ -->

<!-- МОДАЛКА: <form> -->
<div class="modal fade" id="modal-form" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;form&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Контейнер для создания форм. В него помещаются другие теги, с которыми взаимодействует пользователь.</p>
                <h6 class="fw-bold mt-3">Атрибуты</h6>
                <table class="attr-table">
                    <tr><th>Атрибут</th><th>Описание</th></tr>
                    <tr><td><code>action</code></td><td>Адрес скрипта-обработчика</td></tr>
                    <tr><td><code>method</code></td><td>Метод отправки: <code>get</code> / <code>post</code> (по умолчанию <code>get</code>)</td></tr>
                    <tr><td><code>novalidate</code></td><td>Отключает автоматическую проверку данных</td></tr>
                    <tr><td><code>enctype</code></td><td>Кодирование данных (только для <code>post</code>), например <code>multipart/form-data</code> для файлов</td></tr>
                </table>
                <div class="code-example"><span class="code-tag">&lt;form</span> <span class="code-attr">action</span>=<span class="code-value">"/submit"</span> <span class="code-attr">method</span>=<span class="code-value">"POST"</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;label</span> <span class="code-attr">for</span>=<span class="code-value">"name"</span><span class="code-tag">&gt;</span>Имя:<span class="code-tag">&lt;/label&gt;</span>
                    <span class="code-tag">&lt;input</span> <span class="code-attr">type</span>=<span class="code-value">"text"</span> <span class="code-attr">id</span>=<span class="code-value">"name"</span> <span class="code-attr">name</span>=<span class="code-value">"name"</span> <span class="code-attr">required</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;button</span> <span class="code-attr">type</span>=<span class="code-value">"submit"</span><span class="code-tag">&gt;</span>Отправить<span class="code-tag">&lt;/button&gt;</span>
                    <span class="code-tag">&lt;/form&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <fieldset> -->
<div class="modal fade" id="modal-fieldset" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;fieldset&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Логическая группировка связанных элементов формы (например, «Личные данные», «Контакты»). Отображается как рамка.</p>
                <h6 class="fw-bold mt-3">Атрибуты</h6>
                <table class="attr-table">
                    <tr><th>Атрибут</th><th>Описание</th></tr>
                    <tr><td><code>disabled</code></td><td>Делает все элементы внутри недоступными</td></tr>
                    <tr><td><code>name</code></td><td>Имя группы</td></tr>
                </table>
                <div class="code-example"><span class="code-tag">&lt;fieldset&gt;</span>
                    <span class="code-tag">&lt;legend&gt;</span>Пол<span class="code-tag">&lt;/legend&gt;</span>
                    <span class="code-tag">&lt;input</span> <span class="code-attr">type</span>=<span class="code-value">"radio"</span> <span class="code-attr">name</span>=<span class="code-value">"gender"</span><span class="code-tag">&gt;</span> М
                    <span class="code-tag">&lt;input</span> <span class="code-attr">type</span>=<span class="code-value">"radio"</span> <span class="code-attr">name</span>=<span class="code-value">"gender"</span><span class="code-tag">&gt;</span> Ж
                    <span class="code-tag">&lt;/fieldset&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <legend> -->
<div class="modal fade" id="modal-legend" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;legend&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Подпись / заголовок для группы элементов внутри <span class="highlight">&lt;fieldset&gt;</span>. Размещается <strong>первым</strong> внутри <span class="highlight">&lt;fieldset&gt;</span>.</p>
                <div class="code-example"><span class="code-tag">&lt;fieldset&gt;</span>
                    <span class="code-tag">&lt;legend&gt;</span>Контактные данные<span class="code-tag">&lt;/legend&gt;</span>
                    <span class="code-comment">&lt;!-- поля формы --&gt;</span>
                    <span class="code-tag">&lt;/fieldset&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <label> -->
<div class="modal fade" id="modal-label" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;label&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Текстовая подпись к элементам формы (<span class="highlight">&lt;input&gt;</span>, <span class="highlight">&lt;textarea&gt;</span>, <span class="highlight">&lt;select&gt;</span>). Связь через атрибуты <code>for</code> (у label) и <code>id</code> (у input) с одинаковым значением.</p>
                <div class="code-example"><span class="code-tag">&lt;label</span> <span class="code-attr">for</span>=<span class="code-value">"login"</span><span class="code-tag">&gt;</span>Логин:<span class="code-tag">&lt;/label&gt;</span>
                    <span class="code-tag">&lt;input</span> <span class="code-attr">type</span>=<span class="code-value">"text"</span> <span class="code-attr">id</span>=<span class="code-value">"login"</span><span class="code-tag">&gt;</span></div>
                <div class="note-box"><strong>⚠ Зачем:</strong> клик по label активирует поле — удобно и для пользователей, и для скринридеров.</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <input> -->
<div class="modal fade" id="modal-input" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;input&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Интерактивный элемент формы для ввода текста, выбора параметров, отправки. Одиночный тег. Связь с <span class="highlight">&lt;label&gt;</span> через <code>for="login"</code> / <code>id="login"</code>.</p>

                <h6 class="fw-bold mt-3">Основные атрибуты</h6>
                <table class="attr-table">
                    <tr><th>Атрибут</th><th>Описание</th></tr>
                    <tr><td><code>name</code></td><td>Имя для сервера при отправке</td></tr>
                    <tr><td><code>type</code></td><td>Тип поля (см. таблицу ниже)</td></tr>
                    <tr><td><code>required</code></td><td>Обязательное поле</td></tr>
                    <tr><td><code>disabled</code></td><td>Недоступен для выбора</td></tr>
                    <tr><td><code>readonly</code></td><td>Только для чтения (можно выделить и скопировать)</td></tr>
                    <tr><td><code>placeholder</code></td><td>Текст-подсказка (исчезает при вводе)</td></tr>
                    <tr><td><code>value</code></td><td>Значение по умолчанию</td></tr>
                    <tr><td><code>inputmode</code></td><td>Тип клавиатуры на мобильных</td></tr>
                    <tr><td><code>autocomplete</code></td><td>Автозаполнение</td></tr>
                    <tr><td><code>autofocus</code></td><td>Автоматический фокус при загрузке</td></tr>
                    <tr><td><code>form</code></td><td>Связь с формой по её <code>id</code></td></tr>
                    <tr><td><code>minlength / maxlength</code></td><td>Мин/макс длина ввода</td></tr>
                    <tr><td><code>size</code></td><td>Ширина поля в символах</td></tr>
                    <tr><td><code>pattern</code></td><td>Регулярное выражение для проверки</td></tr>
                    <tr><td><code>spellcheck</code></td><td>Проверка орфографии</td></tr>
                </table>

                <h6 class="fw-bold mt-3">Типы (type)</h6>
                <table class="attr-table">
                    <tr><th>type</th><th>Описание</th></tr>
                    <tr><td><code>text</code></td><td>Обычное текстовое поле</td></tr>
                    <tr><td><code>email</code></td><td>Email — проверка формата, на телефоне — клавиатура с @</td></tr>
                    <tr><td><code>url</code></td><td>URL — проверка формата</td></tr>
                    <tr><td><code>tel</code></td><td>Телефон — автоклавиатура с цифрами (без проверки)</td></tr>
                    <tr><td><code>search</code></td><td>Поле поиска</td></tr>
                    <tr><td><code>number</code></td><td>Числа со стрелками вверх/вниз</td></tr>
                    <tr><td><code>password</code></td><td>Пароль (символы скрыты)</td></tr>
                    <tr><td><code>date</code></td><td>Календарь (дата)</td></tr>
                    <tr><td><code>datetime-local</code></td><td>Дата + время</td></tr>
                    <tr><td><code>month</code></td><td>Выбор месяца</td></tr>
                    <tr><td><code>week</code></td><td>Выбор недели</td></tr>
                    <tr><td><code>time</code></td><td>Выбор времени</td></tr>
                    <tr><td><code>color</code></td><td>Палитра цветов</td></tr>
                    <tr><td><code>file</code></td><td>Загрузка файла (с <code>multiple</code> — несколько)</td></tr>
                    <tr><td><code>checkbox</code></td><td>Флажок (несколько вариантов)</td></tr>
                    <tr><td><code>radio</code></td><td>Переключатель (один из группы)</td></tr>
                    <tr><td><code>range</code></td><td>Ползунок (нужны <code>min</code> и <code>max</code>)</td></tr>
                    <tr><td><code>submit</code></td><td>Кнопка отправки</td></tr>
                    <tr><td><code>hidden</code></td><td>Скрытое поле</td></tr>
                </table>

                <div class="code-example"><span class="code-tag">&lt;input</span> <span class="code-attr">type</span>=<span class="code-value">"email"</span> <span class="code-attr">name</span>=<span class="code-value">"email"</span> <span class="code-attr">placeholder</span>=<span class="code-value">"mail@example.com"</span> <span class="code-attr">required</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;input</span> <span class="code-attr">type</span>=<span class="code-value">"range"</span> <span class="code-attr">min</span>=<span class="code-value">"0"</span> <span class="code-attr">max</span>=<span class="code-value">"100"</span> <span class="code-attr">value</span>=<span class="code-value">"50"</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;input</span> <span class="code-attr">type</span>=<span class="code-value">"file"</span> <span class="code-attr">name</span>=<span class="code-value">"avatar"</span> <span class="code-attr">accept</span>=<span class="code-value">"image/*"</span> <span class="code-attr">multiple</span><span class="code-tag">&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <textarea> -->
<div class="modal fade" id="modal-textarea" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;textarea&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Многострочное поле ввода.</p>
                <h6 class="fw-bold mt-3">Атрибуты</h6>
                <table class="attr-table">
                    <tr><th>Атрибут</th><th>Описание</th></tr>
                    <tr><td><code>required</code></td><td>Обязательное поле</td></tr>
                    <tr><td><code>disabled</code></td><td>Недоступен</td></tr>
                    <tr><td><code>readonly</code></td><td>Только для чтения</td></tr>
                    <tr><td><code>placeholder</code></td><td>Текст-подсказка</td></tr>
                    <tr><td><code>minlength / maxlength</code></td><td>Мин/макс длина</td></tr>
                    <tr><td><code>pattern</code></td><td>Регулярное выражение</td></tr>
                    <tr><td><code>spellcheck</code></td><td>Проверка орфографии</td></tr>
                    <tr><td><code>rows</code></td><td>Видимая высота (кол-во строк)</td></tr>
                    <tr><td><code>cols</code></td><td>Видимая ширина (кол-во символов)</td></tr>
                    <tr><td><code>wrap</code></td><td>Перенос длинных строк: <code>soft</code> / <code>hard</code></td></tr>
                </table>
                <div class="code-example"><span class="code-tag">&lt;textarea</span> <span class="code-attr">name</span>=<span class="code-value">"comment"</span> <span class="code-attr">rows</span>=<span class="code-value">"5"</span> <span class="code-attr">cols</span>=<span class="code-value">"40"</span> <span class="code-attr">placeholder</span>=<span class="code-value">"Ваш отзыв..."</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;/textarea&gt;</span></div>
                <div class="note-box"><strong>⚠ Важно:</strong> у <span class="highlight">&lt;textarea&gt;</span> нет атрибута <code>value</code> — текст по умолчанию пишется <strong>между открывающим и закрывающим тегами</strong>.</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <select> -->
<div class="modal fade" id="modal-select" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;select&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Выпадающий список для выбора одного или нескольких значений. Содержит дочерние элементы <span class="highlight">&lt;option&gt;</span>.</p>
                <h6 class="fw-bold mt-3">Атрибуты</h6>
                <table class="attr-table">
                    <tr><th>Атрибут</th><th>Описание</th></tr>
                    <tr><td><code>required</code></td><td>Обязательный выбор</td></tr>
                    <tr><td><code>disabled</code></td><td>Недоступен</td></tr>
                    <tr><td><code>multiple</code></td><td>Позволяет выбрать несколько пунктов</td></tr>
                    <tr><td><code>size</code></td><td>Количество видимых опций</td></tr>
                </table>
                <div class="code-example"><span class="code-tag">&lt;select</span> <span class="code-attr">name</span>=<span class="code-value">"city"</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;option</span> <span class="code-attr">value</span>=<span class="code-value">"msk"</span><span class="code-tag">&gt;</span>Москва<span class="code-tag">&lt;/option&gt;</span>
                    <span class="code-tag">&lt;option</span> <span class="code-attr">value</span>=<span class="code-value">"spb"</span><span class="code-tag">&gt;</span>Санкт-Петербург<span class="code-tag">&lt;/option&gt;</span>
                    <span class="code-tag">&lt;/select&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <option> -->
<div class="modal fade" id="modal-option" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;option&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Отдельный пункт списка внутри <span class="highlight">&lt;select&gt;</span> или <span class="highlight">&lt;datalist&gt;</span>. Обязательный атрибут <code>value</code> — для распознавания сервером выбора пользователя.</p>
                <h6 class="fw-bold mt-3">Атрибуты</h6>
                <table class="attr-table">
                    <tr><th>Атрибут</th><th>Описание</th></tr>
                    <tr><td><code>value</code></td><td>Значение, отправляемое на сервер (обязательный)</td></tr>
                    <tr><td><code>selected</code></td><td>Пункт выбран по умолчанию</td></tr>
                    <tr><td><code>disabled</code></td><td>Недоступен для выбора</td></tr>
                </table>
                <div class="code-example"><span class="code-tag">&lt;option</span> <span class="code-attr">value</span>=<span class="code-value">"msk"</span> <span class="code-attr">selected</span><span class="code-tag">&gt;</span>Москва<span class="code-tag">&lt;/option&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <optgroup> -->
<div class="modal fade" id="modal-optgroup" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;optgroup&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Группировка связанных <span class="highlight">&lt;option&gt;</span> внутри <span class="highlight">&lt;select&gt;</span>.</p>
                <h6 class="fw-bold mt-3">Атрибуты</h6>
                <table class="attr-table">
                    <tr><th>Атрибут</th><th>Описание</th></tr>
                    <tr><td><code>label</code></td><td>Название группы (обязательный)</td></tr>
                    <tr><td><code>disabled</code></td><td>Отключает всю группу</td></tr>
                </table>
                <div class="code-example"><span class="code-tag">&lt;select</span> <span class="code-attr">name</span>=<span class="code-value">"city"</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;optgroup</span> <span class="code-attr">label</span>=<span class="code-value">"Россия"</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;option</span> <span class="code-attr">value</span>=<span class="code-value">"msk"</span><span class="code-tag">&gt;</span>Москва<span class="code-tag">&lt;/option&gt;</span>
                    <span class="code-tag">&lt;option</span> <span class="code-attr">value</span>=<span class="code-value">"spb"</span><span class="code-tag">&gt;</span>СПб<span class="code-tag">&lt;/option&gt;</span>
                    <span class="code-tag">&lt;/optgroup&gt;</span>
                    <span class="code-tag">&lt;optgroup</span> <span class="code-attr">label</span>=<span class="code-value">"Европа"</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;option</span> <span class="code-attr">value</span>=<span class="code-value">"paris"</span><span class="code-tag">&gt;</span>Париж<span class="code-tag">&lt;/option&gt;</span>
                    <span class="code-tag">&lt;/optgroup&gt;</span>
                    <span class="code-tag">&lt;/select&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <button> -->
<div class="modal fade" id="modal-button" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;button&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Кликабельная кнопка.</p>
                <h6 class="fw-bold mt-3">Типы (type)</h6>
                <table class="attr-table">
                    <tr><th>Значение</th><th>Описание</th></tr>
                    <tr><td><code>button</code></td><td>Обычная кнопка для запуска скриптов (без перезагрузки)</td></tr>
                    <tr><td><code>submit</code></td><td>Отправка формы на сервер (внутри <span class="highlight">&lt;form&gt;</span>)</td></tr>
                    <tr><td><code>reset</code></td><td>Сброс формы к значениям по умолчанию (внутри <span class="highlight">&lt;form&gt;</span>)</td></tr>
                </table>
                <div class="code-example"><span class="code-tag">&lt;button</span> <span class="code-attr">type</span>=<span class="code-value">"button"</span> <span class="code-attr">onclick</span>=<span class="code-value">"alert('Привет!')"</span><span class="code-tag">&gt;</span>Нажми<span class="code-tag">&lt;/button&gt;</span>
                    <span class="code-tag">&lt;button</span> <span class="code-attr">type</span>=<span class="code-value">"submit"</span><span class="code-tag">&gt;</span>Отправить<span class="code-tag">&lt;/button&gt;</span></div>
                <div class="note-box"><strong>⚠ Важно:</strong> всегда указывай <code>type</code> — по умолчанию внутри <span class="highlight">&lt;form&gt;</span> кнопка имеет тип <code>submit</code>.</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!--               МОДАЛКИ: СТРУКТУРА СТРАНИЦЫ                    -->
<!-- ============================================================ -->

<!-- МОДАЛКА: <header> -->
<div class="modal fade" id="modal-header" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;header&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Верхняя часть страницы (шапка сайта) или отдельного раздела. Может содержать логотип, навигацию, заголовок.</p>
                <div class="code-example"><span class="code-tag">&lt;header&gt;</span>
                    <span class="code-tag">&lt;h1&gt;</span>Мой сайт<span class="code-tag">&lt;/h1&gt;</span>
                    <span class="code-tag">&lt;nav&gt;</span>...<span class="code-tag">&lt;/nav&gt;</span>
                    <span class="code-tag">&lt;/header&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <footer> -->
<div class="modal fade" id="modal-footer" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;footer&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Нижняя часть сайта (подвал): контакты, копирайт, ссылки на соцсети.</p>
                <div class="code-example"><span class="code-tag">&lt;footer&gt;</span>
                    <span class="code-tag">&lt;p&gt;</span>© 2026 Пособник<span class="code-tag">&lt;/p&gt;</span>
                    <span class="code-tag">&lt;/footer&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <main> -->
<div class="modal fade" id="modal-main" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;main&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Основная часть страницы, несущая <strong>главный смысл</strong>. Может быть <strong>только один</strong> на странице.</p>
                <div class="note-box"><strong>⚠ Важно:</strong> <span class="highlight">&lt;main&gt;</span> не должен находиться внутри <span class="highlight">&lt;header&gt;</span>, <span class="highlight">&lt;footer&gt;</span>, <span class="highlight">&lt;nav&gt;</span>, <span class="highlight">&lt;aside&gt;</span> или <span class="highlight">&lt;article&gt;</span>.</div>
                <div class="code-example"><span class="code-tag">&lt;main&gt;</span>
                    <span class="code-tag">&lt;h1&gt;</span>Заголовок страницы<span class="code-tag">&lt;/h1&gt;</span>
                    <span class="code-tag">&lt;p&gt;</span>Главный контент...<span class="code-tag">&lt;/p&gt;</span>
                    <span class="code-tag">&lt;/main&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <section> -->
<div class="modal fade" id="modal-section" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;section&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Группировка логически связанных блоков контента с <strong>общей темой</strong> (статьи, новости, контакты, каталог). Теги можно вкладывать друг в друга.</p>
                <div class="code-example"><span class="code-tag">&lt;section&gt;</span>
                    <span class="code-tag">&lt;h2&gt;</span>О нас<span class="code-tag">&lt;/h2&gt;</span>
                    <span class="code-tag">&lt;p&gt;</span>...<span class="code-tag">&lt;/p&gt;</span>
                    <span class="code-tag">&lt;/section&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <article> -->
<div class="modal fade" id="modal-article" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;article&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Самостоятельный, <strong>независимый фрагмент контента</strong>: карточка товара, новость, рекламный баннер, виджет. Может быть извлечён и использован отдельно.</p>
                <div class="code-example"><span class="code-tag">&lt;article&gt;</span>
                    <span class="code-tag">&lt;h3&gt;</span>Заголовок новости<span class="code-tag">&lt;/h3&gt;</span>
                    <span class="code-tag">&lt;p&gt;</span>Текст новости...<span class="code-tag">&lt;/p&gt;</span>
                    <span class="code-tag">&lt;/article&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА: <aside> -->
<div class="modal fade" id="modal-aside" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;aside&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Дополнительный контент, <strong>косвенно связанный</strong> с основным: боковая колонка, блок с новостями, фильтрация, реклама.</p>
                <div class="code-example"><span class="code-tag">&lt;aside&gt;</span>
                    <span class="code-tag">&lt;h3&gt;</span>Похожие статьи<span class="code-tag">&lt;/h3&gt;</span>
                    <span class="code-tag">&lt;ul&gt;</span>...<span class="code-tag">&lt;/ul&gt;</span>
                    <span class="code-tag">&lt;/aside&gt;</span></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!--                    МОДАЛКА: SVG                              -->
<!-- ============================================================ -->

<!-- МОДАЛКА: <svg> -->
<div class="modal fade" id="modal-svg" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">&lt;svg&gt;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Масштабируемая векторная графика. Через <span class="highlight">&lt;svg&gt;</span> можно <strong>видоизменять изображения</strong> с помощью CSS и JS (в отличие от <span class="highlight">&lt;img&gt;</span>, где доступен только размер).</p>
                <h6 class="fw-bold mt-3">Атрибуты</h6>
                <table class="attr-table">
                    <tr><th>Атрибут</th><th>Описание</th></tr>
                    <tr><td><code>width / height</code></td><td>Размеры SVG</td></tr>
                    <tr><td><code>viewBox</code></td><td>Область просмотра (важно для адаптивности!)</td></tr>
                    <tr><td><code>xmlns</code></td><td>Пространство имён (обязательно)</td></tr>
                </table>
                <div class="code-example"><span class="code-tag">&lt;svg</span> <span class="code-attr">width</span>=<span class="code-value">"200"</span> <span class="code-attr">height</span>=<span class="code-value">"200"</span> <span class="code-attr">viewBox</span>=<span class="code-value">"0 0 200 200"</span> <span class="code-attr">xmlns</span>=<span class="code-value">"http://www.w3.org/2000/svg"</span><span class="code-tag">&gt;</span>
                    <span class="code-tag">&lt;circle</span> <span class="code-attr">cx</span>=<span class="code-value">"100"</span> <span class="code-attr">cy</span>=<span class="code-value">"100"</span> <span class="code-attr">r</span>=<span class="code-value">"80"</span> <span class="code-attr">fill</span>=<span class="code-value">"#6366f1"</span><span class="code-tag">/&gt;</span>
                    <span class="code-tag">&lt;text</span> <span class="code-attr">x</span>=<span class="code-value">"100"</span> <span class="code-attr">y</span>=<span class="code-value">"110"</span> <span class="code-attr">text-anchor</span>=<span class="code-value">"middle"</span> <span class="code-attr">fill</span>=<span class="code-value">"white"</span><span class="code-tag">&gt;</span>SVG<span class="code-tag">&lt;/text&gt;</span>
                    <span class="code-tag">&lt;/svg&gt;</span></div>
                <div class="note-box"><strong>⚠ Важно:</strong> всегда указывай <code>viewBox</code> — это делает SVG адаптивным.</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!--                МОДАЛКА: ГЛОБАЛЬНЫЕ АТРИБУТЫ                  -->
<!-- ============================================================ -->

<!-- МОДАЛКА: Глобальные атрибуты -->
<div class="modal fade" id="modal-global-attrs" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Глобальные атрибуты</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p><strong>Глобальный атрибут</strong> — тот, который можно применить к любому HTML-тегу.</p>
                <table class="attr-table">
                    <tr><th>Атрибут</th><th>Описание</th></tr>
                    <tr><td><code>class</code></td><td>Имя (или несколько имён) класса для связи с CSS и JS</td></tr>
                    <tr><td><code>id</code></td><td>Уникальный идентификатор (уникален на странице). Для якорей, связи label↔input, обращения из JS</td></tr>
                    <tr><td><code>title</code></td><td>Всплывающая подсказка при наведении курсора</td></tr>
                    <tr><td><code>hidden</code></td><td>Скрывает элемент из интерфейса, не удаляя код. Лучше скрывать через CSS</td></tr>
                    <tr><td><code>tabindex</code></td><td>Порядок фокуса при нажатии Tab</td></tr>
                    <tr><td><code>lang</code></td><td>Язык содержимого элемента</td></tr>
                    <tr><td><code>contenteditable</code></td><td>Делает элемент редактируемым прямо в браузере</td></tr>
                    <tr><td><code>spellcheck</code></td><td>Встроенная проверка орфографии (идеально для <span class="highlight">&lt;textarea&gt;</span>)</td></tr>
                    <tr><td><code>data-*</code></td><td>Произвольные данные для JS (например, <code>data-id="42"</code>)</td></tr>
                </table>

                <h6 class="fw-bold mt-4">Комментарии</h6>
                <p>HTML-комментарии не отображаются на странице, но видны в коде. Горячие клавиши: <code>Ctrl+/</code> или <code>Cmd+/</code>.</p>
                <div class="code-example"><span class="code-comment">&lt;!-- Это комментарий --&gt;</span>
                    <span class="code-tag">&lt;p&gt;</span>Этот текст увидит пользователь.<span class="code-tag">&lt;/p&gt;</span></div>

                <div class="note-box"><strong>💡 Совет:</strong> комментарии не должны содержать паролей, ключей API и другой чувствительной информации — они видны в исходном коде страницы.</div>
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
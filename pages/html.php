<!-- pages/html.html -->
<h1 class="html-main-title mb-4">Основные теги HTML</h1>

<!-- БЛОК «ОСНОВНЫЕ ТЕГИ» — теперь такая же секция, как остальные -->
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
        <li>пустые элементы — не имеют закрывающего тега и содержимого (например, <code>&lt;br&gt;</code>, <code>&lt;hr&gt;</code>,
            <code>&lt;img&gt;</code>)
        </li>
        <li>элементы с неформатированным текстом — содержат только текст без вложенных тегов</li>
        <li>элементы, выводящие неформатированный текст — отображают текст как есть (например, <code>&lt;pre&gt;</code>,
            <code>&lt;code&gt;</code>)
        </li>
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
                <p>Элементы, находящиеся внутри элемента <span class="highlight">&lt;html&gt;</span>, образуют дерево
                    документа, так называемую объектную модель документа, DOM (Document Object Model). При этом элемент
                    <span class="highlight">&lt;html&gt;</span> является корневым элементом.</p>

                <!-- Дерево DOM (SVG схема) -->
                <div class="dom-tree-container">
                    <svg width="600" height="320" viewBox="0 0 600 320">
                        <!-- Линии связей -->
                        <line x1="300" y1="30" x2="150" y2="80" stroke="#6366f1" stroke-width="2"/>
                        <line x1="300" y1="30" x2="450" y2="80" stroke="#6366f1" stroke-width="2"/>
                        <line x1="150" y1="105" x2="70" y2="155" stroke="#6366f1" stroke-width="2"/>
                        <line x1="150" y1="105" x2="150" y2="155" stroke="#6366f1" stroke-width="2"/>
                        <line x1="150" y1="105" x2="230" y2="155" stroke="#6366f1" stroke-width="2"/>
                        <line x1="450" y1="105" x2="310" y2="155" stroke="#6366f1" stroke-width="2"/>
                        <line x1="450" y1="105" x2="370" y2="155" stroke="#6366f1" stroke-width="2"/>
                        <line x1="450" y1="105" x2="430" y2="155" stroke="#6366f1" stroke-width="2"/>
                        <line x1="450" y1="105" x2="520" y2="155" stroke="#6366f1" stroke-width="2"/>
                        <line x1="370" y1="180" x2="370" y2="220" stroke="#6366f1" stroke-width="2"/>
                        <line x1="520" y1="180" x2="470" y2="220" stroke="#6366f1" stroke-width="2"/>
                        <line x1="520" y1="180" x2="520" y2="220" stroke="#6366f1" stroke-width="2"/>
                        <line x1="520" y1="180" x2="570" y2="220" stroke="#6366f1" stroke-width="2"/>
                        <line x1="470" y1="245" x2="470" y2="280" stroke="#6366f1" stroke-width="2"/>
                        <line x1="520" y1="245" x2="520" y2="280" stroke="#6366f1" stroke-width="2"/>
                        <line x1="570" y1="245" x2="570" y2="280" stroke="#6366f1" stroke-width="2"/>

                        <!-- Узлы -->
                        <rect x="260" y="10" width="80" height="30" rx="8" fill="#6366f1" stroke="#2712e5"
                              stroke-width="2"/>
                        <text x="300" y="30" text-anchor="middle" font-family="Courier New" font-size="14"
                              font-weight="bold" fill="#fff">html
                        </text>
                        <rect x="110" y="80" width="80" height="30" rx="8" fill="#6366f1" stroke="#2712e5"
                              stroke-width="2"/>
                        <text x="150" y="100" text-anchor="middle" font-family="Courier New" font-size="14"
                              font-weight="bold" fill="#fff">head
                        </text>
                        <rect x="410" y="80" width="80" height="30" rx="8" fill="#6366f1" stroke="#2712e5"
                              stroke-width="2"/>
                        <text x="450" y="100" text-anchor="middle" font-family="Courier New" font-size="14"
                              font-weight="bold" fill="#fff">body
                        </text>
                        <rect x="30" y="155" width="80" height="30" rx="8" fill="#6366f1" stroke="#2712e5"
                              stroke-width="2"/>
                        <text x="70" y="175" text-anchor="middle" font-family="Courier New" font-size="14"
                              font-weight="bold" fill="#fff">title
                        </text>
                        <rect x="110" y="155" width="80" height="30" rx="8" fill="#6366f1" stroke="#2712e5"
                              stroke-width="2"/>
                        <text x="150" y="175" text-anchor="middle" font-family="Courier New" font-size="14"
                              font-weight="bold" fill="#fff">link
                        </text>
                        <rect x="190" y="155" width="80" height="30" rx="8" fill="#6366f1" stroke="#2712e5"
                              stroke-width="2"/>
                        <text x="230" y="175" text-anchor="middle" font-family="Courier New" font-size="14"
                              font-weight="bold" fill="#fff">script
                        </text>
                        <rect x="270" y="155" width="80" height="30" rx="8" fill="#6366f1" stroke="#2712e5"
                              stroke-width="2"/>
                        <text x="310" y="175" text-anchor="middle" font-family="Courier New" font-size="14"
                              font-weight="bold" fill="#fff">h1
                        </text>
                        <rect x="330" y="155" width="80" height="30" rx="8" fill="#6366f1" stroke="#2712e5"
                              stroke-width="2"/>
                        <text x="370" y="175" text-anchor="middle" font-family="Courier New" font-size="14"
                              font-weight="bold" fill="#fff">p
                        </text>
                        <rect x="390" y="155" width="80" height="30" rx="8" fill="#6366f1" stroke="#2712e5"
                              stroke-width="2"/>
                        <text x="430" y="175" text-anchor="middle" font-family="Courier New" font-size="14"
                              font-weight="bold" fill="#fff">h2
                        </text>
                        <rect x="480" y="155" width="80" height="30" rx="8" fill="#6366f1" stroke="#2712e5"
                              stroke-width="2"/>
                        <text x="520" y="175" text-anchor="middle" font-family="Courier New" font-size="14"
                              font-weight="bold" fill="#fff">nav
                        </text>
                        <rect x="330" y="220" width="80" height="30" rx="8" fill="#6366f1" stroke="#2712e5"
                              stroke-width="2"/>
                        <text x="370" y="240" text-anchor="middle" font-family="Courier New" font-size="14"
                              font-weight="bold" fill="#fff">span
                        </text>
                        <rect x="430" y="220" width="80" height="30" rx="8" fill="#6366f1" stroke="#2712e5"
                              stroke-width="2"/>
                        <text x="470" y="240" text-anchor="middle" font-family="Courier New" font-size="14"
                              font-weight="bold" fill="#fff">li
                        </text>
                        <rect x="480" y="220" width="80" height="30" rx="8" fill="#6366f1" stroke="#2712e5"
                              stroke-width="2"/>
                        <text x="520" y="240" text-anchor="middle" font-family="Courier New" font-size="14"
                              font-weight="bold" fill="#fff">li
                        </text>
                        <rect x="530" y="220" width="80" height="30" rx="8" fill="#6366f1" stroke="#2712e5"
                              stroke-width="2"/>
                        <text x="570" y="240" text-anchor="middle" font-family="Courier New" font-size="14"
                              font-weight="bold" fill="#fff">li
                        </text>
                        <rect x="430" y="280" width="80" height="30" rx="8" fill="#6366f1" stroke="#2712e5"
                              stroke-width="2"/>
                        <text x="470" y="300" text-anchor="middle" font-family="Courier New" font-size="14"
                              font-weight="bold" fill="#fff">a
                        </text>
                        <rect x="480" y="280" width="80" height="30" rx="8" fill="#6366f1" stroke="#2712e5"
                              stroke-width="2"/>
                        <text x="520" y="300" text-anchor="middle" font-family="Courier New" font-size="14"
                              font-weight="bold" fill="#fff">a
                        </text>
                        <rect x="530" y="280" width="80" height="30" rx="8" fill="#6366f1" stroke="#2712e5"
                              stroke-width="2"/>
                        <text x="570" y="300" text-anchor="middle" font-family="Courier New" font-size="14"
                              font-weight="bold" fill="#fff">a
                        </text>
                    </svg>
                </div>

                <p>Для полного понимания структуры элементов, рассмотрим "родственные отношения" между ними. Отношения
                    между множественными вложенными элементами подразделяются на родительские, дочерние и
                    сестринские.</p>

                <ul class="relations-list">
                    <li><strong>Предок</strong> — элемент, который заключает в себе другие элементы. На картинке этим
                        элементом является тег <span class="highlight">&lt;html&gt;</span>. В то же время элемент <span
                                class="highlight">&lt;body&gt;</span> является предком для всех содержащихся в нем
                        элементов: <span class="highlight">&lt;h1&gt;</span>, <span class="highlight">&lt;p&gt;</span>,
                        <span class="highlight">&lt;span&gt;</span>, <span class="highlight">&lt;nav&gt;</span> и т.д.
                    </li>
                    <li><strong>Потомок</strong> — элемент, расположенный внутри одного или более типов элементов.
                        Например, <span class="highlight">&lt;body&gt;</span> является потомком <span class="highlight">&lt;html&gt;</span>,
                        а элемент <span class="highlight">&lt;p&gt;</span> является потомком одновременно для <span
                                class="highlight">&lt;body&gt;</span> и <span class="highlight">&lt;html&gt;</span>.
                    </li>
                    <li><strong>Родительский элемент</strong> — элемент, связанный с другими элементами более низкого
                        уровня, и находящийся на дереве выше их. На рисунке выше <span
                                class="highlight">&lt;html&gt;</span> является родительским только для <span
                                class="highlight">&lt;head&gt;</span> и <span class="highlight">&lt;body&gt;</span>.
                        Элемент <span class="highlight">&lt;p&gt;</span> является родительским только для <span
                                class="highlight">&lt;span&gt;</span>.
                    </li>
                    <li><strong>Дочерний элемент</strong> — элемент, непосредственно подчиненный другому элементу более
                        высокого уровня. На рисунке выше элементы <span class="highlight">&lt;h1&gt;</span>, <span
                                class="highlight">&lt;h2&gt;</span>, <span class="highlight">&lt;p&gt;</span> и <span
                                class="highlight">&lt;nav&gt;</span> являются дочерними по отношению к <span
                                class="highlight">&lt;body&gt;</span>.
                    </li>
                    <li><strong>Сестринский элемент</strong> — элемент, имеющий общий родительский элемент с
                        рассматриваемым, так называемые элементы одного уровня. На рисунке выше <span class="highlight">&lt;head&gt;</span>
                        и <span class="highlight">&lt;body&gt;</span> — элементы одного уровня, так же как и элементы
                        <span class="highlight">&lt;h1&gt;</span>, <span class="highlight">&lt;h2&gt;</span> и <span
                                class="highlight">&lt;p&gt;</span> являются между собой сестринскими.
                    </li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- Остальные модальные окна остаются без изменений, просто скопируйте их из вашего исходного файла -->
<!-- МОДАЛКА: <HTML>, <HEAD>, <TITLE>, <META>, <STYLE>, <LINK>, <SCRIPT>, <BODY>, <A>, <IMG>, <TABLE>, <FORM>, <INPUT>, <I>, <B>, <BR>, <NAV>, <VIDEO>, <BUTTON>, <MAIN>, <SVG> -->
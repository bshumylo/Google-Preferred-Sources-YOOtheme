# Google Preferred Sources для YOOtheme Pro (плагін Joomla!)

[English](README.md)

[![Release](https://img.shields.io/github/v/release/bshumylo/Google-Preferred-Sources-YOOtheme)](https://github.com/bshumylo/Google-Preferred-Sources-YOOtheme/releases/latest)
![Joomla](https://img.shields.io/badge/Joomla-5.x%20%7C%206.x-blue)
![PHP](https://img.shields.io/badge/PHP-8.1%2B-777bb4)
[![License](https://img.shields.io/badge/license-GPL--2.0--or--later-green)](LICENSE)

Системний плагін Joomla! 5 / 6, який додає елемент **Google «Пріоритетні джерела»** до конструктора сторінок [YOOtheme Pro](https://yootheme.com/page-builder). Бейдж веде читача до [інструмента налаштування джерел Google](https://www.google.com/preferences/source) з уже підставленим доменом, щоб він міг позначити ваш сайт як пріоритетне джерело в Google Пошуку (Top Stories, AI Mode, AI Overviews).

Довідка: [Google Search Central — Preferred sources](https://developers.google.com/search/docs/appearance/preferred-sources)

> Потрібен бейдж у звичайних статтях `com_content` без YOOtheme Pro? Використайте споріднений контент-плагін: [Joomla-Google-Preferred-Sources](https://github.com/bshumylo/Joomla-Google-Preferred-Sources). Розширення незалежні — див. [Обидва розширення разом](#обидва-розширення-разом).

## Можливості

- Рідний елемент конструктора YOOtheme Pro, в окремій групі **Bshumylo Extensions** у бібліотеці елементів.
- Офіційні зображення бейджа Google для 17 мов (світлий і темний стилі, retina-варіанти `@2x`); мова добирається автоматично за мовою сторінки з відкатом на англійську.
- Автоматичний світлий/темний бейдж за схемою кольорів відвідувача (`prefers-color-scheme`) або примусовий стиль.
- Поле **Domain** підтримує динамічний контент, тож його можна змапити на поле джерела всередині Grid, Slideshow чи будь-якого списку Dynamic Content.
- Ширина 80–676 px із явними атрибутами `width`/`height` (пропорція 338×106), щоб уникнути зсуву верстки, плюс `loading="lazy"` і `decoding="async"`.
- Стандартні опції конструктора: вирівнювання тексту (з брейкпоінтом і відкатом), відступи, максимальна ширина, блокове вирівнювання, анімація, видимість і повна вкладка **Advanced** (джерело, ID, класи, атрибути, власний CSS).
- Елемент згортається, якщо змаплений домен порожній або непридатний, — для неповних записів нічого не виводиться.
- Жодних зовнішніх залежностей і жодних мережевих запитів під час роботи.
- Переклади `en-GB` і `uk-UA` для частини на боці Joomla.

## Вимоги

- Joomla! 5.0 або 6.x
- YOOtheme Pro 4.x / 5.x (розроблено й перевірено на 5.0.37)
- PHP 8.1+

Без YOOtheme Pro плагін мовчить — жодних помилок і жодного виводу.

## Встановлення

1. Завантажте свіжий `plg_system_preferredsources_yootheme-x.y.z.zip` зі сторінки [Releases](../../releases).
2. В адмінці Joomla перейдіть до **Система → Встановлення → Розширення** і завантажте zip.
3. Перейдіть до **Система → Керування → Плагіни**, знайдіть **Система - Preferred Sources для YOOtheme Pro** і ввімкніть його.
4. Якщо елемент не з'явився одразу, очистіть кеш YOOtheme (**Система → Очистити кеш** або видаліть `templates/yootheme/cache`).

Сам плагін не має налаштувань — усе задається на елементі.

## Оновлення

Joomla пропонує нові випуски в **Система → Оновлення → Розширення** (натисніть **Перевірити оновлення**). Примітки до випуску відкриваються кнопкою журналу змін у **Система → Керування → Розширення**. Сервер оновлень — [`update.xml`](update.xml), примітки беруться з [`changelog.xml`](changelog.xml); обидва файли віддаються з цього репозиторію.

## Використання

У конструкторі YOOtheme Pro додайте **Google Preferred Sources** із групи **Bshumylo Extensions**.

| Опція | Типово | Опис |
| --- | --- | --- |
| Domain | *(порожньо)* | Домен, підставлений в інструмент Google. Порожньо = домен поточного сайту. Підтримує динамічний контент. |
| Badge Language | Automatic | За мовою сторінки або фіксовано одна з 17 доступних мов. |
| Badge Style | Automatic | За темною/світлою темою відвідувача або примусово світлий / темний. |
| Badge Width | 240 | Ширина в пікселях, 80–676 (рідна ширина зображення — 338 px). |
| Link Target | Open in a new window | Додає `target="_blank" rel="noopener noreferrer"`. |
| Image Alt | *(порожньо)* | Перевизначає типовий alt-текст. Підтримує динамічний контент. |

Решта — вирівнювання, відступи, максимальна ширина, анімація, видимість, ID, класи, власний CSS — зі стандартних полів конструктора.

У полі **Domain** приймаються повні URL і зводяться до хоста: `https://example.com/news/1` стає `example.com`.

### Динамічний контент і згортання

Порожній **Domain** означає «взяти домен поточного сайту». Значення без хоста — порожнє змаплене поле або відносний URL, як-от джерело *Site → Page URL*, що дає `/en/blog`, — натомість згортає елемент: нічого не рендериться, а конструктор прибирає порожню колонку й рядок. Так само поводиться штатний елемент Image без зображення. Якщо змаплений бейдж несподівано зник — перевірте, чи поле джерела справді містить хост; за потреби приберіть зайвий префікс фільтром **Search / Replace** у налаштуваннях мапінгу.

### Гачки для власного CSS

Поле **Advanced → CSS** автоматично префіксує ці селектори:

| Селектор | Елемент |
| --- | --- |
| `.el-element` | обгортка `<div>` |
| `.el-link` | `<a>` навколо бейджа |
| `.el-image` | `<img>` бейджа |

Обгортка також має статичний клас `uk-preferredsource` для стилізації на рівні сайту.

## Обидва розширення разом

`plg_content_preferredsources` і цей плагін повністю незалежні — окремий код, окремі медіа, окремі налаштування. Якщо встановлені обидва **і** в контент-плагіна задана автоматична позиція **і** ваш шаблон YOOtheme мапить відповідне псевдополе (*After Display Title* / *Before Display Content* / *After Display Content*), бейдж може продублюватися. Або поставте в контент-плагіні автопозицію *Не виводити автоматично*, або не мапте це псевдополе.

## Навіщо окреме розширення

Коли стаття рендериться шаблоном YOOtheme Pro, рідні лейаути `com_content` не виконуються, тож автоматичні позиції контент-плагіна (`onContentAfterTitle` / `onContentBeforeDisplay` / `onContentAfterDisplay`) спрацьовують лише тоді, коли в шаблоні змаплене відповідне псевдополе. Розміщення бейджа окремим елементом явне, працює на будь-якій сторінці — не тільки на статтях — і підтримує динамічний контент.

## Розробка

```bash
# тести логіки, без Joomla і без YOOtheme
php tests/standalone_logic_test.php

# інтеграційний тест на реальному коді YOOtheme Pro
php tests/yootheme_render_test.php /шлях/до/yootheme_j_5.x.x.zip

# збірка інсталяційного zip у dist/
bash build/build.sh          # або: pwsh build/build.ps1
```

Випуски автоматизовано: коли нова `<version>` потрапляє в `main` (разом з оновленими `update.xml` і `changelog.xml`), CI сам створює тег `vX.Y.Z` і GitHub-реліз із zip. Можна також надіслати відповідний тег `vX.Y.Z`.

Інтеграційний тест розпаковує пакет YOOtheme Pro у тимчасове дерево сайту, піднімає справжній контейнер YOOtheme, реєструє елемент точно так, як це робить плагін, і рендерить реальний лейаут конструктора. Див. [tests/README.md](tests/README.md).

Пакет YOOtheme Pro комерційний і не входить до репозиторію. CI виконує інтеграційний тест лише за наявності секрету `YOOTHEME_PACKAGE_B64`.

## Структура розширення

```
preferredsources_yootheme.xml        маніфест (type="plugin" group="system")
services/provider.php                DI-провайдер
src/Extension/…                      onAfterInitialise → Builder::addTypePath()
src/BadgeHelper.php                  чиста логіка бейджа, без залежностей від фреймворків
elements/preferredsource/            element.php + шаблони render/content
media/badges/<lang>/…                зображення бейджа Google, 17 мов
media/icons/…                        іконки елемента для бібліотеки конструктора
language/{en-GB,uk-UA}/…             переклади Joomla
```

## Торгові марки

Google і логотип Google — торгові марки Google LLC. Зображення бейджа надані Google для власників сайтів, щоб просувати функцію пріоритетних джерел; тут вони включені без змін. Проєкт не пов'язаний із Google LLC чи YOOtheme GmbH і не схвалений ними.

## Історія змін

Див. [CHANGELOG.md](CHANGELOG.md).

## Автор

**Bohdan Shumylo** — [github.com/bshumylo](https://github.com/bshumylo)

## Ліцензія

GNU General Public License v2.0 або пізнішої — див. [LICENSE](LICENSE).

© 2026 Bohdan Shumylo

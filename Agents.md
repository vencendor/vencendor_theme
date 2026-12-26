# Тема Vencendor

Классическая WordPress-тема. Основные правки в этом проекте относятся к лендингам и общей навигации. Страницы, записи и архивы используют собственные шаблоны WordPress.

## Как выбирается язык

- `functions.php` обрабатывает адреса `/it/`, `/en/` и `/ru/`. Они сохраняют cookie `userlanguage` на час и перенаправляют на `/`. На следующем запросе тема переключает локаль на `it_IT`, `en_US` или `ru_RU`. Без cookie используется локаль WordPress.
- `header.php` подключает нужный `template-parts/index-landing-top-{it,en,ru}.php` по `get_locale()`, когда главная одновременно является страницей записей (`is_front_page() && is_home()`). Файл `index-landing-top.php` без языкового суффикса в этой ветке не подключается.
- Общие логотип, меню и переключатель языка находятся в `template-parts/site-navigation.php` и `template-parts/site-logo.php`. При изменении секций сверяйте якоря меню.

## Где править лендинги

- **Итальянский.** `template-parts/index-landing-top-it.php` собирает верхние секции и содержит Chi sono и Competenze. Первый экран и приложения находятся в `landing-intro.php`, компании в `landing-companies.php`, принципы работы в `landing-principles.php`. Все эти файлы лежат в `template-parts/`.
- **Блог и контакты на итальянской главной.** `index.php` подключает `template-parts/landing-blog.php` и `template-parts/landing-contact.php`. В `inc/landing.php` находятся условие выбора итальянского лендинга и обработчик контактной формы. `footer.php` выводит компактный подвал для этой версии.
- **Английский и русский.** `template-parts/index-landing-top-en.php` и `template-parts/index-landing-top-ru.php` используют прежнюю разметку и выводят портфолио через `front-portfolio.php`. Для блока блога `index.php` использует `template-parts/front-blog.php`.
- **Стили и эффекты.** `css/landing.css` оформляет обновлённый лендинг и общую навигацию. `js/landing.js` рисует частицы на итальянской главной. Прежние блоки используют `style.css`, `css/style-responsive.css` и `js/script.js`.

## Проверка

Проверяйте изменения на [vencendor.local](http://vencendor.local/) с выбранным языком. Для общих файлов проверьте также внутреннюю страницу. Меняйте нужную языковую версию в пределах папки темы. Команды запускайте через `rtk`.

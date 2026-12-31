# InstantPRO 1.0.1

**InstantPRO** — система управления сайтом на основе [InstantCMS](https://instantcms.ru). Разрабатывается студией «Студия Hive». Распространяется по лицензии GNU/GPL v2.

[![Лицензия](https://img.shields.io/badge/License-GPL%20v2-blue.svg)](./LICENSE)

## Возможности

* любые типы контента;
* пользователи, группы и гибкая настройка прав доступа;
* удобная панель администратора;
* шаблоны, виджеты и дополнения;
* инструменты SEO;
* адаптивный шаблон для мобильных устройств;
* многоязычный интерфейс.

## Системные требования

* PHP 7.4 – 8.4;
* расширения PHP: `date`, `gd`, `json`, `mbstring`, `mysqli`, `session`, `filter`, `fileinfo` (дополнительно: `curl`, `zip`, `ftp`, `imagick`, `redis`, `memcache`/`memcached`);
* MySQL 5.7 или новее либо MariaDB;
* Apache с `mod_rewrite` (или `FallbackResource`) либо Nginx с правилами из `.htaccess`.

## Установка

1. Скачайте чистый архив `InstantPRO-1.0.1.zip` из раздела релизов и распакуйте его в корневую папку сайта.
2. Создайте базу данных MySQL или MariaDB.
3. Откройте адрес сайта в браузере и следуйте шагам установщика.

## Документация

* [История изменений](CHANGELOG.md)
* [Журнал найденных и исправленных ошибок](docs/BUGS.md)

## Лицензия

InstantPRO распространяется на условиях лицензии GNU General Public License версии 2. Текст лицензии: [LICENSE](./LICENSE), [license.ru.txt](./license.ru.txt), [license.en.txt](./license.en.txt).

InstantPRO создан на основе InstantCMS (`instantcms.ru`). Авторские права исходного кода InstantCMS принадлежат его разработчикам. Список сторонних библиотек приведён в файле [credits.txt](./credits.txt).

## Разработчик

Студия Hive

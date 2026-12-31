# Журнал ошибок и исправлений (`InstantPRO`)

Здесь фиксируются найденные проблемы, причины, способы исправления и вопросы, требующие решения перед будущими выпусками.

---

## Выпуск `1.0.1` (31.12.2026)

Проведён полный аудит всех **2 131** PHP-файла на **PHP 8.4.29** (`php -d error_reporting=-1 -d display_errors=1 -l` и живой smoke-тест библиотек с `error_reporting(E_ALL)`).

### Исправлено

1. **Неявные `nullable`-параметры в `ScssPhp` (`1.13.0`) — PHP 8.4 `Deprecated`**
   - **Проблема:** в PHP 8.4 параметры вида `Type $param = null` без явного `?Type` вызывают предупреждение `Deprecated: Implicitly marking parameter ... as nullable is deprecated`.
   - **Где найдено (5 файлов, 10 сигнатур):**
     - `system/libs/scssphp/Compiler.php` — `multiplyMedia()` (стр. 5055), `pushEnv()` (стр. 5147), `set()` (стр. 5211), `get()` (стр. 5317), `has()` (стр. 5382);
     - `system/libs/scssphp/Formatter.php` — `format()` (стр. 275);
     - `system/libs/scssphp/Node/Number.php` — `output()` (стр. 581);
     - `system/libs/scssphp/Parser.php` — `__construct()` (стр. 143, параметры `$cache` и `$logger`);
     - `system/libs/scssphp/Warn.php` — `setCallback()` (стр. 62).
   - **Решение:** добавлено явное указание nullable-типа (`?Environment`, `?Block`, `?SourceMapGenerator`, `?Compiler`, `?Cache`, `?LoggerInterface`, `?callable`).

2. **Передача результата функции по ссылке в `string_iptobin()`**
   - **Проблема:** в `system/libs/strings.helper.php` (стр. 949 и 951) выполнялось `return current(unpack('A4', inet_pton($ip)));` и `return current(unpack('A16', inet_pton($ip)));`. В PHP при строгом уровне ошибок это вызывает `Notice: Only variables should be passed by reference`, а при сбое `inet_pton()` / `unpack()` возвращает неожиданный результат.
   - **Решение:** результат `inet_pton()` и `unpack()` сначала сохраняется в переменные с проверкой на `false`, затем передаётся в `current()`; при ошибке возвращается `null`.

3. **Релизная гигиена и сборка дистрибутива**
   - **Проблема:** в `git archive` попадали `CHANGELOG.md`, документация и 11 вложенных `.gitignore`.
   - **Решение:** обновлены правила `export-ignore` в `.gitattributes` (исключены `/.gitattributes`, `/.gitignore`, `/.github`, `/CHANGELOG.md`, `/README.md`, `/docs`, `/tests`). Вложенные `.gitignore` не помечены `export-ignore`, чтобы не потерять пустые рабочие папки в Git — они удаляются сборочным скриптом при создании `InstantPRO-1.0.1.zip` с сохранением самих пустых каталогов (`cache/*`, `upload/*`, `install/externals/`, `templates/default/js/widgets_options/`, `update/current/package/`).

### Проверка состояния форума

- В репозитории `StudiaHive/InstantPRO` **отдельного встроенного компонента `forum` нет** (0 файлов).
- Обнаружены только текстовые упоминания слова «форум» в демо-правилах SQL (`install/languages/*/sql/*.sql`), языковая константа `LANG_CP_DASHBOARD_LINKS_FORUMS` и ссылка на внешний форум `http://instantcms.ru/forum/` в старом шаблоне админки `default`.
- Общение в базовой сборке реализовано через компоненты `comments`, `wall`, `messages`, `groups`, `subscriptions` и `forms`.

### Остаётся на дальнейшее согласование (не менялось в `1.0.1`)

1. **Внешние обращения и ссылки на `instantcms.ru`:** в `install/functions.php` и `system/controllers/admin/frontend.php` остались зашитый `ADDONS_API_KEY` и адрес `https://api.instantcms.ru/`, в `system/core/updater.php` — `https://upd.instantcms.ru/info/%s`, в `install/templates/main.php` и `index_resources.tpl.php` — внешние ссылки `instantcms.ru`.
2. **Старые пакеты обновлений `update/previous/`** (33 каталога от InstantCMS `2.10`–`2.18`): уточнить, нужно ли сохранять их в архиве стабильного релиза `InstantPRO`.
3. **Ограничение `unserialize()` (`allowed_classes`):** встречается в `system/core/cachememcache.php`, `cachememcached.php`, `cacheredis.php`, `system/libs/scssphp/Cache.php` и `Compiler.php`. Перед добавлением `allowed_classes` требуется проверить, сериализуются ли объекты в кеше.
4. **Минимальная версия PHP:** в `install/functions.php` оставлено `PHP_MIN_VERSION = '7.4.0'`. При отказе от поддержки PHP 7.4 нужно согласовать новую границу (`8.0` / `8.2` / `8.4`).
5. **Мелочи для будущих версий PHP:** `imagedestroy()` в `system/libs/qrcode/Renderer/PngRenderer.php:83` уже защищён условием `PHP_VERSION_ID < 80000` (на PHP 8.x не вызывается); `mcrypt_create_iv()` в `system/libs/google_authenticator.class.php:38` защищён проверкой `function_exists('random_bytes')`.
6. **Живое тестирование с MySQL/MariaDB:** локально сервер БД не установлен, поэтому установщик и HTTP-сценарии с базой в этой среде не прогонялись.

# Лабораторная работа №3. Laravel 12 + Laravel Mix

Здесь лежат только **файлы, которые нужно добавить в свежий проект Laravel**.
Структура папок совпадает со структурой проекта: копируй с заменой поверх проекта.

## 1. Установка инструментов (Windows, PowerShell)

```powershell
winget install OpenJS.NodeJS.LTS      # Node.js (если ещё нет)
winget install Git.Git                # Git
winget install Composer.Composer      # Composer
```
PHP 8.3 у тебя уже установлен (PHP.PHP.8.3). После установки **закрой и заново открой терминал** (или VS Code).

### Включение расширений PHP (обязательно!)
PHP из winget идёт без `php.ini`, а Laravel нужны расширения. Выполни один раз:

```powershell
$phpExe = (Get-ChildItem "$env:LOCALAPPDATA\Microsoft\WinGet\Packages" -Recurse -Filter php.exe | Select-Object -First 1).FullName
$phpDir = Split-Path $phpExe
Copy-Item "$phpDir\php.ini-development" "$phpDir\php.ini" -Force
(Get-Content "$phpDir\php.ini") `
  -replace '^;\s*extension_dir = "ext"', ('extension_dir = "' + $phpDir + '\ext"') `
  -replace '^;extension=(curl|fileinfo|gd|mbstring|openssl|pdo_sqlite|sqlite3|zip)\s*$', 'extension=$1' |
  Set-Content "$phpDir\php.ini" -Encoding ascii
php -m
```
В списке `php -m` должны быть: curl, fileinfo, gd, mbstring, openssl, pdo_sqlite, sqlite3, zip.

## 2. Создание проекта

```powershell
cd C:\Users\ivfed
composer create-project laravel/laravel:^12.0 turtles
cd turtles
git init
git add .
git commit -m "Laravel 12 init"
php artisan serve        # открой http://127.0.0.1:8000 — должна быть страница Laravel; остановить: Ctrl+C
```

## 3. Переход с Vite на Laravel Mix

```powershell
Remove-Item vite.config.js, resources\css\app.css, resources\js\bootstrap.js -ErrorAction SilentlyContinue
Remove-Item -Recurse -Force node_modules, package-lock.json -ErrorAction SilentlyContinue
```
Скопируй из архива в проект **с заменой**: `package.json`, `webpack.mix.js`, папки `app`, `database`, `public`, `resources`, `routes`.
Затем:

```powershell
npm install
composer require intervention/image
php artisan storage:link
php artisan migrate
php artisan db:seed
```

## 4. Сборка и запуск

```powershell
npm run dev      # одна сборка в public/js и public/css
npm run watch    # пересборка при изменении исходников (оставь окно открытым)
npm run prod     # минифицированная сборка
php artisan serve   # во втором терминале
```

## 5. Проверка через tinker

```powershell
php artisan tinker
```
```php
$t = App\Models\Turtle::create([
  'title' => '  тестовая черепаха ',
  'latin_name' => 'TESTUS   TURTLUS',
  'type' => 'Скрытошейная',
  'short_description' => 'Кратко',
  'full_description' => 'Полное описание',
  'discovered_at' => '17.05.2024',
]);
$t->title;          // "Тестовая черепаха"  (мутатор)
$t->latin_name;     // "Testus turtlus"     (мутатор)
$t->discovered_at;  // Carbon, 2024-05-17   (мутатор + cast)
$t->delete();       // soft delete
App\Models\Turtle::onlyTrashed()->count();
exit
```

## 6. Git

```powershell
git add .
git commit -m "Lab 3: turtles CRUD"
git remote add origin <ссылка на твой репозиторий>
git push -u origin main    # или master
```

## Если что-то не работает

- `could not find driver` — не включён `pdo_sqlite` в php.ini.
- `Class "Intervention\Image\Drivers\Gd\Driver" not found` — не выполнен `composer require intervention/image`.
- Картинки не показываются — не выполнен `php artisan storage:link`.
- Сидер не скачал картинки (сообщение-предупреждение) — нет интернета или Wikimedia отдал ошибку; загрузи картинки через «Редактировать».
- Ошибка Mix про `sass`/`sass-loader` — выполни `npm install` ещё раз; версии закреплены в package.json.
- Предупреждения Sass про `@import` и `legacy-js-api` — безвредны.

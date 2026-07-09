# 🐾 Zoo Site — Демо: Dev → Prod через Git

Простой сайт про животных с SQLite. Показывает процесс разработки на dev и переноса на prod.

---

## 📋 ПОШАГОВЫЙ ПЛАН (что показывать)

### ШАГ 0. Подготовка (делаем один раз)

```bash
# 1. Создаем папку проекта
mkdir zoo-site && cd zoo-site

# 2. Инициализируем Git
git init

# 3. Создаем ветку develop
git checkout -b develop

# 4. Копируем файлы проекта (index.php, add.php, local/, .gitignore)
#    (распакуйте архив в эту папку)

# 5. Первый коммит
git add .
git commit -m "init: сайт про животных"

# 6. Подключаем GitHub (замените на свой репо)
git remote add origin https://github.com/ВАШ_ЛОГИН/zoo-site.git
git push -u origin develop
```

---

### ШАГ 1. Разработка на Dev (локально)

```bash
# Переходим в папку проекта
cd zoo-site

# Запускаем PHP-сервер
php -S localhost:8000
```

Открываем http://localhost:8000 — видим список животных из базы.

**Показываем:**
- Главная страница с 3-мя животными из миграции
- Кнопка «Добавить животное» — добавляем новое, оно появляется в списке
- В шапке написано «Окружение: dev»

---

### ШАГ 2. Делаем изменение (новая фича)

Например, добавим поле "фото" или поменяем цвет. Для простоты — добавим emoji в заголовок.

```bash
# Редактируем index.php (меняем 🐾 на 🦁)
# Сохраняем

git add index.php
git commit -m "feat: сменил иконку на льва"
git push origin develop
```

**GitHub Actions** (если настроен) автоматически деплоит на Dev-сервер.

---

### ШАГ 3. Переносим на Prod

```bash
# Переключаемся на main
git checkout main

# Мержим develop
git merge develop

# Пушим в main
git push origin main
```

**GitHub Actions** деплоит на Prod-сервер.

---

### ШАГ 4. Проверяем Prod

На prod-сервере (другой IP, другой домен):

```bash
# Заходим по SSH на prod
ssh user@prod-server

# Переходим в папку сайта
cd /var/www/prod-site

# Обновляем код
git pull origin main

# Накатываем миграции (создает таблицу, если её нет)
php local/migrations/001_create_animals.php

# Готово! Проверяем в браузере
```

**Важно:** на prod в шапке будет написано «Окружение: prod» (если настроена переменная ENV=prod).

---

## 🔧 Как настроить переменные окружения

### На Dev-сервере:
```bash
export ENV=dev
export SITE_NAME="Зоопарк Dev"
```

### На Prod-сервере:
```bash
export ENV=prod
export SITE_NAME="Зоопарк"
```

Или пропишите в `.env` файл (не коммитить в Git!).

---

## 📁 Структура файлов

```
zoo-site/
├── index.php                  → Главная (список животных)
├── add.php                    → Форма добавления
├── local/
│   ├── php_interface/
│   │   ├── init.php           → Подключение к БД
│   │   └── config.php         → Конфиг dev/prod
│   ├── migrations/
│   │   └── 001_create_animals.php → Создает таблицу + данные
│   └── data/                  → SQLite БД (НЕ в Git!)
└── .gitignore
```

---

## ⚠️ Что НЕ коммитим

- `local/data/*.db` — база данных (разная на dev и prod)
- `.env` — пароли и настройки
- `upload/` — загруженные файлы

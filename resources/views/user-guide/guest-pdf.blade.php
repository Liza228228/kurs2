<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Руководство пользователя - Гость</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #333;
            line-height: 1.6;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #333;
            padding-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }
        .section {
            margin-bottom: 25px;
            page-break-inside: avoid;
        }
        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #e91e63;
            margin-bottom: 10px;
            border-left: 4px solid #e91e63;
            padding-left: 10px;
        }
        .step {
            margin-bottom: 15px;
            padding: 10px;
            background: #f9f9f9;
            border-left: 3px solid #e91e63;
        }
        .step-number {
            font-weight: bold;
            color: #e91e63;
            margin-right: 5px;
        }
        .image-placeholder {
            width: 100%;
            height: 200px;
            background: #f0f0f0;
            border: 2px dashed #ccc;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 10px 0;
            text-align: center;
            color: #999;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 9px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        ul {
            margin: 10px 0;
            padding-left: 20px;
        }
        li {
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>РУКОВОДСТВО ПОЛЬЗОВАТЕЛЯ</h1>
        <p style="font-size: 14px; color: #666;">Для гостей сайта</p>
    </div>

    <div class="section">
        <div class="section-title">1. Регистрация на сайте</div>
        <div class="step">
            <span class="step-number">Шаг 1:</span> На главной странице нажмите кнопку "Регистрация" в правом верхнем углу.
        </div>
        <div class="image-placeholder">
            [Фото: Кнопка регистрации на главной странице]
        </div>
        <div class="step">
            <span class="step-number">Шаг 2:</span> Заполните форму регистрации:
            <ul>
                <li>Фамилия и имя</li>
                <li>Номер телефона</li>
                <li>Логин (уникальное имя пользователя)</li>
                <li>Пароль (минимум 8 символов)</li>
                <li>Подтверждение пароля</li>
            </ul>
        </div>
        <div class="image-placeholder">
            [Фото: Форма регистрации]
        </div>
        <div class="step">
            <span class="step-number">Шаг 3:</span> Нажмите кнопку "Зарегистрироваться" для завершения регистрации.
        </div>
    </div>

    <div class="section">
        <div class="section-title">2. Просмотр каталога продукции</div>
        <div class="step">
            <span class="step-number">Шаг 1:</span> Перейдите в раздел "Каталог" через меню навигации.
        </div>
        <div class="image-placeholder">
            [Фото: Меню навигации с кнопкой Каталог]
        </div>
        <div class="step">
            <span class="step-number">Шаг 2:</span> В каталоге вы можете:
            <ul>
                <li>Просматривать все доступные товары</li>
                <li>Использовать поиск по названию товара</li>
                <li>Фильтровать товары по категориям</li>
                <li>Устанавливать диапазон цен</li>
            </ul>
        </div>
        <div class="image-placeholder">
            [Фото: Страница каталога с товарами]
        </div>
        <div class="step">
            <span class="step-number">Шаг 3:</span> Нажмите на товар, чтобы просмотреть подробную информацию.
        </div>
        <div class="image-placeholder">
            [Фото: Страница товара с деталями]
        </div>
    </div>

    <div class="section">
        <div class="section-title">3. Просмотр новинок</div>
        <div class="step">
            На главной странице в разделе "Новинки" вы можете увидеть последние добавленные товары.
        </div>
        <div class="image-placeholder">
            [Фото: Раздел новинок на главной странице]
        </div>
    </div>

    <div class="section">
        <div class="section-title">4. Информация о кондитерской</div>
        <div class="step">
            В подвале сайта вы можете найти ссылку "О нас", где представлена информация о кондитерской, режиме работы и контактах.
        </div>
        <div class="image-placeholder">
            [Фото: Страница "О нас"]
        </div>
    </div>

    <div class="footer">
        <p>Кондитерская Fancy - {{ now()->setTimezone('Asia/Irkutsk')->format('d.m.Y H:i') }}</p>
        <p>Для получения полного доступа к функциям сайта необходимо зарегистрироваться</p>
    </div>
</body>
</html>


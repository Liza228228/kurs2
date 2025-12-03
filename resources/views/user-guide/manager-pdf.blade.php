<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Руководство менеджера</title>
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
        <h1>РУКОВОДСТВО МЕНЕДЖЕРА</h1>
        <p style="font-size: 14px; color: #666;">Панель управления менеджера</p>
    </div>

    <div class="section">
        <div class="section-title">1. Доступ к панели менеджера</div>
        <div class="step">
            После входа в систему с правами менеджера в меню навигации появится ссылка "Панель менеджера".
        </div>
        <div class="image-placeholder">
            [Фото: Меню навигации с кнопкой "Панель менеджера"]
        </div>
        <div class="step">
            Нажмите на эту ссылку для перехода в панель управления.
        </div>
        <div class="image-placeholder">
            [Фото: Главная страница панели менеджера]
        </div>
    </div>

    <div class="section">
        <div class="section-title">2. Управление заказами</div>
        <div class="step">
            <span class="step-number">Шаг 1:</span> В панели менеджера выберите "Управление заказами".
        </div>
        <div class="image-placeholder">
            [Фото: Карточка "Управление заказами"]
        </div>
        <div class="step">
            <span class="step-number">Шаг 2:</span> На странице управления заказами вы можете:
            <ul>
                <li>Просматривать все заказы</li>
                <li>Искать заказы по клиенту или дате</li>
                <li>Фильтровать заказы по статусу</li>
                <li>Изменять статус заказа</li>
            </ul>
        </div>
        <div class="image-placeholder">
            [Фото: Страница управления заказами]
        </div>
        <div class="step">
            <span class="step-number">Шаг 3:</span> Для изменения статуса заказа:
            <ul>
                <li>Нажмите на кнопку "Изменить статус" рядом с заказом</li>
                <li>Выберите новый статус из выпадающего списка</li>
                <li>Подтвердите изменение</li>
            </ul>
        </div>
        <div class="image-placeholder">
            [Фото: Изменение статуса заказа]
        </div>
        <div class="step">
            <span class="step-number">Доступные статусы:</span>
            <ul>
                <li>Создан - заказ только что создан</li>
                <li>Принят - заказ принят в работу</li>
                <li>В процессе - заказ готовится</li>
                <li>Готов к выдаче - заказ готов</li>
                <li>Отменён - заказ отменен</li>
            </ul>
        </div>
    </div>

    <div class="section">
        <div class="section-title">3. Управление складами</div>
        <div class="step">
            <span class="step-number">Шаг 1:</span> Выберите "Управление складами" в панели менеджера.
        </div>
        <div class="image-placeholder">
            [Фото: Карточка "Управление складами"]
        </div>
        <div class="step">
            <span class="step-number">Шаг 2:</span> На странице управления складами вы можете:
            <ul>
                <li>Просматривать список всех складов</li>
                <li>Создавать новые склады</li>
                <li>Редактировать информацию о складах</li>
                <li>Просматривать ингредиенты на каждом складе</li>
                <li>Добавлять ингредиенты на склад</li>
            </ul>
        </div>
        <div class="image-placeholder">
            [Фото: Страница управления складами]
        </div>
        <div class="step">
            <span class="step-number">Шаг 3:</span> Для просмотра ингредиентов на складе нажмите на название склада или кнопку "Просмотр".
        </div>
        <div class="image-placeholder">
            [Фото: Страница склада с ингредиентами]
        </div>
    </div>

    <div class="section">
        <div class="section-title">4. Добавление ингредиентов на склад</div>
        <div class="step">
            <span class="step-number">Шаг 1:</span> Перейдите на страницу конкретного склада.
        </div>
        <div class="step">
            <span class="step-number">Шаг 2:</span> В форме добавления ингредиента укажите:
            <ul>
                <li>Название ингредиента</li>
                <li>Количество</li>
                <li>Единицу измерения</li>
                <li>Срок годности (если применимо)</li>
                <li>Минимальное количество для оповещения о низком запасе</li>
            </ul>
        </div>
        <div class="image-placeholder">
            [Фото: Форма добавления ингредиента]
        </div>
        <div class="step">
            <span class="step-number">Шаг 3:</span> Нажмите "Добавить" для сохранения ингредиента на складе.
        </div>
    </div>

    <div class="section">
        <div class="section-title">5. Важные особенности</div>
        <div class="step">
            <ul>
                <li>Менеджер не может добавлять товары в корзину</li>
                <li>Корзина и история заказов скрыты для менеджера</li>
                <li>Менеджер отвечает за обработку заказов и управление складами</li>
                <li>При изменении статуса заказа клиент может видеть обновления в своем профиле</li>
            </ul>
        </div>
    </div>

    <div class="footer">
        <p>Кондитерская Fancy - {{ now()->setTimezone('Asia/Irkutsk')->format('d.m.Y H:i') }}</p>
        <p>Панель менеджера - управление заказами и складами</p>
    </div>
</body>
</html>


<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Финансовый отчет</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #10b981;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            color: #10b981;
        }
        .period {
            text-align: center;
            color: #666;
            margin-bottom: 15px;
        }
        .stats {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }
        .stat-box {
            display: table-cell;
            width: 25%;
            padding: 10px;
            background: #f0fdf4;
            border: 1px solid #10b981;
            text-align: center;
        }
        .stat-label {
            font-size: 8px;
            color: #666;
            margin-bottom: 5px;
        }
        .stat-value {
            font-size: 14px;
            font-weight: bold;
            color: #059669;
        }
        .section-title {
            font-size: 12px;
            font-weight: bold;
            margin: 20px 0 10px 0;
            padding-bottom: 5px;
            border-bottom: 1px solid #10b981;
            color: #059669;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background: #10b981;
            color: white;
            padding: 8px;
            text-align: left;
            font-size: 9px;
        }
        td {
            padding: 6px 8px;
            border-bottom: 1px solid #ddd;
            font-size: 9px;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 8px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .highlight {
            background: #fef3c7;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>ФИНАНСОВЫЙ ОТЧЕТ</h1>
    </div>

    <div class="period">
        Период: {{ $dateFrom->format('d.m.Y') }} - {{ $dateTo->format('d.m.Y') }}
    </div>

    <div class="stats">
        <div class="stat-box">
            <div class="stat-label">Общая выручка</div>
            <div class="stat-value">{{ number_format($stats['total_revenue'], 0, '.', ' ') }} ₽</div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Всего заказов</div>
            <div class="stat-value">{{ $stats['total_orders'] }}</div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Завершенные</div>
            <div class="stat-value">{{ number_format($stats['completed_revenue'], 0, '.', ' ') }} ₽</div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Средний чек</div>
            <div class="stat-value">{{ number_format($stats['average_order'], 0, '.', ' ') }} ₽</div>
        </div>
    </div>

    <!-- Выручка по дням -->
    <div class="section-title">ВЫРУЧКА ПО ДНЯМ</div>
    <table>
        <thead>
            <tr>
                <th style="width: 30%;">Дата</th>
                <th style="width: 35%; text-align: center;">Количество заказов</th>
                <th style="width: 35%; text-align: right;">Выручка</th>
            </tr>
        </thead>
        <tbody>
            @foreach($revenueByDay as $day)
            <tr>
                <td>{{ \Carbon\Carbon::parse($day->date)->format('d.m.Y (l)') }}</td>
                <td style="text-align: center;">{{ $day->orders_count }}</td>
                <td style="text-align: right; font-weight: bold;">{{ number_format($day->revenue, 2, '.', ' ') }} ₽</td>
            </tr>
            @endforeach
            @if($revenueByDay->count() === 0)
            <tr>
                <td colspan="3" style="text-align: center; color: #999;">Нет данных за выбранный период</td>
            </tr>
            @endif
        </tbody>
    </table>

    <!-- Статус заказов -->
    <div class="section-title">РАСПРЕДЕЛЕНИЕ ПО СТАТУСАМ</div>
    <table>
        <thead>
            <tr>
                <th style="width: 40%;">Статус</th>
                <th style="width: 30%; text-align: center;">Количество</th>
                <th style="width: 30%; text-align: right;">Сумма</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ordersByStatus as $status)
            <tr>
                <td>{{ ucfirst($status->status) }}</td>
                <td style="text-align: center;">{{ $status->count }}</td>
                <td style="text-align: right; font-weight: bold;">{{ number_format($status->revenue, 2, '.', ' ') }} ₽</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Топ товаров -->
    <div class="section-title">ТОП-10 ТОВАРОВ ПО ПРОДАЖАМ</div>
    <table>
        <thead>
            <tr>
                <th style="width: 10%; text-align: center;">№</th>
                <th style="width: 50%;">Название товара</th>
                <th style="width: 20%; text-align: center;">Продано (шт)</th>
                <th style="width: 20%; text-align: right;">Выручка</th>
            </tr>
        </thead>
        <tbody>
            @foreach($topProducts as $index => $product)
            <tr class="{{ $index < 3 ? 'highlight' : '' }}">
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td>{{ $product->name_product }}</td>
                <td style="text-align: center;">{{ $product->total_quantity }}</td>
                <td style="text-align: right; font-weight: bold;">{{ number_format($product->total_revenue, 2, '.', ' ') }} ₽</td>
            </tr>
            @endforeach
            @if($topProducts->count() === 0)
            <tr>
                <td colspan="4" style="text-align: center; color: #999;">Нет данных за выбранный период</td>
            </tr>
            @endif
        </tbody>
    </table>

    <div class="footer">
        Отчет сформирован {{ now()->format('d.m.Y в H:i') }}
    </div>
</body>
</html>


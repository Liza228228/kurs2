<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Отчет по товарам</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #f97316;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            color: #f97316;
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
            background: #ffedd5;
            border: 1px solid #f97316;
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
            color: #ea580c;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background: #f97316;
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
        .category {
            font-size: 8px;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>ОТЧЕТ ПО ТОВАРАМ</h1>
    </div>

    <div class="period">
        Период: {{ $dateFrom->format('d.m.Y') }} - {{ $dateTo->format('d.m.Y') }}
    </div>

    <div class="stats">
        <div class="stat-box">
            <div class="stat-label">Продано товаров</div>
            <div class="stat-value">{{ number_format($stats['total_products_sold'], 0, '.', ' ') }}</div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Общая выручка</div>
            <div class="stat-value">{{ number_format($stats['total_revenue'], 0, '.', ' ') }} ₽</div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Уникальных товаров</div>
            <div class="stat-value">{{ $stats['unique_products'] }}</div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Средняя выручка</div>
            <div class="stat-value">{{ number_format($stats['average_product_revenue'], 0, '.', ' ') }} ₽</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 40%;">Название товара</th>
                <th style="width: 15%;">Категория</th>
                <th style="width: 15%; text-align: center;">Продано (шт)</th>
                <th style="width: 15%; text-align: right;">Средняя цена</th>
                <th style="width: 15%; text-align: right;">Выручка</th>
            </tr>
        </thead>
        <tbody>
            @foreach($productSales as $product)
            <tr>
                <td>{{ $product->name_product }}</td>
                <td class="category">{{ $product->name_category ?? 'Без категории' }}</td>
                <td style="text-align: center; font-weight: bold;">{{ $product->total_sold }}</td>
                <td style="text-align: right;">{{ number_format($product->avg_price, 2, '.', ' ') }} ₽</td>
                <td style="text-align: right; font-weight: bold;">{{ number_format($product->total_revenue, 2, '.', ' ') }} ₽</td>
            </tr>
            @endforeach
            @if($productSales->count() === 0)
            <tr>
                <td colspan="5" style="text-align: center; color: #999;">Нет данных за выбранный период</td>
            </tr>
            @endif
        </tbody>
        <tfoot>
            <tr style="background: #ffedd5; font-weight: bold;">
                <td colspan="2">ИТОГО:</td>
                <td style="text-align: center;">{{ number_format($stats['total_products_sold'], 0, '.', ' ') }}</td>
                <td></td>
                <td style="text-align: right;">{{ number_format($stats['total_revenue'], 2, '.', ' ') }} ₽</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        Отчет сформирован {{ now()->format('d.m.Y в H:i') }}
    </div>
</body>
</html>


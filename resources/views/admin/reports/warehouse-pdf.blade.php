<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Отчет по складу</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
        }
        .stats {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }
        .stat-box {
            display: table-cell;
            width: 20%;
            padding: 10px;
            background: #f5f5f5;
            border: 1px solid #ddd;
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
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background: #4a5568;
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
        .warehouse-section {
            margin-bottom: 30px;
            page-break-inside: avoid;
        }
        .warehouse-title {
            background: #e2e8f0;
            padding: 8px;
            font-weight: bold;
            font-size: 11px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Отчет по складу</h1>
        <p>Дата формирования: {{ now()->setTimezone('Asia/Irkutsk')->format('d.m.Y H:i') }}</p>
    </div>

    <div class="stats">
        <div class="stat-box">
            <div class="stat-label">Всего складов</div>
            <div class="stat-value">{{ $stats['total_warehouses'] }}</div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Всего ингредиентов</div>
            <div class="stat-value">{{ $stats['total_ingredients'] }}</div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Общее количество</div>
            <div class="stat-value">{{ number_format($stats['total_quantity'], 2) }}</div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Истекает скоро</div>
            <div class="stat-value">{{ $stats['expiring_soon'] }}</div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Низкий запас</div>
            <div class="stat-value">{{ $stats['low_stock'] }}</div>
        </div>
    </div>

    @foreach($warehouses as $warehouse)
        <div class="warehouse-section">
            <div class="warehouse-title">
                Склад: {{ $warehouse->name }} ({{ $warehouse->city }}, {{ $warehouse->street }}, д. {{ $warehouse->house }})
            </div>
            
            @if($warehouse->stockIngredients->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>Ингредиент</th>
                            <th>Количество</th>
                            <th>Единица</th>
                            <th>Срок годности</th>
                            <th>Минимум</th>
                            <th>Статус</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($warehouse->stockIngredients as $stock)
                            <tr>
                                <td>{{ $stock->ingredient->name ?? 'Неизвестно' }}</td>
                                <td>{{ number_format($stock->quantity, 3) }}</td>
                                <td>{{ $stock->ingredient->unit->code ?? '-' }}</td>
                                <td>{{ $stock->expiration_date ? $stock->expiration_date->format('d.m.Y') : '-' }}</td>
                                <td>{{ $stock->ingredient ? number_format($stock->ingredient->min_quantity, 3) : '-' }}</td>
                                <td>
                                    @php
                                        $isLowStock = $stock->ingredient && $stock->quantity < $stock->ingredient->min_quantity;
                                        $isExpiringSoon = $stock->expiration_date && \Carbon\Carbon::parse($stock->expiration_date)->diffInDays(\Carbon\Carbon::now()) <= 7;
                                    @endphp
                                    @if($isLowStock)
                                        Низкий запас
                                    @elseif($isExpiringSoon)
                                        Истекает скоро
                                    @else
                                        Норма
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>На складе нет ингредиентов</p>
            @endif
        </div>
    @endforeach
</body>
</html>


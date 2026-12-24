<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111827; line-height: 1.5; }
        h1 { font-size: 22px; color: #1d4ed8; text-align: center; margin: 20px 0 8px; }
        h2 { font-size: 15px; color: #1e3a8a; border-bottom: 2px solid #1d4ed8; padding-bottom: 4px; margin: 18px 0 10px; }
        .subtitle { text-align: center; color: #6b7280; font-size: 11px; margin-bottom: 25px; }
        .metrics { display: flex; gap: 8px; margin: 12px 0; flex-wrap: wrap; }
        .metric { flex: 1; min-width: 110px; border: 1px solid #cbd5e1; padding: 10px; text-align: center; }
        .metric .val { font-size: 20px; font-weight: bold; color: #1d4ed8; }
        .metric .lbl { font-size: 9px; color: #64748b; }
        table { width: 100%; border-collapse: collapse; margin: 8px 0; font-size: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 5px 8px; text-align: left; }
        th { background: #eff6ff; color: #1e3a8a; font-weight: bold; }
        .review { border: 1px solid #e2e8f0; padding: 7px; margin: 5px 0; }
        .stars { color: #eab308; }
        .footer { text-align: center; font-size: 9px; color: #64748b; margin-top: 25px; border-top: 1px solid #cbd5e1; padding-top: 8px; }
        .two-col { display: flex; gap: 12px; }
        .two-col > div { flex: 1; }
        .bar { height: 8px; background: #eff6ff; margin-top: 2px; }
        .bar-fill { height: 8px; background: #2563eb; }
    </style>
</head>
<body>
    <h1>ОТЧЁТ ПО КОМПАНИЯМ РЕЕСТРА</h1>
    <div class="subtitle">Система DocProfile · Дата: {{ now()->format('d.m.Y H:i') }}</div>

    <h2>1. Статистика</h2>
    <div class="metrics">
        <div class="metric"><div class="val">{{ $metrics['total'] }}</div><div class="lbl">Компаний</div></div>
        <div class="metric"><div class="val">{{ $metrics['full_set_count'] }}</div><div class="lbl">С полным пакетом</div></div>
        <div class="metric"><div class="val">{{ $metrics['no_docs_count'] }}</div><div class="lbl">Без документов</div></div>
        <div class="metric"><div class="val">{{ $metrics['avg_docs'] }}</div><div class="lbl">Среднее док./комп.</div></div>
        <div class="metric"><div class="val">{{ $metrics['data_quality_score'] }}%</div><div class="lbl">Качество данных</div></div>
    </div>

    <h3>Заполненность полей</h3>
    <table>
        <tr><th>Поле</th><th>Заполнено</th><th>Визуализация</th></tr>
        @foreach (['ИНН' => $metrics['with_inn_percent'], 'Руководитель' => $metrics['with_director_percent'], 'Город' => $metrics['with_city_percent'], 'Отрасль' => $metrics['with_industry_percent']] as $label => $percent)
            <tr>
                <td>{{ $label }}</td>
                <td>{{ $percent }}%</td>
                <td><div class="bar"><div class="bar-fill" style="width: {{ $percent }}%;"></div></div></td>
            </tr>
        @endforeach
    </table>

    <div class="two-col">
        <div>
            <h3>Топ отраслей</h3>
            <table>
                <tr><th>Отрасль</th><th>Кол-во</th></tr>
                @foreach ($metrics['top_industries'] as $ind => $cnt)
                    <tr><td>{{ $ind }}</td><td>{{ $cnt }}</td></tr>
                @endforeach
            </table>
        </div>
        <div>
            <h3>Топ городов</h3>
            <table>
                <tr><th>Город</th><th>Кол-во</th></tr>
                @foreach ($metrics['top_cities'] as $city => $cnt)
                    <tr><td>{{ $city }}</td><td>{{ $cnt }}</td></tr>
                @endforeach
            </table>
        </div>
    </div>

    <h3>Формы собственности</h3>
    <table>
        <tr><th>Тип</th><th>Количество</th></tr>
        @foreach ($metrics['types'] as $type => $cnt)
            <tr><td>{{ $type }}</td><td>{{ $cnt }}</td></tr>
        @endforeach
    </table>

    <h2>2. Топ-10 компаний по документам</h2>
    <table>
        <tr><th>#</th><th>Компания</th><th>ИНН</th><th>Документов</th></tr>
        @foreach ($metrics['top_companies'] as $i => $c)
            <tr><td>{{ $i + 1 }}</td><td>{{ $c->name }}</td><td>{{ $c->inn }}</td><td>{{ $c->doc_count }}</td></tr>
        @endforeach
    </table>


    <h2>Сравнение топ-10 компаний</h2>
    <table>
        <tr>
            <th>#</th><th>Компания</th><th>Тип</th><th>Документов</th><th>Рейтинг</th><th>Балл</th><th>ИНН</th><th>Дир.</th><th>Гор.</th><th>Отр.</th><th>Скач.</th>
        </tr>
        @foreach ($metrics["comparison"] as $i => $row)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $row["name"] }}</td>
                <td>{{ $row["type"] }}</td>
                <td>{{ $row["documents_count"] }}</td>
                <td>{{ $row["avg_rating"] }}</td>
                <td>{{ $row["criteria_score"] }}</td>
                <td>{{ $row["has_inn"] }}</td>
                <td>{{ $row["has_director"] }}</td>
                <td>{{ $row["has_city"] }}</td>
                <td>{{ $row["has_industry"] }}</td>
                <td>{{ $row["downloads"] }}</td>
            </tr>
        @endforeach
    </table>

    <h2>3. Критерии оценки компаний</h2>
    <table>
        <tr><th>Критерий</th><th>Описание</th><th>Балл</th></tr>
        @foreach ($criteria as $c)
            <tr><td>{{ $c['name'] }}</td><td>{{ $c['desc'] }}</td><td>{{ $c['max'] }}</td></tr>
        @endforeach
        <tr style="background:#eff6ff;font-weight:bold"><td colspan="2">Итого</td><td>{{ array_sum(array_column($criteria, 'max')) }}</td></tr>
    </table>

    <h2>4. Оценки компаний (последние {{ $reviews->count() }})</h2>
    @foreach ($reviews as $r)
        <div class="review">
            <b>{{ $r->company?->name }}</b> — {{ $r->criteria }}
            <span class="stars">{{ str_repeat('★', $r->rating) . str_repeat('☆', 5 - $r->rating) }}</span>
            <div style="color:#64748b;font-size:9px">{{ $r->reviewer }} · {{ $r->created_at?->format('d.m.Y') }}</div>
            <div>{{ $r->comment }}</div>
        </div>
    @endforeach

    <h2>5. Выводы</h2>
    <p>Реестр содержит <b>{{ $metrics['total'] }} компаний</b> из <b>{{ $metrics['unique_cities'] }} городов</b> и <b>{{ $metrics['unique_industries'] }} отраслей</b>.
    Средний балл качества данных — <b>{{ $metrics['data_quality_score'] }}%</b>, средняя оценка — <b>{{ $metrics['avg_rating'] }}/5</b>.
    {{ $metrics['no_docs_count'] }} компаний без документов можно дополнить через AI-поиск.</p>

    <div class="footer">DocProfile · Отчёт по компаниям сформирован автоматически · {{ now()->format('d.m.Y H:i') }}</div>
</body>
</html>

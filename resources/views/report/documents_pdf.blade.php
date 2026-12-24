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
        .footer { text-align: center; font-size: 9px; color: #64748b; margin-top: 25px; border-top: 1px solid #cbd5e1; padding-top: 8px; }
        .two-col { display: flex; gap: 12px; }
        .two-col > div { flex: 1; }
        .bar { height: 8px; background: #eff6ff; margin-top: 2px; }
        .bar-fill { height: 8px; background: #2563eb; }
    </style>
</head>
<body>
    <h1>ОТЧЁТ ПО ДОКУМЕНТАМ РЕЕСТРА</h1>
    <div class="subtitle">Система DocProfile · Дата: {{ now()->format('d.m.Y H:i') }}</div>

    <h2>1. Статистика</h2>
    <div class="metrics">
        <div class="metric"><div class="val">{{ $metrics['total'] }}</div><div class="lbl">Документов</div></div>
        <div class="metric"><div class="val">{{ $metrics['unique_titles'] }}</div><div class="lbl">Уникальных</div></div>
        <div class="metric"><div class="val">{{ $metrics['total_downloads'] }}</div><div class="lbl">Скачиваний</div></div>
        <div class="metric"><div class="val">{{ $metrics['total_size_mb'] }} МБ</div><div class="lbl">Объём</div></div>
        <div class="metric"><div class="val">{{ $metrics['file_quality_percent'] }}%</div><div class="lbl">Качество</div></div>
    </div>

    <h3>Заполненность полей</h3>
    <table>
        <tr><th>Поле</th><th>Заполнено</th><th>Визуализация</th></tr>
        @foreach (['Контент' => round($metrics['with_content'] / max(1,$metrics['total']) * 100), 'Номер' => round($metrics['with_number'] / max(1,$metrics['total']) * 100), 'Дата' => round($metrics['with_date'] / max(1,$metrics['total']) * 100), 'Категория' => round($metrics['with_category'] / max(1,$metrics['total']) * 100)] as $label => $percent)
            <tr><td>{{ $label }}</td><td>{{ $percent }}%</td><td><div class="bar"><div class="bar-fill" style="width: {{ $percent }}%;"></div></div></td></tr>
        @endforeach
    </table>

    <h2>2. Форматы</h2>
    <table>
        <tr><th>Формат</th><th>Кол-во</th><th>Доля</th></tr>
        @foreach ($metrics['by_format'] as $ext => $cnt)
            <tr><td>{{ \App\Support\FileFormat::map($ext)['label'] }}</td><td>{{ $cnt }}</td><td>{{ round($cnt / $metrics['total'] * 100) }}%</td></tr>
        @endforeach
    </table>

    <div class="two-col">
        <div>
            <h3>Категории</h3>
            <table>
                <tr><th>Категория</th><th>Кол-во</th></tr>
                @foreach ($metrics['by_category'] as $cat => $cnt)
                    <tr><td>{{ $cat }}</td><td>{{ $cnt }}</td></tr>
                @endforeach
            </table>
        </div>
        <div>
            <h3>Типы</h3>
            <table>
                <tr><th>Тип</th><th>Кол-во</th></tr>
                @foreach ($metrics['by_type'] as $type => $cnt)
                    <tr><td>{{ $type }}</td><td>{{ $cnt }}</td></tr>
                @endforeach
            </table>
        </div>
    </div>

    <h2>3. Топ-10 скачиваемых</h2>
    <table>
        <tr><th>#</th><th>Документ</th><th>Компания</th><th>Формат</th><th>Скачиваний</th></tr>
        @foreach ($metrics['top_downloaded'] as $i => $d)
            <tr><td>{{ $i + 1 }}</td><td>{{ $d->title }}</td><td>{{ $d->company?->name ?? '—' }}</td><td>{{ \App\Support\FileFormat::map($d->extension ?? 'txt')['label'] }}</td><td>{{ $d->downloads_count }}</td></tr>
        @endforeach
    </table>

    <h2>4. Критерии оценки документов</h2>
    <table>
        <tr><th>Критерий</th><th>Описание</th><th>Балл</th></tr>
        @foreach ($criteria as $c)
            <tr><td>{{ $c['name'] }}</td><td>{{ $c['desc'] }}</td><td>{{ $c['max'] }}</td></tr>
        @endforeach
        <tr style="background:#eff6ff;font-weight:bold"><td colspan="2">Итого</td><td>{{ array_sum(array_column($criteria, 'max')) }}</td></tr>
    </table>

    <h2>5. Выводы</h2>
    <p>В реестре <b>{{ $metrics['total'] }} документов</b> общим объёмом <b>{{ $metrics['total_size_mb'] }} МБ</b>.
    Уникальных заголовков — <b>{{ $metrics['unique_titles'] }}</b>. Качество файлов — <b>{{ $metrics['file_quality_percent'] }}%</b>,
    полнота метаданных — <b>{{ $metrics['completeness_percent'] }}%</b>. Скачано <b>{{ $metrics['total_downloads'] }}</b> раз,
    покрытие компаний — <b>{{ $metrics['coverage_percent'] }}%</b>.</p>

    <div class="footer">DocProfile · Отчёт по документам · {{ now()->format('d.m.Y H:i') }}</div>
</body>
</html>

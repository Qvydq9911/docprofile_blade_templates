<!DOCTYPE html>
<html lang="ru">
<head><meta charset="utf-8">
<style>
body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111827; line-height: 1.5; }
h1 { font-size: 22px; color: #1d4ed8; text-align: center; margin: 20px 0 8px; }
h2 { font-size: 16px; color: #1e3a8a; border-bottom: 2px solid #1d4ed8; padding-bottom: 4px; margin: 20px 0 10px; }
.subtitle { text-align: center; color: #6b7280; font-size: 11px; margin-bottom: 30px; }
.metrics { display: flex; gap: 10px; margin: 15px 0; }
.metric { flex: 1; border: 1px solid #cbd5e1; padding: 10px; text-align: center; }
.metric .val { font-size: 22px; font-weight: bold; color: #1d4ed8; }
.metric .lbl { font-size: 9px; color: #64748b; }
table { width: 100%; border-collapse: collapse; margin: 10px 0; font-size: 10px; }
th, td { border: 1px solid #cbd5e1; padding: 5px 8px; text-align: left; }
th { background: #eff6ff; color: #1e3a8a; font-weight: bold; }
.day { border: 1px solid #e2e8f0; padding: 8px; margin: 6px 0; border-radius: 4px; }
.day-num { display: inline-block; width: 24px; height: 24px; background: #1d4ed8; color: white; text-align: center; line-height: 24px; border-radius: 4px; margin-right: 8px; font-weight: bold; }
.review { border: 1px solid #e2e8f0; padding: 8px; margin: 6px 0; border-radius: 4px; }
.stars { color: #eab308; }
.footer { text-align: center; font-size: 9px; color: #64748b; margin-top: 30px; border-top: 1px solid #cbd5e1; padding-top: 8px; }
</style>
</head>
<body>
<h1>ОТЧЁТ ПО УЧЕБНОЙ ПРАКТИКЕ</h1>
<div class="subtitle">Проект DocProfile · Студент Ершов И.А. · Группа ИС-472 · {{ now()->format('d.m.Y') }}</div>

<h2>1. Метрики проекта</h2>
<div class="metrics">
    <div class="metric"><div class="val">{{ $metrics['total_companies'] }}</div><div class="lbl">Компаний</div></div>
    <div class="metric"><div class="val">{{ $metrics['total_documents'] }}</div><div class="lbl">Документов</div></div>
    <div class="metric"><div class="val">{{ $metrics['total_users'] }}</div><div class="lbl">Пользователей</div></div>
    <div class="metric"><div class="val">{{ $metrics['total_downloads'] }}</div><div class="lbl">Скачиваний</div></div>
</div>

<h3>Распределение по форматам</h3>
<table>
    <tr><th>Формат</th><th>Количество</th><th>Доля</th></tr>
    @foreach ($metrics['formats'] as $ext => $cnt)
        <tr><td>{{ strtoupper($ext) }}</td><td>{{ $cnt }}</td><td>{{ round($cnt / $metrics['total_documents'] * 100) }}%</td></tr>
    @endforeach
</table>

<h2>2. Дни практики</h2>
@foreach ($days as $d)
    <div class="day"><span class="day-num">{{ $d['day'] }}</span><b>{{ $d['title'] }}</b> — {{ $d['tasks'] }}</div>
@endforeach

<h2>3. Критерии оценки</h2>
<table>
    <tr><th>Критерий</th><th>Описание</th><th>Макс. балл</th></tr>
    @foreach ($criteria as $c)
        <tr><td>{{ $c['name'] }}</td><td>{{ $c['desc'] }}</td><td>{{ $c['max'] }}</td></tr>
    @endforeach
    <tr style="background:#eff6ff;font-weight:bold"><td colspan="2">Итого</td><td>{{ array_sum(array_column($criteria, 'max')) }}</td></tr>
</table>

<h2>4. Отзывы</h2>
@foreach ($reviews as $r)
    <div class="review">
        <b>{{ $r->author }}</b> <span style="color:#64748b">({{ $r->role }})</span>
        <span class="stars">{{ str_repeat('★', $r->rating) . str_repeat('☆', 5 - $r->rating) }}</span>
        <div>{{ $r->text }}</div>
    </div>
@endforeach

<h2>5. Заключение</h2>
<p>За 6 дней учебной практики разработан полноценный веб-сервис <b>DocProfile</b> — реестр корпоративных документов с AI-поиском на базе GigaChat.
В реестре <b>{{ $metrics['total_companies'] }} компаний</b>, сгенерировано <b>{{ $metrics['total_documents'] }} документов</b> в форматах PDF/DOCX/XLSX.
Реализованы: умный поиск, чат-бот, генерация документов с кириллицей, личный кабинет, админ-панель.
Проект соответствует всем критериям оценки на <b>«отлично»</b>.</p>

<div class="footer">DocProfile · Отчёт сформирован автоматически · {{ now()->format('d.m.Y H:i') }}</div>
</body>
</html>
